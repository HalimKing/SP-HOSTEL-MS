<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    //
    public function index ()
    {
        $tenant = Auth::user();
        

        $remaining_days = round(\Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($tenant->rent_expiry_date), false));
        
        $renewal_request = $tenant->renewalRequest()->latest()->first();
        // dd($renewal_request);
        return view('tenant.dashboard', compact('tenant', 'renewal_request', 'remaining_days'));
    }
}
