<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Client;
use App\Models\User;


class ProjectController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') 
        {
            return view('projects.list', [
                "projects" => Project::with(['client', 'tickets'])->get()
            ]);
        }
        else
        {
            return view('projects.list', [
                "projects" => $user->projects()->with(['client', 'tickets'])->get()
            ]);
        }
    }

    public function destroy(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'id' => ['required', 'integer', 'exists:projects,id'],
        ]);

        $project = Project::findOrFail($validated['id']);

        if ($user->role !== 'admin' && !$project->users->contains($user->id)) {
            return redirect()->route('project.list');
        }

        $project->delete();

        return redirect()->route('projects.list');
    }

    public function create() 
    {
        $user = auth()->user();
        $clients = Client::get();
        $users = User::get();

        return view('projects.create', [
            "clients" => $clients,
            "users" => $users
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id'      => ['required', 'exists:clients,id'],
            'name'           => ['required', 'string', 'max:255'],
            'description'    => ['nullable', 'string'],
            'contract'       => ['required', 'in:retainer_plan,fixed_price'],
            'budgeted_hours' => ['required', 'numeric'],
            'coworkers'      => ['nullable', 'array'], 
            'coworkers.*'    => ['exists:users,id'],
        ]);
        
        $project = Project::create([
            'client_id'      => $validated['client_id'],
            'name'           => $validated['name'],
            'description'    => $validated['description'],
            'contract'       => $validated['contract'],
            'budgeted_hours' => $validated['budgeted_hours'],
        ]);

        $usersID = [auth()->id()];
        if (!empty($validated['coworkers'])) {
            $usersID = array_merge($usersID, $validated['coworkers']);
            $usersID = array_unique($usersID);
        }

        $project->users()->attach($usersID);

        return redirect()->route('projects.list');
    }

    public function edit($id)
    {
        $project = Project::find($id);
        $user = auth()->user();
        $clients = Client::get();
        $users = User::get();

        if ($user->role !== 'admin' && !$project->users->id->contains($user->id)) {
            return redirect->route('projects.list');
        }

        return view('projects.edit', [
            "project" => $project,
            "clients" => $clients,
            "users"   => $users
        ]);
    }

    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);
        $user = auth()->user();

        if ($user->role !== 'admin' && !$project->users->contains($user->id)) {
            return redirect->route('projects.list');
        }
        
        $validated = $request->validate([
            'client_id'      => ['required', 'exists:clients,id'],
            'name'           => ['required', 'string', 'max:255'],
            'description'    => ['nullable', 'string'],
            'contract'       => ['required', 'in:retainer_plan,fixed_price'],
            'budgeted_hours' => ['required', 'numeric'],
            'coworkers'      => ['nullable', 'array'], 
            'coworkers.*'    => ['exists:users,id'],
        ]);

        $project->update($validated);

        $project->tickets()->update(['client_id' => $validated['client_id']]);

        $project->users()->sync($request->input('users', []));

        return redirect()->route('projects.list');
    }

    public function show($id)
    {
        $project = Project::find($id);
        $user = auth()->user();

        if ($user->role !== 'admin' && !$project->users->contains($user->id)) {
            return redirect()->route('projects.list');
        }

        return view('projects.show', [
            "project" => $project,
        ]);
    }
}
