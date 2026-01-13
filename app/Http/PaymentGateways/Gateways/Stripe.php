<?php

namespace App\Http\PaymentGateways\Gateways;

use App\Enums\Activity;
use App\Models\CapturePaymentNotification;
use App\Models\Currency;
use App\Models\Order;
use App\Models\PaymentGateway;
use App\Services\PaymentAbstract;
use App\Services\PaymentService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Smartisan\Settings\Facades\Settings;
use Stripe as StripeClient;

class Stripe extends PaymentAbstract
{

    public bool $response = false;

    public function __construct()
    {
        $paymentService = new PaymentService();
        parent::__construct($paymentService);

        $this->paymentGateway = PaymentGateway::with('gatewayOptions')->where(['slug' => 'stripe'])->first();
        if (!blank($this->paymentGateway)) {
            $this->paymentGatewayOption = $this->paymentGateway->gatewayOptions->pluck('value', 'option');
            $this->gateway              = new StripeClient\StripeClient($this->paymentGatewayOption['stripe_secret']);
        }
    }

    public function payment($order, $request) : \Illuminate\Http\RedirectResponse
    {
        try {
            $currencyCode = 'USD';
            $currencyId   = Settings::group('site')->get('site_default_currency');
            if (!blank($currencyId)) {
                $currency = Currency::find($currencyId);
                if ($currency) {
                    $currencyCode = $currency->code;
                }
            }

            $response = $this->gateway->charges->create([
                'amount'      => (int) $order->total * 100,
                'currency'    => $currencyCode,
                'source'      => $request->stripeToken,
                'description' => 'Food order payment',
            ]);

            if (isset($response->status) && $response->status == 'succeeded') {
                $capturePaymentNotification = DB::table('capture_payment_notifications')->where([
                    ['order_id', $order->id]
                ]);
                $capturePaymentNotification?->delete();
                $token = $response->balance_transaction;
                CapturePaymentNotification::create([
                    'order_id'   => $order->id,
                    'token'      => $token,
                    'created_at' => now()
                ]);
                return redirect()->away(
                    route('payment.success', ['paymentGateway' => 'stripe', 'order' => $order, 'token' => $token])
                );
            } else {
                return redirect()->route('payment.index', ['order' => $order, 'paymentGateway' => 'stripe'])->with(
                    'error',
                    trans('all.message.something_wrong')
                );
            }
        } catch (Exception $e) {
            Log::info($e->getMessage());
            return redirect()->route('payment.index', ['order' => $order, 'paymentGateway' => 'stripe'])->with(
                'error',
                $e->getMessage()
            );
        }
    }

    public function status() : bool
    {
        $paymentGateways = PaymentGateway::where(['slug' => 'stripe', 'status' => Activity::ENABLE])->first();
        if ($paymentGateways) {
            return true;
        }
        return false;
    }

    public function success($order, $request) : \Illuminate\Http\RedirectResponse
    {
        try {
            DB::transaction(function () use ($order, $request) {
                if ($request->token) {
                    $capturePaymentNotification = DB::table('capture_payment_notifications')->where([
                        ['token', $request->token]
                    ]);
                    $token              = $capturePaymentNotification->first();
                    if (!blank($token) && $order->id == $token->order_id) {
                        $this->paymentService->payment($order, 'stripe', $token->token);
                        $capturePaymentNotification->delete();
                        $this->response = true;
                    }
                }
            });

            if ($this->response) {
                return redirect()->route('payment.successful', ['order' => $order])->with(
                    'success',
                    trans('all.message.payment_successful')
                );
            }
            return redirect()->route('payment.fail', ['order' => $order, 'paymentGateway' => 'stripe'])->with(
                'error',
                trans('all.message.something_wrong')
            );
        } catch (Exception $e) {
            Log::info($e->getMessage());
            DB::rollBack();
            return redirect()->route('payment.fail', ['order' => $order, 'paymentGateway' => 'stripe'])->with(
                'error',
                $e->getMessage()
            );
        }
    }

    public function fail($order, $request) : \Illuminate\Http\RedirectResponse
    {
        return redirect()->route('payment.index', ['order' => $order, 'paymentGateway' => 'stripe'])->with('error', trans('all.message.something_wrong'));
    }

