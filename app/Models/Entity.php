<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Entity extends Model {
    protected $fillable = ['entity_name', 'entity_type', 'country', 'management_company', 'is_known_flipper'];
    public function ownedJets(): HasMany { return $this->hasMany(Jet::class, 'current_entity_id'); }
    public function transactions(): HasMany { return $this->hasMany(Transaction::class); }
}
