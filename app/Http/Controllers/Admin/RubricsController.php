<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\RubricsService;
use Illuminate\Http\Request;

class RubricsController extends Controller
{
    public function __construct(private RubricsService $rubricsService)
    {
    }

    /**
     * Display admin dictionary/rubrics interface.
     */
    public function index()
    {
        $rubrics = $this->rubricsService->getAll(false);

        return view('admin.rubrics.index', [
            'colors' => $rubrics['colors'],
            'defects' => $rubrics['defects'],
            'stains' => $rubrics['stains'],
            'patterns' => $rubrics['patterns'],
        ]);
    }

    /**
     * Update a dictionary/rubric list.
     */
    public function saveRubric(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string|in:colors,defects,stains,patterns',
            'items' => 'nullable|array',
            'items.*' => 'required|string|max:100',
        ]);

        $type = $validated['type'];

        try {
            $this->rubricsService->saveRubric($type, $validated['items'] ?? []);

            return redirect()
                ->route('admin.rubrics.index', ['tab' => $type])
                ->with('success', 'La rubrique a été mise à jour avec succès.');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.rubrics.index', ['tab' => $type])
                ->withErrors(['error' => 'Erreur lors de la sauvegarde : ' . $e->getMessage()]);
        }
    }
}
