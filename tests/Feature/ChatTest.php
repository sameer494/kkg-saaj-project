<?php

namespace Tests\Feature;

use Tests\TestCase;

class ChatTest extends TestCase
{
    /**
     * Chat endpoint requires a message.
     */
    public function test_chat_requires_message(): void
    {
        $response = $this->post('/chat/send', []);

        $response->assertSessionHasErrors('message');
    }

    /**
     * Chat endpoint rejects empty message.
     */
    public function test_chat_rejects_empty_message(): void
    {
        $response = $this->post('/chat/send', [
            'message' => '',
        ]);

        $response->assertSessionHasErrors('message');
    }

    /**
     * Chat endpoint rejects messages over 500 chars.
     */
    public function test_chat_rejects_long_message(): void
    {
        $response = $this->post('/chat/send', [
            'message' => str_repeat('a', 501),
        ]);

        $response->assertSessionHasErrors('message');
    }

    /**
     * Chat endpoint validates history array format.
     */
    public function test_chat_validates_history_format(): void
    {
        $response = $this->post('/chat/send', [
            'message' => 'Hello',
            'history' => 'not-an-array',
        ]);

        $response->assertSessionHasErrors('history');
    }

    /**
     * Chat endpoint returns a reply field in the response.
     * Even if the LLM API is unreachable, the fallback response should contain 'reply'.
     */
    public function test_chat_returns_reply_field(): void
    {
        $response = $this->postJson('/chat/send', [
            'message' => 'What services do you offer?',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure(['reply']);
        $this->assertNotEmpty($response->json('reply'));
    }
}
