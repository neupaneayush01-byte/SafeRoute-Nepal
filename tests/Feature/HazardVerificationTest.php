<?php

namespace Tests\Feature;

use App\Models\HazardReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HazardVerificationTest extends TestCase
{
    use RefreshDatabase;

    private function createActiveUser(): User
    {
        $user = User::factory()->create();

        $user->forceFill(['is_active' => true])->save();

        return $user;
    }

    private function createApprovedHazard(User $reporter): HazardReport
    {
        return HazardReport::create([
            'user_id' => $reporter->id,
            'category' => 'road_damage',
            'description' => 'Large pothole on the road.',
            'location_name' => 'Kathmandu',
            'latitude' => 27.7172,
            'longitude' => 85.3240,
            'status' => 'approved',
        ]);
    }

    private function nearbyCoordinates(): array
    {
        return [
            'latitude' => 27.7174,
            'longitude' => 85.3242,
            'accuracy' => 25,
        ];
    }

    public function test_authenticated_user_can_confirm_an_approved_hazard_within_eight_kilometres(): void
    {
        $reporter = $this->createActiveUser();
        $user = $this->createActiveUser();
        $hazard = $this->createApprovedHazard($reporter);

        $this->actingAs($user)
            ->postJson(route('hazards.verifications.store', $hazard), [
                'response' => 'confirm',
                ...$this->nearbyCoordinates(),
            ])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'my_response' => 'confirm',
                'confirmations_count' => 1,
                'disputes_count' => 0,
            ]);

        $this->assertDatabaseHas('hazard_verifications', [
            'hazard_report_id' => $hazard->id,
            'user_id' => $user->id,
            'response' => 'confirm',
            'reason' => null,
        ]);
    }

    public function test_authenticated_user_can_dispute_an_approved_hazard_with_a_reason_within_eight_kilometres(): void
    {
        $reporter = $this->createActiveUser();
        $user = $this->createActiveUser();
        $hazard = $this->createApprovedHazard($reporter);

        $reason = 'The reported pothole has already been repaired.';

        $this->actingAs($user)
            ->postJson(route('hazards.verifications.store', $hazard), [
                'response' => 'dispute',
                'reason' => $reason,
                ...$this->nearbyCoordinates(),
            ])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'my_response' => 'dispute',
                'confirmations_count' => 0,
                'disputes_count' => 1,
            ]);

        $this->assertDatabaseHas('hazard_verifications', [
            'hazard_report_id' => $hazard->id,
            'user_id' => $user->id,
            'response' => 'dispute',
            'reason' => $reason,
        ]);
    }

    public function test_user_cannot_verify_their_own_hazard_report(): void
    {
        $user = $this->createActiveUser();
        $hazard = $this->createApprovedHazard($user);

        $this->actingAs($user)
            ->postJson(route('hazards.verifications.store', $hazard), [
                'response' => 'confirm',
                ...$this->nearbyCoordinates(),
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('hazard_verifications', [
            'hazard_report_id' => $hazard->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_user_cannot_change_an_existing_verification_response(): void
    {
        $reporter = $this->createActiveUser();
        $user = $this->createActiveUser();
        $hazard = $this->createApprovedHazard($reporter);
        $coordinates = $this->nearbyCoordinates();

        $this->actingAs($user)
            ->postJson(route('hazards.verifications.store', $hazard), [
                'response' => 'confirm',
                ...$coordinates,
            ])
            ->assertOk();

        $this->actingAs($user)
            ->postJson(route('hazards.verifications.store', $hazard), [
                'response' => 'dispute',
                'reason' => 'This report is inaccurate.',
                ...$coordinates,
            ])
            ->assertStatus(409);

        $this->assertDatabaseCount('hazard_verifications', 1);

        $this->assertDatabaseHas('hazard_verifications', [
            'hazard_report_id' => $hazard->id,
            'user_id' => $user->id,
            'response' => 'confirm',
            'reason' => null,
        ]);
    }

    public function test_user_outside_eight_kilometres_cannot_verify_a_hazard(): void
    {
        $reporter = $this->createActiveUser();
        $user = $this->createActiveUser();
        $hazard = $this->createApprovedHazard($reporter);

        $this->actingAs($user)
            ->postJson(route('hazards.verifications.store', $hazard), [
                'response' => 'confirm',
                'latitude' => 27.82,
                'longitude' => 85.3240,
                'accuracy' => 20,
            ])
            ->assertForbidden()
            ->assertJsonPath('success', false);

        $this->assertDatabaseMissing('hazard_verifications', [
            'hazard_report_id' => $hazard->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_user_must_provide_accurate_location_to_verify_a_hazard(): void
    {
        $reporter = $this->createActiveUser();
        $user = $this->createActiveUser();
        $hazard = $this->createApprovedHazard($reporter);

        $this->actingAs($user)
            ->postJson(route('hazards.verifications.store', $hazard), [
                'response' => 'confirm',
                'latitude' => 27.7174,
                'longitude' => 85.3242,
                'accuracy' => 900,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('accuracy');

        $this->assertDatabaseMissing('hazard_verifications', [
            'hazard_report_id' => $hazard->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_pending_hazard_cannot_receive_community_verification(): void
    {
        $reporter = $this->createActiveUser();
        $user = $this->createActiveUser();
        $hazard = $this->createApprovedHazard($reporter);
        $hazard->update(['status' => 'pending']);

        $this->actingAs($user)
            ->postJson(route('hazards.verifications.store', $hazard), [
                'response' => 'confirm',
                ...$this->nearbyCoordinates(),
            ])
            ->assertNotFound();

        $this->assertDatabaseMissing('hazard_verifications', [
            'hazard_report_id' => $hazard->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_moderator_can_verify_an_approved_hazard_within_fifty_kilometres(): void
    {
        $reporter = $this->createActiveUser();
        $moderator = $this->createActiveUser();
        $moderator->forceFill(['role' => 'moderator'])->save();
        $hazard = $this->createApprovedHazard($reporter);

        $this->actingAs($moderator)
            ->postJson(route('hazards.verifications.store', $hazard), [
                'response' => 'confirm',
                'latitude' => 28.1172,
                'longitude' => 85.3240,
                'accuracy' => 25,
            ])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'my_response' => 'confirm',
            ]);
    }

    public function test_regular_user_cannot_verify_an_approved_hazard_beyond_eight_kilometres(): void
    {
        $reporter = $this->createActiveUser();
        $user = $this->createActiveUser();
        $hazard = $this->createApprovedHazard($reporter);

        $this->actingAs($user)
            ->postJson(route('hazards.verifications.store', $hazard), [
                'response' => 'confirm',
                'latitude' => 28.1172,
                'longitude' => 85.3240,
                'accuracy' => 25,
            ])
            ->assertForbidden()
            ->assertJsonPath('success', false);

        $this->assertDatabaseMissing('hazard_verifications', [
            'hazard_report_id' => $hazard->id,
            'user_id' => $user->id,
        ]);
    }
}
