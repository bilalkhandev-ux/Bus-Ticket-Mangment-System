<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use Illuminate\Http\Request;

class BusController extends Controller
{
    public function index() {
        $buses = Bus::all();
        return view('admin.buses.index', compact('buses'));
    }

    public function create() {
        return view('admin.buses.create');
    }

    public function store(Request $request) {
        $request->validate([
            'bus_number' => 'required|unique:buses',
            'bus_name' => 'required',
            'type' => 'required',
            'capacity' => 'required|integer|min:1'
        ]);

            $bus = new Bus();
            $bus->bus_number = $request->bus_number;
            $bus->bus_name = $request->bus_name;
            $bus->type = $request->type;
            $bus->capacity = $request->capacity;
            $bus->save();

            return redirect()->route('buses.index')->with('success', 'Bus added successfully.');

    }

        public function destroy(Request $request){
            $id= $request->delete;            
            Bus::destroy($id);
            return redirect()->route('buses.index')->with('success', 'Bus deleted successfully.');
        }

        public function edit(Request $request){
            $id = $request->edit;
            $busdata = Bus::where('id',$id)->first();
            return view('admin.buses.edit',compact('busdata'));
        }

        public function update(Request $request)
        {
            $request->validate([
                'bus_number' => 'required',
                'bus_name' => 'required',
                'type' => 'required',
                'capacity' => 'required|integer|min:1'
            ]);
            $id = $request->edit;
            $bus = Bus::where('id', $id)->first();
        if ($bus !== null) {
            $bus->bus_number = $request->input('bus_number');
            $bus->bus_name = $request->input('bus_name');
            $bus->type = $request->input('type');
            $bus->capacity = $request->input('capacity');
            $bus->update();
            $bus->save();

            return redirect()->route('buses.index')->with('success', 'Bus updated successfully');
        } else {
            return redirect()->route('buses.index')->with('error', 'Bus not found');
        }
    }


}