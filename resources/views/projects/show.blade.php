@extends('layouts.mainLayout')

@section('title', 'Project : show')

@section('content')
    @if($project && $project->users)
    <div class="detail-container">
        <div class="client-detail-header">
            <div class="title-group">
                <h1>{{ $project->name }}</h1>
                <p class="subtitle">Description: <strong>{{ $project->description }}</strong></p>
            </div>

            <div class="header-actions">
                <a class="newClient-btn" href="{{ route('projects.edit', $project->id) }}">Edit</a>
                
                <form action="{{ route('projects.destroy') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="id" value="{{ $project->id }}">
                    <button type="submit" class="newClient-btn">Delete</button>
                </form>
            </div>
        </div>

        <div class="card_td">
            <h3>Project Information</h3>
            
            <div class="prop-group">
                <label>Client</label>
                <p><strong>{{ $project->client->name }}</strong></p>
            </div>

            <div class="prop-group">
                <label>Contractual plan</label>
                <p>{{ $project->contract }}</p>
            </div>

            <div class="prop-group">
                <label>Budgeted Hours</label>
                <p>{{ $project->budgeted_hours }}</p>
            </div>
        </div>

        <div class="card_td">
            <h3>Assigned Team</h3>
            <div class="prop-group">
                <ul class="team-list">
                    @foreach($project->users as $user)
                        <li>{{ $user->firstname }} {{ $user->lastname }}</li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="card_td">
            <div class="table-header">
                <h2>Project tickets</h2>
                <a class="newClient-btn" href="{{ route('tickets.create') }}">New Ticket</a>
            </div>
            <h2 class ="search-title">Search</h2>
            <input type="text" placeholder="Name, status, priority, type or client" class="inputBox search-input" id="search-bar"/>
            <button id="search-btn">Search</button>
            <table class="ticket-table">
                <thead>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Priority</th>
                    <th>Type</th>
                    <th>Time</th>
                    <th>Client</th>
                    <th>Coworkers</th>
                    <th>Action</th>
                </thead>
                <tbody>
                    @foreach($project->tickets as $ticket)
                    <tr>
                        <td>{{$ticket->name}}</td>
                        <td class="notME">{{$ticket->description}}</td>
                        <td><span class="badge">{{$ticket->status}}</span></td>
                        <td>{{$ticket->priority}}</td>
                        <td>{{$ticket->type}}</td>
                        <td class="notME">{{$ticket->time_spent}}</td>
                        <td>{{ $ticket->client?->name ?? 'No Client' }}</td>
                        <td class="notME">
                            @foreach($ticket->users as $user)
                                <div>{{ $user->firstname }} {{ $user->lastname }}</div>
                            @endforeach
                            
                            @if($ticket->users->isEmpty())
                                <div style="color: gray; font-style: italic;">No coworkers</div>
                            @endif
                        </td>
                        <td class="notME">
                            <a class="goTo-btn" href="{{ route('tickets.show', $ticket->id) }}">See</a>
                            <a class="goTo-btn edit-btn" href="{{ route('tickets.edit', $ticket->id) }}">Edit</a>
                            <form action="{{ route('tickets.destroy') }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="id" value="{{ $ticket->id }}">
                                <button type="submit">supprimer</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
        <p>No project found</p>
    @endif
@endsection

@section('js-import')
    <script src="{{ asset('assets/js/search.js') }}"></script>
@endsection