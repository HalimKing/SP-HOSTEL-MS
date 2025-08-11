<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TenantPasswordResetController extends Controller
{
    //


    public function index()
    {
        // Logic to display tenant password reset form
        return view('admin.password.reset_password');
    }

    public function searchTenant(Request $request)
{
    $request->validate(['email' => 'required|email']);
    
    $tenant = Tenant::with('room')
        ->where('email', $request->email)
        ->first();
    
    if (!$tenant) {
        return response()->json([
            'success' => false,
            'message' => 'Tenant not found with that email address'
        ]);
    }
    
    return response()->json([
        'success' => true,
        'tenant' => $tenant
    ]);
}

public function resetPassword(Request $request)
{
    $request->validate([
        'tenant_id' => 'required|exists:tenants,id',
        'new_password' => 'required|min:8',
        'confirm_password' => 'required|same:new_password'
    ]);
    
    $tenant = Tenant::find($request->tenant_id);
    $tenant->password = Hash::make($request->new_password);
    $tenant->save();
    
    // Optional: Send email notification to tenant
    
    return response()->json([
        'success' => true,
        'message' => "Password for {$tenant->name} has been reset successfully"
    ]);
}
}
