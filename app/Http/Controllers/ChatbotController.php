<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    public function handleChat(Request $request)
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:300'],
        ]);

        $userMessage = $validated['message'];

        // Process the message (e.g., call an AI service)
        $botResponse = $this->getBotResponse($userMessage);

        // $botResponse = "I am a AI bot for site guiding!";

        return response()->json(['reply' => $botResponse]);
    }

    private function getBotResponse($message)
    {
        $client = new \GuzzleHttp\Client();

        // Build a concise catalog summary instead of dumping all product data
        $products = Product::query()
            ->select('name', 'sku', 'price')
            ->orderByDesc('id')
            ->limit(50)
            ->get()
            ->map(function ($product) {
                return "{$product->name} (SKU: {$product->sku}, Price: {$product->price})";
            })
            ->implode('; ');

        $siteInfo = 'You are a helpful assistant for the site sokobasket.com. '
            . 'Users can buy electronics, home goods, clothing, and other accessories. '
            . 'Here is a sample of products currently for sale: ' . $products . ' '
            . "Answer the user's questions based on this information. "
            . "If the user asks for a product that is not listed but similar items exist, "
            . "respond politely that the exact product is not available yet but may be added soon. "
            . 'Keep answers short, clear, and at most two sentences.';

        $content = $siteInfo . "\n\nUser's question: " . $message;

        try {
            $response = $client->post('https://openrouter.ai/api/v1/chat/completions', [
                'headers' => [
                    'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'model' => 'gpt-3.5-turbo',
                    'messages' => [
                        [
                            'role' => 'user',
                            'content' => $content,
                        ],
                    ],
                    'max_tokens' => 150,
                ],
                'timeout' => 10,
            ]);

            $data = json_decode($response->getBody(), true);
            Log::debug('Chatbot API Response', ['response' => $data]);

            if (!isset($data['choices'][0]['message']['content'])) {
                return 'Sorry, I could not generate a response right now.';
            }

            return $data['choices'][0]['message']['content'];
        } catch (\Throwable $e) {
            Log::error('Chatbot API error', ['error' => $e->getMessage()]);
            return 'Sorry, something went wrong while generating a response. Please try again later.';
        }
    }
}
