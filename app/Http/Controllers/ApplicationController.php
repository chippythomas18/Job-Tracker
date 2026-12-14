<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = User::first();
        return $user->applications()->latest()->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'company' => ['required', 'max:255'],
            'position' => ['required'],
            'location'   => ['nullable', 'string', 'max:255'],
            'job_url'    => ['nullable', 'url', 'max:2048'],
            'status'     => ['sometimes', Rule::enum(ApplicationStatus::class)],
            'applied_at' => ['nullable', 'date'],
            'notes'      => ['nullable', 'string'],
        ]);
        $user = User::first();
        $application = $user->applications()->create($validated);
        return response()->json($application, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Application $application)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Application $application)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Application $application)
    {
        //
    }
}
