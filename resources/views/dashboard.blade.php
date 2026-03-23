@extends('layouts.mainLayout')

@section('title', 'Admin Dashboard')

@section('content')
<div class="dashboard-content">
    <h1 class="main-title">Welcome {{auth()->user()->firstname}}</h1>
    
    <div class="stats-grid">
        <div class="stat-card urgent">
            <p class="stat-card-p">Urgent Tickets</p>
            <h3>3</h3>
        </div>
        <div class="stat-card">
            <p class="stat-card-p">Active Projects</p>
            <h3>12</h3>
        </div>
        <div class="stat-card">
            <p class="stat-card-p">Total Clients</p>
            <h3>24</h3>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 40px;">
        
        <div class="table-container" style="margin-bottom: 0;">
            <div class="table-header">
                <h2>Recent Projects</h2>
                <a class="newClient-btn" href="{{ route('projects.list') }}">View All</a>
            </div>
            <table class="ticket-table">
                <thead>
                    <tr>
                        <th>Project</th>
                        <th>Client</th>
                        <th>Budgeted hours</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($projects as $project)
                    <tr>
                        <td><strong>{{ $project->name }}</strong></td>
                        <td>{{ $project->client->name }}</td>
                        <td>{{ $project->budgeted_hours }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if (auth()->user()->role === 'admin')
        <div class="table-container" style="margin-bottom: 0;">
            <div class="table-header">
                <h2>New Clients</h2>
                <a class="newClient-btn" href="{{ route('clients.list') }}">Directory</a>
            </div>
            <table class="ticket-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Contact</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($clients as $client)
                    <tr>
                        <td><strong>{{$client->name}}</strong></td>
                        <td>{{$client->email}}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

    <div class="table-container">
        <div class="table-header">
            <h2>Latest Urgent Tickets</h2>
            <a class="newClient-btn" href="{{ route('tickets.list') }}">All Tickets</a>
        </div>
        
        <table class="ticket-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Status</th>
                    <th>Priority</th>
                    <th>Client</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tickets as $ticket)
                <tr>
                    <td>{{$ticket->name}}</td>
                    <td><span class="badge">{{$ticket->status}}</span></td>
                    <td>{{$ticket->priority}}</td>
                    <td>{{$ticket->client->name}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection