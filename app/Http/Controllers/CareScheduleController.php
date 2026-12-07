<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\CareSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CareScheduleController extends Controller
{
    public function store(Request $request, Pet $pet)
    {
        if ($pet->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'task_type' => 'required|string|max:50',
            'task_time' => 'required|date_format:H:i',
            'frequency' => 'required|string|max:50',
        ]);

        $pet->careSchedules()->create($validated);

        return back()->with('success', 'Задача по уходу добавлена!');
    }
 public function toggle(Pet $pet, CareSchedule $schedule){
  abort_unless($pet->user_id===auth()->id() && $schedule->pet_id===$pet->id,403);
  $schedule->update(['is_completed'=>!$schedule->is_completed]); return back()->with('success','Статус обновлён');
 }
 public function destroy(Pet $pet, CareSchedule $schedule){
  abort_unless($pet->user_id===auth()->id() && $schedule->pet_id===$pet->id,403);
  $schedule->delete(); return back()->with('success','Задача удалена');
 }
}