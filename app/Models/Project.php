<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'profile_id',
        'nama',
        'deskripsi',
        'icon',
        'gradient',
        'teknologi',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'teknologi' => 'array',
        ];
    }

    /**
     * @return BelongsTo<Profile, Project>
     */
    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }
}
