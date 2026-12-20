<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StaffLeave;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffLeaveController extends Controller
{
    /**
     * Store a newly created staff leave / absence entry.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'type' => 'required|string|max:80',
            'custom_type' => 'nullable|string|max:80',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'days_count' => 'nullable|numeric|min:0.5|max:366',
            'notes' => 'nullable|string|max:500',
        ]);

        if ($validated['type'] === '__custom__') {
            $validated['type'] = !empty($validated['custom_type']) ? trim($validated['custom_type']) : 'Autre absence';
        }
        unset($validated['custom_type']);

        if (empty($validated['days_count'])) {
            $start = Carbon::parse($validated['start_date'])->startOfDay();
            $end = Carbon::parse($validated['end_date'])->startOfDay();
            $validated['days_count'] = $start->diffInDays($end) + 1;
        }

        $validated['recorded_by'] = Auth::id();

        $leave = StaffLeave::create($validated);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Congé / absence enregistré avec succès.',
                'leave' => $leave->load(['user', 'recorder']),
            ]);
        }

        $userName = $leave->user ? $leave->user->name : 'Employé';

        return redirect()->back()->with('success', "{$leave->type} ({$leave->days_count} j) enregistré pour {$userName}.");
    }

    /**
     * Remove the specified staff leave entry.
     */
    public function destroy(Request $request, $id)
    {
        $leave = StaffLeave::findOrFail($id);
        $type = $leave->type;
        $userName = $leave->user ? $leave->user->name : '';

        $leave->delete();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Entrée supprimée avec succès.',
            ]);
        }

        return redirect()->back()->with('success', "{$type}" . ($userName ? " ({$userName})" : '') . " supprimé avec succès.");
    }
}
