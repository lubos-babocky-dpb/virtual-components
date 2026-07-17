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
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use UnitEnum;

class AggregatesPage extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'dpb-virtual-components::filament.pages.aggregates';
    protected static null|string $navigationLabel = 'Agregáty';
    protected static null|string $title = '';
    protected static null|string|UnitEnum $navigationGroup = 'stock';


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
        return function (DismountedComponentMapper $dismountedComponentMapper): array {
        $components = $this->getCachedDismountedComponents();

        // Získanie aktívnych vyhľadávaní zo stĺpcov (Filament ich ukladá sem)
        $searches = $this->tableColumnSearches ?? [];

        if (! empty($searches)) {
            $components = $components->filter(function (DismountedComponentDTO $dto) use ($searches): bool {
                foreach ($searches as $column => $query) {
                    if ($query === null || $query === '') {
                        continue;
                    }

                    $value = match ($column) {
                        'serial_number' => $dto->serialNumber,
                        'vehicle_model_title' => $dto->vehicleModelTitle,
                        'component_type_title' => $dto->componentTypeTitle,
                        'vehicle_code' => $dto->vehicleCode,
                        'task_item_id' => (string) $dto->taskItemId,
                        default => null,
                    };

                    if ($value === null) {
                        continue;
                    }

                    // Case-insensitive AND filter
                    if (stripos($value, $query) === false) {
                        return false;
                    }
                }

                return true;
            });
        }

        return $components
            ->map(
                callback: fn(DismountedComponentDTO $dismountedComponent)
                    => $dismountedComponentMapper->mapToArray($dismountedComponent)
            )
            ->toArray();
        };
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
}