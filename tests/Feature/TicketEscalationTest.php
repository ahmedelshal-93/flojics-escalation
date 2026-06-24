<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Ticket;
use App\Models\User;
use App\Models\Escalation;
use App\Services\Escalation\Channels\EmailChannel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;

class TicketEscalationTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
        Mail::fake();
        Http::fake();
    }

    /** @test */
    public function successful_escalation()
    {
        $ticket = Ticket::factory()->create(['status' => 'open']);

        $response = $this->postJson("/api/tickets/{$ticket->id}/escalate");

        $response->assertStatus(200)
                 ->assertJsonPath('data.status', 'escalated');

        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'status' => 'escalated',
        ]);

        $this->assertDatabaseHas('escalations', [
            'ticket_id' => $ticket->id,
            'channel' => 'email',
            'status' => 'success',
        ]);
    }

    /** @test */
    public function invalid_ticket_returns_404()
    {
        $response = $this->postJson('/api/tickets/999/escalate');
        $response->assertStatus(404);
    }

    /** @test */
    /** @test */
    public function retry_exhausted()
    {
       
        $this->mock(EmailChannel::class, function ($mock) {
            $mock->shouldReceive('send')
                ->times(3)
                ->andReturn(false);
        });

        $ticket = Ticket::factory()->create(['status' => 'open']);

        $response = $this->postJson("/api/tickets/{$ticket->id}/escalate");
        $response->assertStatus(200);

        $escalation = Escalation::where('ticket_id', $ticket->id)
                                ->where('channel', 'email')
                                ->first();
        
        $this->assertEquals(3, $escalation->attempts);
        $this->assertEquals('failed', $escalation->status);
    }

    /** @test */
    public function already_escalated_ticket()
    {
        $ticket = Ticket::factory()->create(['status' => 'escalated']);

        $response = $this->postJson("/api/tickets/{$ticket->id}/escalate");
        $response->assertStatus(400)
                 ->assertJsonPath('error', 'Ticket already escalated.');
    }
}