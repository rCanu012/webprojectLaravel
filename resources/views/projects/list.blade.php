@extends('layouts.mainLayout')

@section('title', 'Project : list')

@section('content')
    <div class="mainWindow">
            <div class="table-container">
                <div class="table-header">
                    <h2>Projects</h2>
                    <a class="newClient-btn" href="{{ route('projects.create') }}">New Project</a>
                </div>
                <h2 class ="search-title">Search</h2>
                <input type="text" placeholder="Name or client" class="inputBox search-input" id="search-bar"/>
                <button id="search-btn">Search</button>

                <table class="ticket-table">
                    <thead>
                        <tr>
                            <th>Project</th>
                            <th>Client</th>
                            <th>Contract</th>
                            <th>Hours</th>
                            <th>Team</th>
                            <th>Tickets</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($projects as $project)
                        <tr>
                            <td>
                                <span class="project-name">{{ $project->name }}</span>
                            </td>
                            <td>{{ $project->client->name }}</td>
                            <td>{{ $project->contract }}</td>
                            <td class="notME">{{ $project->budgeted_hours }}</td>
                            <td class="notME">
                                @foreach($project->users as $user)
                                    <div>{{ $user->firstname }} {{ $user->lastname }}</div>
                                @endforeach
                                
                                @if($project->users->isEmpty())
                                    <div style="color: gray; font-style: italic;">No coworkers</div>
                                @endif
                            </td>
                            <td class="notME">
                                @foreach($project->tickets as $ticket)
                                    <div>{{ $ticket->name }}</div>
                                @endforeach
                                
                                @if($project->tickets->isEmpty())
                                    <div style="color: gray; font-style: italic;">No tickets</div>
                                @endif
                            </td>
                            <td class="notME">
                                <a class="goTo-btn" href="{{ route('projects.show', $project->id) }}">See</a>
                                <a class="goTo-btn edit-btn" href="{{ route('projects.edit', $project->id) }}">Edit</a>
                                <form action="{{ route('projects.destroy') }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="id" value="{{ $project->id }}">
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