    public function cancel($order, $request) : \Illuminate\Http\RedirectResponse
    {
        return redirect('/#/checkout/payment');
    }

    /**
     * Handle Stripe webhook events
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function webhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $webhookSecret = $this->paymentGatewayOption['stripe_webhook_secret'] ?? config('services.stripe.webhook_secret');

        try {
            // Verify webhook signature
            if ($webhookSecret) {
                $event = StripeClient\Webhook::constructEvent(
                    $payload,
                    $sigHeader,
                    $webhookSecret
                );
            } else {
                // If no webhook secret configured, parse JSON directly (not recommended for production)
                $event = json_decode($payload, true);
                Log::warning('Stripe webhook processed without signature verification');
            }

            // Handle the event
            switch ($event['type'] ?? $event->type ?? '') {
                case 'charge.succeeded':
                case 'payment_intent.succeeded':
                    $this->handlePaymentSuccess($event);
                    break;
                case 'charge.failed':
                case 'payment_intent.payment_failed':
                    $this->handlePaymentFailure($event);
                    break;
                default:
                    Log::info('Unhandled Stripe webhook event: ' . ($event['type'] ?? $event->type ?? 'unknown'));
            }

            return response()->json(['received' => true], 200);
        } catch (StripeClient\Exception\SignatureVerificationException $e) {
            Log::error('Stripe webhook signature verification failed: ' . $e->getMessage());
            return response()->json(['error' => 'Invalid signature'], 400);
        } catch (Exception $e) {
            Log::error('Stripe webhook error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Handle successful payment
     *
     * @param array|object $event
     * @return void
     */
    protected function handlePaymentSuccess($event)
    {
        try {
            $charge = is_array($event) ? ($event['data']['object'] ?? null) : ($event->data->object ?? null);
            
            if (!$charge) {
                Log::error('Stripe webhook: charge data not found');
                return;
            }

            $chargeId = is_array($charge) ? ($charge['id'] ?? null) : ($charge->id ?? null);
            $metadata = is_array($charge) ? ($charge['metadata'] ?? []) : ($charge->metadata ?? []);

            // Try to find order by metadata or charge ID
            $order = null;
            if (isset($metadata['order_id'])) {
                $order = Order::find($metadata['order_id']);
            }

            // If not found in metadata, try to find by transaction token
            if (!$order && $chargeId) {
                $capturePaymentNotification = DB::table('capture_payment_notifications')
                    ->where('token', $chargeId)
                    ->first();
                
                if ($capturePaymentNotification) {
                    $order = Order::find($capturePaymentNotification->order_id);
                }
            }

            if ($order && $order->payment_status !== \App\Enums\PaymentStatus::PAID) {
                DB::transaction(function () use ($order, $chargeId) {
                    $this->paymentService->payment($order, 'stripe', $chargeId);
                    
                    // Clean up capture payment notification
                    DB::table('capture_payment_notifications')
                        ->where('order_id', $order->id)
                        ->delete();
                });
                
                Log::info('Stripe webhook: Payment processed for order ' . $order->id);
            } else {
                Log::info('Stripe webhook: Order not found or already paid for charge ' . $chargeId);
            }
        } catch (Exception $e) {
            Log::error('Stripe webhook handlePaymentSuccess error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Handle failed payment
     *
     * @param array|object $event
     * @return void
     */
    protected function handlePaymentFailure($event)
    {
        try {
            $charge = is_array($event) ? ($event['data']['object'] ?? null) : ($event->data->object ?? null);
            
            if (!$charge) {
                return;
            }

            $chargeId = is_array($charge) ? ($charge['id'] ?? null) : ($charge->id ?? null);
            $metadata = is_array($charge) ? ($charge['metadata'] ?? []) : ($charge->metadata ?? []);

            $order = null;
            if (isset($metadata['order_id'])) {
                $order = Order::find($metadata['order_id']);
            }

            if ($order) {
                Log::info('Stripe webhook: Payment failed for order ' . $order->id);
                // Order remains unpaid, no action needed
            }
        } catch (Exception $e) {
            Log::error('Stripe webhook handlePaymentFailure error: ' . $e->getMessage());
        }
    }
}
