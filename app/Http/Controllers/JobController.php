<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;


class JobController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  
    public function index()
    { 
         $search= request()->only(
            'search', 
            'minimum_salary', 
            'maximum_salary', 
            'experience', 
            'category');
        $jobs = Job::search($search)->get();
        return view('jobs.index', [
            'jobs' => $jobs->load('employer')
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Job $job)
    {
        
        return view('jobs.show', [
            'job' => $job->load('employer')
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
