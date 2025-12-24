<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
	public function index() {
		$departments = Department::paginate(15);
		return view('admin.departments.index', compact('departments'));
	}

	public function create() { return view('admin.departments.create'); }

	public function store(Request $request) {
		$request->validate(['name'=>'required|string|unique:departments','description'=>'nullable|string']);
		Department::create($request->only(['name','description']));
		return redirect()->route('admin.departments.index')->with('success','Department created.');
	}

	public function edit(Department $department) { return view('admin.departments.edit', compact('department')); }

	public function update(Request $request, Department $department) {
		$request->validate(['name'=>'required|string|unique:departments,name,'.$department->id,'description'=>'nullable|string']);
		$department->update($request->only(['name','description']));
		return redirect()->route('admin.departments.index')->with('success','Department updated.');
	}

	public function destroy(Department $department) {
		$department->delete();
		return redirect()->route('admin.departments.index')->with('success','Department deleted.');
	}
}
