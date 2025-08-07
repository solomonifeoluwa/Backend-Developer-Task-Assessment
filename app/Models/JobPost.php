<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobPost extends Model
{
    use SoftDeletes;

    protected $table = 'job_posts';

    protected $fillable = [
        'business_id',
        'title',
        'company_name',
        'location',
        'employment_type',
        'salary_range',
        'submission_deadline',
        'sector',
        'description',
    ];

    protected $casts = [
        'submission_deadline' => 'date',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}

