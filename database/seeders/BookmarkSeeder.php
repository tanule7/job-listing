<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Job;


class BookmarkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // get the test user

        $testUser = User::where('email', 'test@test.com')->firstOrFail();

        //get all jobs ids

        $jobIds = Job::pluck('id')->toArray();


        //randomly select jobs to bookmark

        $randomJobIds = array_rand($jobIds, 3);

        //attach the selected jobs as bookmarks for the test user
        foreach($randomJobIds as $jobId){
            $testUser->bookmarkJobs()->attach($jobIds[$jobId]);

        }
    }
}
