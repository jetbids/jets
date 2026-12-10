<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = ['jet_id', 'previous_entity_id', 'new_entity_id', 'transaction_date', 'price', 'currency', 'notes'];
    protected $casts = ['transaction_date' => 'date'];

    public function jet(): BelongsTo { return $this->belongsTo(Jet::class); }
    public function previousEntity(): BelongsTo { return $this->belongsTo(Entity::class, 'previous_entity_id'); }
    public function newEntity(): BelongsTo { return $this->belongsTo(Entity::class, 'new_entity_id'); }
}