@extends('layouts.mainLayout')

@section('title', 'Clients : show')

@section('content')
    @if($client)
        <div class="detail-container">
            <div class="client-detail-header">
                <div class="title-group">
                    <h1>{{ $client->name }}</h1>
                </div>
            </div>

            <div class="card_td">
                <h3 style="margin-bottom:20px;">Contact Information</h3>
                
                <div class="prop-group">
                    <label>Email Address</label>
                    <p>{{ $client->email }}</p>
                </div>

                <div class="prop-group">
                    <label>Phone Number</label>
                    <p>{{ $client->phone }}</p>
                </div>

                <div class="prop-group" style="margin-top: 20px; border-top: 1px solid #ddd; padding-top: 15px;">
                    <h3>Delete Client</h3>
                    <form action="{{ route('clients.destroy') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="id" value="{{ $client->id }}">
                        <button type="submit" class="newClient-btn">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    @else
        <p>No client found</p>
    @endif
@endsection
