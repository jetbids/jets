<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Watchlist extends Model
{
    protected $fillable = ['user_id', 'watchable_type', 'watchable_id', 'alert_triggers'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function watchable(): MorphTo { return $this->morphTo(); } // Allows watching Jets, Entities, or Models
}