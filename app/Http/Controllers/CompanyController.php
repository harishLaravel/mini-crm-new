<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCompanyRequest;
use App\Models\Company;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class CompanyController extends Controller
{


    public function index()
    {
        $companies = Company::where('is_deleted', 0)->get();
        return view('companies.index', compact('companies'));
    }


    public function create()
    {
        return view('companies.create');
    }


    public function store(StoreCompanyRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();

            if ($request->hasFile('logo')) {
                $file = $request->file('logo');
                $destinationPath = 'logos';
                $data['logo'] = $this->singleImageUpload($file, $destinationPath);
            }

            $data['password'] = bcrypt($data['password']);

            $company = Company::create([
                'name'    => $data['name'],
                'email'   => $data['email'] ?? null,
                'website' => $data['website'] ?? null,
                'logo'    => $data['logo'] ?? null,
                'password' => $data['password'],
            ]);

            DB::commit();
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'data'    => $company
                ]);
            }

            return redirect()
                ->route('companies.index')
                ->with('success', 'Company created successfully!');
        } catch (\Exception $e) {

            DB::rollBack();
            Log::error('Company Create Error: ' . $e->getMessage());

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


    public function show(Company $company)
    {
        return response()->json(['success' => true, 'data' => $company]);
    }


    public function edit(Company $company)
    {
        if (request()->ajax()) {
            return response()->json(['data' => $company]);
        }

        return view('companies.edit', compact('company'));
    }


    public function update(StoreCompanyRequest $request, Company $company)
    {
        DB::beginTransaction();

        try {
            // Adjust the validation rules for update
            $rules = $request->rules();
            $rules['logo'] = 'nullable|image|mimes:jpg,png|max:2048';
            $rules['password'] = 'nullable|string|min:6|confirmed';

            $validated = $request->validate($rules);

            // Handle logo upload
            if ($request->hasFile('logo')) {
                $file = $request->file('logo');
                $destinationPath = 'logos';
                $validated['logo'] = $this->singleImageUpload($file, $destinationPath);
            } else {
                $validated['logo'] = $company->logo; // Keep old logo
            }

            // Handle password
            if (!empty($validated['password'])) {
                $validated['password'] = bcrypt($validated['password']);
            } else {
                $validated['password'] = $company->password; // Keep old password
            }

            // Update the company
            $company->update([
                'name'      => $validated['name'],
                'email'     => $validated['email'] ?? $company->email,
                'website'   => $validated['website'] ?? $company->website,
                'logo'      => $validated['logo'],
                'password'  => $validated['password'],
            ]);

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'data'    => $company->fresh(),
                ]);
            }

            return redirect()
                ->route('companies.index')
                ->with('success', 'Company updated successfully!');
        } catch (\Exception $e) {

            DB::rollBack();
            Log::error('Company Update Error: ' . $e->getMessage());

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong!',
                    'error'   => $e->getMessage(),
                ], 500);
            }

            return redirect()
                ->back()
                ->withErrors('Something went wrong! Please try again.')
                ->withInput();
        }
    }


    public function destroy(Company $company)
    {
        DB::beginTransaction();

        try {
            if (!empty($company->logo)) {

                $logoPath = $company->logo;

                $decoded = json_decode($company->logo, true);
                if (is_string($decoded)) {
                    $logoPath = $decoded;
                }

                $storagePath = str_replace('storage/', 'public/', $logoPath);

                if (Storage::exists($storagePath)) {
                    Storage::delete($storagePath);
                }
            }

            $company->update(['is_deleted' => 1]);

            DB::commit();

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Company deleted successfully!',
                ]);
            }

            return redirect()
                ->route('companies.index')
                ->with('success', 'Company deleted successfully!');
        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('Company Delete Error: ' . $e->getMessage());

            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete company.',
                    'error'   => $e->getMessage(),
                ], 500);
            }

            return redirect()
                ->back()
                ->withErrors('Failed to delete company. Please try again.');
        }
    }

    public function dashboard()
    {
        $company = Auth::guard('company')->user();
        $employees = Employee::whereCompanyId($company->id)->get();
        return view('companies.dashboard', compact('employees'));
    }

    public function companyProfile()
    {
        $company = Auth::guard('company')->user();
        return view('companies.profile',compact('company'));
    }
}
