<?php

use App\Http\Controllers\OffDeskController;
use App\Http\Controllers\WorkFromHomeController;
use App\Models\Employee;
use App\Models\OffDesk;
use App\Models\User;
use App\Models\WorkFromHome;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    Role::findOrCreate('Staff');
    Role::findOrCreate('HR');
});

function userWithEmployee(string $role): User
{
    $user = User::factory()->create(['agreed_to_data_usage' => true]);
    $user->assignRole($role);
    Employee::factory()->create(['email' => $user->email, 'user_id' => $user->id]);

    return $user;
}

function recordsFor(User $owner): array
{
    $employeeId = Employee::withoutGlobalScopes()->where('user_id', $owner->id)->value('employee_id');

    $wfh = WorkFromHome::create([
        'employee_id' => $employeeId,
        'work_from_home_start_date' => now()->toDateString(),
        'work_from_home_end_date' => now()->addDay()->toDateString(),
        'work_from_home_reason' => 'Test',
    ]);

    $offDesk = OffDesk::create([
        'employee_id' => $employeeId,
        'start_datetime' => now(),
        'end_datetime' => now()->addHour(),
    ]);

    return [$wfh, $offDesk];
}

test('staff cannot view another employee\'s work from home or off desk record', function () {
    [$wfh, $offDesk] = recordsFor(userWithEmployee('Staff'));

    $this->actingAs(userWithEmployee('Staff'));

    $this->get(route('workfromhome.show', $wfh->work_from_home_id))->assertForbidden();
    $this->get(route('offdesk.show', $offDesk->off_desk_id))->assertForbidden();
});

// The allowed cases call the controllers directly instead of making a request:
// rendering the full app layout in the test runner currently hangs (an existing
// test-environment issue unrelated to these access checks).
test('staff can view their own work from home and off desk records', function () {
    $owner = userWithEmployee('Staff');
    [$wfh, $offDesk] = recordsFor($owner);

    $this->actingAs($owner);

    expect(app(WorkFromHomeController::class)->show($wfh->work_from_home_id)->name())->toBe('workfromhome.show');
    expect(app(OffDeskController::class)->show($offDesk->off_desk_id)->name())->toBe('offdesk.show');
});

test('HR can view any employee\'s work from home and off desk records', function () {
    [$wfh, $offDesk] = recordsFor(userWithEmployee('Staff'));

    $this->actingAs(userWithEmployee('HR'));

    expect(app(WorkFromHomeController::class)->show($wfh->work_from_home_id)->name())->toBe('workfromhome.show');
    expect(app(OffDeskController::class)->show($offDesk->off_desk_id)->name())->toBe('offdesk.show');
});
