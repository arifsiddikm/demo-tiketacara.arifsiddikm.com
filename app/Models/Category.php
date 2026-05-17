<?php
// app/Models/Category.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'icon', 'color', 'description', 'is_active', 'sort_order'];

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function activeEventsCount(): int
    {
        return $this->events()->where('status', 'published')->where('is_active', true)->count();
    }
}
