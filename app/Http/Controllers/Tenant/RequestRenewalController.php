<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\RenewalRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RequestRenewalController extends Controller
{
    //
     public function request (String $id)
    {
        try{
            $new_request = new RenewalRequest();
            $new_request->tenant_id = $id;
            $new_request->room_id = Auth::user()->room_id;
            $new_request->status = "pending";
            $new_request->save();
            return redirect()->back()->with('success', 'Your request is submitted successfully, you will be notify via email');
        }catch (\Exception $e){
            return redirect()->back()->with('error', 'Request failed');
        }


    }
}
