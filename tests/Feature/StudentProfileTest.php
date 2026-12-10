<?php

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('does not infer email verification from a PSU email address and shows actual student status', function () {
    $account = User::factory()->unverified()->create([
        'role' => 'student',
        'status' => 'active',
        'must_change_password' => false,
        'email' => 'student@psu.edu.ph',
    ]);

    Student::query()->create([
        'user_id' => $account->id,
        'student_id' => 'STU-10001',
        'name' => $account->name,
        'email' => $account->email,
        'status' => 'inactive',
    ]);

    $response = $this->actingAs($account)
        ->get(route('student.profile'))
        ->assertOk()
        ->assertSee('Email not verified')
        ->assertSee('No verification timestamp is recorded for this account email.')
        ->assertSeeText('Inactive')
        ->assertSee('meta-pill inactive')
        ->assertSee('badge bg-danger')
        ->assertDontSee('Verification active')
        ->assertDontSee('Campus account verified')
        ->assertDontSee('PSU email verified');

    expect(substr_count($response->getContent(), 'Inactive'))->toBe(3);
});

it('uses the account verification timestamp even when its email is not a PSU address', function () {
    $account = User::factory()->create([
        'role' => 'student',
        'status' => 'active',
        'must_change_password' => false,
        'email' => 'verified.student@example.test',
        'email_verified_at' => now(),
    ]);

    Student::query()->create([
        'user_id' => $account->id,
        'student_id' => 'STU-10002',
        'name' => $account->name,
        'email' => 'legacy.student@psu.edu.ph',
        'status' => 'active',
    ]);

    $this->actingAs($account)
        ->get(route('student.profile'))
        ->assertOk()
        ->assertSee('verified.student@example.test')
        ->assertSee('Verified account email')
        ->assertSee('Verified on')
        ->assertSee('Student status')
        ->assertSee('Active')
        ->assertDontSee('Email not verified');
});

it('does not invent an active status when the student record is missing', function () {
    $account = User::factory()->unverified()->create([
        'role' => 'student',
        'status' => 'active',
        'must_change_password' => false,
    ]);

    $this->actingAs($account)
        ->get(route('student.profile'))
        ->assertOk()
        ->assertSee('Unavailable')
        ->assertSee('Student record unavailable')
        ->assertDontSee('bg-success">Active')
        ->assertDontSee('Verification active');
});
