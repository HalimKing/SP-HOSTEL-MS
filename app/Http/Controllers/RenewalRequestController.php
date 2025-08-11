<?php

namespace App\Http\Controllers;

use App\Models\RenewalRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RenewalRequestController extends Controller
{
    //
    public function index()
    {
        // Logic to display renewal requests
        $renewalRequests = RenewalRequest::all();
        return view('admin.renewal_request.index', compact('renewalRequests'));
    }
    public function updateStatus(Request $request, RenewalRequest $renewalRequest)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected'
        ]); 
        DB::transaction(function () use ($renewalRequest, $validated) {
            // Update the renewal request status
            $renewalRequest->update(['status' => $validated['status']]);

        });
        
        return response()->json([
            'success' => true,  
            'message' => 'Status updated successfully'
        ]);
    }


    /**
     * Handle bulk update of renewal request statuses.
     */
    // This method allows the admin to update the status of multiple renewal requests at once.
    // It validates the request, ensuring that the IDs provided exist in the database and that the status is one of the allowed values.
    // The method uses a database transaction to ensure that all updates are applied atomically, meaning either all updates succeed or none do.
    // After the update, it returns a JSON response indicating success.
     /* @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    // This method allows the admin to update the status of multiple renewal requests at once.
    public function bulkUpdateStatus(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:renewal_requests,id',
            'status' => 'required|in:pending,approved,rejected'
        ]);

        DB::transaction(function () use ($validated) {
            RenewalRequest::whereIn('id', $validated['ids'])
                ->update(['status' => $validated['status']]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Bulk status update completed successfully'
        ]);
    }
    
    /**
     * Handle AJAX requests for renewal requests.
     * This method allows filtering, searching, and pagination of renewal requests.
     * It returns a JSON response with the filtered data.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    // This method allows filtering, searching, and pagination of renewal requests.
    // It accepts various parameters like search term, status, date range, and sorting options.
    // The method constructs a query based on the provided parameters and returns a paginated JSON response
   public function ajax(Request $request)
    {
        $query = RenewalRequest::with(['tenant', 'room'])
            ->when($request->search, function($q) use ($request) {
                $q->whereHas('tenant', function($q) use ($request) {
                    $q->where('name', 'like', '%'.$request->search.'%');
                })
                ->orWhereHas('room', function($q) use ($request) {
                    $q->where('name', 'like', '%'.$request->search.'%');
                });
            })
            ->when($request->status, function($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->when($request->date_from, function($q) use ($request) {
                $q->whereDate('created_at', '>=', $request->date_from);
            })
            ->when($request->date_to, function($q) use ($request) {
                $q->whereDate('created_at', '<=', $request->date_to);
            });

        // Apply sorting
        if ($request->sort_column && $request->sort_direction) {
            $query->orderBy($request->sort_column, $request->sort_direction);
        } else {
            $query->latest();
        }

        $renewalRequests = $query->paginate($request->per_page ?? 10);

        return response()->json([
            'data' => $renewalRequests->items(),
            'current_page' => $renewalRequests->currentPage(),
            'last_page' => $renewalRequests->lastPage(),
            'per_page' => $renewalRequests->perPage(),
            'total' => $renewalRequests->total(),
            'from' => $renewalRequests->firstItem(),
            'to' => $renewalRequests->lastItem(),
            'links' => $renewalRequests->links()->toHtml(),
        ]);
    }
}
