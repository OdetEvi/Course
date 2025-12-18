<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\JobApplication;

class MyJobApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        return view('my_job_application.index', [
            'applications' => $user->jobApplications()
                ->with([
                    'job' => function ($query) {
                        $query->withCount('jobApplications')
                              ->with(['employer' => function ($query) {
                                  $query->withCount('jobs');
                              }]);
                    }
                ])
                ->latest()
                ->get(),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, JobApplication $my_job_application)
    {
        // Ensure the authenticated user owns this application
        if ($my_job_application->user_id !== $request->user()->id) {
            abort(403);
        }

        $my_job_application->delete();

        return redirect()
            ->route('my-job-applications.index')
            ->with('success', 'Job application removed successfully');
    }
}
