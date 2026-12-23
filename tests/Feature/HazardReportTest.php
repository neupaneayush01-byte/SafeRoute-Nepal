<?php

namespace Tests\Feature;

use App\Models\HazardReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HazardReportTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(): User
    {
        return User::factory()->create([
            'role' => 'user',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
    }

    public function test_verified_user_can_access_hazard_report_form(): void
    {
        $user = $this->createUser();

        $this->actingAs($user)
            ->get(route('hazards.create'))
            ->assertOk()
            ->assertSee('Report a Hazard');
    }

    public function test_verified_user_can_submit_a_hazard_report(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user)->post(route('hazards.store'), [
            'category' => 'landslide',
            'description' => 'A landslide has blocked part of the road.',
            'latitude' => 27.7172,
            'longitude' => 85.3240,
        ]);

        $response->assertRedirect(route('hazards.create'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('hazard_reports', [
            'user_id' => $user->id,
            'category' => 'landslide',
            'description' => 'A landslide has blocked part of the road.',
            'latitude' => 27.7172,
            'longitude' => 85.3240,
            'status' => 'pending',
        ]);
    }

    public function test_hazard_report_is_associated_with_authenticated_user(): void
    {
        $user = $this->createUser();

        $this->actingAs($user)->post(route('hazards.store'), [
            'category' => 'flooding',
            'description' => 'Flood water is covering the road.',
            'latitude' => 27.7000,
            'longitude' => 85.3000,
        ]);

        $report = HazardReport::first();

        $this->assertNotNull($report);
        $this->assertEquals($user->id, $report->user_id);
        $this->assertEquals($user->id, $report->user->id);
    }

    public function test_hazard_report_requires_valid_category(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user)->post(route('hazards.store'), [
            'category' => 'invalid_category',
            'description' => 'A road hazard has been identified.',
            'latitude' => 27.7172,
            'longitude' => 85.3240,
        ]);

        $response->assertSessionHasErrors('category');

        $this->assertDatabaseCount('hazard_reports', 0);
    }

    public function test_hazard_report_requires_valid_description(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user)->post(route('hazards.store'), [
            'category' => 'road_damage',
            'description' => 'Short',
            'latitude' => 27.7172,
            'longitude' => 85.3240,
        ]);

        $response->assertSessionHasErrors('description');

        $this->assertDatabaseCount('hazard_reports', 0);
    }

    public function test_hazard_report_requires_valid_coordinates(): void
    {
        $user = $this->createUser();

        $response = $this->actingAs($user)->post(route('hazards.store'), [
            'category' => 'road_damage',
            'description' => 'A large pothole is damaging vehicles.',
            'latitude' => 95,
            'longitude' => 200,
        ]);

        $response->assertSessionHasErrors([
            'latitude',
            'longitude',
        ]);

        $this->assertDatabaseCount('hazard_reports', 0);
    }

    public function test_guest_cannot_access_hazard_report_form(): void
    {
        $this->get(route('hazards.create'))
            ->assertRedirect('/login');
    }

    public function test_guest_cannot_submit_hazard_report(): void
    {
        $this->post(route('hazards.store'), [
            'category' => 'landslide',
            'description' => 'A landslide has blocked the road.',
            'latitude' => 27.7172,
            'longitude' => 85.3240,
        ])->assertRedirect('/login');

        $this->assertDatabaseCount('hazard_reports', 0);
    }

    public function test_unverified_user_cannot_access_hazard_report_form(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'is_active' => true,
            'email_verified_at' => null,
        ]);

        $this->actingAs($user)
            ->get(route('hazards.create'))
            ->assertRedirect(route('verification.notice'));
    }
}
