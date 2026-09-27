<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DriverController extends Controller
{
    /**
     * Store a newly created delivery driver inside your database records.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'phone_number' => 'required|string|max:255',
            'plate_number' => 'required|string|max:255'
        ]);

        DB::transaction(function () use ($request) {
            // Step A: Create base user account profile
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'driver'
            ]);

            // Step B: Connect and save driver custom attributes
            Driver::create([
                'user_id' => $user->id,
                'phone_number' => $request->phone_number,
                'plate_number' => $request->plate_number,
                'daily_deliveries' => 0,
                'total_deliveries' => 0,
                'status' => 'inactive' // Defaults to Absent until manually set present
            ]);
        });

        return back()->with('success', 'Driver account registered successfully!');
    }

    /**
     * Update the driver details inside your database logs.
     */
    public function update(Request $request, $id)
    {
        $driver = Driver::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:255',
            'plate_number' => 'required|string|max:255'
        ]);

        DB::transaction(function () use ($request, $driver) {
            // Update the core account table name link
            $driver->user->update([
                'name' => $request->name
            ]);

            // Update driver custom fields
            $driver->update([
                'phone_number' => $request->phone_number,
                'plate_number' => $request->plate_number
            ]);
        });

        return back()->with('success', 'Driver details updated successfully!');
    }

    /**
     * Instant attendance toggle handler from your dashboard dropdown.
     */
    public function toggleStatus(Request $request, $id)
    {
        $driver = Driver::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:available,on_delivery,inactive'
        ]);

        $driver->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Driver attendance status updated!');
    }

    /**
     * Safely delete the courier account from your system logs entirely.
     */
    public function destroy($id)
    {
        $driver = Driver::findOrFail($id);
        
        DB::transaction(function () use ($driver) {
            // Clean up the main user table link which cascade-deletes the driver record safely
            if ($driver->user) {
                $driver->user->delete();
            } else {
                $driver->delete();
            }
        });

        return back()->with('success', 'Driver account removed permanently.');
    }
}
