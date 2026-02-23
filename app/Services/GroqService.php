<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GroqService
{
    private string $apiKey;
    private string $apiUrl;
    private string $model;

    public function __construct()
    {
        $this->apiKey = config('services.groq.key');
        $this->apiUrl = config('services.groq.url');
        $this->model  = config('services.groq.model');
    }

    public function suggestResponse(string $ticketTitle, string $ticketDescription): string
    {
        $response = Http::withHeaders([
            'Authorization' => "Bearer {$this->apiKey}",
            'Content-Type'  => 'application/json',
        ])->post($this->apiUrl, [
            'model' => $this->model,
            'messages' => [
                [
                    'role'    => 'system',
                    'content' => 'Eres un agente de soporte técnico profesional.
                                  Responde en español de forma clara, empática y concisa.',
                ],
                [
                    'role'    => 'user',
                    'content' => "Genera una respuesta profesional para este ticket de soporte:
                                  Título: {$ticketTitle}
                                  Descripción: {$ticketDescription}",
                ],
            ],
            'max_tokens'  => 300,
            'temperature' => 0.7,
        ]);

        return $response->json('choices.0.message.content') ?? 'No se pudo generar una sugerencia.';
    }
}
