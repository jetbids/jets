// Add to the $fillable array:
protected $fillable = [
    'name', 'email', 'password', 'role', 'subscription_tier', 'report_credits',
];

// Add these relationships:
public function watchlists(): HasMany { return $this->hasMany(Watchlist::class); 