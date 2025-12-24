<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Department;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
	public function index() {
		$employees = Employee::with('position','department')->paginate(15);
		return view('admin.employees.index', compact('employees'));
	}

	public function create() {
		$positions = Position::all();
		$departments = Department::all();
		return view('admin.employees.create', compact('positions','departments'));
	}

	public function store(Request $request) {
		$request->validate([
			'name'=>'required|string',
			'email'=>'required|email|unique:employees',
			'position_id'=>'nullable|exists:positions,id',
			'department_id'=>'nullable|exists:departments,id',
			'hire_date'=>'nullable|date',
		]);
		Employee::create($request->only(['name','email','phone','address','position_id','department_id','hire_date']));
		return redirect()->route('admin.employees.index')->with('success','Employee created.');
	}

	public function edit(Employee $employee) {
		$positions = Position::all();
		$departments = Department::all();
		return view('admin.employees.edit', compact('employee','positions','departments'));
	}

	public function update(Request $request, Employee $employee) {
		$request->validate([
			'name'=>'required|string',
			'email'=>'required|email|unique:employees,email,'.$employee->id,
		]);
		$employee->update($request->only(['name','email','phone','address','position_id','department_id','hire_date']));
		return redirect()->route('admin.employees.index')->with('success','Employee updated.');
	}

	public function destroy(Employee $employee) {
		$employee->delete();
		return redirect()->route('admin.employees.index')->with('success','Employee deleted.');
	}
}
