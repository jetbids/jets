<?php
namespace App\Filament\Pages;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use App\Models\Flight;
use App\Services\JetResolverService;
use Illuminate\Support\Facades\Storage;

class ImportFlightLogs extends Page {
    protected static ?string $navigationIcon = 'heroicon-o-arrow-up-tray';
    protected static string $view = 'filament.pages.import-flight-logs';
    protected static ?string $navigationLabel = 'Import Flight CSV';
    public $csvFile;

    public function form(Form $form): Form {
        return $form->schema([
            FileUpload::make('csvFile')->label('Upload Flight Log (CSV)')->acceptedFileTypes(['text/csv', 'text/plain', 'application/vnd.ms-excel'])->directory('flight-imports')->required()
        ]);
    }

    public function submit() {
        $data = $this->form->getState();
        $filePath = Storage::disk('local')->path($data['csvFile']);
        $resolver = app(JetResolverService::class);
        $processed = 0; $errors = 0;

        if (($handle = fopen($filePath, "r")) !== FALSE) {
            fgetcsv($handle); // Skip header
            while (($row = fgetcsv($handle, 1000, ",")) !== FALSE) {
                $tailNumber = trim($row[0]); $departure = trim($row[1]); $arrival = trim($row[2]);
                $date = trim($row[3]); $blockHours = (float) trim($row[4]);
                $jet = $resolver->resolveByTailNumber($tailNumber);
                if (!$jet) { $errors++; continue; }
                Flight::create(['jet_id' => $jet->id, 'departure_airport' => $departure, 'arrival_airport' => $arrival, 'departure_time' => $date, 'arrival_time' => $date]);
                $jet->increment('total_airframe_hours', $blockHours);
                $processed++;
            }
            fclose($handle);
        }
        Storage::disk('local')->delete($data['csvFile']);
        Notification::make()->title('Import Complete')->body("Processed {$processed} flights. {$errors} skipped.")->success()->send();
        $this->reset('csvFile');
    }
}
