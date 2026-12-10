<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Flight extends Model
{
    protected $fillable = ['jet_id', 'departure_airport', 'arrival_airport', 'departure_time', 'arrival_time', 'flight_purpose'];
    protected $casts = ['departure_time' => 'datetime', 'arrival_time' => 'datetime'];

    public function jet(): BelongsTo { return $this->belongsTo(Jet::class); }
}