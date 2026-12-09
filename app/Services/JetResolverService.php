<?php
namespace App\Services;
use App\Models\Jet;
use App\Models\RegistrationHistory;

class JetResolverService {
    public function resolveByTailNumber(string $tailNumber): ?Jet {
        $jet = Jet::where('tail_number', $tailNumber)->first();
        if ($jet) return $jet;
        $history = RegistrationHistory::where('tail_number', $tailNumber)->first();
        return $history ? $history->jet : null;
    }
}
