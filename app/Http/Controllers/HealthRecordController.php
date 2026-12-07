<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\HealthRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HealthRecordController extends Controller
{
    public function store(Request $request, Pet $pet)
    {
        if ($pet->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'record_date' => 'required|date|before_or_equal:today',
            'record_type' => 'required|string|max:50',
            'description' => 'required|string',
        ]);

        $pet->healthRecords()->create($validated);

        return back()->with('success', 'Запись в дневник здоровья добавлена!');
    }
 public function destroy(Pet $pet, HealthRecord $record){
  abort_unless($pet->user_id===auth()->id() && $record->pet_id===$pet->id,403);
  $record->delete(); return back()->with('success','Запись удалена');
 }
}