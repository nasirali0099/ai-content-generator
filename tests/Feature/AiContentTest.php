<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AiContentTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_it_generates_marketing_content(): void
    {
        config([
            'services.campaign_ai.provider' => 'ollama',
        ]);

        \Illuminate\Support\Facades\Http::fake([
            '*' => \Illuminate\Support\Facades\Http::response([
                'message' => [
                    'content' => json_encode([
                        'subject' => 'Winter Essentials',
                        'email_body' => 'Discover our winter beanie.',
                        'social_post' => 'Stay warm this winter.',
                    ]),
                ],
            ]),
        ]);

        $response = $this->postJson(
            '/api/ai/generate-content',
            [
                'product' => 'Winter Beanie',
                'description' => 'Black wool beanie.',
                'audience' => 'Online shoppers',
            ]
        );

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath(
                'data.subject',
                'Winter Essentials'
            );
    }
}
