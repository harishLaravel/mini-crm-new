<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Models\Company;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = Employee::with('company')
            ->where('is_deleted', 0)
            ->latest()
            ->get();

        $companies = Company::where('is_deleted', 0)->get();

        return view('employees.index', compact('employees', 'companies'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create(StoreEmployeeRequest $request) {}


    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEmployeeRequest $request)
    {
        DB::beginTransaction();

        try {
            $data = $request->validated();

            $data['password'] = bcrypt($data['password']);

            $employee = Employee::create([
                'first_name' => $data['first_name'],
                'last_name'  => $data['last_name'],
                'company_id' => $data['company_id'],
                'email'      => $data['email'],
                'phone'      => $data['phone'],
                'password'   => $data['password'],
            ]);

            $employee->load('company');

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'data' => $employee
                ]);
            }

            return redirect()
                ->route('employees.index')
                ->with('success', 'Employee created successfully!');
        } catch (\Exception $e) {

            DB::rollBack();
            Log::error('Employee Create Error: ' . $e->getMessage());

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong!',
                    'error'   => $e->getMessage()
                ], 500);
            }

            return redirect()
                ->back()
                ->withErrors('Something went wrong! Please try again.')
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        $employee->load('company');
        return response()->json(['success' => true, 'data' => $employee]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        if (request()->ajax()) {
            $employee->load('company'); // eager load company
            return response()->json(['data' => $employee]);
        }

        return view('employees.edit', compact('employee'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(StoreEmployeeRequest $request, Employee $employee)
    {

        DB::beginTransaction();

        try {
            $data = $request->validated();

            if (!empty($data['password'])) {
                $data['password'] = bcrypt($data['password']);
            } else {
                unset($data['password']);
            }

            $employee->update($data);

            $employee->refresh()->load('company');

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'data'    => $employee,
                ]);
            }

            return redirect()
                ->route('employees.index')
                ->with('success', 'Employee updated successfully!');
        } catch (\Exception $e) {

            DB::rollBack();

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update employee.',
                    'error'   => $e->getMessage(),
                ], 500);
            }

            return redirect()
                ->back()
                ->with('error', 'Failed to update employee.');
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        DB::beginTransaction();

        try {
            $employee->update(['is_deleted' => 1]);

            DB::commit();

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Employee deleted successfully!'
                ]);
            }

            return redirect()
                ->route('employees.index')
                ->with('success', 'Employee deleted successfully!');
        } catch (\Exception $e) {

            DB::rollBack();

            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete employee.',
                    'error'   => $e->getMessage(), 
                ], 500);
            }

            return redirect()
                ->back()
                ->with('error', 'Failed to delete employee.');
        }
    }

    public function dashboard()
    {
        $employee = Auth::guard('employee')->user()->load('company');
        return view('employees.dashboard',compact('employee'));
    }
}
