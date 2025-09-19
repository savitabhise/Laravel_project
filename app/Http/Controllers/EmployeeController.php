<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Company;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with(['company','manager'])->get();
        $companies = Company::all();
        $positions = Employee::select('position')->distinct()->pluck('position');

        return view('employees.index', compact('employees','companies','positions'));
    }

    public function create()
    {
        $companies = Company::all();
        $managers = Employee::all();
        return view('employees.create', compact('companies','managers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'email' => 'required|email|unique:employees,email',
            'company_id' => 'required|exists:companies,id',
        ]);

        Employee::create($request->all());

        return redirect()->route('employees.index')
                         ->with('success','Employee created successfully.');
    }

    public function edit(Employee $employee)
    {
        $companies = Company::all();
        $managers = Employee::where('id','!=',$employee->id)->get();
        return view('employees.edit', compact('employee','companies','managers'));
    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'first_name' => 'required',
            'email' => 'required|email|unique:employees,email,'.$employee->id,
            'company_id' => 'required|exists:companies,id',
        ]);

        $employee->update($request->all());

        return redirect()->route('employees.index')
                         ->with('success','Employee updated successfully.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('employees.index')
                         ->with('success','Employee deleted successfully.');
    }
}
