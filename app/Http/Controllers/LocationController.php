<?php

namespace App\Http\Controllers;

use App\Models\location;
use App\Models\Location as ModelsLocation;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $location = location::orderBy('id','desc')->paginate(10);

        return View('location.index',compact('location'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return View('location.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'location_name' => 'required|unique:locations,location_name'
        ]);
        Location::create($validatedData);

        return redirect()->route('location.index')->with('succes','New location added');
    }

    /**
     * Display the specified resource.
     */
    public function show(location $location)
    {
        return view('location.show', compact('location'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(location $location)
    {
        return view('location.edit', compact('location'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, location $location)
    {
        $validatedData =$request->validate([
            'location_name'=>'required|unique:location,location_name'
        ]);

        $location->update($validatedData);

        return redirect()->route('location,index') ->with('success','update berhasil');
        
     }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(location $location)
    {
        $location->delete();
        return redirect()->route('location.index')->with('success','berhasil menghapus');
    }
}
