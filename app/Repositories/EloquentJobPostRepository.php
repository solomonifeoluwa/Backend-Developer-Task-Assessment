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

    public function searchJobs(?string $keyword, ?string $location, ?string $sector = null, ?string $employmentType = null)
    {
        $query = JobPost::query();

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'ILIKE', "%{$keyword}%")
                ->orWhere('company_name', 'ILIKE', "%{$keyword}%")
                ->orWhere('description', 'ILIKE', "%{$keyword}%");
            });
        }

        if ($location) {
            $query->where('location', 'ILIKE', "%{$location}%");
        }

        if ($sector) {
            $query->where('sector', 'ILIKE', "%{$sector}%");
        }

        if ($employmentType) {
            $query->where('employment_type', $employmentType);
        }

        return $query->latest()->paginate(10);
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
