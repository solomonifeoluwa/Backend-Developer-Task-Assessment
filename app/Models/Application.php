<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'job_id',
        'first_name',
        'last_name',
        'email',
        'location',
        'phone_number',
        'cv_path',
    ];

    // An application belongs to a job
    public function job()
    {
        return $this->belongsTo(JobPost::class);
    }
}
