@extends('layouts.mainLayout')

@section('title', 'Clients : list')

@section('content')
<div class="mainWindow">
    <div class="table-container">
        <div class="table-header">
            <h1 class="main-title">Clients Directory</h1>
            <a class="newClient-btn" href="{{ route('tickets.create') }}">New Client</a>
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
            <tbody id="clients-tbody">
                <tr>
                    <td colspan="4" style="text-align: center;">Loading clients...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('js-import')
    <script src="{{ asset('assets/js/clients-list.js') }}"></script>
@endsection