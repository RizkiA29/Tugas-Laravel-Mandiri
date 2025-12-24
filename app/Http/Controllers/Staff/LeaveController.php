<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Leave;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaveController extends Controller
{
	public function index() {
		$leaves = Leave::where('employee_id', Auth::user()->employee->id ?? Auth::id())->latest()->paginate(15);
		return view('staff.leave.index', compact('leaves'));
	}

	public function create() { return view('staff.leave.create'); }

	public function store(Request $request) {
		$employeeId = Auth::user()->employee->id ?? Auth::id();
		$request->validate(['start_date'=>'required|date','end_date'=>'required|date|after_or_equal:start_date','reason'=>'required|string']);
		Leave::create(['employee_id'=>$employeeId,'start_date'=>$request->start_date,'end_date'=>$request->end_date,'reason'=>$request->reason,'status'=>'pending']);
		return redirect()->route('staff.leave.index')->with('success','Leave request submitted.');
	}

	public function destroy(Leave $leave) {
		$this->authorize('delete',$leave);
		$leave->delete();
		return redirect()->route('staff.leave.index')->with('success','Deleted.');
	}
}
