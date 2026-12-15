<?php

use App\Models\Student;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can visit the dashboard', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route('dashboard'));
    $response->assertOk();
});

test('the dashboard displays student statistics', function () {
    $user = User::factory()->create();

    Student::factory()->create([
        'prenom' => 'Marie',
        'sexe' => 'F',
        'date_inscription' => now()->subDays(5)->toDateString(),
    ]);
    Student::factory()->create([
        'prenom' => 'Lucas',
        'sexe' => 'M',
        'date_inscription' => now()->subDays(45)->toDateString(),
    ]);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->where('stats.total', 2)
            ->where('stats.filles', 1)
            ->where('stats.garcons', 1)
            ->where('stats.recent', 1)
            ->has('latestStudents', 2)
            ->where('latestStudents.0.prenom', 'Marie'));
});
