<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $perPage = request()->get('per_page', 5); // Get the number of items per page from the request, default to 5
        $rooms = Room::paginate($perPage); // Fetch rooms with pagination
        // dd($rooms); // Debugging line to check the rooms data
        return view('admin.rooms.index', compact('rooms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.rooms.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);
        // Logic to store the room data
        if ($request->has('create_and_add')) {
            // Logic to create and add another room
            Room::create([
                'name' => $request->name,
                'price' => $request->price,
            ]);
            return redirect()->route('rooms.create')->with('success', 'Room created successfully. You can add another one.');
        }
        Room::create([
            'name' => $request->name,
            'price' => $request->price,
        ]);
        return redirect()->route('rooms.index')->with('success', 'Room created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $room = Room::findOrFail($id);
        return view('admin.rooms.edit', compact('room'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(String $id)
    {
        //
        try {
            $room = Room::findOrFail($id);
        } catch (\Exception $e) {
            return redirect()->route('rooms.index')->with('error', 'Room not found.');
        }
        // If the room is found, return the edit view
        if (!$room) {
            return redirect()->route('rooms.index')->with('error', 'Room not found.');
        }
        // Return the edit view with the room data
        return view('rooms.edit', compact('room'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);
        $room = Room::findOrFail($id);
        $room->update([
            'name' => $request->name,
            'price' => $request->price,
        ]);
        return redirect()->route('rooms.index')->with('success', 'Room updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        try{
            $room = Room::findOrFail($id);
            $room->delete();
            return redirect()->route('rooms.index')->with('success', 'Room deleted successfully.');
        } catch(\Exception $e){
            return redirect()->route('rooms.index')->with('error', 'Room could not be deleted. It may have tenants assigned to it.');
        }
    }

    public function bulkDelete(Request $request)
    {
        $roomIds = explode(',', $request->input('ids', ''));
        // dd($roomIds);
        if (empty($roomIds)) {
            return redirect()->route('rooms.index')->with('error', 'No rooms selected for deletion.');
        }

        try {
            Room::whereIn('id', $roomIds)->delete();
            return redirect()->route('rooms.index')->with('success', 'Selected rooms deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('rooms.index')->with('error', 'An error occurred while deleting the rooms.');
        }
    }
}
