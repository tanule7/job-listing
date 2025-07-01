<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class BookmarkController extends Controller
{
    //@desc Get all users bookmarks
    //@route GET/bookmarks
    public function index():View
    {
        $user = Auth::user();

        $bookmarks = $user->bookmarkedJobs()->orderBy('job_user_bookmarks.created_at', 'desc')->paginate(9);
        return view('jobs.bookmarked')->with('bookmarks', $bookmarks);
    }



     //@desc create new bookmarked job
    //@route POST/bookmarks
    public function store(Job $job):RedirectResponse
    {
        $user = Auth::user();

        //check if the job is already bookmarked
        if($user->bookmarkedJobs()->where('job_id', $job->id)->exists()){
            return back()->with('error', 'Job is already bookmarked');

        }

        //create new bookmark
        $user->bookmarkedJobs()->attach($job->id);

        return back()->with('success', 'Job bookmarked successfully');

    }



    //@desc Remove bookmarked job
    //@route DELETE/bookmarks/{job}
    public function destroy(Job $job):RedirectResponse
    {
        $user = Auth::user();

        //check if the job is not bookmarked
        if(!$user->bookmarkedJobs()->where('job_id', $job->id)->exists()){
            return back()->with('error', 'Job is not bookmarked');

        }

        //remove bookmark
        $user->bookmarkedJobs()->detach($job->id);   // obrisi id   a attach je dodaj

        return back()->with('success', ' Bookmarked removed successfully');

    }

}
