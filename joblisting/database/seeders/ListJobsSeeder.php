<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Job;

class ListJobsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jobs = [
          [
                'id' => 1,
                'title' => 'Cloud engineer',
                'salary' => '$2600',
                'job_description' => 'Deploys and manages cloud-based infrastructure.'
            ],
            [
                'id' => 2,
                'title' => 'Chef',
                'salary' => '$2000',
                'job_description' => 'Prepares meals and manages kitchen operations.'
            ],
            [
                'id' => 3,
                'title' => 'Nurse',
                'salary' => '$2100',
                'job_description' => ' Provides patient care and supports medical treatment.'
            ],
            [
                'id' => 4,
                'title' => 'Teacher',
                'salary' => '$2500',
                'job_description' => 'Educates students and develops learning materials.'
            ],
            [
                'id' => 5,
                'title' => 'Architect',
                'salary' => '$1000',
                'job_description' => 'Designs buildings and oversees construction projects to ensure functionality, safety, and aesthetics.'
            ]
        ];

        foreach ($jobs as $job) {
            Job::create($job);
        }
    }
}


