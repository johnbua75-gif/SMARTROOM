<?php

use App\Models\AccessCard;
use App\Models\AccessLog;
use App\Models\Classroom;
use App\Models\Course;
use App\Models\CourseOffering;
use App\Models\Device;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

function accessCardManagementDeviceCredential(Classroom $classroom, string $name): string
{
    $credential = str_repeat('d', 64);
    Device::create([
        'name' => $name,
        'classroom_id' => $classroom->id,
        'status' => 'active',
        'credential_hash' => hash('sha256', $credential),
    ]);

    return $credential;
}

it('allows an admin to create an RFID access card', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'status' => 'active',
        'must_change_password' => false,
    ]);
    $instructor = User::factory()->create([
        'role' => 'faculty',
        'status' => 'active',
        'department' => 'Computer Science',
    ]);
    $classroom = Classroom::create([
        'name' => 'CS Lab 301',
        'building' => 'Engineering Building',
    ]);

    actingAs($admin)
        ->postJson(route('admin.access-cards.store'), [
            'user_id' => $instructor->id,
            'classroom_id' => $classroom->id,
            'card_number' => 'CARD-0002',
            'rfid_uid' => 'RFID-A1B2C3D4',
            'status' => 'active',
            'expires_at' => '2027-09-19',
        ])
        ->assertCreated()
        ->assertJsonPath('data.card_number', 'CARD-0002');

    expect(AccessCard::query()->where('rfid_uid', 'A1:B2:C3:D4')->exists())->toBeTrue();
});

it('shows only active faculty in the cardholder dropdown', function () {
    $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
    $faculty = User::factory()->create([
        'name' => 'Eligible Instructor',
        'role' => 'faculty',
        'status' => 'active',
    ]);
    $inactiveFaculty = User::factory()->create([
        'name' => 'Inactive Instructor',
        'role' => 'faculty',
        'status' => 'inactive',
    ]);
    $student = User::factory()->create([
        'name' => 'Student Must Not Appear',
        'role' => 'student',
        'status' => 'active',
    ]);

    actingAs($admin)
        ->get(route('admin.smartlocking'))
        ->assertOk()
        ->assertSee('Eligible Instructor')
        ->assertDontSee('Inactive Instructor')
        ->assertDontSee('Student Must Not Appear');

    expect(User::query()->eligibleRfidCardholders()->pluck('id')->all())
        ->toContain($faculty->id)
        ->not->toContain($inactiveFaculty->id, $student->id);
});

it('shows schedules for a cardholder assigned through a course offering', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'status' => 'active',
        'must_change_password' => false,
    ]);
    $instructor = User::factory()->create([
        'role' => 'faculty',
        'status' => 'active',
    ]);
    $courseInstructor = User::factory()->create([
        'role' => 'faculty',
        'status' => 'active',
    ]);
    $classroom = Classroom::create([
        'name' => 'Room 16',
        'building' => 'Main Building',
    ]);
    $course = Course::create([
        'code' => 'OFFERING-101',
        'title' => 'Offering-Based Subject',
        'instructor_user_id' => $courseInstructor->id,
    ]);
    $offering = CourseOffering::create([
        'course_id' => $course->id,
        'instructor_user_id' => $instructor->id,
        'classroom_id' => $classroom->id,
        'block_section' => 'BSIT-1A',
        'term_start' => '2026-10-01',
        'term_end' => '2026-12-31',
    ]);
    Schedule::create([
        'classroom_id' => $classroom->id,
        'course_id' => $course->id,
        'course_offering_id' => $offering->id,
        'instructor_user_id' => null,
        'start_at' => '2026-10-12 09:00:00',
        'end_at' => '2026-10-12 10:00:00',
        'day_of_week' => 1,
        'status' => 'scheduled',
    ]);
    AccessCard::create([
        'user_id' => $instructor->id,
        'card_number' => 'OFFERING-SCHEDULE-CARD',
        'rfid_uid' => 'A1:B2:C3:D4',
        'status' => 'active',
    ]);

    actingAs($admin)
        ->get(route('admin.smartlocking'))
        ->assertOk()
        ->assertSee('Offering-Based Subject')
        ->assertSee('Room 16')
        ->assertSee('09:00')
        ->assertSee('10:00')
        ->assertDontSee('No schedule assigned');
});

