<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AiModel;
use App\Models\AiProvider;

class ChatController extends Controller
{
    public function index()
    {
        // Get active models grouped by provider
        $providers = AiProvider::where('is_active', true)
            ->with(['aiModels' => function ($query) {
                $query->where('is_active', true);
            }])
            ->get();
            
        return view('chat', compact('providers'));
    }

    public function send(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'model_id' => 'required|exists:ai_models,id'
        ]);

        $model = AiModel::with('provider')->findOrFail($request->model_id);
        
        // Mocking an AI response for the prototype.
        // In a real scenario, we'd use Http::post() to $model->provider->identifier API 
        // with the $model->identifier payload.
        $reply = "Esta es una respuesta simulada utilizando el modelo: " . $model->name . " del proveedor " . $model->provider->name . ". Has dicho: '" . $request->message . "'";

        return response()->json([
            'reply' => $reply
        ]);
    }
}
