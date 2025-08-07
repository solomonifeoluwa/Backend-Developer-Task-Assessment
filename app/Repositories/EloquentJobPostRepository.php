<?php

namespace App\Repositories;

use App\Interfaces\JobPostRepositoryInterface;
use App\Models\JobPost;

class EloquentJobPostRepository implements JobPostRepositoryInterface
{
    public function getAllJobs()
    {
        return JobPost::latest()->paginate(10);
    }

    public function getJobById($id)
    {
        return JobPost::findOrFail($id);
    }

    public function searchJobs($query, $location)
    {
        return JobPost::where('title', 'LIKE', "%$query%")
                ->when($location, fn($q) => $q->where('location', 'LIKE', "%$location%"))
                ->paginate(10);
    }

    public function createJob(array $data)
    {
        return JobPost::create($data);
    }

    public function updateJob($id, array $data)
    {
        $job = JobPost::findOrFail($id);
        $job->update($data);
        return $job;
    }

    public function deleteJob($id)
    {
        $job = JobPost::findOrFail($id);
        $job->delete();
    }

    public function getJobsByBusiness($businessId)
    {
        return JobPost::where('business_id', $businessId)->paginate(10);
    }
}
