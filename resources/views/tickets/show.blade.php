@extends('layouts.mainLayout')

@section('title', 'Tickets : show')

@section('content')
    @if($ticket && $ticket->users)
        <div class="detail-container">
            <div class="client-detail-header">
                <div class="title-group">
                    <h1>{{ $ticket->name }}</h1>
                    <p class="subtitle">Created on {{ $ticket->created_at }}</p>
                </div>
                <a class="newClient-btn" href="{{ route('tickets.edit', $ticket->id) }}">Edit Ticket</a>
            </div>

            <div class="card_td">
                <h3>Description</h3>
                <p>{{ $ticket?->description }}</p>

                <h3>Properties</h3>

                <div class="prop-group">
                    <label>Status</label>
                    <span class="badge_td">{{ $ticket->status }}</span>
                </div>

                <div class="prop-group">
                    <label>Priority</label>
                    <span class="urgent_td">{{ $ticket->priority}}</span>
                </div>

                <div class="prop-group">
                    <label>Project</label>
                    <p>{{ $ticket->project?->name ?? 'No Project' }}</p>
                </div>

                <div class="prop-group">
                    <label>Assigned To</label>
                    @foreach($ticket->users as $user)
                    <ul>{{ $user->firstname }} {{ $user->lastname }}</ul>
                    @endforeach
                </div>

                <div class="prop-group">
                    <label>Type</label>
                    <p>{{ $ticket->type }}</p>
                </div>

                <div class="prop-group">
                    <label>Time</label>
                    <p>{{ $ticket->formatted_time }}</p>
                </div>

                <div class="prop-group" style="margin-top: 20px; border-top: 1px solid #ddd; padding-top: 15px;">
                    <h3>Log Work Time</h3>
                    <form action="{{ route('tickets.time_update', $ticket->id) }}" method="POST" style="display: flex; gap: 10px; align-items: flex-end;">
                        @csrf
                        @method('PUT')

                        <div>
                            <label>Hours spent</label>
                            <input type="number" name="hours_spent" step="0.25" min="0.25" class="inputBox" style="width: 100px;" required>
                        </div>
                        <button type="submit" class="newClient-btn">Add Hours</button>
                    </form>
                </div>

                <div class="prop-group" style="margin-top: 20px; border-top: 1px solid #ddd; padding-top: 15px;">
                    <h3>Log Status</h3>
                    <form action="{{ route('tickets.status_update', $ticket->id) }}" method="POST" style="display: flex; gap: 10px; align-items: flex-end;">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label>Status</label>
                            <select name="status" class="inputBox" style="width: auto; padding: 5px 10px;">
                                <option value="waiting" {{ $ticket->status == 'waiting' ? 'selected' : '' }}>Waiting</option>
                                <option value="in progress" {{ $ticket->status == 'in progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="finished" {{ $ticket->status == 'finished' ? 'selected' : '' }}>Finished</option>
                            </select>
                        </div>
                        <button type="submit" class="newClient-btn">Update Status</button>
                    </form>
                </div>

                <div class="prop-group" style="margin-top: 20px; border-top: 1px solid #ddd; padding-top: 15px;">
                    <h3>Delete ticket</h3>
                    <form action="{{ route('tickets.destroy') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="id" value="{{ $ticket->id }}">
                        <button type="submit" class="newClient-btn">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    @else
        <p>No one assigned</p>
    @endif

@endsection

@section('js-import', "")