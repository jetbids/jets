<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Jet extends Model {
    protected $fillable = ['tail_number', 'model_id', 'year_built', 'current_entity_id', 'status', 'total_airframe_hours'];
    public function model() { return $this->belongsTo(JetModel::class, 'model_id'); }
    public function currentEntity() { return $this->belongsTo(Entity::class, 'current_entity_id'); }
    public function registrationHistory(): HasMany { return $this->hasMany(RegistrationHistory::class); }
    public function configuration(): HasOne { return $this->hasOne(JetConfiguration::class); }
    public function enginePrograms(): HasMany { return $this->hasMany(EngineProgram::class); }
    public function flights(): HasMany { return $this->hasMany(Flight::class); }
}
