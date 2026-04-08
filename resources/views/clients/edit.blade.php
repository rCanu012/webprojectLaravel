@extends('layouts.mainLayout')

@section('title', 'Clients : edit')

@section('content')
    @if($client)
        <form class="CentralBox_nt" action="{{ route('clients.update', $client->id) }}" method="POST">
            @csrf
            @method('PUT')

            <h1>Edit Client</h1>

            <p class="subtitle" style="text-align: center;">Editing: <strong>Client X</strong></p>

            <label for="clientE-clientName" class="form-label">Company Name</label>
            <input type="text" value="{{ $client->name }}" name='name' class="inputBox" id="clientE-clientName"/>
            <x-input-error :messages="$errors->get('name')" class="error-msg titanic" />

            <label for="clientE-email" class="form-label">Contact Email</label>
            <input type="email" value="{{ $client->email }}" name='email' class="inputBox" id="clientE-email"/>
            <x-input-error :messages="$errors->get('email')" class="error-msg titanic" />

            <label for="clientE-phone" class="form-label">Phone Number</label>
            <input type="tel" value="{{ $client->phone }}" name='phone' class="inputBox" id="clientE-phone"/>
            <x-input-error :messages="$errors->get('phone')" class="error-msg titanic" />

            <div class="edit-actions">
                <button class="save-btn" id="ticketE-saveBtn">Update Client</button>
            </div>
        </form>
            <form class="CentralBox_nt" action="{{ route('clients.destroy') }}" method="POST">
                @csrf
                @method('DELETE')
                <input type="hidden" name="id" value="{{ $client->id }}">
                <button type="submit" class="delete-btn-sim">Delete</button>
            </form>
    @else
        <p>No client found</p>
    @endif
@endsection
