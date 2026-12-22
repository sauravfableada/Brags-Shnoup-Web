<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\SupportChatConversation;
use App\Models\SupportChatMessage;
use App\Services\JwtService;

class SupportChatHistoryTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function getAuthHeader(User $user): array
    {
        $token = JwtService::encode(['id' => $user->id, 'email' => $user->email, 'role' => $user->role]);
        return ['Authorization' => 'Bearer ' . $token];
    }

    /** @test */
    public function authenticated_user_can_start_and_continue_support_chat_conversation()
    {
        $user = User::factory()->create([
            'email' => 'customer_chat@example.com',
            'role' => 'customer'
        ]);
        $headers = $this->getAuthHeader($user);

        // 1. Initial chatbot call (no conversation_id)
        $response1 = $this->withHeaders($headers)->postJson('/wp-json/brags/v1/customer/chatbot', [
            'message' => 'How to use SHNOUP'
        ]);

        $response1->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data' => [
                    'conversation_id',
                    'user_message',
                    'reply',
                    'quick_replies',
                    'bot_name',
                ]
            ]);

        $conversationId = $response1->json('data.conversation_id');
        $this->assertNotNull($conversationId);

        // Verify conversation and messages exist in DB
        $this->assertDatabaseHas('support_chat_conversations', [
            'id' => $conversationId,
            'user_id' => $user->id,
        ]);

        $this->assertEquals(2, SupportChatMessage::where('conversation_id', $conversationId)->count());

        // 2. Subsequent chatbot call using conversation_id
        $response2 = $this->withHeaders($headers)->postJson('/wp-json/brags/v1/customer/chatbot', [
            'conversation_id' => $conversationId,
            'message' => 'Tell me about finding deals'
        ]);

        $response2->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'conversation_id' => $conversationId,
                ]
            ]);

        $this->assertEquals(4, SupportChatMessage::where('conversation_id', $conversationId)->count());
    }

    /** @test */
    public function authenticated_user_can_list_and_retrieve_support_chat_history()
    {
        $user = User::factory()->create(['role' => 'customer']);
        $headers = $this->getAuthHeader($user);

        $conversation = SupportChatConversation::create([
            'user_id' => $user->id,
            'title' => 'Billing Query',
            'status' => 'active'
        ]);

        SupportChatMessage::create([
            'conversation_id' => $conversation->id,
            'sender' => 'user',
            'sender_id' => $user->id,
            'message' => 'Where is my order?'
        ]);

        SupportChatMessage::create([
            'conversation_id' => $conversation->id,
            'sender' => 'bot',
            'message' => 'Orders are tracked directly with sellers.',
            'payload' => ['quick_replies' => ['Contact Support']]
        ]);

        // 1. List conversations
        $listResponse = $this->withHeaders($headers)->getJson('/wp-json/brags/v1/customer/support-chat/conversations');

        $listResponse->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'status',
                        'last_message',
                        'created_at',
                    ]
                ]
            ]);

        $this->assertCount(1, $listResponse->json('data'));
        $this->assertEquals('Billing Query', $listResponse->json('data.0.title'));

        // 2. Fetch conversation details & message logs
        $detailResponse = $this->withHeaders($headers)->getJson('/wp-json/brags/v1/customer/support-chat/conversations/' . $conversation->id);

        $detailResponse->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'conversation_id',
                    'title',
                    'status',
                    'messages' => [
                        '*' => [
                            'id',
                            'sender',
                            'message',
                        ]
                    ]
                ]
            ]);

        $this->assertCount(2, $detailResponse->json('data.messages'));
    }

    /** @test */
    public function authenticated_user_can_create_and_delete_support_chat_conversation()
    {
        $user = User::factory()->create(['role' => 'customer']);
        $headers = $this->getAuthHeader($user);

        // 1. Create explicit conversation
        $createResponse = $this->withHeaders($headers)->postJson('/wp-json/brags/v1/customer/support-chat/conversations', [
            'title' => 'Technical Support Session'
        ]);

        $createResponse->assertStatus(201)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'title' => 'Technical Support Session',
                ]
            ]);

        $conversationId = $createResponse->json('data.conversation_id');

        // 2. Delete conversation
        $deleteResponse = $this->withHeaders($headers)->deleteJson('/wp-json/brags/v1/customer/support-chat/conversations/' . $conversationId);

        $deleteResponse->assertStatus(200)
            ->assertJson(['status' => 'success']);

        $this->assertDatabaseMissing('support_chat_conversations', ['id' => $conversationId]);
    }
}
