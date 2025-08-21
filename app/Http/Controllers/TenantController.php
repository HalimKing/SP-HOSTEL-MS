<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Room;
use App\Models\Tenant;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

use Barryvdh\DomPDF\Facade\Pdf;

class TenantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
         // Debugging line to check the expiry date
        $perPage = request()->get('per_page', 5); 
        $tenants = Tenant::paginate($perPage); // Fetch all tenants with their associated room
        // dd($tenants); // Debugging line to check the tenants data
        return view('admin.tenant.index', compact('tenants'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $countries = $this->getCountries();
        $rooms = Room::where('status', 'available')->get(); // Assuming you have a Room model to fetch available rooms
        return view('admin.tenant.create', compact('countries', 'rooms'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'nickname' => 'nullable|string|max:255',
            'gender' => 'nullable|string|in:male,female,other',
            'room_id' => 'nullable|exists:rooms,id',
            'phone' => 'nullable|string|max:255,unique:tenants,phone',
            'alt_phone' => 'nullable|string|max:255,unique:tenants,alt_phone',
            'email' => 'nullable|string|email|max:255,unique:tenants,email',
            'country' => 'nullable|string|max:255',
            'region' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'gps_address' => 'nullable|string|max:255',
            'guardian_name' => 'nullable|string|max:255',
            'guardian_relation' => 'nullable|string|max:255',
            'guardian_gender' => 'nullable|string|in:male,female,other',
            'guardian_phone' => 'nullable|string|max:255',
            'guardian_alt_phone' => 'nullable|string|max:255',
          
        ]);

         DB::beginTransaction();
        try {
            // Create the tenant
            $password = Hash::make('password@2025'); // Default password, you can change this logic as needed
            $validatedData['password'] = $password; // Add password to validated data
            $expiryDate = Carbon::now()->addYear(); // Assuming you want to set the expiry date to one year from now
            $validatedData['rent_expiry_date'] = $expiryDate->format('Y-m-d'); // Add the expiry date to the validated data
            // dd($validatedData);
            // Tenant::create($validatedData);
            $tenant = new Tenant();
            $tenant->user_id = auth()->id(); // Assuming you want to associate the tenant with the authenticated user
            $tenant->name = $request->name;
            $tenant->nickname = $request->nickname;
            $tenant->gender = $request->gender;
            $tenant->room_id = $request->room_id;
            $tenant->phone = $request->phone;
            $tenant->alt_phone = $request->alt_phone;
            $tenant->email = $request->email;
            $tenant->password = $validatedData['password']; // Set the password
            $tenant->rent_expiry_date = $expiryDate; // Set the expiry date
            // Set other tenant details
            $tenant->country = $request->country;
            $tenant->region = $request->region;
            $tenant->state = $request->state;
            $tenant->city = $request->city;
            $tenant->gps_address = $request->gps_address;
            $tenant->guardian_name = $request->guardian_name;
            $tenant->guardian_relation = $request->guardian_relation;
            $tenant->guardian_gender = $request->guardian_gender;
            $tenant->guardian_phone = $request->guardian_phone;
            $tenant->guardian_alt_phone = $request->guardian_alt_phone;
            $tenant->save();
            // Update room status if needed
            $room = Room::find($validatedData['room_id']);
            if ($room) {
                $room->status = 'occupied'; // Assuming you have a status field in the Room model
                $room->save();
            }

            DB::commit();

            if ($request->action === 'save_and_add') {
                return redirect()->route('tenants.create')->with('success', 'Tenant created successfully!');
            }

            return redirect()->route('tenants.index')->with('success', 'Tenant created successfully!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error creating tenant: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        // dd($id); // Debugging line to check the tenant ID
        // dd($tenant); // Debugging line to check the tenant data
        try {
            $tenant = Tenant::findOrFail($id);
            return view('admin.tenant.show', compact('tenant'));
        } catch (\Exception $e) {
            return redirect()->route('tenants.index')->with('error', 'Tenant not found.' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        try {
            $tenant = Tenant::findOrFail($id);
            $countries = $this->getCountries();
            $rooms = Room::all(); // Fetch all available rooms
        } catch (\Exception $e) {
            return redirect()->route('tenants.index')->with('error', 'Tenant not found.');
        }

        return view('admin.tenant.edit', compact('tenant', 'countries', 'rooms'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'nickname' => 'nullable|string|max:255',
            'gender' => 'required|in:male,female,other',
            'room_id' => 'required|exists:rooms,id',
            'phone' => 'required|string|max:20,unique:tenants,phone,' . $id,
            'alt_phone' => 'nullable|string|max:20,unique:tenants,alt_phone,' . $id,
            'email' => 'nullable|email|max:255,unique:tenants,email,' . $id,
            'country' => 'required|string|max:255',
            'region' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'gps_address' => 'nullable|string|max:255',
            'guardian_name' => 'required|string|max:255',
            'guardian_relation' => 'required|string|max:255',
            'guardian_gender' => 'required|in:male,female,other',
            'guardian_phone' => 'required|string|max:20',
            'guardian_alt_phone' => 'nullable|string|max:20',
        ]);

       
        DB::beginTransaction();
        
        try {
            $tenant = Tenant::findOrFail($id);
            // Update the tenant with validated data
            $tenant->update($validatedData);
            
            DB::commit();
            
            return redirect()->route('tenants.index')->with('success', 'Tenant updated successfully!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to update tenant. Please try again.');
        }
    
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $tenant = Tenant::findOrFail($id);
        $room = Room::find($tenant->room_id);
        if ($room) {
            $room->status = 'available';
            $room->save();
        }
        $tenant->delete();
        return redirect()->route('tenants.index')->with('success', 'Tenant deleted successfully.');
    }

    /**
     * Get the list of countries.
     *
     * @return array
     */
    protected function getCountries()
    {
        // Example list of countries, replace with your actual data source as needed
        $countries = Country::pluck('name', 'id')->toArray(); // Fetching from the database, the pluck method retrieves the names of all countries
        // dd($countries); // Debugging line to check the countries array
        return $countries;
    }

    public function bulkDelete(Request $request)
    {
        $tenantId = explode(',', $request->input('ids', ''));
        // dd($tenantId);
        if (empty($tenantId)) {
            return redirect()->route('tenants.index')->with('error', 'No tenants selected for deletion.');
        }

        try {
            Tenant::whereIn('id', $tenantId)->delete();
            return redirect()->route('tenants.index')->with('success', 'Selected tenants deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('tenants.index')->with('error', 'An error occurred while deleting the tenants.');
        }
    }


    public function pdfDownload($id)
{
    $tenant = Tenant::with('room')->findOrFail($id);
    $pdf = Pdf::loadView('pdfs.tenant_download', compact('tenant'));
    return $pdf->download('tenant-'.$tenant->id.'-details.pdf');
}
}
