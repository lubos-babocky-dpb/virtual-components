<?php

declare(strict_types=1);

namespace Dpb\VirtualComponents\Mappers;

use Carbon\CarbonImmutable;
use Dpb\VirtualComponents\DTOs\DismountedComponentDTO;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use InvalidArgumentException;
use TypeError;
use stdClass;

final class DismountedComponentMapper
{
    public function mapFromDatabase(
        stdClass $record
    ): DismountedComponentDTO {
        return $this->mapFromArray((array) $record);
    }

    /**
     * @param array<string, mixed> $data
     * @throws InvalidArgumentException
     */
    public function mapFromArray(
        array $data
    ): DismountedComponentDTO {
        try {
            return new DismountedComponentDTO(
                serialNumber: $data['serial_number'] ?? throw new InvalidArgumentException("Missing field: 'serial_number'"),
                taskItemId: $data['task_item_id'] ?? throw new InvalidArgumentException("Missing field: 'task_item_id'"),
                componentTypeId: $data['component_type_id'] ?? throw new InvalidArgumentException("Missing field: 'component_type_id'"),
                componentTypeTitle: $data['component_type_title'] ?? throw new InvalidArgumentException("Missing field: 'component_type_title'"),
                vehicleCode: $data['vehicle_code'] ?? '',
                vehicleModelId: $data['vehicle_model_id'] ?? throw new InvalidArgumentException("Missing field: 'vehicle_model_id'"),
                vehicleModelTitle: $data['vehicle_model_title'] ?? throw new InvalidArgumentException("Missing field: 'vehicle_model_title'"),
                slotId: $data['slot_id'] ?? throw new InvalidArgumentException("Missing field: 'slot_id'"),
                slotPosition: $data['slot_position'] ?? throw new InvalidArgumentException("Missing field: 'slot_position'"),
                slotSection: $data['slot_section'] ?? throw new InvalidArgumentException("Missing field: 'slot_section'"),
                dismountedAt: CarbonImmutable::parse($data['dismounted_at'] ?? throw new InvalidArgumentException("Missing field: 'dismounted_at'")),
                note: $data['note'] ?? null,
                materialId: isset($data['material_id']) ? (int) $data['material_id'] : null
            );
        } catch (TypeError $e) {
            throw new InvalidArgumentException(
                sprintf("Data type mismatch during DTO hydration: %s", $e->getMessage()),
                0,
                $e
            );
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function mapToArray(
        DismountedComponentDTO $dto
    ): array {
        return [
            'serial_number' => $dto->serialNumber,
            'task_item_id' => $dto->taskItemId,
            'component_type_id' => $dto->componentTypeId,
            'component_type_title' => $dto->componentTypeTitle,
            'vehicle_code' => $dto->vehicleCode,
            'vehicle_model_id' => $dto->vehicleModelId,
            'vehicle_model_title' => $dto->vehicleModelTitle,
            'slot_id' => $dto->slotId,
            'slot_position' => $dto->slotPosition,
            'slot_section' => $dto->slotSection,
            'dismounted_at' => $dto->dismountedAt->toDateString(),
            'note' => $dto->note,
            'material_id' => $dto->materialId,
        ];
    }

    /**
     * @param Collection<int, stdClass> $dismountedComponentsCollection
     * @return Collection<int, DismountedComponentDTO>
     */
    public function mapCollection(
        Collection $dismountedComponentsCollection
    ): Collection {
        return $dismountedComponentsCollection
            ->map(fn(stdClass $record) => $this->mapFromDatabase($record));
    }
}