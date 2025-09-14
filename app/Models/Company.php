<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Company extends Model
{
    use HasFactory;

    protected $table = 'companies';

    protected $fillable = ['name'];

    public function graduates(): BelongsToMany
    {
        return $this->belongsToMany(Graduate::class, 'company_graduate')
                    ->withPivot('is_current', 'company_area')
                    ->withTimestamps();
    }

    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', "%$name%");
    }
}
