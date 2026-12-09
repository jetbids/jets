<?php
namespace App\Services;
use App\Models\Jet;

class JetComparisonService {
    public function compare(Jet $jetA, Jet $jetB): array {
        return [
            'jet_a' => $this->formatJetData($jetA),
            'jet_b' => $this->formatJetData($jetB),
            'differences' => $this->calculateKeyDifferences($jetA, $jetB),
        ];
    }
    private function formatJetData(Jet $jet): array {
        $config = $jet->configuration;
        $engines = $jet->enginePrograms->first();
        return [
            'tail_number' => $jet->tail_number,
            'model' => $jet->model->manufacturer . ' ' . $jet->model->model_name,
            'year_built' => $jet->year_built,
            'total_hours' => $jet->total_airframe_hours,
            'passenger_capacity' => $config?->passenger_capacity ?? 'Unknown',
            'engine_program' => $engines?->program_name ?? 'Not Enrolled',
            'current_owner' => $jet->currentEntity?->entity_name ?? 'Unknown',
        ];
    }
    private function calculateKeyDifferences(Jet $jetA, Jet $jetB): array {
        $diffs = [];
        $progA = $jetA->enginePrograms->first()?->is_enrolled ?? false;
        $progB = $jetB->enginePrograms->first()?->is_enrolled ?? false;
        if ($progA !== $progB) $diffs[] = 'Engine Maintenance Program mismatch.';
        $hourDiff = abs($jetA->total_airframe_hours - $jetB->total_airframe_hours);
        if ($hourDiff > 500) $diffs[] = "Significant airframe hour difference ({$hourDiff} hours).";
        return $diffs;
    }
}
