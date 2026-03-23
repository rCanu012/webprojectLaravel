<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Client;
use App\Models\Ticket;
use App\Models\Project;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void {
        $users = User::factory(10)->create();
        
        $clients = Client::factory(5)->create();

        $projects = Project::factory(5)->create([
            'client_id' => fn() => $clients->random()->id,
        ]);

        $projects->each(function ($project) use ($users) {
            $project->users()->attach(
                $users->random(rand(2, 5))->pluck('id')
            );
        });

        foreach ($projects as $project) {
            Ticket::factory(4)->create([
                'project_id' => $project->id,
                'client_id' => $project->client_id, 
            ])->each(function ($ticket) use ($project) {
                $projectUsers = $project->users;
                
                $ticket->users()->attach(
                    $projectUsers->random(rand(1, $projectUsers->count()))->pluck('id')
                );
            });
        }
    }
}