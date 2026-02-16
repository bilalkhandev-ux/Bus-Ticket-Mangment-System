<?php

namespace App\Http\Controllers;

use App\Models\Route;
use Illuminate\Http\Request;

class RouteController extends Controller
{
    public function index() {
        $routes = Route::all();
        return view('admin.routes.index', compact('routes'));
    }

    public function create() {
        return view('admin.routes.create');
    }

    public function store(Request $request) {
        $request->validate([
            'from' => 'required|string|max:255',
            'to' => 'required|string|max:255',
            'distance' => 'required|integer|min:1',
            'stops' => 'required|string',
        ]);

        $route = new Route();
        $route->from = $request->from;
        $route->to = $request->to;
        $route->distance = $request->distance;
        $route->stops = $request->stops;
        $route->save();

        return redirect()->route('routes.index')->with('success', 'Route added successfully.');
    }

    public function destroy(Request $request) {
        $id = $request->delete;
        Route::destroy($id);
        return redirect()->route('routes.index')->with('success', 'Route deleted successfully.');
    }

    public function edit(Request $request) {
        $id = $request->edit;
        $routedata = Route::where('id', $id)->first();
        return view('admin.routes.edit', compact('routedata'));
    }

    public function update(Request $request) {
        $request->validate([
            'from' => 'required|string|max:255',
            'to' => 'required|string|max:255',
            'distance' => 'required|integer|min:1',
            'stops' => 'required|string',
        ]);

        $id = $request->edit;
        $route = Route::where('id', $id)->first();

        if ($route !== null) {
            $route->from = $request->from;
            $route->to = $request->to;
            $route->distance = $request->distance;
            $route->stops = $request->stops;
            $route->update();
            $route->save();

            return redirect()->route('routes.index')->with('success', 'Route updated successfully.');
        } else {
            return redirect()->route('routes.index')->with('error', 'Route not found.');
        }
    }
}