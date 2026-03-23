@extends('layouts.mainLayout')

@section('title', 'Tickets : create')

@section('content')
    <form class="CentralBox_nt" action="{{ route('projects.store') }}" method="POST">
        @csrf

        <h1>Create New Project</h1>

        <input type="text" name='name' placeholder="Project Name" class="inputBox" id="projectN-name"/>
        <span class="error-msg titanic" id="projectN-name-em">Please enter the Project Name.</span>

        <input type="text" name='description' placeholder="Descrpition" class="inputBox" id="projectN-context"/>
        <span class="error-msg titanic" id="projectN-context-em">Please enter the technical context.</span>

        <div class="full-width">
            <p><strong>Client</strong></p>
            <select name="client_id" class="inputBox" required>
                <option value="">Select a Client</option>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}">{{ $client->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="full-width">
            <p><strong>Contract Type</strong></p>
            <select name="contract" class="form-select">
                <option value="retainer_plan">Retainer Plan</option>
                <option value="fixed_price">Fixed Price</option>
            </select>
        </div>

        <input type="number" name='budgeted_hours' placeholder="Total Budgeted Hours (ex: 200)" class="inputBox" id="projectN-hours"/>
        <span class="error-msg titanic" id="projectN-hours-em">Please enter the total budgeted hours.</span>
        
        <div class="full-width">
            <p><strong>Coworkers</strong></p>
            <p>Pour sélectionner plusieurs coworkers : Ctrl + clique / Cmd + clique</p>
            <select name="coworkers[]" class="form-select" multiple>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->firstname }} {{ $user->lastname }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <button class="loginButton" id="projectN-saveBtn">Initialize Project</button>
        </div>
    </form>
@endsection