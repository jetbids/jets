<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JetConfiguration extends Model
{
    protected $fillable = ['jet_id', 'passenger_capacity', 'interior_layout', 'galley_location', 'has_crew_rest', 'has_wifi', 'wifi_type', 'exterior_paint_description'];

    public function jet(): BelongsTo { return $this->belongsTo(Jet::class); }
}