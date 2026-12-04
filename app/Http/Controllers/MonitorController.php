<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Monitor;
use App\Http\Requests\StoreMonitorRequest;
use App\Http\Requests\UpdateMonitorRequest;
use App\Http\Resources\MonitorResource;
use App\Jobs\CheckMonitorJob;
use Inertia\Inertia;

class MonitorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Dashboard',[
            'monitors'=>(MonitorResource::collection(auth()->user()->monitors()->latest()->get()))->resolve()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMonitorRequest $request)
    {
        $monitor = auth()->user()->monitors()->create($request->validated());
        CheckMonitorJob::dispatch($monitor);
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Monitor $monitor)
    {
        $this->authorize('view', $monitor);

        $monitor->load([
            'pingChecks' => fn($q) => $q->latest()->limit(25), 
            'incidents' => fn($q) => $q->latest()
        ]);

        return Inertia::render('monitor/Show',[
            'monitor'=>(new MonitorResource($monitor))->resolve()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMonitorRequest $request, Monitor $monitor)
    {
        $this->authorize('update', $monitor);
        $monitor->update($request->validated());
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Monitor $monitor)
    {
        $this->authorize('delete', $monitor);
        $monitor->delete();
        return redirect()->back();
    }
}
