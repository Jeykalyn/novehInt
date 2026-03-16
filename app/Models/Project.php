<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Project extends Model
{
    protected $fillable = [
        'title',
        'location',
        'category',
        'year',
        'description',
        'status',
        // NOTE: 'images' is intentionally NOT in fillable
        // It is managed only via setImagesArray() to prevent corruption
    ];

    // NO $casts for images — prevents double-encoding

    /**
     * Always returns a plain PHP array of image URLs.
     */
    public function getImages(): array
    {
        $raw = $this->getRawOriginal('images');
        if (empty($raw)) return [];
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? array_values($decoded) : [];
    }

    /**
     * Persist image paths directly via DB query — bypasses Eloquent dirty tracking entirely.
     */
    public function setImagesArray(array $paths): void
    {
        $json = json_encode(array_values($paths));
        DB::table('projects')->where('id', $this->id)->update(['images' => $json]);
        // Sync the in-memory model so subsequent reads are correct
        $this->setRawAttributes(array_merge($this->getRawOriginal(), ['images' => $json]), true);
    }
}
