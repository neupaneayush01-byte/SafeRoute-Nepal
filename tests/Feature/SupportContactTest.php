<?php

namespace Tests\Feature;

use Illuminate\Mail\Events\MessageSent;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class SupportContactTest extends TestCase
{
    public function test_public_support_page_is_available(): void
    {
        $this->get(route('support.show'))
            ->assertOk()
            ->assertSee('Contact our team')
            ->assertSee('How can we help?');
    }

    public function test_support_message_is_sent_to_configured_support_address(): void
    {
        config(['mail.support.address' => 'support@saferoute.example']);
        Event::fake();

        $this->post(route('support.store'), [
            'name' => 'Test Traveller',
            'email' => 'traveller@example.com',
            'subject' => 'Road report assistance',
            'message' => 'I need help understanding a road hazard report.',
        ])->assertRedirect(route('support.show'))
            ->assertSessionHas('success');

        Event::assertDispatched(MessageSent::class);
    }

    public function test_support_message_requires_valid_details(): void
    {
        $this->from(route('support.show'))
            ->post(route('support.store'), [
                'name' => '',
                'email' => 'not-an-email',
                'subject' => '',
                'message' => 'short',
            ])
            ->assertRedirect(route('support.show'))
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
    }
}
