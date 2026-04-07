<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index() 
    {
        $clients = Client::all();
        return view('clients.list', [
                "clients" => $clients
            ]);
    }

    public function api_index()
    {
        $clients = Client::all();
        return response()->json($clients);
    }

    public function api_destroy(Request $request)
    {
        $user = auth()->user();

        $clientId = $request->input('id');

        if (!$clientId || !\App\Models\Client::where('id', $clientId)->exists()) {
            return response()->json(['message' => 'Client introuvable'], 404);
        }

        if ($user->role !== 'admin') {
            return response()->json(['message' => 'Action non autorisée'], 403);
        }

        $client = \App\Models\Client::findOrFail($clientId);
        $client->delete();

        return response()->json(['message' => 'Client supprimé avec succès'], 200);
    }
}
