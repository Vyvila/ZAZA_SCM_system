<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class SupplierController extends Controller
{
    public function index()
    {
        return view('suppliers.index', [
            'suppliers' => Supplier::withCount('products')->orderBy('company_name')->paginate(15),
        ]);
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);
        $temporaryPassword = 'ZAZA@' . random_int(100000, 999999);

        $supplier = DB::transaction(function () use ($validated, $temporaryPassword) {
            $supplierRole = Role::where('role_name', 'Supplier')->firstOrFail();
            $user = User::create([
                'role_id' => $supplierRole->role_id,
                'name' => $validated['company_name'],
                'email' => $validated['email'],
                'password' => Hash::make($temporaryPassword),
                'status' => 'Active',
            ]);

            return Supplier::create($validated + ['user_id' => $user->user_id]);
        });

        return redirect()->route('suppliers.show', $supplier)->with('supplier_credentials', [
            'email' => $supplier->email,
            'password' => $temporaryPassword,
        ]);
    }

    public function show(Supplier $supplier)
    {
        return view('suppliers.show', compact('supplier'));
    }

    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $this->validated($request, $supplier);

        DB::transaction(function () use ($supplier, $validated) {
            $supplier->update($validated);
            $supplier->user()->update([
                'name' => $validated['company_name'],
                'email' => $validated['email'],
            ]);
        });

        return redirect()->route('suppliers.index')->with('success', 'Supplier updated successfully.');
    }

    public function destroy(Supplier $supplier)
    {
        if ($supplier->products()->exists()) {
            return back()->withErrors(['supplier' => 'A supplier with products cannot be deleted.']);
        }

        $supplier->delete();

        return redirect()->route('suppliers.index')->with('success', 'Supplier deleted successfully. The linked Supplier user account was retained.');
    }

    private function validated(Request $request, ?Supplier $supplier = null): array
    {
        $supplierEmailRule = Rule::unique('suppliers', 'email')->ignore($supplier?->supplier_id, 'supplier_id');
        $userEmailRule = Rule::unique('users', 'email')->ignore($supplier?->user_id, 'user_id');

        return $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', $supplierEmailRule, $userEmailRule],
        ]);
    }
}
