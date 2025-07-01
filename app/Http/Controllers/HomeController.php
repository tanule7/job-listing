<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index():View
     {
        //uzimamo iz Job tu su nam cela lista poslova , poslednih 6 i prosledjemo ih na  pages.index stranicu gde ce nam to sluziti za nesto 
        $jobs = Job::latest() ->limit(6) ->get();
        return view('pages.index')->with('jobs', $jobs);
    }
}
