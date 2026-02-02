<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'files',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'files' => 'array',
    ];

    /**
     * Get the files as an array
     */
    public function getFilesListAttribute()
    {
        return $this->files ?? [];
    }

    /**
     * Add a file to the material
     */
    public function addFile($filename, $originalName, $size = null)
    {
        $files = $this->files ?? [];
        $files[] = [
            'filename' => $filename,
            'original_name' => $originalName,
            'size' => $size,
            'uploaded_at' => now()->toDateTimeString(),
        ];
        $this->files = $files;
        $this->save();
    }

    /**
     * Remove a file from the material
     */
    public function removeFile($index)
    {
        $files = $this->files ?? [];
        if (isset($files[$index])) {
            unset($files[$index]);
            $this->files = array_values($files); // Re-index array
            $this->save();
        }
    }
}
