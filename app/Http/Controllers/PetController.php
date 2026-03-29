<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;

class PetController extends Controller
{
    public function home() {
        return view('home');
    }

    public function index() {
        $pets = Pet::all();
        return view('pets.index', compact('pets'));
    }

    public function show(Pet $pet) {
        return view('pets.show', compact('pet'));
    }

    public function create() {
        return view('pets.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'type' => 'required|string|max:255',
        'age' => 'required|integer',
    ]);

    $pet = new Pet();
    $pet->name = $request->name;
    $pet->type = $request->type;
    $pet->age = $request->age;
    $pet->save();

    return redirect()->route('pets.index')->with('success', 'Pet added successfully!');
}


    public function edit(Pet $pet) {
        return view('pets.edit', compact('pet'));
    }

    public function update(Request $request, Pet $pet) {
        $request->validate([
            'name' => 'required',
            'type' => 'required',
            'age' => 'required|integer',
        ]);

        $pet->update($request->all());
        return redirect()->route('pets.index')->with('success','Pet updated successfully!');
    }

    public function destroy(Pet $pet) {
        $pet->delete();
        return redirect()->route('pets.index')->with('success','Pet deleted successfully!');
    }

    public function about() {
        return view('about');
    }

    public function apply(Pet $pet) {
        $pet->status = 'Adopted';
        $pet->save();

        return redirect()->route('pets.index')->with('success', 'You applied to adopt '.$pet->name.'!');
    }
}
