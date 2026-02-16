<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Bus;
use App\Models\Route;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index() {
        $schedules = Schedule::with(['bus', 'route'])->get();
        return view('admin.schedules.index', compact('schedules'));
    }

    public function create() {
        $buses = Bus::all();
        $routes = Route::all();
        return view('admin.schedules.create', compact('buses', 'routes'));
    }

    public function store(Request $request) {
        $request->validate([
            'bus_id' => 'required|exists:buses,id',
            'route_id' => 'required|exists:routes,id',
            'departure_date' => 'required|date',
            'departure_time' => 'required',
            'operating_days' => 'required|string',
        ]);

        $schedule = new Schedule();
        $schedule->bus_id = $request->bus_id;
        $schedule->route_id = $request->route_id;
        $schedule->departure_date = $request->departure_date;
        $schedule->departure_time = $request->departure_time;
        $schedule->operating_days = $request->operating_days;
        $schedule->save();

        return redirect()->route('schedules.index')->with('success', 'Schedule created successfully.');
    }

    public function destroy(Request $request) {
        $id = $request->delete;
        Schedule::destroy($id);
        return redirect()->route('schedules.index')->with('success', 'Schedule deleted successfully.');
    }

    public function edit(Request $request) {
    $id = $request->edit;
    $schedules = Schedule::where('id', $id)->first();
    $buses = Bus::all();
    $routes = Route::all();

    return view('admin.schedules.edit', compact('schedules', 'buses', 'routes'));
}

public function update(Request $request) {
    $request->validate([
        'bus_id' => 'required|exists:buses,id',
        'route_id' => 'required|exists:routes,id',
        'departure_date' => 'required|date',
        'departure_time' => 'required',
        'operating_days' => 'required|string',
    ]);

    $id = $request->edit;
    $schedule = Schedule::where('id', $id)->first();

    if ($schedule) {
        $schedule->bus_id = $request->bus_id;
        $schedule->route_id = $request->route_id;
        $schedule->departure_date = $request->departure_date;
        $schedule->departure_time = $request->departure_time;
        $schedule->operating_days = $request->operating_days;
        $schedule->update();

        return redirect()->route('schedules.index')->with('success', 'Schedule updated successfully.');
    } else {
        return redirect()->route('schedules.index')->with('error', 'Schedule not found.');
    }
}

}