<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       // trunkace tables- obrisi sve pre nego sto dodamo nesto 
       DB::table('job_listings')->truncate();
       DB::table('users')->truncate();
       DB::table('job_user_bookmarks')->truncate();   //naknadno za bookmarks
       DB::table('applicants')->truncate();



        // pozivamo prvo da se napravi user  pa onda job jer on koristi userov id;
       $this->call(TestUserSeeder::class);
       $this->call(RandomUserSeeder::class);
       $this->call(JobSeeder::class);
       $this->call(BookmarkSeeder::class);
    }
}
