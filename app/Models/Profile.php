<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profile extends Model
{
    protected $fillable = [
        'user_id',
        'job_title',
        'bio',
        'avatar',
        'cv_file',
        'phone',
        'location',
        'is_available_for_hire',
    ];

    protected function casts(): array
    {
        return [
            'is_available_for_hire' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class)
            ->withPivot('proficiency')
            ->withTimestamps();
    }

}
