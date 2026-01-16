<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Slider extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $table = "sliders";
    protected $fillable = ['title', 'link', 'description', 'status'];
    protected $casts = [
        'id'          => 'integer',
        'title'       => 'string',
        'description' => 'string',
        'status'      => 'integer',
        'link'        => 'string',
        'image_url'   => 'string',
    ];


    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('cover')->crop('crop-center', 1126, 400)->keepOriginalImageFormat()->sharpen(10);
    }

    public function getImageUrlAttribute(): string
    {
        // Use seeder images as primary source for modern implementation
        $title = strtolower(str_replace(' ', '_', $this->title));
        $display = env('DISPLAY', 'fashion');
        $seederPath = "/images/seeder/slider/{$display}/{$title}.png";

        // Check if seeder image exists
        if (file_exists(public_path($seederPath))) {
            return $seederPath;
        }

        // Fallback to media library URL
        if ($this->hasMedia('slider')) {
            $mediaUrl = $this->getFirstMediaUrl('slider', 'cover');
            if ($mediaUrl) {
                return $mediaUrl;
            }
        }

        return '';
    }
}