it('rejects students and other ineligible users when creating access cards', function (string $role, string $status) {
    $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
    $ineligibleUser = User::factory()->create(['role' => $role, 'status' => $status]);

    actingAs($admin)
        ->postJson(route('admin.access-cards.store'), [
            'user_id' => $ineligibleUser->id,
            'card_number' => 'INELIGIBLE-'.strtoupper($role),
            'rfid_uid' => 'A1:B2:C3:D4',
            'status' => 'active',
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['user_id'])
        ->assertJsonPath('errors.user_id.0', 'The selected cardholder must be an active faculty member.');
})->with([
    'student' => ['student', 'active'],
    'admin' => ['admin', 'active'],
    'service' => ['service', 'active'],
    'inactive faculty' => ['faculty', 'inactive'],
]);

it('rejects ineligible users when updating an access card', function () {
    $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
    $instructor = User::factory()->create(['role' => 'faculty', 'status' => 'active']);
    $student = User::factory()->create(['role' => 'student', 'status' => 'active']);
    $card = AccessCard::create([
        'user_id' => $instructor->id,
        'card_number' => 'UPDATE-ELIGIBILITY',
        'rfid_uid' => 'A1:B2:C3:D4',
        'status' => 'active',
    ]);

    actingAs($admin)
        ->patchJson(route('admin.access-cards.update', $card), ['user_id' => $student->id])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['user_id'])
        ->assertJsonPath('errors.user_id.0', 'The selected cardholder must be an active faculty member.');
});

it('accepts only supported hexadecimal RFID UID lengths', function (string $uid) {
    $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
    $instructor = User::factory()->create(['role' => 'faculty', 'status' => 'active']);

    actingAs($admin)
        ->postJson(route('admin.access-cards.store'), [
            'user_id' => $instructor->id,
            'card_number' => 'INVALID-UID',
            'rfid_uid' => $uid,
            'status' => 'active',
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['rfid_uid']);
})->with([
    'too short' => 'A1:B2:C3',
    'unsupported byte count' => 'A1:B2:C3:D4:E5',
    'too long' => 'A1:B2:C3:D4:E5:F6',
    'invalid characters' => 'A1:B2:C3:G4',
    'empty RFID prefix' => 'RFID-',
]);

it('normalizes accepted UID variants and rejects duplicates across formats', function () {
    expect(AccessCard::normalizeRfidUid('rfid-87:3e:d2:06'))->toBe('873ED206')
        ->and(AccessCard::normalizeRfidUid('RFID_87-3E-D2-06'))->toBe('873ED206')
        ->and(AccessCard::normalizeRfidUid(' 87 3e d2 06 '))->toBe('873ED206');

    $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
    $instructor = User::factory()->create(['role' => 'faculty', 'status' => 'active']);

    actingAs($admin)
        ->postJson(route('admin.access-cards.store'), [
            'user_id' => $instructor->id,
            'card_number' => 'CANONICAL-UID',
            'rfid_uid' => 'rfid-87:3e:d2:06',
            'status' => 'active',
        ])
        ->assertCreated()
        ->assertJsonPath('data.rfid_uid', '87:3E:D2:06');

    foreach (['RFID_87-3E-D2-06', ' 87 3e d2 06 '] as $duplicateUid) {
        actingAs($admin)
            ->postJson(route('admin.access-cards.store'), [
                'user_id' => $instructor->id,
                'card_number' => 'DUPLICATE-'.md5($duplicateUid),
                'rfid_uid' => $duplicateUid,
                'status' => 'active',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['rfid_uid']);
    }
});

it('protects card management pages and store routes from guests and non-admin users', function () {
    $guestPageResponse = $this->get(route('admin.smartlocking'));
    $guestPageResponse->assertRedirect(route('auth.login'));

    $guestStoreResponse = $this->postJson(route('admin.access-cards.store'), []);
    $guestStoreResponse->assertUnauthorized();

    foreach (['student', 'faculty'] as $role) {
        $user = User::factory()->create(['role' => $role, 'status' => 'active']);

        actingAs($user)
            ->get(route('admin.smartlocking'))
            ->assertForbidden();

        actingAs($user)
            ->postJson(route('admin.access-cards.store'), [])
            ->assertForbidden();
    }
});

it('finds a card created through the admin flow with the ESP32 lookup contract', function () {
    $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
    $instructor = User::factory()->create(['role' => 'faculty', 'status' => 'active']);

    $createdCard = actingAs($admin)
        ->postJson(route('admin.access-cards.store'), [
            'user_id' => $instructor->id,
            'card_number' => 'ESP32-CONTRACT-CARD',
            'rfid_uid' => 'RFID_87-3E-D2-06',
            'status' => 'active',
        ])
        ->assertCreated()
        ->assertJsonPath('data.rfid_uid', '87:3E:D2:06')
        ->json('data');

    $deviceUser = User::factory()->create(['role' => 'service', 'status' => 'active']);
    $token = $deviceUser->createToken('test-door-41', ['access-cards:read', 'door:41']);
    Auth::forgetGuards();

    $response = $this->withToken($token->plainTextToken)
        ->getJson('/api/v1/access-cards?rfid_uid=87%3A3E%3AD2%3A06')
        ->assertOk()
        ->assertJsonCount(1, 'data');

    expect($response->json('data.0'))->toMatchArray([
        'id' => $createdCard['id'],
        'user_id' => $instructor->id,
        'rfid_uid' => '87:3E:D2:06',
        'status' => 'active',
    ]);
});

it('rejects duplicate card numbers and RFID UIDs', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'status' => 'active',
        'must_change_password' => false,
    ]);
    $instructor = User::factory()->create(['role' => 'faculty', 'status' => 'active']);

    AccessCard::create([
        'user_id' => $instructor->id,
        'card_number' => 'CARD-0002',
        'rfid_uid' => 'A1B2C3D4',
        'status' => 'active',
    ]);

    actingAs($admin)
        ->postJson(route('admin.access-cards.store'), [
            'user_id' => $instructor->id,
            'card_number' => 'CARD-0002',
            'rfid_uid' => 'RFID-A1B2C3D4',
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['card_number', 'rfid_uid']);
});

