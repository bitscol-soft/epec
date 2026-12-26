<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Project extends Model
{
    use HasFactory;

    public function getRouteKeyName()
    {
        return 'slug';
    }

    protected static function booted()
    {
        $makeSlug = function (Project $project) {
            if (empty($project->slug) && !empty($project->title)) {
                $base = \Illuminate\Support\Str::slug($project->title);
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->where('id', '!=', $project->id)->exists()) {
                    $slug = $base . '-' . $i++;
                }
                $project->slug = $slug;
            }
        };
        static::creating($makeSlug);
        static::updating($makeSlug);
    }

    protected $fillable = ['location_id', 'phase_id', 'type_id', 'category_id', 'title', 'slug', 'banner', 'address', 'duration', 'start_time', 'complete_time', 'building_size', 'construction_status', 'location_map', 'details'];

    public function galleries(): HasMany
    {
        return $this->hasMany(ProjectGallery::class);
    }

    public function image(): MorphOne
    {
        return $this->MorphOne(Image::class, 'imageable');

    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function phase(): BelongsTo
    {
        return $this->belongsTo(Phase::class);
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(Type::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

}