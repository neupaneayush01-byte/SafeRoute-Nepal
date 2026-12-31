<?php

namespace Tests\Feature;

use App\Models\HazardReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\HazardReportMedia;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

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

    public function test_user_can_submit_hazard_report_with_one_image(): void
    {
        Storage::fake('public');

        $user = $this->createUser();

        $image = UploadedFile::fake()->image('road-damage.jpg');

        $response = $this->actingAs($user)->post(route('hazards.store'), [
            'category' => 'road_damage',
            'description' => 'A large pothole is damaging vehicles.',
            'latitude' => 27.7172,
            'longitude' => 85.3240,
            'media' => [$image],
        ]);

        $response->assertRedirect(route('hazards.create'))
            ->assertSessionHas('success');

        $report = HazardReport::first();

        $this->assertNotNull($report);
        $this->assertDatabaseHas('hazard_report_media', [
            'hazard_report_id' => $report->id,
            'original_filename' => 'road-damage.jpg',
            'mime_type' => 'image/jpeg',
        ]);

        $media = $report->media()->first();

        Storage::disk('public')->assertExists($media->file_path);
    }

    public function test_user_can_submit_hazard_report_with_multiple_images(): void
    {
        Storage::fake('public');

        $user = $this->createUser();

        $images = [
            UploadedFile::fake()->image('road-1.jpg'),
            UploadedFile::fake()->image('road-2.jpg'),
            UploadedFile::fake()->image('road-3.png'),
        ];

        $response = $this->actingAs($user)->post(route('hazards.store'), [
            'category' => 'landslide',
            'description' => 'A landslide has blocked part of the road.',
            'latitude' => 27.7172,
            'longitude' => 85.3240,
            'media' => $images,
        ]);

        $response->assertRedirect(route('hazards.create'));

        $report = HazardReport::first();

        $this->assertNotNull($report);
        $this->assertCount(3, $report->media);

        foreach ($report->media as $media) {
            Storage::disk('public')->assertExists($media->file_path);
        }
    }

    public function test_hazard_report_rejects_unsupported_media_type(): void
    {
        Storage::fake('public');

        $user = $this->createUser();

        $response = $this->actingAs($user)->post(route('hazards.store'), [
            'category' => 'road_damage',
            'description' => 'A large pothole is damaging vehicles.',
            'latitude' => 27.7172,
            'longitude' => 85.3240,
            'media' => [
                UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
            ],
        ]);

        $response->assertSessionHasErrors('media.0');

        $this->assertDatabaseCount('hazard_reports', 0);
    }

    public function test_hazard_report_rejects_media_larger_than_five_mb(): void
    {
        Storage::fake('public');

        $user = $this->createUser();

        $response = $this->actingAs($user)->post(route('hazards.store'), [
            'category' => 'road_damage',
            'description' => 'A large pothole is damaging vehicles.',
            'latitude' => 27.7172,
            'longitude' => 85.3240,
            'media' => [
                UploadedFile::fake()->image('large-image.jpg')->size(5121),
            ],
        ]);

        $response->assertSessionHasErrors('media.0');

        $this->assertDatabaseCount('hazard_reports', 0);
    }

    public function test_hazard_report_rejects_more_than_five_images(): void
    {
        Storage::fake('public');

        $user = $this->createUser();

        $images = [];

        for ($i = 1; $i <= 6; $i++) {
            $images[] = UploadedFile::fake()->image("road-{$i}.jpg");
        }

        $response = $this->actingAs($user)->post(route('hazards.store'), [
            'category' => 'road_damage',
            'description' => 'Multiple potholes are damaging vehicles.',
            'latitude' => 27.7172,
            'longitude' => 85.3240,
            'media' => $images,
        ]);

        $response->assertSessionHasErrors('media');

        $this->assertDatabaseCount('hazard_reports', 0);
    }

}
