<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\Project;
use App\Models\User;

class TicketController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') 
        {
            return view('tickets.list', [
                "tickets" => Ticket::with(['client', 'project'])->get()
            ]);
        }
        else
        {
            return view('tickets.list', [
                "tickets" => $user->tickets()->with(['client', 'project'])->get()
            ]);
        }
    }

    public function destroy(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'id' => ['required', 'integer', 'exists:tickets,id'],
        ]);

        $ticket = Ticket::findOrFail($validated['id']);

        if ($user->role !== 'admin' && !$ticket->users->contains($user->id)) {
            return redirect()->route('tickets.list');
        }

        $ticket->delete();

        return redirect()->route('tickets.list');
    }

    public function show($id)
    {
        $ticket = Ticket::find($id);
        $user = auth()->user();

        if ($user->role !== 'admin' && !$ticket->users->contains($user->id)) {
            return redirect()->route('tickets.list');
        }

        return view('tickets.show', [
            "ticket" => $ticket,
        ]);
    }

    public function timeUpdate(Request $request, $id)
    {

        $ticket = Ticket::find($id);
        $user = auth()->user();

        if ($user->role !== 'admin' && !$ticket->users->contains($user->id)) {
            return redirect()->route('tickets.list');
        }

        $validated = $request->validate([
            'hours_spent' => ['required', 'numeric'],
        ]);

        $ticket->increment('time_spent', $validated['hours_spent']);

        return redirect()->back();
    }

    public function updateStatus(Request $request, $id)
    {
        $ticket = Ticket::find($id);
        $user = auth()->user();

        if ($user->role !== 'admin' && !$ticket->users->contains($user->id)) {
            return redirect()->route('tickets.list');
        }

        
        $validated = $request->validate([
            'status' => ['required', 'in:waiting,in progress,finished'],
        ]);

        $ticket->update(['status' => $validated['status']]);

        return redirect()->back();
    }

    public function edit($id)
    {
        $ticket = Ticket::find($id);
        $user = auth()->user();

        if ($user->role !== 'admin' && !$ticket->users->id->contains($user->id)) {
            return redirect->route('tickets.list');
        }

        $project_members = $ticket->project->users;

        return view('tickets.edit', [
            "ticket" => $ticket,
            "project_members" => $project_members
        ]);
    }

    public function update(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);
        $user = auth()->user();

        if ($user->role !== 'admin' && !$ticket->users->id->contains($user->id)) {
            return redirect->route('tickets.list');
        }
        
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'priority' => ['required', 'in:normal,urgent'],
            'type' => ['required', 'in:included,billable'],
            'users' => ['nullable', 'array'], 
            'users.*' => ['exists:users,id'],
        ]);

        $ticket->update($validated);

        $ticket->users()->sync($request->input('users', []));

        return redirect()->route('tickets.show', $ticket->id);
    }

    public function create() 
    {
        $user = auth()->user();
        $projects = ($user->role === 'admin') ? Project::get() : $user->projects()->get();

        return view('tickets.create', [
            "projects" => $projects
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id'  => ['required', 'exists:projects,id'],
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'priority'    => ['required', 'in:normal,urgent'],
            'type'        => ['required', 'in:included,billable'],
        ]);

        // On récupère le projet pour avoir le client_id automatiquement
        $project = Project::findOrFail($validated['project_id']);
        
        $ticket = Ticket::create([
            'project_id'  => $validated['project_id'],
            'client_id'   => $project->client_id,
            'name'        => $validated['name'],
            'description' => $validated['description'],
            'priority'    => $validated['priority'],
            'type'        => $validated['type'],
            'status'      => 'waiting',
        ]);

        $ticket->users()->attach(auth()->id());

        return redirect()->route('tickets.show', $ticket->id);
    }
}
