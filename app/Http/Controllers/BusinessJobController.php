<?php

namespace App\Http\Controllers;

use App\Interfaces\JobPostRepositoryInterface;
use Illuminate\Http\Request;
use App\Http\Requests\UpdateJobRequest;
use App\Http\Requests\StoreJobRequest;
use App\Http\Resources\JobResource;

class BusinessJobController extends Controller
{
    private $jobRepository;

    public function __construct(JobPostRepositoryInterface $jobRepository)
    {
        $this->middleware('auth:sanctum');
        $this->jobRepository = $jobRepository;
    }

    public function index(Request $request)
    {
        $jobs = $this->jobRepository->getJobsByBusiness($request->user()->id);
        return JobResource::collection($jobs);
    }

    public function store(StoreJobRequest $request)
    {
        $data = $request->validated();
        $data['business_id'] = $request->user()->id;
        $job = $this->jobRepository->createJob($data);
        return response()->json($job, 201);
    }

    public function update(UpdateJobRequest $request, $id)
    {
        $job = $this->jobRepository->updateJob($id, $request->validated());
        return response()->json($job);
    }

    public function destroy($id)
    {
        $this->jobRepository->deleteJob($id);
        return response()->json(['message' => 'Job deleted']);
    }
}
