@extends('layouts.mainLayout')

@section('title', 'Tickets : edit')

@section('content')
    @if($ticket && $ticket->users)
        <form class="CentralBox_nt" action="{{ route('tickets.update', $ticket->id) }}" method="POST">
            @csrf
            @method('PUT')

            <h1>Edit Ticket</h1>

            <label for="ticketE-name" class="form-label">Ticket Name</label>
            <input type="text" name ="name" value="{{ $ticket->name }}" class="inputBox" id="ticketE-name"/>
            <x-input-error :messages="$errors->get('name')" class="mt-2" />


            <label for="ticketE-description" class="form-label">Description</label>
            <input type="text" name="description" value="{{ $ticket->description }}" class="inputBox" id="ticketE-description"/>
            <x-input-error :messages="$errors->get('description')" class="mt-2" />


            <div class="full-width">
                <p><strong>Priority</strong></p>
                <select name="priority">
                    <option value="normal" {{ $ticket->priority == 'normal' ? 'selected' : '' }}>Normal</option>
                    <option value="urgent" {{ $ticket->priority == 'urgent' ? 'selected' : '' }}>Urgent</option>
                </select>
            </div>

            <div class="full-width">
                <p><strong>Type</strong></p>
                <select name="type">
                    <option value="included" {{ $ticket->type == 'included' ? 'selected' : '' }}>Included</option>
                    <option value="billable" {{ $ticket->type == 'billable' ? 'selected' : '' }}>Billable</option>
                </select>
            </div>

            <div class="full-width" style="margin-top: 20px;">
                <p><strong>Coworkers</strong></p>
                <div class="coworkers-list" style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; background: #f9f9f9; padding: 15px; border-radius: 8px;">
                    @foreach($project_members as $member)
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="checkbox" name="users[]" value="{{ $member->id }}" {{ $ticket->users->contains($member->id) ? 'checked' : '' }}>
                            <span>{{ $member->firstname }} {{ $member->lastname }}</span>
                        </label>
                    @endforeach
                </div>
                <x-input-error :messages="$errors->get('users')" class="mt-2" />
            </div>

            <div class="edit-actions">
                <button class="save-btn" id="ticketE-saveBtn">Update Ticket</button>
            </div>
        </form>
        <form class="CentralBox_nt" action="{{ route('tickets.destroy') }}" method="POST">
            @csrf
            @method('DELETE')
            <input type="hidden" name="id" value="{{ $ticket->id }}">
            <button type="submit" class="delete-btn-sim">Delete</button>
        </form>
    @else
        <p>No ticket found</p>
    @endif
@endsection