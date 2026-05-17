<?php

namespace App\Services\AI;

use App\Models\KnowledgeBaseArticle;
use App\Models\Hotel;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ConciergeService
{
    protected string $apiKey;
    protected string $model = 'gemini-1.5-flash';

    public function __construct()
    {
        $this->apiKey = config('services.ai.api_key', '');
    }

    /**
     * Generate an AI response for a guest message.
     */
    public function generateResponse(string $message, int $hotelId): string
    {
        $hotel = Hotel::find($hotelId);
        $context = $this->getRelevantContext($message, $hotelId);

        $prompt = "You are an AI Concierge for {$hotel->name}. 
        Use the following hotel knowledge base context to answer the guest's question. 
        If the answer is not in the context, be polite and say you will refer the question to a human staff member.
        
        CONTEXT:
        {$context}
        
        GUEST MESSAGE:
        {$message}
        
        AI CONCIERGE RESPONSE:";

        try {
            // Mocking API call for now if API Key is missing, or implementing actual call
            if (empty($this->apiKey)) {
                return "Thank you for your message. I'm currently in 'offline' mode, but a member of the {$hotel->name} staff will assist you shortly. (Context found: " . substr($context, 0, 50) . "...)";
            }

            $response = Http::post("https://generativelanguage.googleapis.com/v1beta/models/{$this->model}:generateContent?key={$this->apiKey}", [
                'contents' => [
                    ['parts' => [['text' => $prompt]]]
                ]
            ]);

            if ($response->successful()) {
                return $response->json('candidates.0.content.parts.0.text') ?? "I apologize, I couldn't process that right now.";
            }

            Log::error("AI Concierge API Error: " . $response->body());
            return "I'm having trouble connecting to my knowledge base. Please wait for a staff member.";

        } catch (\Exception $e) {
            Log::error("AI Concierge Exception: " . $e->getMessage());
            return "I apologize, but I encountered an error. A staff member will be with you soon.";
        }
    }

    /**
     * Search the Knowledge Base for relevant articles.
     */
    protected function getRelevantContext(string $message, int $hotelId): string
    {
        // Using the custom Searchable trait we verified earlier
        $articles = KnowledgeBaseArticle::where('hotel_id', $hotelId)
            ->published()
            ->search($message)
            ->limit(3)
            ->get();

        if ($articles->isEmpty()) {
            return "No specific information found in the knowledge base.";
        }

        return $articles->map(function ($article) {
            return "Title: {$article->title}\nContent: {$article->content}";
        })->implode("\n---\n");
    }
}
