<?php // tests/Feature/Api/NotificationApiTest.php

use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
});

it('returns all notifications for authenticated user', function () {
    Notification::factory()->count(5)->create(['user_id' => $this->user->id]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/notifications');

    $response->assertStatus(200)
        ->assertJsonCount(5, 'data');
});

it('returns only unread notifications with count', function () {
    Notification::factory()->create(['user_id' => $this->user->id, 'is_read' => true]);
    Notification::factory()->count(2)->create(['user_id' => $this->user->id, 'is_read' => false]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/notifications/unread');

    $response->assertStatus(200)
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('meta.unread_count', 2);
});

it('marks a single notification as read', function () {
    $notif = Notification::factory()->create(['user_id' => $this->user->id, 'is_read' => false]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->patchJson("/api/v1/notifications/{$notif->id}/read");

    $response->assertStatus(200);
    expect($notif->fresh()->is_read)->toBeTrue();
});

it('marks all notifications as read', function () {
    Notification::factory()->count(3)->create(['user_id' => $this->user->id, 'is_read' => false]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->patchJson('/api/v1/notifications/read-all');

    $response->assertStatus(200);
    expect(Notification::where('user_id', $this->user->id)->where('is_read', false)->count())->toBe(0);
});