it('allows access during the instructor official class schedule', function () {
    $instructor = User::factory()->create([
        'role' => 'faculty',
        'status' => 'active',
    ]);
    $classroom = Classroom::create([
        'name' => 'Room 15',
        'building' => 'Main Building',
        'access_mode' => 'esp32',
    ]);
    $course = Course::create([
        'code' => 'STS101',
        'title' => 'Science, Technology and Society',
        'instructor_user_id' => $instructor->id,
        'classroom_id' => $classroom->id,
    ]);
    $card = AccessCard::create([
        'user_id' => $instructor->id,
        'classroom_id' => Classroom::create(['name' => 'Legacy Card Room', 'building' => 'Main Building'])->id,
        'card_number' => 'CARD-FLEXIBLE-0001',
        'rfid_uid' => '11:22:33:44',
        'status' => 'active',
    ]);
    $now = Carbon::parse('2026-09-19 13:30:00');

    Schedule::create([
        'classroom_id' => $classroom->id,
        'course_id' => $course->id,
        'start_at' => $now->copy()->startOfDay()->setTime(13, 0),
        'end_at' => $now->copy()->startOfDay()->setTime(15, 0),
        'day_of_week' => $now->dayOfWeek,
        'status' => 'scheduled',
    ]);

    $this->travelTo($now);

    $this->withToken(accessCardManagementDeviceCredential($classroom, 'schedule-room-door'))
        ->getJson('/api/v1/device/reservations/check?user_id='.$instructor->id.'&rfid_uid='.$card->rfid_uid)
        ->assertOk()
        ->assertJsonPath('allowed', true)
        ->assertJsonPath('schedule_id', 1);
});

