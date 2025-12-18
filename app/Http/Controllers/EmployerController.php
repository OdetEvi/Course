<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Employer;
use Illuminate\Support\Facades\Gate;
class EmployerController extends Controller
{
   
   public function __construct()
   {
    Gate::authorize('create', Employer::class);
   }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('employer.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
        ]);
        $request->user()->employer()->create($validated);
        return redirect()->route('jobs.index')->with('success', 'Employer created successfully');
    }

   
}
