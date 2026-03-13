@extends('layouts.mainLayout')

@section('title', 'Admin Dashboard')

@section('content')
<div class="dashboard-content">
    <h1 class="main-title">Global Activity</h1>
    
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
                        <th>Progress</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Web App</strong></td>
                        <td>Client X</td>
                        <td>
                            <div class="progress-bar-bg">
                                <div class="progress-bar-fill p-30">30%</div>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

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
                    <tr>
                        <td><strong>Client Y</strong></td>
                        <td>lebron@james.com</td>
                    </tr>
                </tbody>
            </table>
        </div>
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
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Random Bug</td>
                    <td><span class="badge">In progress</span></td>
                    <td style="color: red; font-weight: bold;">Urgent</td>
                    <td>Client X</td>
                    <td>
                        <a class="goTo-btn" href="#">See</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection