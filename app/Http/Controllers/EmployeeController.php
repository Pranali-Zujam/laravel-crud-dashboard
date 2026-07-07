<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{

public function index(Request $request)
{
    $query = Employee::query();

    if ($request->filled('date')) {
        $query->whereDate('joining_date', $request->date);
    }

    $employees = $query->get(); 

    return view('crud.index', compact('employees'));
}


    public function add()
    {
        $departments = Department::all();
        return view('crud.add', compact('departments'));
    }


    public function insert(Request $request)
    {
        $validatedData = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'department_id' => 'required|exists:departments,department_id',
            'joining_date' => 'required|date',
            'salary' => 'required|numeric|min:0',
        ]);

        Employee::create($validatedData);


        return redirect()->route('crud.index')->with('success', 'Employee added successfully!');
    }
    public function edit($id)
    {
        $employee = Employee::where('id', $id)->first();
        // dd($employee);
        $departments = Department::all();

        return view('crud.edit', compact('employee', 'departments'));
    }


    public function update(Request $request, $id)
    {

        // dd($request);
        $request->validate([
            'first_name' => 'required',
            'email' => 'required|email',
            'department_id' => 'required',

        ]);

        $employee = Employee::findOrFail($id);
        $employee->update($request->all());

        return redirect()->route('crud.index')
            ->with('success', 'Employee updated successfully');
    }

    public function delete($id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();

        return redirect()->route('crud.index')
            ->with('success', 'Employee deleted successfully');
    }


    // for chart
    public function employeeChart()
    {
        $employees = Employee::selectRaw('MONTH(joining_date) as month, COUNT(*) as count')
            ->whereYear('joining_date', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $labels = [];
        $data = [];
        $colors = [
            '#FF6384',
            '#36A2EB',
            '#FFCE56',
            '#4BC0C0',
            '#9966FF',
            '#FF9F40',
            '#E7E9ED',
            '#8E44AD',
            '#2ECC71',
            '#E74C3C',
            '#3498DB',
            '#F1C40F',
        ];

        for ($i = 1; $i <= 12; $i++) {
            $month = date('F', mktime(0, 0, 0, $i, 1));
            $count = 0;

            foreach ($employees as $employee) {
                if ($employee->month == $i) {
                    $count = $employee->count;
                    break;
                }
            }
            $labels[] = $month;
            $data[] = $count;
        }

        $datasets = [
            [
                'label' => 'Employees',
                'data' => $data,
                'backgroundColor' => $colors
            ]
        ];

        return view('crud.chart', compact('labels', 'datasets'));
    }
}
