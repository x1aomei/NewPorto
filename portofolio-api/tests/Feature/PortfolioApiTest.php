<?php

namespace Tests\Feature;

use App\Mail\ContactMessageReceived;
use App\Models\Certificate;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PortfolioApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_endpoint_returns_the_public_profile(): void
    {
        Profile::factory()->create(['full_name' => 'Haitsam Haidar']);

        $this->getJson('/api/profile')
            ->assertOk()
            ->assertJsonPath('data.full_name', 'Haitsam Haidar');
    }

    public function test_content_endpoints_return_public_records(): void
    {
        Skill::query()->create(['name' => 'PHP', 'category' => 'pemrograman', 'level' => 70]);
        Project::query()->create([
            'title' => 'Portfolio',
            'slug' => 'portfolio',
            'description' => 'Portfolio project',
            'category' => 'praktik',
        ]);
        Experience::query()->create([
            'title' => 'Workshop',
            'organization' => 'SMK Assalaam Bandung',
            'type' => 'pelatihan',
        ]);
        Certificate::query()->create([
            'title' => 'Web Basics',
            'type' => 'sertifikat',
        ]);

        $this->getJson('/api/skills')->assertOk()->assertJsonPath('data.0.name', 'PHP');
        $this->getJson('/api/projects')->assertOk()->assertJsonPath('data.0.slug', 'portfolio');
        $this->getJson('/api/projects/portfolio')->assertOk()->assertJsonPath('data.slug', 'portfolio');
        $this->getJson('/api/experiences')->assertOk()->assertJsonPath('data.0.title', 'Workshop');
        $this->getJson('/api/certificates')->assertOk()->assertJsonPath('data.0.title', 'Web Basics');
    }

    public function test_contact_endpoint_persists_a_valid_message(): void
    {
        Mail::fake();
        config(['mail.contact_recipients' => ['first@example.test', 'second@example.test']]);

        $this->postJson('/api/messages', [
            'name' => 'Visitor',
            'email' => 'visitor@example.com',
            'subject' => 'Hello',
            'body' => 'I would like to discuss a project.',
        ])
            ->assertCreated()
            ->assertJsonPath('message', 'Pesan berhasil dikirim.');

        $this->assertDatabaseHas('messages', [
            'email' => 'visitor@example.com',
            'body' => 'I would like to discuss a project.',
        ]);

        Mail::assertSent(ContactMessageReceived::class, function (ContactMessageReceived $mail): bool {
            return $mail->hasTo('first@example.test')
                && $mail->hasTo('second@example.test')
                && $mail->hasReplyTo('visitor@example.com')
                && $mail->contactMessage->subject === 'Hello'
                && $mail->contactMessage->body === 'I would like to discuss a project.';
        });
    }

    public function test_contact_endpoint_rejects_invalid_messages(): void
    {
        $this->postJson('/api/messages', [
            'name' => '',
            'email' => 'invalid',
            'body' => '',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'body']);

        $this->assertDatabaseCount('messages', 0);
    }

    public function test_contact_endpoint_limits_submissions_to_five_per_minute(): void
    {
        $payload = [
            'name' => 'Visitor',
            'email' => 'visitor@example.com',
            'body' => 'Hello',
        ];

        foreach (range(1, 5) as $attempt) {
            $this->postJson('/api/messages', $payload)->assertCreated();
        }

        $this->postJson('/api/messages', $payload)->assertStatus(429);
        $this->assertDatabaseCount('messages', 5);
    }
}
