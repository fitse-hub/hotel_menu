<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Food extends Model
{
    protected $table = 'foods';
    
    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
        'category_id',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_available' => 'boolean',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the food image URL with fallback to default image
     */
    public function getImageUrlAttribute()
    {
        // Check if image field has value and file exists
        if ($this->image && !empty(trim($this->image))) {
            $imagePath = storage_path('app/public/' . $this->image);
            if (file_exists($imagePath) && is_file($imagePath)) {
                return asset('storage/' . $this->image);
            }
        }
        
        return asset('images/defaults/food-placeholder.svg');
    }

    /**
     * Check if the food has a custom image
     */
    public function hasCustomImage()
    {
        if (!$this->image || empty(trim($this->image))) {
            return false;
        }
        
        $imagePath = storage_path('app/public/' . $this->image);
        return file_exists($imagePath) && is_file($imagePath);
    }

    /**
     * Get image type (custom or default)
     */
    public function getImageType()
    {
        return $this->hasCustomImage() ? 'custom' : 'default';
    }
}
