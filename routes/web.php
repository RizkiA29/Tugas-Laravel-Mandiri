<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Position;
use App\Models\Attendance;
use App\Models\Leave;

Route::get('/', function(){ return redirect()->route('employees.index'); });
// Allow old/non-admin path to reach admin positions list
Route::get('positions', function () { return redirect()->route('admin.positions.index'); });
// Allow old/non-staff path to reach staff attendance
Route::get('attendance', function () { return redirect()->route('staff.attendance.index'); });
// Allow old/non-staff path to reach staff leave
Route::get('leave', function () { return redirect()->route('staff.leave.index'); });
Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    // Logout
   Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    // REGISTER / SIGN UP
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

});


Route::middleware(['auth'])->group(function(){
    Route::resource('departments', DepartmentController::class);
    // Employees export routes (define before resource to avoid conflicts)
    Route::get('employees/export/excel', [EmployeeController::class, 'exportExcel'])->name('employees.exportExcel');
    Route::get('employees/export/pdf', [EmployeeController::class, 'exportPdf'])->name('employees.exportPdf');
    // Employees resource routes
    Route::resource('employees', EmployeeController::class);
    Route::get('dashboard', function(){ return view('dashboard'); })->name('dashboard');
    Route::get('employees/trashed', [EmployeeController::class,'trashed'])->name('employees.trashed');
    Route::post('employees/{id}/restore', [EmployeeController::class,'restore'])->name('employees.restore');
    Route::delete('employees/{id}/force', [EmployeeController::class,'forceDelete'])->name('employees.forceDelete');
});

// Admin area routes (positions, departments, employees)
Route::prefix('admin')->name('admin.')->group(function () {
    // dashboard (uses existing dashboard view)
    Route::get('dashboard', function () { return view('dashboard'); })->name('dashboard');

    // resource controllers (ensure these controllers exist)
    Route::resource('employees', \App\Http\Controllers\Admin\EmployeeController::class);
    Route::resource('departments', \App\Http\Controllers\Admin\DepartmentController::class);

    // Positions
    Route::get('positions', function () {
        $positions = Position::paginate(15);
        return view('admin.positions.index', compact('positions'));
    })->name('positions.index');

    Route::get('positions/create', function () {
        return view('admin.positions.create');
    })->name('positions.create');

    Route::post('positions', function (Request $request) {
        $request->validate(['name'=>'required|string|unique:positions,name','description'=>'nullable|string']);
        Position::create($request->only(['name','description']));
        return redirect()->route('admin.positions.index')->with('success','Position created.');
    })->name('positions.store');

    Route::get('positions/{position}/edit', function (Position $position) {
        return view('admin.positions.edit', compact('position'));
    })->name('positions.edit');

    Route::put('positions/{position}', function (Request $request, Position $position) {
        $request->validate(['name'=>'required|string|unique:positions,name,'.$position->id,'description'=>'nullable|string']);
        $position->update($request->only(['name','description']));
        return redirect()->route('admin.positions.index')->with('success','Position updated.');
    })->name('positions.update');

    Route::delete('positions/{position}', function (Position $position) {
        $position->delete();
        return redirect()->route('admin.positions.index')->with('success','Position deleted.');
    })->name('positions.destroy');

    // add more admin routes here if needed
});

// Staff area routes (attendance, leave, profile)
Route::prefix('staff')->name('staff.')->group(function () {
    Route::resource('attendance', \App\Http\Controllers\Staff\AttendanceController::class)->except(['show','edit','update']);
    Route::resource('leave', \App\Http\Controllers\Staff\LeaveController::class)->except(['show']);
    // simple profile route (create view file if not present)
    Route::get('profile', function () { return view('staff.profile'); })->name('profile');

    // Attendance
    Route::get('attendance', function () {
        $attendances = Attendance::orderByDesc('date')->paginate(15);
        return view('staff.attendance.index', compact('attendances'));
    })->name('attendance.index');

    Route::get('attendance/create', function () {
        return view('staff.attendance.create');
    })->name('attendance.create');

    Route::post('attendance', function (Request $request) {
        $request->validate(['date'=>'required|date','check_in'=>'nullable|date_format:H:i','check_out'=>'nullable|date_format:H:i']);
        Attendance::create([
            'employee_id' => Auth::id() ?? 0,
            'date' => $request->date,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'status' => $request->check_in ? 'present' : 'absent',
        ]);
        return redirect()->route('staff.attendance.index')->with('success','Attendance saved.');
    })->name('attendance.store');

    Route::delete('attendance/{attendance}', function (Attendance $attendance) {
        $attendance->delete();
        return redirect()->route('staff.attendance.index')->with('success','Attendance deleted.');
    })->name('attendance.destroy');

    // Leave
    Route::get('leave', function () {
        $leaves = Leave::latest()->paginate(15);
        return view('staff.leave.index', compact('leaves'));
    })->name('leave.index');

    Route::get('leave/create', function () {
        return view('staff.leave.create');
    })->name('leave.create');

    Route::post('leave', function (Request $request) {
        $request->validate(['start_date'=>'required|date','end_date'=>'required|date|after_or_equal:start_date','reason'=>'required|string']);
        Leave::create([
            'employee_id' => Auth::id() ?? 0,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);
        return redirect()->route('staff.leave.index')->with('success','Leave submitted.');
    })->name('leave.store');

    Route::delete('leave/{leave}', function (Leave $leave) {
        $leave->delete();
        return redirect()->route('staff.leave.index')->with('success','Leave deleted.');
    })->name('leave.destroy');
});
