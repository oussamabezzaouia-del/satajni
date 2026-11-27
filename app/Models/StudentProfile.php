<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudentProfile extends Model
{
    protected $fillable = [
        'user_id',
        'university',
        'study_level',
        'specialization',
        'location',
        'phone',
        'skills',
        'cv_path',
        'bio',
    ];

    protected function casts(): array
    {
        return ['skills' => 'array'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class, 'student_id');
    }

    public function favoriteInternships(): BelongsToMany
    {
        return $this->belongsToMany(Internship::class, 'favorites', 'student_id', 'internship_id')
            ->withTimestamps();
    }
}
