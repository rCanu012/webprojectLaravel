@extends('layouts.mainLayout')

@section('title', 'Tickets : list')

@section('content')
    <div class="mainWindow">
            <div class="table-container">
                <div class="table-header">
                    <h2>Tickets</h2>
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
                        @foreach($tickets as $ticket)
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
@endsection

@section('js-import')
    <script src="{{ asset('assets/js/search.js') }}"></script>
@endsection