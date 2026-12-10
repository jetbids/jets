<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JetModel extends Model
{
    protected $fillable = ['manufacturer', 'model_name', 'jet_type', 'year_introduced'];

    public function jets(): HasMany { return $this->hasMany(Jet::class, 'model_id'); }
}