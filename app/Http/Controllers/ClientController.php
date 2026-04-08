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

    public function destroy(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'id' => ['required', 'integer', 'exists:clients,id'],
        ]);

        $client = Client::findOrFail($validated['id']);

        if ($user->role !== 'admin') {
            return redirect()->route('client.list');
        }

        $client->delete();

        return redirect()->route('clients.list');
    }

    public function edit($id)
    {
        $client = Client::find($id);
        $user = auth()->user();

        if ($user->role !== 'admin') {
            return redirect->route('clients.list');
        }

        return view('clients.edit', [
            "client" => $client,
        ]);
    }

    public function update(Request $request, $id)
    {
        $client = Client::findOrFail($id);
        $user = auth()->user();

        if ($user->role !== 'admin') {
            return redirect->route('clients.list');
        }
        
        $validated = $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'email'      => ['required', 'email'],
            'phone'      => ['required', 'string', 'max:20']
        ]);

        $client->update($validated);

        return redirect()->route('clients.list');
    }

    public function show($id)
    {
        $client = Client::find($id);
        $user = auth()->user();

        if ($user->role !== 'admin') {
            return redirect()->route('clients.list');
        }

        return view('clients.show', [
            "client" => $client,
        ]);
    }

    public function storeApi(Request $request)
    {
        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:clients,email'],
            'phone' => ['required', 'string', 'max:20'],
        ]);

        $client = Client::create($validated);

        return response()->json([
            'message' => 'Client ajouté avec succès.',
            'client'  => [
                'id'          => $client->id,
                'name'        => $client->name,
                'email'       => $client->email,
                'phone'       => $client->phone,
                'show_url'    => route('clients.show', $client->id),
                'edit_url'    => route('clients.edit', $client->id),
                'destroy_url' => route('clients.destroy'),
            ],
        ], 201);
    }
}
