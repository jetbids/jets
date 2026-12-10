<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EngineProgram extends Model
{
    protected $fillable = ['jet_id', 'engine_model', 'program_name', 'is_enrolled', 'coverage_type', 'left_engine_hours_since_new', 'right_engine_hours_since_new'];

    public function jet(): BelongsTo { return $this->belongsTo(Jet::class); }
}