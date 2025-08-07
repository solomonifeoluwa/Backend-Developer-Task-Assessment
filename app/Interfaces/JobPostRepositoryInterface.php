<?php

namespace App\Interfaces;

interface JobPostRepositoryInterface
{
    public function getAllJobs();
    public function getJobById($id);
    public function searchJobs($query, $location);
    public function createJob(array $data);
    public function updateJob($id, array $data);
    public function deleteJob($id);
    public function getJobsByBusiness($businessId);
}
