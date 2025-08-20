<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeeController extends Controller
{
    public function index()
    {
        return Employee::all();
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:employees,email',
            'position' => 'nullable|string',
            'hire_date' => 'nullable|date',
        ]);

        return Employee::create($request->all());
    }

    public function show($id)
    {
        return Employee::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => "required|email|unique:employees,email,$id",
            'position' => 'nullable|string',
            'hire_date' => 'nullable|date',
        ]);

        $employee->update($request->all());

        return $employee;
    }

    public function destroy($id)
    {
        Employee::destroy($id);

        return response()->noContent();
    }
}