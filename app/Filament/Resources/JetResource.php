<?php
namespace App\Filament\Resources;
use App\Filament\Resources\JetResource\Pages;
use App\Models\Jet;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use App\Services\JetComparisonService;

class JetResource extends Resource {
    protected static ?string $model = Jet::class;
    protected static ?string $navigationIcon = 'heroicon-o-airplane';
    protected static ?string $navigationLabel = 'Fleet Intelligence';

    public static function form(Form $form): Form {
        return $form->schema([
            Forms\Components\TextInput::make('tail_number')->required()->unique(ignoreRecord: true),
            Forms\Components\Select::make('model_id')->relationship('model', 'model_name')->searchable()->preload()->required(),
            Forms\Components\Select::make('current_entity_id')->relationship('currentEntity', 'entity_name')->searchable()->preload(),
            Forms\Components\TextInput::make('year_built')->numeric()->required(),
            Forms\Components\TextInput::make('total_airframe_hours')->numeric()->default(0),
        ]);
    }

    public static function table(Table $table): Table {
        return $table->columns([
            Tables\Columns\TextColumn::make('tail_number')->searchable()->sortable()->weight('bold'),
            Tables\Columns\TextColumn::make('model.manufacturer')->label('Make')->sortable(),
            Tables\Columns\TextColumn::make('model.model_name')->label('Model')->sortable(),
            Tables\Columns\TextColumn::make('currentEntity.entity_name')->label('Current Owner')->searchable(),
            Tables\Columns\TextColumn::make('total_airframe_hours')->label('Total Hours')->suffix(' hrs')->sortable(),
        ])->actions([
            Tables\Actions\EditAction::make(),
            Action::make('compare')->label('Compare')->icon('heroicon-o-arrows-pointing-out')->color('info')
                ->form([Forms\Components\Select::make('compare_with_jet_id')->label('Compare Against')->options(Jet::where('id', '!=', fn($query)=>$query)->pluck('tail_number', 'id'))->searchable()->required()])
                ->action(function (array $data, Jet $record) {
                    $jetB = Jet::find($data['compare_with_jet_id']);
                    dd(app(JetComparisonService::class)->compare($record, $jetB));
                }),
        ]);
    }
    public static function getPages(): array {
        return ['index' => Pages\ListJets::route('/'), 'create' => Pages\CreateJet::route('/create'), 'edit' => Pages\EditJet::route('/{record}/edit')];
    }
}
