@extends('layouts.mainLayout')

@section('title', 'Clients : list')

@section('content')
<div class="mainWindow" data-client-page>
    <div class="table-container">
        <div class="table-header">
            <h1 class="main-title">Clients Directory</h1>
            <button class="newClient-btn" data-open-client-modal>New Client</button>
        </div>

        <h2 class="search-title">Search</h2>
        <input type="text" placeholder="Name, Email or Phone" class="inputBox search-input" id="search-bar"/>
        <button id="search-btn">Search</button>

        <table class="ticket-table" id="clients-table">
            <thead>
                <tr>
                    <th>Client Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="clients-tbody" data-client-list>
                @foreach($clients as $client)
                <tr>
                    <td><strong>{{ $client->name }}</strong></td>
                    <td>{{ $client->email }}</td>
                    <td>{{ $client->phone }}</td>
                    <td class="notME">
                                <a class="goTo-btn" href="{{ route('clients.show', $client->id) }}">See</a>
                                <a class="goTo-btn edit-btn" href="{{ route('clients.edit', $client->id) }}">Edit</a>
                                <form action="{{ route('clients.destroy') }}" method="POST" style="display:inline;>
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="id" value="{{ $client->id }}">
                                    <button type="submit" class="goTo-btn" style="color:red; border-color:red; background:none;">supprimer</button>
                                </form>
                            </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <dialog class="CentralBox_nt" data-client-modal style="border:none; border-radius:8px; padding:0;">
            <div style="padding: 20px; position: relative;">
                <button type="button" data-close-client-modal style="position:absolute; right:10px; top:10px; background:none; border:none; font-size:20px; cursor:pointer;">&times;</button>
                
                <form action="{{ route('api.clients.store') }}" method="POST" data-client-api-form>
                    @csrf
                    <h1>New Client</h1>

                    <input type="text" name="name" placeholder="Client Name" class="inputBox" id="clientN-name" required/>
                    
                    <input type="email" name="email" placeholder="Contact Email" class="inputBox" id="clientN-email" required/>
                    
                    <input type="tel" name="phone" placeholder="Phone Number" class="inputBox" id="clientN-phone" required/>

                    <div>
                        <button type="submit" class="loginButton" data-client-submit-button disabled>Create Client</button>
                    </div>
                </form>
            </div>
        </dialog>
    </div>
</div>
@endsection

@section('js-import')
    <script src="{{ asset('assets/js/clients-modal.js') }}"></script>
@endsection