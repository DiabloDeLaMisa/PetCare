<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; // Для работы с файлами

class PetController extends Controller
{
    public function index()
    {
        $pets = Auth::user()->pets()->orderBy('name')->get();
        return view('pets.index', compact('pets'));
    }

    public function create()
    {
        return view('pets.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'species' => 'required|string|max:50',
            'breed' => 'required|string|max:50',
            'birth_date' => 'required|date|before_or_equal:today',
            'weight' => 'nullable|numeric|min:0|max:999.99',
            'color' => 'nullable|string|max:50',
            'is_sterilized' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        $validated['is_sterilized'] = $request->boolean('is_sterilized');

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('pets', 'public');
            $validated['image'] = $path;
        }

        $request->user()->pets()->create($validated);

        return redirect()->route('pets.index')->with('success', 'Питомец успешно добавлен!');
    }

    public function show(Pet $pet)
    {
        if ($pet->user_id !== Auth::id()) abort(403);
        
        $pet->load([
            'healthRecords' => function($query) { $query->orderBy('record_date', 'desc'); }, 
            'careSchedules' => function($query) { $query->orderBy('task_time', 'asc'); }
        ]);

        return view('pets.show', compact('pet'));
    }

    // --- НОВЫЕ МЕТОДЫ ---

    public function edit(Pet $pet)
    {
        if ($pet->user_id !== Auth::id()) abort(403);
        return view('pets.edit', compact('pet'));
    }

    public function update(Request $request, Pet $pet)
    {
        if ($pet->user_id !== Auth::id()) abort(403);

        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'species' => 'required|string|max:50',
            'breed' => 'required|string|max:50',
            'birth_date' => 'required|date|before_or_equal:today',
            'weight' => 'nullable|numeric|min:0|max:999.99',
            'color' => 'nullable|string|max:50',
            'is_sterilized' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        $validated['is_sterilized'] = $request->boolean('is_sterilized');

        if ($request->hasFile('image')) {
            // Удаляем старое фото, если оно есть
            if ($pet->image) {
                Storage::disk('public')->delete($pet->image);
            }
            $path = $request->file('image')->store('pets', 'public');
            $validated['image'] = $path;
        }

        $pet->update($validated);

        return redirect()->route('pets.index')->with('success', 'Данные питомца обновлены!');
    }

    public function destroy(Pet $pet)
    {
        if ($pet->user_id !== Auth::id()) abort(403);

        // Удаляем фото при удалении питомца
        if ($pet->image) {
            Storage::disk('public')->delete($pet->image);
        }
        
        $pet->delete();

        return redirect()->route('pets.index')->with('success', 'Питомец удален.');
    }
}