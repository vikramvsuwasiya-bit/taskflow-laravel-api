
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{User, Project, Task};

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@taskflow.test'],
            [
                'name' => 'Vikram Suwasiya',
                'role' => 'ADMIN',
                'password' => Hash::make(env('DEMO_ADMIN_PASSWORD', 'ChangeAdmin123!'))
            ]
        );

        $admin->update(['name' => 'Vikram Suwasiya']);

        if ($password = env('DEMO_ADMIN_PASSWORD')) {
            if (!Hash::check($password, $admin->password)) {
                $admin->update(['password' => Hash::make($password)]);
                $admin->tokens()->delete();
            }
        }

        $user = User::firstOrCreate(
            ['email' => 'user@taskflow.test'],
            [
                'name' => 'Jamie Lee',
                'role' => 'USER',
                'password' => Hash::make(env('DEMO_USER_PASSWORD', 'ChangeUser123!'))
            ]
        );

        if ($password = env('DEMO_USER_PASSWORD')) {
            if (!Hash::check($password, $user->password)) {
                $user->update(['password' => Hash::make($password)]);
                $user->tokens()->delete();
            }
        }

        $project = Project::firstOrCreate(
            ['name' => 'Website refresh'],
            [
                'description' => 'Improve the customer experience across our website.'
            ]
        );

        foreach ([
            ['Review homepage', 'HIGH', 'IN_PROGRESS', 3],
            ['Audit navigation', 'MEDIUM', 'TODO', 5],
            ['Prepare assets', 'LOW', 'DONE', -2],
            ['Review accessibility', 'HIGH', 'TODO', -1]
        ] as [$title, $priority, $status, $days]) {
            Task::firstOrCreate(
                [
                    'project_id' => $project->id,
                    'title' => $title
                ],
                [
                    'assigned_user_id' => $user->id,
                    'description' => 'Coordinate with the project team.',
                    'priority' => $priority,
                    'status' => $status,
                    'due_date' => now()->addDays($days)->toDateString()
                ]
            );
        }
    }
}
