<?php
declare(strict_types=1);
namespace Dpb\VirtualComponents\Filament\Pages;

use Carbon\Carbon;
use Closure;
use Dpb\VirtualComponents\DTOs\DismountedComponentDTO;
use Dpb\VirtualComponents\Mappers\DismountedComponentMapper;
use Dpb\VirtualComponents\Mappers\InboundMapper;
use Dpb\VirtualComponents\Services\DismountedSyncService;
use Dpb\VirtualComponents\Services\InboundCreationService;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use UnitEnum;

class VirtualComponentsPage extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'dpb-virtual-components::filament.pages.virtual-components-dashboard';
    protected static null|string $navigationLabel = 'Virtuálne komponenty';
    protected static null|string $title = 'Agregáty';
    protected static null|string|UnitEnum $navigationGroup = 'stock';

    public function table(
        Table $table
    ): Table {
        return $table
            ->records($this->getPendingDismountsClosure())
            ->columns($this->getTableColumns())
            ->recordClasses(fn () => 'cursor-pointer hover:bg-gray-100')
            ->headerActions([
                BulkAction::make('createMultiple')
                    ->label('Vytvoriť príjemku pre označené')
                    ->icon('heroicon-o-plus')
                    ->modalHeading('Vytvoriť novú príjemku')
                    ->modalWidth('full')
                    ->closeModalByClickingAway(false)
                    ->mountUsing($this->fillFormWithMultipleRecords())
                    ->schema($this->getCreateActionSchema())
                    ->action($this->handleCreateAction())
                    ->deselectRecordsAfterCompletion(),
            ])
            ->recordActions([
                Action::make('create')
                    ->label('Vytvoriť príjemku')
                    ->icon('heroicon-o-plus')
                    ->modalHeading('Vytvoriť novú príjemku')
                    ->modalWidth('full')
                    ->closeModalByClickingAway(false)
                    ->mountUsing($this->fillFormWithSingleRecord())
                    ->schema($this->getCreateActionSchema())
                    ->action($this->handleCreateAction())
            ]);
    }

    public function handleCreateAction(): Closure
    {
        return fn (array $data, InboundCreationService $service, InboundMapper $mapper)
            => $service->handle(inboundCreationDTO: $mapper->mapFromFormData(formData: $data));
    }

    public static function canAccess(): bool
    {
        return true;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return true;
    }

    private function getCachedDismountedComponents()
    {
        $cacheKey = 'dismounted_components_' . $this->getId();
        return Cache::remember(
            key: $cacheKey,
            ttl: now()->addMinutes(10),
            callback: fn() => App::make(DismountedSyncService::class)->getPending()
        );
    }

    public function getPendingDismountsClosure(): Closure
    {
        return fn(DismountedComponentMapper $dismountedComponentMapper) => $this
            ->getCachedDismountedComponents()
            ->map(
                callback: fn(DismountedComponentDTO $dismountedComponent)
                    => $dismountedComponentMapper->mapToArray($dismountedComponent)
            );
    }

    private function fillFormWithComponents(Schema $form, iterable $records): void
    {
        $collection = collect($records);
        $form->fill([
            'created_at' => Carbon::now(),
            'components' => $collection->map(fn($record) => [
                'original_data' => $record,
                'component' => $record['serial_number'],
                'serial_number' => $record['serial_number'],
            ])->toArray(),
        ]);
    }

    public function fillFormWithSingleRecord(): Closure
    {
        return fn(Schema $form, array $record) => $this->fillFormWithComponents($form, [$record]);
    }

    public function fillFormWithMultipleRecords(): Closure
    {
        return fn(Schema $form, Collection $records) => $this->fillFormWithComponents($form, $records);
    }

    private function getTableColumns(): array {
        return [
            TextColumn::make('serial_number')
                ->label('Sériové číslo'),
            TextColumn::make('vehicle_model_title')
                ->label('Typ vozidla'),
            TextColumn::make('component_type_title')
                ->label('Typ agregátu'),
            TextColumn::make('vehicle_code')
                ->label('Vozidlo'),
            TextColumn::make('task_item_id')
                ->label('Podzákazka')
        ];
    }

    private function getActionSchema(): array
    {
        return [
            Hidden::make('order_id')
                ->default(1),
            DateTimePicker::make('created_at')
                ->label('Vytvorené')
                ->default(Carbon::now()),
            TextInput::make('order_number')
                ->label('Číslo objednávky'),
            TextInput::make('company_title')
                ->label('Spoločnosť'),
            TextInput::make('company_id')
                ->label('ID Spoločnosti'),
            Textarea::make('notes')
                ->label('Poznámky')
        ];
    }

    private function getRepeaterSchema(): array {
        return [
            Hidden::make('original_data'),
            Select::make('component')
                ->label('Materiál')
                ->options(
                    options: fn(Get $get, $state) => $this->getCachedDismountedComponents()
                        ->filter(
                            fn(DismountedComponentDTO $item)
                                => $item->serialNumber === $state
                                || !in_array($item->serialNumber, array_column($get('../../components') ?? [], 'component'))
                        )
                        ->mapWithKeys(fn(DismountedComponentDTO $item) => [$item->serialNumber => $item->getTitle()])
                )
                ->live()
                ->afterStateUpdated(function ($state, Set $set, DismountedComponentMapper $dismountedComponentMapper) {
                    $dismountedComponentsDto = $this->getCachedDismountedComponents()
                        ->firstWhere('serialNumber', $state);
                    $set('serial_number', $dismountedComponentsDto?->serialNumber ?? null);
                    $set('original_data', $dismountedComponentMapper->mapToArray($dismountedComponentsDto));
                })
                ->disabled(fn ($state) => !empty($state))
                ->dehydrated(),
            TextInput::make('serial_number')
                ->label('Sériové číslo')
                ->disabled(true)
                ->dehydrated(),
            Select::make('position')
                ->options([])
                ->nullable()
                ->searchable(),
            DatePicker::make('expiration_date'),
            TextInput::make('note')
                ->label('Poznámka')
        ];
    }

    private function getCreateActionSchema(): array
    {
        return [
            Grid::make(5)
                ->schema($this->getActionSchema()),
            Repeater::make('components')
                ->table([
                    TableColumn::make('Materiál')
                        ->alignment(Alignment::Start)
                        ->markAsRequired(),
                    TableColumn::make('Sériové číslo'),
                    TableColumn::make('Pozícia'),
                    TableColumn::make('Dátum expirácie'),
                    TableColumn::make('Poznámka'),
                ])
                ->schema($this->getRepeaterSchema())
                ->columns(3)
                ->columnSpanFull()
                ->addActionLabel('Pridať materiál')
        ];
    }
}