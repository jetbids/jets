<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegistrationHistory extends Model
{
    protected $fillable = ['jet_id', 'tail_number', 'registry_country', 'registration_start_date', 'registration_end_date'];
    protected $casts = ['registration_start_date' => 'date', 'registration_end_date' => 'date'];

    public function jet(): BelongsTo { return $this->belongsTo(Jet::class); }
}