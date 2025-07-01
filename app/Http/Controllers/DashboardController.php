<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use App\Models\Job;

class DashboardController extends Controller
{
    //@desc Show all users job listings
    //@route GET /dashboard

    public function index():View
    {   
        $user = Auth::user();   // uzimamo usera koji je logovan tad kad udje na dashboard
 
        //get user listings
        $jobs = Job::where('user_id', $user->id)->get();   // trazi de se poklapaju job_id sa korisnikom koji ga je zadao
        
        return view('dashboard.index', compact('user', 'jobs'));   // i prosledjujemo tog logovanog usera i te jobove njegove 


    }
}
