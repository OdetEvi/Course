<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Job;
use App\Models\Employer;
use App\Models\JobApplication;
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create users
        $users = User::factory(300)->create();

        // Create 20 employers, each linked to a different random user
        $employers = collect();
        $shuffledUsers = $users->shuffle()->take(20);

        foreach ($shuffledUsers as $user) {
            $employers->push(
                Employer::factory()->create([
                    'user_id' => $user->id,
                ])
            );
        }

        // Create 100 jobs and assign each to a random employer
        Job::factory(100)->make()->each(function (Job $job) use ($employers) {
            $job->employer_id = $employers->random()->id;
            $job->save();
        });
        foreach ($users as $user) {
            $jobs = Job::inRandomOrder()->take(rand(0, 5))->get();

            foreach ($jobs as $job) {
                JobApplication::factory()->create([
                    'user_id' => $user->id,
                    'job_id' => $job->id,
                ]);
            }
        }
    }
}
