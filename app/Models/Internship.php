<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Internship extends Model
{
    protected $fillable = [
        'company_id', 'title', 'category', 'city', 'work_type',
        'is_paid', 'allowance', 'duration', 'deadline', 'skills',
        'description', 'requirements'
    ];

    protected $casts = [
        'skills' => 'array',
        'is_paid' => 'boolean',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}