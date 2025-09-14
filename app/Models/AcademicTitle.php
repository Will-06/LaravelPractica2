<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AcademicTitle extends Model
{
    use HasFactory;

    protected $table = 'academic_titles';

    protected $fillable = ['title_name'];

    public function graduates(): BelongsToMany
    {
        return $this->belongsToMany(Graduate::class, 'academic_title_graduate')
                    ->withTimestamps();
    }

    // Scope para buscar por nombre de título
    public function scopeTitle($query, $title)
    {
        return $query->where('title_name', 'like', "%$title%");
    }
}
