<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
	public function index() {
		$employeeId = Auth::user()->employee->id ?? Auth::id();
		$attendances = Attendance::where('employee_id',$employeeId)->orderByDesc('date')->paginate(15);
		return view('staff.attendance.index', compact('attendances'));
	}

	public function create() { return view('staff.attendance.create'); }

	public function store(Request $request) {
		$employeeId = Auth::user()->employee->id ?? Auth::id();
		$request->validate(['date'=>'required|date','check_in'=>'nullable|date_format:H:i','check_out'=>'nullable|date_format:H:i']);
		Attendance::updateOrCreate(
			['employee_id'=>$employeeId,'date'=>$request->date],
			['check_in'=>$request->check_in,'check_out'=>$request->check_out,'status'=>$request->check_in ? 'present' : 'absent']
		);
		return redirect()->route('staff.attendance.index')->with('success','Attendance saved.');
	}

	public function destroy(Attendance $attendance) {
		$this->authorize('delete',$attendance);
		$attendance->delete();
		return redirect()->route('staff.attendance.index')->with('success','Deleted.');
	}
}
