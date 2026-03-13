@extends('layouts.mainLayout')

@section('title', 'Projects : list')

@section('content')
    <div class="mainWindow">
            <div class="table-container">
                <div class="table-header">
                    <h2>Tickets</h2>
                    <a class="newClient-btn" href="a_ticketNew.html">New Ticket</a>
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
                            <tr>
                                <td>Random Bug</td>
                                <td class="notME">This is a random Bug</td>
                                <td><span class="badge">In progress</span></td>
                                <td>Urgent</td>
                                <td>Included</td>
                                <td class="notME">2h</td>
                                <td>Client X</td>
                                <td class="notME">
                                    <div>Cowerker A</div>
                                    <div>Cowerker B</div>
                                    <div>Cowerker C</div>
                                </td>
                                <td class="notME">
                                    <a class="goTo-btn" href="a_ticketDetail.html">See</a>
                                    <a class="goTo-btn edit-btn" href="a_ticketEdit.html">Edit</a>
                                </td>
                            </tr>
                    </tbody>
                </table>
            </div>
        </div>
@endsection

@section('js-import')
    <script src="{{ asset('assets/js/search.js') }}"></script>
@endsection