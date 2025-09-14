<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Graduate extends Model
{
    use HasFactory;

    protected $table = 'graduates';

    protected $fillable = [
        'name',
        'birth_date',
        'phone',
        'address',
        'email',
        'linkedin_name',
        'facebook_name',
        'facebook_link',
        'twitter',
        'undergraduate_graduation_year',
        'graduation_modality',
        'city_id'
    ];

    protected $casts = [
        'birth_date' => 'date',
        'is_current' => 'boolean',
    ];

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class, 'company_graduate')
                    ->withPivot('is_current', 'company_area')
                    ->withTimestamps();
    }

    public function academicTitles(): BelongsToMany
    {
        return $this->belongsToMany(AcademicTitle::class, 'academic_title_graduate')
                    ->withTimestamps();
    }

    public function knowledgeAreas(): BelongsToMany
    {
        return $this->belongsToMany(KnowledgeArea::class, 'knowledge_area_graduate')
                    ->withTimestamps();
    }

    // Scopes
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', "%$name%");
    }

    public function scopeCity($query, $cityId)
    {
        return $query->where('city_id', $cityId);
    }

    public function scopeGraduationYear($query, $year)
    {
        return $query->where('undergraduate_graduation_year', $year);
    }

    public function scopeModality($query, $modality)
    {
        return $query->where('graduation_modality', 'like', "%$modality%");
    }
}