it('allows official class access for five minutes after the scheduled end', function () {
    $instructor = User::factory()->create([
        'role' => 'faculty',
        'status' => 'active',
    ]);
    $classroom = Classroom::create([
        'name' => 'Grace Period Room',
        'building' => 'Main Building',
        'access_mode' => 'esp32',
    ]);
    $card = AccessCard::create([
        'user_id' => $instructor->id,
        'card_number' => 'GRACE-PERIOD-CARD',
        'rfid_uid' => 'AA:BB:CC:DD',
        'status' => 'active',
    ]);
    $course = Course::create([
        'code' => 'GRACE101',
        'title' => 'Grace Period Test',
        'instructor_user_id' => $instructor->id,
    ]);
    $scheduledEnd = Carbon::parse('2026-09-19 15:00:00');

    Schedule::create([
        'classroom_id' => $classroom->id,
        'course_id' => $course->id,
        'start_at' => $scheduledEnd->copy()->startOfDay()->setTime(13, 0),
        'end_at' => $scheduledEnd,
        'day_of_week' => $scheduledEnd->dayOfWeek,
        'status' => 'scheduled',
    ]);

    $credential = accessCardManagementDeviceCredential($classroom, 'grace-period-door');
    $graceEndsAt = $scheduledEnd->copy()->addMinutes(Schedule::ACCESS_GRACE_PERIOD_MINUTES);
    $this->travelTo($graceEndsAt);

    $this->withToken($credential)
        ->getJson('/api/v1/device/reservations/check?user_id='.$instructor->id.'&rfid_uid='.$card->rfid_uid)
        ->assertOk()
        ->assertJsonPath('allowed', true);

    $this->withToken($credential)
        ->postJson('/api/v1/device/access-logs', [
            'classroom_id' => $classroom->id,
            'user_id' => $instructor->id,
            'direction' => 'exit',
            'result' => 'granted',
            'accessed_at' => $graceEndsAt->toIso8601String(),
            'metadata' => ['method' => 'RFID', 'rfid_uid' => $card->rfid_uid],
        ])
        ->assertSuccessful()
        ->assertJsonPath('data.result', 'granted');

    $afterGraceEndsAt = $graceEndsAt->copy()->addSecond();
    $this->travelTo($afterGraceEndsAt);

    $this->withToken($credential)
        ->getJson('/api/v1/device/reservations/check?user_id='.$instructor->id.'&rfid_uid='.$card->rfid_uid)
        ->assertOk()
        ->assertJsonPath('allowed', false);

    $this->withToken($credential)
        ->postJson('/api/v1/device/access-logs', [
            'classroom_id' => $classroom->id,
            'user_id' => $instructor->id,
            'direction' => 'exit',
            'result' => 'granted',
            'accessed_at' => $afterGraceEndsAt->toIso8601String(),
            'metadata' => ['method' => 'RFID', 'rfid_uid' => $card->rfid_uid],
        ])
        ->assertSuccessful()
        ->assertJsonPath('data.result', 'denied');
});

it('resolves the faculty owner when an RFID scan is logged by UID', function () {
    $instructor = User::factory()->create([
        'role' => 'faculty',
        'status' => 'active',
    ]);
    $classroom = Classroom::create([
        'name' => 'Room 15',
        'building' => 'Main Building',
        'access_mode' => 'esp32',
    ]);
    $card = AccessCard::create([
        'user_id' => $instructor->id,
        'classroom_id' => $classroom->id,
        'card_number' => 'CARD-UID-0001',
        'rfid_uid' => 'RFID-87:3E:D2:06',
        'status' => 'active',
    ]);

    $this->withToken(accessCardManagementDeviceCredential($classroom, 'log-room-door'))
        ->postJson('/api/v1/device/access-logs', [
            'classroom_id' => $classroom->id,
            'direction' => 'entry',
            'result' => 'denied',
            'reason' => 'No Schedule',
            'accessed_at' => now()->toIso8601String(),
            'metadata' => [
                'method' => 'RFID',
                'rfid_uid' => '87-3e-d2-06',
            ],
        ])
        ->assertSuccessful()
        ->assertJsonPath('data.user_id', $instructor->id)
        ->assertJsonPath('data.access_card_id', $card->id);
});

