<?php

namespace App\Http\Controllers;

use App\Models\Designation;
use Illuminate\Http\Request;

class DesignationController extends Controller
{
    public function index()
    {
        $designations = Designation::latest()->get();
        return view('admin.designations.index', compact('designations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:designations',
        ]);

        Designation::create(['name' => $request->name]);

        return redirect()->back()->with('success', 'Designation added successfully!');
    }
}