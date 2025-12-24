<?php
namespace App\Http\Controllers;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\EmployeesExport;
use PDF;
class EmployeeController extends Controller
{
    public function index()
{
    $employees = Employee::paginate(15);
    return view('admin.employees.index', compact('employees'));
}

    public function create()
    {
        $departments = Department::all(); $positions = Position::all(); return view('admin.employees.create', compact('departments','positions')); }
    public function store(Request $request){
        $data = $request->validate(['employee_number'=>'required|unique:employees,employee_number','department_id'=>'required','position_id'=>'required','photo'=>'nullable|file','contract'=>'nullable|file','joined_at'=>'nullable|date']);
        DB::transaction(function() use($request,$data){
            if ($request->hasFile('photo')) $data['photo_path']=$request->file('photo')->store('photos','public');
            if ($request->hasFile('contract')) $data['contract_path']=$request->file('contract')->store('contracts','public');
            Employee::create($data);
        });
        return redirect()->route('admin.employees.index');
    }
    public function exportExcel(){ return Excel::download(new EmployeesExport,'employees.xlsx'); }
    public function exportPdf(){ $employees=Employee::with(['department','position'])->get(); $pdf=PDF::loadView('employees.pdf',compact('employees')); return $pdf->download('employees.pdf'); }
}