it('finds a prefixed faculty RFID card from the ESP32 UID', function () {
    $instructor = User::factory()->create([
        'role' => 'faculty',
        'status' => 'active',
    ]);
    $card = AccessCard::create([
        'user_id' => $instructor->id,
        'card_number' => 'CARD-PREFIX-0001',
        'rfid_uid' => 'RFID-87:3E:D2:06',
        'status' => 'active',
    ]);

    $this->withToken(accessCardManagementDeviceCredential(
        Classroom::create(['name' => 'RFID Room', 'building' => 'Main Building', 'access_mode' => 'esp32']),
        'rfid-room-door'
    ))
        ->getJson('/api/v1/device/access-cards?rfid_uid=87%3A3E%3AD2%3A06')
        ->assertSuccessful()
        ->assertJsonPath('data.0.id', $card->id)
        ->assertJsonPath('data.0.user_id', $instructor->id);
});

it('finds a faculty card regardless of its legacy classroom value', function () {
    $instructor = User::factory()->create([
        'role' => 'faculty',
        'status' => 'active',
    ]);
    $deviceRoom = Classroom::create(['name' => 'Device Room', 'building' => 'Main Building']);
    $otherRoom = Classroom::create(['name' => 'Other Room', 'building' => 'Main Building']);

    AccessCard::create([
        'user_id' => $instructor->id,
        'classroom_id' => $otherRoom->id,
        'card_number' => 'CARD-ROOM-BOUND',
        'rfid_uid' => 'AA:BB:CC:DD',
        'status' => 'active',
    ]);

    $deviceRoom->update(['access_mode' => 'esp32']);

    $this->withToken(accessCardManagementDeviceCredential($deviceRoom, 'legacy-room-door'))
        ->getJson('/api/v1/device/access-cards?rfid_uid=AA%3ABB%3ACC%3ADD&classroom_id='.$deviceRoom->id)
        ->assertSuccessful()
        ->assertJsonPath('data.0.id', AccessCard::first()->id)
        ->assertJsonPath('data.0.user_id', $instructor->id);
});

it('rejects personal tokens without the device access ability', function () {
    $user = User::factory()->create(['status' => 'active']);

    $this->withToken('not-a-device-token')
        ->getJson('/api/v1/device/access-cards?rfid_uid=AA%3ABB%3ACC%3ADD')
        ->assertUnauthorized();
});

it('rejects a device token when the requested classroom is not its registered room', function () {
    $deviceUser = User::factory()->create(['role' => 'service', 'status' => 'active']);
    $deviceRoom = Classroom::create(['name' => 'Registered Device Room', 'building' => 'Main Building']);
    $otherRoom = Classroom::create(['name' => 'Unregistered Device Room', 'building' => 'Main Building']);
    $device = Device::create([
        'name' => 'room-a-device',
        'classroom_id' => $deviceRoom->id,
        'status' => 'active',
    ]);
    $deviceRoom->update(['access_mode' => 'esp32']);
    $token = $deviceUser->createToken('room-a-device', ['device:access']);
    $token->accessToken->forceFill(['device_id' => $device->id])->save();

    $this->withToken($token->plainTextToken)
        ->getJson('/api/v1/device/reservations/check?user_id='.$deviceUser->id.'&classroom_id='.$otherRoom->id)
        ->assertForbidden();
});

