<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\TicketSettingsService;
use Illuminate\Http\Request;

class TicketSettingsController extends Controller
{
    /**
     * Get current ticket settings.
     */
    public function getSettings()
    {
        return response()->json([
            'success' => true,
            'data' => TicketSettingsService::getAll(),
            'default_conditions' => TicketSettingsService::getDefaultConditions(),
            'default_footer' => TicketSettingsService::getDefaultFooterMessage(),
        ]);
    }

    /**
     * Update ticket conditions and footer message.
     */
    public function updateSettings(Request $request)
    {
        $request->validate([
            'conditions' => 'required|string|max:2000',
            'footer_message' => 'nullable|string|max:255',
        ]);

        $saved = TicketSettingsService::save([
            'conditions' => $request->input('conditions'),
            'footer_message' => $request->input('footer_message'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Conditions du ticket enregistrées avec succès.',
            'data' => $saved,
        ]);
    }
}
