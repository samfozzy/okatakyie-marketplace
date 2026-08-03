<?php

namespace App\Http\Controllers;

use App\Services\Agent\OhemaaAgent;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    /** One endpoint, four personas — Ohemaa adapts to the authenticated role. */
    public function chat(Request $request, OhemaaAgent $ohemaa)
    {
        $data = $request->validate([
            'message' => 'required|string|max:2000',
            'history' => 'array|max:20',
        ]);

        return response()->json($ohemaa->chat(
            $data['message'],
            $data['history'] ?? [],
            $request->user()->role,
            $request->user()->id,
        ));
    }
}
