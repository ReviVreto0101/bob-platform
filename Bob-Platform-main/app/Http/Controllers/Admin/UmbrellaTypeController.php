<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UmbrellaType;

class UmbrellaTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $umbrellaTypes = UmbrellaType::all();
        return view('admin.umbrella_types.index', compact('umbrellaTypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.umbrella_types.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();  
            $request->image->move(public_path('images'), $imageName);
            $validated['image'] = $imageName;
        }

        UmbrellaType::create($validated);

        $notify[] = ["success", "Tipi i ri i cadres u krijua me sukses'"];
        return redirect()->route('admin.umbrella_types.index')->withNotify($notify);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $umbrellaType = UmbrellaType::findOrFail($id);
        return view('admin.umbrella_types.show', compact('umbrellaType'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $umbrellaType = UmbrellaType::findOrFail($id);
        return view('admin.umbrella_types.edit', compact('umbrellaType'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $umbrellaType = UmbrellaType::findOrFail($id);

        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();  
            $request->image->move(public_path('images'), $imageName);
            $validated['image'] = $imageName;
        } else {
            $validated['image'] = $umbrellaType->image;
        }

        $umbrellaType->update($validated);

        $notify[] = ["success", "Tipi i cadres u perditesua me sukses'"];

        return redirect()->route('admin.umbrella_types.index')->withNotify($notify);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $umbrellaType = UmbrellaType::findOrFail($id);
        if ($umbrellaType->image) {
            // Delete the image file
            unlink(public_path('images').'/'.$umbrellaType->image);
        }
        $umbrellaType->delete();

        $notify[] = ["success", "Tipi i cadres u fshi me sukses'"];

        return redirect()->route('admin.umbrella_types.index')->withNotify($notify);
        
    }
}
