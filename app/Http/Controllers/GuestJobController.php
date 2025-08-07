<?php

namespace App\Http\Controllers;

use App\Interfaces\JobPostRepositoryInterface;
use Illuminate\Http\Request;
use App\Http\Resources\JobResource;

class GuestJobController extends Controller
{
    private $jobRepository;

    public function __construct(JobPostRepositoryInterface $jobRepository)
    {
        $this->jobRepository = $jobRepository;
    }

    public function index()
    {
        return JobResource::collection($this->jobRepository->getAllJobs());
    }

    public function show($id)
    {
        return new JobResource($this->jobRepository->getJobById($id));
    }

    public function search(Request $request)
    {
        $request->validate([
            'q' => 'nullable|string',
            'location' => 'nullable|string',
            'sector' => 'nullable|string',
            'employment_type' => 'nullable|string|in:full-time,part-time,contract',
        ]);

        $jobs = $this->jobRepository->searchJobs(
            $request->q,
            $request->location,
            $request->sector,
            $request->employment_type
        );

        return JobResource::collection($jobs);
    }
}
