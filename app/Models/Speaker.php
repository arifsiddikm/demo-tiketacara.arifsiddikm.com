<?php
// app/Models/Speaker.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Speaker extends Model
{
    protected $fillable = ['event_id', 'name', 'title', 'photo', 'bio', 'linkedin', 'sort_order'];
    public function event(): BelongsTo { return $this->belongsTo(Event::class); }

    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo) return asset('storage/' . $this->photo);
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=6366f1&color=fff&size=200';
    }
}
