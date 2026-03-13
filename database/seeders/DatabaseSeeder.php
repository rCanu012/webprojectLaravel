<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Client;
use App\Models\Ticket;
use App\Models\Project;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void {
        $clients = Client::factory(5)->create();
        $users = User::factory(10)->create();
        $projects = Project::factory(5)->create();

        Ticket::factory(20)->create([
            'client_id' => fn() => $clients->random()->id,
            'project_id' => fn() => $projects->random()->id,
        ])->each(function ($ticket) use ($users) {
            $ticket->users()->attach(
                $users->random(rand(1, 3))->pluck('id')
            );
        });
    }
}
