<?php

use App\Models\Classroom;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

it('shows faculty account details on the profile page', function () {
    $faculty = User::factory()->create([
        'role' => 'faculty',
        'status' => 'active',
        'name' => 'Jamie Instructor',
        'email' => 'jamie.instructor@example.test',
        'department' => 'Computer Science',
    ]);

    actingAs($faculty)
        ->get(route('faculty.profile'))
        ->assertOk()
        ->assertSee('My profile')
        ->assertSee('Jamie Instructor')
        ->assertSee('jamie.instructor@example.test')
        ->assertSee('Computer Science')
        ->assertSee('Active')
        ->assertSee(route('password.change'));
});

it('shows faculty reservations with a link to room booking', function () {
    $faculty = User::factory()->create(['role' => 'faculty', 'status' => 'active']);
    $classroom = Classroom::query()->create([
        'name' => 'Reservation Room',
        'building' => 'Main Building',
    ]);
    $reservation = Reservation::query()->create([
        'classroom_id' => $classroom->id,
        'user_id' => $faculty->id,
        'start_at' => now()->addHour(),
        'end_at' => now()->addHours(2),
        'status' => 'approved',
    ]);

    actingAs($faculty)
        ->get(route('faculty.reservations'))
        ->assertOk()
        ->assertSee('My reservations')
        ->assertDontSee('href="'.route('faculty.reservations').'"', false)
        ->assertDontSee('href="'.route('faculty.profile').'"', false)
        ->assertSee(route('faculty.rooms'));

    actingAs($faculty)
        ->getJson(route('faculty.reservations.mine'))
        ->assertOk()
        ->assertJsonPath('data.0.id', $reservation->id)
        ->assertJsonPath('data.0.classroom.name', 'Reservation Room');
});

it('does not expose faculty utility pages to students', function () {
    $student = User::factory()->create(['role' => 'student', 'status' => 'active']);

    actingAs($student)
        ->get(route('faculty.profile'))
        ->assertForbidden();

    actingAs($student)
        ->get(route('faculty.reservations'))
        ->assertForbidden();
});
