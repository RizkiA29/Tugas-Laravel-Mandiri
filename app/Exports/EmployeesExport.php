<?php
namespace App\Exports;
use App\Models\Employee;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
class EmployeesExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Employee::with(['department','position'])->get()->map(function($e){
            return [
                'employee_number' => $e->employee_number,
                'name' => optional($e->user)->name ?? '-',
                'department' => optional($e->department)->name,
                'position' => optional($e->position)->title,
                'joined_at' => $e->joined_at?->toDateString(),
            ];
        });
    }
    public function headings(): array
    {
        return ['Employee Number','Name','Department','Position','Joined At'];
    }
}
