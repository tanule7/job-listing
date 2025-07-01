<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Job;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class JobController extends Controller
{

    use AuthorizesRequests;
    //@desc Show all job listings
    //@route GET /jobs
    public function index(): View  //view tip koji se vraca tj view objekat
    {
        $jobs = Job::latest()->paginate(9);    //:all()
        // return view('jobs.index', compact('jobs'));   1. nacin za prenosenje prom jobs
        return view('jobs.index')->with('jobs', $jobs);
    }



    //@desc Show create job form
    //@route GET /jobs/create
    public function create(): View
    {   //ako korisnik nije ulogovan onda ga preusmeravamo na login stranicu ako jeste slob idi na  create
        // if(!Auth::check()){
        //     return redirect()->route('login');
        // }
        return view('jobs.create');
    }

    //@desc Save job to database
    //@route POST /jobs
    public function store(Request $request): RedirectResponse
    {
        // dd($request->file('company_logo'));   dump and die


        //    $title = $request ->input('title'); 1 nacin
        //    $description = $request ->input('description'); 1. nacin 

        //2. nacin da imamo i ogranicenja neka validacije
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'salary' => 'required|integer',
            'tags' => 'nullable|string',
            'job_type' => 'required|string',
            'remote' => 'required|in:true,false',
            'requirements' => 'nullable|string',
            'benefits' => 'nullable|string',
            'address' => 'nullable|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'zipcode' => 'nullable|string',
            'contact_email' => 'required|string',
            'contact_phone' => 'nullable|string',
            'company_name' => 'required|string',
            'company_description' => 'nullable|string',
            'company_logo' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
            'company_website' => 'nullable|url',

        ]);

        //    Job::create([     1 nacin
        //     'title' => $validatedData['title'],
        //     'description' => $validatedData['description'],
        //    ]);


        //UserId//    ovo radi samo zeza error
        $validatedData['user_id'] = auth()->user()->id;

        //check for image
        if ($request->hasFile('company_logo')) {
            //store the file and get path
            $path = $request->file('company_logo')->store('logos', 'public');
            //add path to validated data
            $validatedData['company_logo'] = $path;
        }

        //submit to database
        Job::create($validatedData);

        return redirect()->route('jobs.index')->with('success', 'job listing created successfully');
    }

    //@desc display a single job listing
    //@route GET /jobs/{$id}
    public function show(Job $job): View //model binding 
    {
        return view('jobs.show')->with('job', $job);
    }

    //@desc Show edit job form
    //@route GET /jobs/{$id}/edit
    public function edit(Job $job): View
    {
        return view('jobs.edit')->with('job', $job);
    }



    //@desc Update job listing
    //@route PUT /jobs/{$id}
    public function update(Request $request, Job $job): string
    {
        // check if user is authorised
        $this->authorize('update', $job);

        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'salary' => 'required|integer',
            'tags' => 'nullable|string',
            'job_type' => 'required|string',
            'remote' => 'required|in:true,false',
            'requirements' => 'nullable|string',
            'benefits' => 'nullable|string',
            'address' => 'nullable|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'zipcode' => 'nullable|string',
            'contact_email' => 'required|string',
            'contact_phone' => 'nullable|string',
            'company_name' => 'required|string',
            'company_description' => 'nullable|string',
            'company_logo' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
            'company_website' => 'nullable|url',

        ]);




        if ($request->hasFile('company_logo')) {
            //delete old logo
            Storage::delete('public/logos/' . basename($job->company_logo));
            $path = $request->file('company_logo')->store('logos', 'public');
            $validatedData['company_logo'] = $path;
        }

        Job::update($validatedData);

        return redirect()->route('jobs.index')->with('success', 'job listing updated successfully');
    }


    //@desc delete a job listing
    //@route DELETE /jobs/{$id}
    public function destroy(Job $job): RedirectResponse
    {
        // check if user is authorised
        $this->authorize('delete', $job);

        //kad budemo brisali taj post, proverimo jel ima sliku pa i nju da obriusemo iz sistema aplikacije
        if ($job->company_logo) {
            Storage::delete('public/logos/' . $job->company_logo);
        }
        $job->delete();

        //check if the request came from dashboard
        if (request()->query('from') == 'dashboard') {
            return redirect()->route('dashboard')->with('success', 'job listing deleted successfully');
        }

        return redirect()->route('jobs.index')->with('success', 'job listing deleted successfully');
    }


    //@desc Search job listings
    //@route GET /jobs/search
    public function search(Request $request):View
    {
        $keywords = strtolower($request->input('keywords'));
        $location = strtolower($request->input('location'));

        $query = Job::query();   //pravimo prazan upit za tabelu koju cemo filtrirati

        if($keywords){
            $query->where(function($q) use ($keywords){
                $q->whereRaw('LOWER(title) like ?', ['%' . $keywords . '%'])
                ->orWhereRaw('LOWER(description) like ?', ['%' . $keywords . '%'])
                ->orWhereRaw('LOWER(tags) like ?', ['%' . $keywords . '%']);
            });
        }

        if($location){
            $query->where(function($q) use ($location){
                $q->whereRaw('LOWER(city) like ?' , ['%' . $location . '%'])
                  ->orwhereRaw('LOWER(address) like ?' , ['%' . $location . '%'])
                  ->orwhereRaw('LOWER(zipcode) like ?' , ['%' . $location . '%'])
                  ->orwhereRaw('LOWER(state) like ?' , ['%' . $location . '%']);

            });
        }

        $jobs = $query->paginate(12);

        return view('jobs.index') ->with('jobs', $jobs);

        
    }
}
