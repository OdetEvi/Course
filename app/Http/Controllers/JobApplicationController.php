<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Gate;
use App\Policies\JobPolicy;
class JobApplicationController extends Controller
{

    /**
     * Show the form for creating a new resource.
     */
    public function create(Job $job)
    {
        Gate::authorize('apply', $job);
        return view('job-applications.create', ['job' => $job]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Job $job)
    {
        $validated = $request->validate([
            'expected_salary' => 'required|integer|min:1|max:1000000',
            'cv' => 'required|file|mimes:pdf|max:2048',
        ]);
        $file=$request->file('cv');
        $path = $file->store('cvs', 'private');

        $job->jobApplications()->create([
            'user_id' => $request->user()->id,
            'expected_salary' => $validated['expected_salary'],
            'cv_path' => $path,
        ]);
        return redirect()->route('jobs.show', $job)
        ->with('success', 'Job application submitted successfully');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Job $job)
    {
        $request->user()->jobApplications()->where('job_id', $job->id)->delete();
        return redirect()->route('jobs.show', $job)->with('success', 'Job application deleted successfully');
    }
}
