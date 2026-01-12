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
        $userMessage = $request->input('message');

        // Process the message (e.g., call an AI service)
        $botResponse = $this->getBotResponse($userMessage);

        // $botResponse = "I am a AI bot for site guiding!";

        return response()->json(['reply' => $botResponse]);
    }

    private function getBotResponse($message)
    {
        $client = new \GuzzleHttp\Client();
        $products = Product::all();
        // $productsCategory=ProductCategory::all();
        $siteInfo = 'You are a helpful assistant for my site sokobasket.com, this is the platform that users can buy the products related electronics, home goods, peoples clothing, and other accessaries.this is the existing products to sell now:' . $products . "Answer the user's questions based on this information. if user ask about products and the products that user required don't exist in products now, but exist products then you have to answer like this politely the product sell in this site and will added soon, make your good answers to attract the buyers shortly and clearly within 2 sentences. and any other question have to handle yourself.also you have to memorize all questions and answers";
        $content = $siteInfo . "\n\nUser's question: " . $message;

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
        ]);
        $data = json_decode($response->getBody(), true);
        Log:
        debug('API Response:', $data);
        return $data['choices'][0]['message']['content'];
    }
}
