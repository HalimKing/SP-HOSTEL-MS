<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    //
    public function index ()
    {
        $tenant = Auth::user();

        $payment = Payment::where('tenant_id', $tenant->id)->latest()->first();
         // Debugging line to check the payment data
        
        $payments = Payment::where('tenant_id', auth()->id())->orderBy('created_at', 'desc')->get();
        $remaining_days = round(\Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($tenant->rent_expiry_date), false));
        
        $renewal_request = $tenant->renewalRequest()->latest()->first();
        // dd($renewal_request);
        return view('tenant.dashboard', compact('tenant', 'renewal_request', 'remaining_days', 'payments', 'payment'));
    }
}
