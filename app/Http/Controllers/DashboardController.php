<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Project;
use App\Models\Client;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $tickets = Ticket::with(['client', 'project'])->latest()->take(5)->get();
            $projects = Project::with('client')->latest()->take(5)->get();
            $clients = Client::latest()->take(5)->get();
            
            $urgentCount = Ticket::where('priority', 'urgent')->count();
            $projectCount = Project::count();
            $clientCount = Client::count();
        } 
        else {
            $tickets = $user->tickets()->with(['client', 'project'])->latest()->take(5)->get();
            
            $projects = $user->projects()->with('client')->latest()->take(5)->get();
            $clients = null; // Un simple user n'a pas accès au répertoire client global

            $urgentCount = $user->tickets()->where('priority', 'urgent')->count();
            $projectCount = $user->projects()->count();
            $clientCount = 0;
        }

        return view('dashboard', compact('tickets', 'projects', 'clients', 'urgentCount', 'projectCount', 'clientCount'));
    }
}