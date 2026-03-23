@extends('layouts.mainLayout')

@section('title', 'Tickets : create')

@section('content')
    <form class="CentralBox_nt" action="{{ route('tickets.store') }}" method="POST">
        @csrf

        <h1>New Ticket</h1>

        <input type="text" name='name' placeholder="Ticket Name" class="inputBox" id="ticketN-name"/>
        <span class="error-msg titanic" id="ticketN-name-em">Please enter the ticket name.</span>

        <input type="text" name='description' placeholder="Description" class="inputBox" id="ticketN-description"/>
        <span class="error-msg titanic" id="ticketN-description-em">Please enter a description.</span>

        <div>
            <p><strong>Priority</strong></p>
            <select name="priority">
                <option value="normal">Normal</option>
                <option value="urgent">Urgent</option>
            </select>
        </div>

        <div>
            <p><strong>Type</strong></p>
            <select name="type">
                <option value="included">Included</option>
                <option value="billable">Billable</option>
            </select>
        </div>

        <div class="full-width">
            <p><strong>Project</strong></p>
            <select name="project_id" class="inputBox" required>
                <option value="">Select a Project</option>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}">{{ $project->name }} ({{ $project->client->name }})</option>
                @endforeach
            </select>
        </div>

        <div>
            <button class="loginButton" id="ticketN-saveBtn">Add New Ticket</button>
        </div>
    </form>
@endsection