<?php

namespace App\Http\Controllers\Department;

use App\Models\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class ManageAdminController extends Controller
{
    public function index()
    {
        $admins = Admin::all();
        return view('department.manage_admin', compact('admins'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tourist_attraction' => [
            'required', 
            'string', 
            'max:255', 
            'unique:admins,tourist_attraction'
            ],
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins',
            'password' => 'required|min:8',
        ]);

        try {
            Admin::create([
                'tourist_attraction' => $request->tourist_attraction,
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'status' => 'unverified'
            ]);

            return redirect()->route('department.manage_admin.index')->with('success', 'Akun pengelola berhasil dibuat!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal membuat akun: ' . $e->getMessage());
        }
    }

    public function verify($id)
    {
        $admin = Admin::findOrFail($id);
        $admin->status = 'verified';
        $admin->save();

        return redirect()->route('department.manage_admin.index')->with('success', 'Akun pengelola berhasil diverifikasi!');
    }

    public function activate($id)
    {
        $admin = Admin::findOrFail($id);
        $admin->status = 'active';
        $admin->save();

        return redirect()->route('department.manage_admin.index')->with('success', 'Akun pengelola berhasil diaktifkan!');
    }

    public function deactivate($id)
    {
        $admin = Admin::findOrFail($id);
        $admin->status = 'inactive';
        $admin->save();

        return redirect()->route('department.manage_admin.index')->with('success', 'Akun pengelola berhasil dinonaktifkan!');
    }

    public function updateStatus(Request $request, $id)
    {
        $admin = Admin::findOrFail($id);

        $admin->status = $request->input('status');
        $admin->save();

        return redirect()->route('department.manage_admin.index')->with('success', 'Status berhasil diperbarui.');
    }

    public function edit($id)
    {
        $admin = Admin::findOrFail($id);
        return response()->json($admin);
    }

    public function update(Request $request, $id)
    {
        $admin = Admin::findOrFail($id);

        $request->validate([
            'tourist_attraction' => [
                'required', 
                'string', 
                'max:255', 
                "unique:admins,tourist_attraction,{$id}"
            ],
            'name' => 'required|string|max:255',
            'email' => "required|email|unique:admins,email,{$id}"
        ]);

        $admin->update([
            'tourist_attraction' => $request->tourist_attraction,
            'name' => $request->name,
            'email' => $request->email
        ]);

        return redirect()->route('department.manage_admin.index')
            ->with('success', 'Akun pengelola berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $admin = Admin::findOrFail($id);
        $admin->delete();

        return response()->json(['success' => true]);
    }

}
