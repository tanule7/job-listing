<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\User;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Mail\JobApplied;
use Illuminate\Support\Facades\Mail;

class ApplicantController extends Controller
{
    //@desc Store new job application
    //@route POST/jobs/{job}/apply
    public function store(Request $request, Job $job): RedirectResponse
    {
        //Validate incoming data
        $validatedData = $request->validate([
            'full_name' => 'required|string',
            'contact_phone' => 'string',
            'contact_email' => 'required|string|email',
            'message' => 'string',
            'location' => 'string',
            'resume' => 'required|file|mimes:pdf|max:2048',
        ]);

        //Handle resume upload

        if ($request->hasFile('resume')) {
            $path = $request->file('resume')->store('resumes', 'public');
            $validatedData['resume_path'] = $path;
        }
        //store the application 
        $application = new Applicant($validatedData);
        $application->job_id = $job->id;   // znaci postavili smo sve vrednosati koje unosi korisnik sad ocemo jos 2 strana kljuca a to su da job_id bude od tog joba koji se salje
        $application->user_id = auth()->id();
        $application->save();

        //send mail to owner
        Mail::to($job->user->email)->send(new JobApplied());

        return redirect()->back()->with('success', 'Your application has been submited');
    }
}
