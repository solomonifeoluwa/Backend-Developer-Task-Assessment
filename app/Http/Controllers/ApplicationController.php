<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\ApplyForJobRequest;

class ApplicationController extends Controller
{
    public function apply(ApplyForJobRequest $request, $jobId)
    {
        $data = $request->validated();
        $path = $request->file('cv')->store('cvs', 'public');

        $application = Application::create([
            ...$data,
            'cv_path' => $path,
            'job_id' => $jobId,
        ]);

        return response()->json(['message' => 'Application submitted'], 201);
    }
}
