<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KnowledgeArea extends Model
{
    use HasFactory;

    protected $table = 'knowledge_areas';

    protected $fillable = ['area_name'];

    public function graduates(): BelongsToMany
    {
        return $this->belongsToMany(Graduate::class, 'knowledge_area_graduate')
                    ->withTimestamps();
    }

    public function scopeArea($query, $area)
    {
        return $query->where('area_name', 'like', "%$area%");
    }
}