it('keeps official class access logs granted', function () {
    $instructor = User::factory()->create([
        'role' => 'faculty',
        'status' => 'active',
    ]);
    $classroom = Classroom::create(['name' => 'Official Class Room', 'building' => 'Main Building']);
    $classroom->update(['access_mode' => 'esp32']);
    $card = AccessCard::create([
        'user_id' => $instructor->id,
        'card_number' => 'OFFICIAL-LOG-CARD',
        'rfid_uid' => 'FE:ED:CA:FE',
        'status' => 'active',
    ]);
    $course = Course::create([
        'code' => 'OFFICIAL-LOG',
        'title' => 'Official Log Test',
        'instructor_user_id' => $instructor->id,
    ]);
    $accessedAt = Carbon::parse('2026-09-19 13:30:00');

    Schedule::create([
        'classroom_id' => $classroom->id,
        'course_id' => $course->id,
        'start_at' => $accessedAt->copy()->startOfDay()->setTime(13, 0),
        'end_at' => $accessedAt->copy()->startOfDay()->setTime(15, 0),
        'day_of_week' => $accessedAt->dayOfWeek,
        'status' => 'scheduled',
    ]);

    $this->travelTo($accessedAt);

    $this->withToken(accessCardManagementDeviceCredential($classroom, 'official-room-door'))
        ->postJson('/api/v1/device/access-logs', [
            'classroom_id' => $classroom->id,
            'user_id' => $instructor->id,
            'direction' => 'entry',
            'result' => 'granted',
            'accessed_at' => $accessedAt->toIso8601String(),
            'metadata' => ['method' => 'RFID', 'rfid_uid' => $card->rfid_uid],
        ])
        ->assertSuccessful()
        ->assertJsonPath('data.result', 'granted');
});

it('does not accept a device grant log without a recognized card', function () {
    $instructor = User::factory()->create(['role' => 'faculty', 'status' => 'active']);
    $classroom = Classroom::create([
        'name' => 'Unverified Log Room',
        'building' => 'Main Building',
        'access_mode' => 'esp32',
    ]);

    $this->withToken(accessCardManagementDeviceCredential($classroom, 'unverified-log-door'))
        ->postJson('/api/v1/device/access-logs', [
            'user_id' => $instructor->id,
            'direction' => 'entry',
            'result' => 'granted',
            'accessed_at' => now()->toIso8601String(),
            'metadata' => ['method' => 'RFID'],
        ])
        ->assertCreated()
        ->assertJsonPath('data.result', 'denied')
        ->assertJsonPath('data.reason', 'Device grant did not include a recognized access card');
});

it('stores a manually entered RFID without the RFID display prefix', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'status' => 'active',
        'must_change_password' => false,
    ]);
    $instructor = User::factory()->create(['role' => 'faculty', 'status' => 'active']);

    actingAs($admin)
        ->postJson(route('admin.access-cards.store'), [
            'user_id' => $instructor->id,
            'card_number' => 'CARD-RAW-0001',
            'rfid_uid' => 'RFID-87:3E:D2:06',
        ])
        ->assertCreated()
        ->assertJsonPath('data.rfid_uid', '87:3E:D2:06');
});
test('example', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

it('renders smartlocking card details with readable metrics and access results', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'status' => 'active',
        'must_change_password' => false,
    ]);
    $faculty = User::factory()->create([
        'role' => 'faculty',
        'status' => 'active',
        'department' => 'Computer Science',
    ]);
    $classroom = Classroom::create([
        'name' => 'Detail Test Room',
        'building' => 'Main Building',
    ]);
    $card = AccessCard::create([
        'user_id' => $faculty->id,
        'classroom_id' => $classroom->id,
        'card_number' => 'DETAIL-CARD-001',
        'rfid_uid' => '12:34:56:78',
        'status' => 'active',
    ]);
    AccessLog::create([
        'access_card_id' => $card->id,
        'user_id' => $faculty->id,
        'classroom_id' => $classroom->id,
        'direction' => 'entry',
        'result' => 'denied',
        'reason' => 'No active reservation or class schedule',
        'accessed_at' => now(),
        'metadata' => ['method' => 'RFID'],
    ]);

    actingAs($admin)
        ->get(route('smartlocking.show', $card->id))
        ->assertOk()
        ->assertSee('All RFID cards')
        ->assertSee('Total Accesses')
        ->assertSee('No expiry date')
        ->assertSee('Denied')
        ->assertSee('Entry')
        ->assertSee('No active reservation or class schedule')
        ->assertSee('smartlocking-detail-page')
        ->assertSee('Administrator navigation')
        ->assertSee('User Management')
        ->assertSee('Announcements')
        ->assertSee('href="'.route('smartlocking.index').'" class="active"', false);
});
