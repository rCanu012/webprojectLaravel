@extends('layouts.mainLayout')

@section('title', 'Tickets : edit')

@section('content')
    @if($project && $project->users)
        <form class="CentralBox_nt" action="{{ route('projects.update', $project->id) }}" method="POST">
            @csrf
            @method('PUT')

            <h1>Edit Project n° {{ $project->id }}</h1>

            <label for="projectE-name" class="form-label">Project Name</label>
            <input type="text" name="name" value="{{ $project->name }}" class="inputBox" id="projectE-name"/>
            <span class="error-msg titanic" id="projectE-name-em">Please enter the project name.</span>

            <label for="projectE-context" class="form-label">Functional / Technical Context</label>
            <input type="text" name="description" value="{{ $project->description }}" class="inputBox" id="projectE-context"/>
            <span class="error-msg titanic" id="projectE-context-em">Please enter the technical context.</span>

            <div class="full-width">
                <p><strong>Client</strong></p>
                <select name="client_id" class="inputBox" required>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" {{ $project->client->id == $client->id ? 'selected' : '' }}>{{ $client->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="full-width">
                <p><strong>Contract Type</strong></p>
                <select name="contract" class="form-select">
                    <option value="retainer_plan" {{ $project->contract == 'retainer_plan' ? 'selected' : '' }}>Retainer Plan</option>
                    <option value="fixed_price" {{ $project->contract == 'fixed_price' ? 'selected' : '' }}>Fixed Price</option>
                </select>
            </div>

            <label for="projectE-hours" class="form-label">Total Budgeted Hours</label>
            <input type="number" name='budgeted_hours' value="{{ $project->budgeted_hours }}" class="inputBox" id="projectE-hours"/>
            <span class="error-msg titanic" id="projectE-hours-em">Please enter the total budgeted hours.</span>
            
            <div class="full-width">
                <p><strong>Coworkers</strong></p>
                <p>Pour sélectionner plusieurs coworkers : Ctrl + clique / Cmd + clique</p>
                <select name="coworkers[]" class="form-select" multiple>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ $project->users->contains($user->id)  ? 'selected' : '' }}>{{ $user->firstname }} {{ $user->lastname }}</option>
                    @endforeach
                </select>
            </div>

            <div class="edit-actions">
                <button class="save-btn" id="projectE-saveBtn">Update Project</button>
            </div>
        </form>
        <form class="CentralBox_nt" action="{{ route('projects.destroy') }}" method="POST">
            @csrf
            @method('DELETE')
            <input type="hidden" name="id" value="{{ $project->id }}">
            <button type="submit" class="delete-btn-sim">Delete</button>
        </form>
    @else
        <p>No project found</p>
    @endif
@endsection