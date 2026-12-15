<?php

use App\Models\Student;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

function validStudentData(array $overrides = []): array
{
    return array_merge([
        'matricule' => 'ETU-2026-9001',
        'nom' => 'DUPONT',
        'prenom' => 'Marie',
        'date_naissance' => now()->subYears(20)->toDateString(),
        'sexe' => 'F',
        'email' => 'marie.dupont@example.com',
        'telephone' => '06 12 34 56 78',
        'adresse' => '12 rue des Écoles, Paris',
        'filiere' => 'Informatique',
        'date_inscription' => now()->subDays(10)->toDateString(),
    ], $overrides);
}

test('guests are redirected to the login page', function () {
    $this->get(route('students.index'))->assertRedirect(route('login'));
});

test('authenticated users can list students', function () {
    $user = User::factory()->create();
    Student::factory()->count(3)->create();

    $this->actingAs($user)
        ->get(route('students.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Students/Index')
            ->has('students.data', 3)
            ->where('filters.q', ''));
});

test('students can be searched by first or last name', function () {
    $user = User::factory()->create();
    Student::factory()->create(['prenom' => 'Sophie', 'nom' => 'MARTIN']);
    Student::factory()->create(['prenom' => 'Lucas', 'nom' => 'BERNARD']);

    $this->actingAs($user)
        ->get(route('students.index', ['q' => 'Sophie']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('students.data', 1)
            ->where('students.data.0.prenom', 'Sophie'));
});

test('the create student page is displayed with a suggested matricule', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('students.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Students/Create')
            ->has('suggestedMatricule'));
});

test('a student can be created', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->post(route('students.store'), validStudentData());

    $student = Student::query()->firstOrFail();

    $response->assertRedirect(route('students.show', $student));

    $this->assertDatabaseHas('students', [
        'matricule' => 'ETU-2026-9001',
        'nom' => 'DUPONT',
        'prenom' => 'Marie',
        'email' => 'marie.dupont@example.com',
    ]);
});

test('student validation rules are enforced', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('students.store'), [])
        ->assertSessionHasErrors([
            'matricule',
            'nom',
            'prenom',
            'date_naissance',
            'sexe',
            'email',
            'telephone',
            'filiere',
            'date_inscription',
        ]);
});

test('a student can be updated', function () {
    $user = User::factory()->create();
    $student = Student::factory()->create([
        'matricule' => 'ETU-2026-9002',
        'nom' => 'ANCIEN',
    ]);

    $response = $this->actingAs($user)->patch(
        route('students.update', $student),
        validStudentData([
            'matricule' => 'ETU-2026-9002',
            'nom' => 'NOUVEAU',
            'email' => $student->email,
        ]),
    );

    $response->assertRedirect(route('students.show', $student));

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'nom' => 'NOUVEAU',
    ]);
});

test('a student can be deleted', function () {
    $user = User::factory()->create();
    $student = Student::factory()->create();

    $this->actingAs($user)
        ->delete(route('students.destroy', $student))
        ->assertRedirect(route('students.index'));

    $this->assertDatabaseMissing('students', ['id' => $student->id]);
});
