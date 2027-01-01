<?php

namespace Tests\Feature;

use App\Models\HazardReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HazardModerationTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role = 'user'): User
    {
        $user = User::factory()->create();
        $user->forceFill([
            'role' => $role,
            'is_active' => true,
        ])->save();

        return $user;
    }

    private function makePendingHazard(User $reporter): HazardReport
    {
        return HazardReport::create([
            'user_id' => $reporter->id,
            'category' => 'road_damage',
            'description' => 'A large pothole is damaging vehicles.',
            'location_name' => 'Kathmandu',
            'latitude' => 27.7172,
            'longitude' => 85.3240,
            'status' => 'pending',
        ]);
    }

    private function nearbyGps(): array
    {
        return [
            'latitude' => 27.7174,
            'longitude' => 85.3242,
            'accuracy' => 25,
        ];
    }

    public function test_moderator_within_eighty_kilometres_can_approve_and_reviewer_is_recorded(): void
    {
        $reporter = $this->makeUser();
        $moderator = $this->makeUser('moderator');
        $hazard = $this->makePendingHazard($reporter);

        $this->actingAs($moderator)
            ->post(route('admin.hazard-reports.decision', $hazard), [
                'decision' => 'approved',
                ...$this->nearbyGps(),
            ])
            ->assertRedirect(route('admin.hazard-reports.show', $hazard))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('hazard_reports', [
            'id' => $hazard->id,
            'status' => 'approved',
            'reviewed_by' => $moderator->id,
        ]);

        $this->assertNotNull($hazard->fresh()->reviewed_at);
        $this->assertNotNull($hazard->fresh()->reviewer_distance_km);
    }

    public function test_moderator_beyond_eighty_kilometres_cannot_approve_or_reject(): void
    {
        $reporter = $this->makeUser();
        $moderator = $this->makeUser('moderator');
        $hazard = $this->makePendingHazard($reporter);

        $this->actingAs($moderator)
            ->from(route('admin.hazard-reports.show', $hazard))
            ->post(route('admin.hazard-reports.decision', $hazard), [
                'decision' => 'approved',
                'latitude' => 28.50,
                'longitude' => 85.3240,
                'accuracy' => 20,
            ])
            ->assertRedirect(route('admin.hazard-reports.show', $hazard))
            ->assertSessionHasErrors('moderation');

        $this->assertDatabaseHas('hazard_reports', [
            'id' => $hazard->id,
            'status' => 'pending',
            'reviewed_by' => null,
        ]);
    }

    public function test_moderator_cannot_moderate_their_own_report(): void
    {
        $moderator = $this->makeUser('moderator');
        $hazard = $this->makePendingHazard($moderator);

        $this->actingAs($moderator)
            ->from(route('admin.hazard-reports.show', $hazard))
            ->post(route('admin.hazard-reports.decision', $hazard), [
                'decision' => 'approved',
                ...$this->nearbyGps(),
            ])
            ->assertSessionHasErrors('moderation');

        $this->assertDatabaseHas('hazard_reports', [
            'id' => $hazard->id,
            'status' => 'pending',
            'reviewed_by' => null,
        ]);
    }

    public function test_rejection_requires_a_reason_and_records_it(): void
    {
        $reporter = $this->makeUser();
        $moderator = $this->makeUser('moderator');
        $hazard = $this->makePendingHazard($reporter);

        $this->actingAs($moderator)
            ->from(route('admin.hazard-reports.show', $hazard))
            ->post(route('admin.hazard-reports.decision', $hazard), [
                'decision' => 'rejected',
                'reason' => 'The submitted evidence does not match the location.',
                ...$this->nearbyGps(),
            ])
            ->assertRedirect(route('admin.hazard-reports.show', $hazard))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('hazard_reports', [
            'id' => $hazard->id,
            'status' => 'rejected',
            'reviewed_by' => $moderator->id,
            'review_reason' => 'The submitted evidence does not match the location.',
        ]);
    }

    public function test_regular_user_cannot_make_a_moderation_decision(): void
    {
        $reporter = $this->makeUser();
        $user = $this->makeUser();
        $hazard = $this->makePendingHazard($reporter);

        $this->actingAs($user)
            ->post(route('admin.hazard-reports.decision', $hazard), [
                'decision' => 'approved',
                ...$this->nearbyGps(),
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('hazard_reports', [
            'id' => $hazard->id,
            'status' => 'pending',
        ]);
    }

    public function test_report_status_cannot_be_changed_through_the_general_edit_form(): void
    {
        $reporter = $this->makeUser();
        $moderator = $this->makeUser('moderator');
        $hazard = $this->makePendingHazard($reporter);

        $this->actingAs($moderator)
            ->put(route('admin.hazard-reports.update', $hazard), [
                'category' => $hazard->category,
                'description' => $hazard->description,
                'location_name' => $hazard->location_name,
                'latitude' => $hazard->latitude,
                'longitude' => $hazard->longitude,
                'status' => 'approved',
            ])
            ->assertRedirect(route('admin.hazard-reports.show', $hazard));

        $this->assertDatabaseHas('hazard_reports', [
            'id' => $hazard->id,
            'status' => 'pending',
            'reviewed_by' => null,
        ]);
    }
}
