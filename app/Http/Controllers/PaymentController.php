<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\PaystackService;
use Carbon\Carbon;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    //
    protected $paystack;


       public function index ()
    {
        
        return view('tenant.pay_rent');
    }

    public function __construct(PaystackService $paystack)
    {
        $this->paystack = $paystack;
    }

    public function initialize(Request $request)
    {
        $response = $this->paystack->initializeTransaction([
            'email' => auth()->user()->email,
            'amount' => $request->amount * 100, // in kobo
            'reference' => 'HST' . uniqid(),
            'callback_url' => route('payment.callback'),
            'metadata' => [
                'user_id' => auth()->id(),
                'purpose' => 'Hostel Payment'
            ]
        ]);

        return redirect($response['data']['authorization_url']);
    }

    public function callback(Request $request)
    {
        $response = $this->paystack->verifyTransaction($request->reference);
        $transaction = $response['data'];

        if ($response['status'] && $response['data']['status'] === 'success') {
            // Payment successful
            // dd($response); // Debugging line to check the response data

            // update tenant's rent expiry date
            try{
                $tenant = auth()->user();
                $tenant->prev_rent_expiry_date = $tenant->rent_expiry_date;
                $tenant->rent_expiry_date = Carbon::parse($tenant->rent_expiry_date)->addYear(); // Add 1 year to the current date();
                $tenant->save();
            $payment = Payment::create([
                'tenant_id' => auth()->id(),
                'room_id' => auth()->user()->room_id, // Assuming the tenant has a room_id
                'reference' => $transaction['reference'],
                'transaction_id' => $transaction['id'],
                'amount' => $transaction['amount'] / 100, // Convert from kobo to Naira
                'fees' => $transaction['fees'] / 100 ?? null,
                'currency' => $transaction['currency'],
                'payment_method' => $transaction['channel'] ?? null,
                'channel' => $transaction['channel'] ?? null,
                'ip_address' => $transaction['ip_address'] ?? null,
                'purpose' => $transaction['metadata']['purpose'] ?? 'unknown',
                'description' => $transaction['metadata']['description'] ?? null,
                'status' => $transaction['status'],
                'gateway_response' => $transaction['gateway_response'],
                'verified' => true,
                'authorization_code' => $transaction['authorization']['authorization_code'] ?? null,
                'card_type' => $transaction['authorization']['card_type'] ?? null,
                'last4' => $transaction['authorization']['last4'] ?? null,
                'bank' => $transaction['authorization']['bank'] ?? null,
                'account_name' => $transaction['authorization']['account_name'] ?? null,
                'paid_at' => now(),
            ]);
                return redirect()->route('tenant.dashboard')->with('success', 'Payment successful! Your transaction reference is: ' . $response['data']['reference']);
            } catch (\Exception $e) {
                return redirect()->route('payment.failed')->with('error', 'Error processing payment: ' . $e->getMessage());
            }
        }

        return redirect()->route('payment.failed');
    }
}
