<?php

namespace App\Http\Controllers;

use App\Models\Management;
use Illuminate\Http\Request;

class ManagementController extends Controller
{

   public function create()
{
    $managements = Management::all();
    $editManagement = null;

    if (request('edit')) {
        $editManagement = Management::find(request('edit'));
    }

    return view('management.create', compact('managements', 'editManagement'));
}

public function store(Request $request)
{
    // Validate the form data
    $request->validate([
        'rice_name'      => 'required|string|max:255',
        'category'       => 'required|string|max:255',
        'price_per_kilo' => 'required|numeric|min:0',
        'stock'          => 'required|integer|min:0',
    ]);

    // Create the record in the database
    Management::create($request->only(['rice_name', 'category', 'price_per_kilo', 'stock']));

    // Redirect back to the list with a success message
    return redirect()->route('management.create')->with('success', 'Rice added successfully.');
}

public function update(Request $request, $id)
{
    $request->validate([
        'rice_name'      => 'required|string|max:255',
        'category'       => 'required|string|max:255',
        'price_per_kilo' => 'required|numeric|min:0',
        'stock'          => 'required|integer|min:0',
    ]);

    $management = Management::findOrFail($id);
    $management->update($request->only(['rice_name', 'category', 'price_per_kilo', 'stock']));
    return redirect()->route('management.create')->with('success', 'Rice updated successfully.');
}

public function destroy($id)
{
    Management::findOrFail($id)->delete();
    return redirect()->route('management.create')->with('success', 'Rice deleted successfully.');
}
   
}
