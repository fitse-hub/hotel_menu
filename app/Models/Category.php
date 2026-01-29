<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'description',
        'icon',
        'parent_id',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationship: Foods in this category
    public function foods()
    {
        return $this->hasMany(Food::class);
    }

    // Relationship: Parent category
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Relationship: Child categories (subcategories)
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('sort_order');
    }

    // Relationship: All descendants (recursive)
    public function descendants()
    {
        return $this->children()->with('descendants');
    }

    // Scope: Only main categories (no parent)
    public function scopeMainCategories($query)
    {
        return $query->whereNull('parent_id')->orderBy('sort_order');
    }

    // Scope: Only subcategories (has parent)
    public function scopeSubCategories($query)
    {
        return $query->whereNotNull('parent_id')->orderBy('sort_order');
    }

    // Scope: Active categories
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Helper: Check if category is main category
    public function isMainCategory()
    {
        return is_null($this->parent_id);
    }

    // Helper: Check if category has subcategories
    public function hasChildren()
    {
        return $this->children()->count() > 0;
    }

    // Helper: Get full category path (e.g., "Drinks > Hot Drinks")
    public function getFullPathAttribute()
    {
        $path = collect([$this->name]);
        $parent = $this->parent;
        
        while ($parent) {
            $path->prepend($parent->name);
            $parent = $parent->parent;
        }
        
        return $path->implode(' > ');
    }

    // Helper: Get all foods including from subcategories
    public function getAllFoods()
    {
        $foods = $this->foods;
        
        foreach ($this->children as $child) {
            $foods = $foods->merge($child->getAllFoods());
        }
        
        return $foods;
    }

    // Helper: Get category level (0 = main, 1 = sub, etc.)
    public function getLevel()
    {
        $level = 0;
        $parent = $this->parent;
        
        while ($parent) {
            $level++;
            $parent = $parent->parent;
        }
        
        return $level;
    }

    // Helper: Get indented name for admin display
    public function getIndentedNameAttribute()
    {
        $indent = str_repeat('— ', $this->getLevel());
        return $indent . $this->name;
    }
}
