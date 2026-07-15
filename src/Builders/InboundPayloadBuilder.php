<?php
declare(strict_types=1);
namespace Dpb\VirtualComponents\Builders;

use Dpb\VirtualComponents\DTOs\DismountedComponentDTO;
use Dpb\VirtualComponents\DTOs\InboundCreationDTO;
use Illuminate\Support\Collection;

class InboundPayloadBuilder
{
    public function __construct(
        private readonly InboundCreationDTO $inboundCreationDTO
    ) {}

    public function toInboundEloquentAttributes(): array {
        return [
            'title' => 'Príjemka - ' . ($this->inboundCreationDTO->companyTitle ?? 'interná'),
            'order_nr' => $this->inboundCreationDTO->orderNumber,
            'order_id' => $this->inboundCreationDTO->orderId,
            'company' => $this->inboundCreationDTO->companyTitle,
            'company_id' => $this->inboundCreationDTO->companyId,
        ];
    }

    public function toOperationEloquentAttributes(): array {
        return [
            'note' => $this->inboundCreationDTO->note,
            'created_at' => $this->inboundCreationDTO->createdAt,
        ];
    }

    public function toArrayOfItemsEloquentAttributes(): array {
        return (new Collection($this->inboundCreationDTO->components ?? []))
            ->map(function (DismountedComponentDTO $component, int $key) {
                if ($component->materialId === null) {
                    throw new \LogicException(
                        sprintf(
                            "Cannot construct inbound payload. Component with serial number '%s' is missing a mapped internal materialId.",
                            $component->serialNumber
                        )
                    );
                }

                return [
                    'sorting' => $key,
                    'datahub_material_id' => $component->materialId,
                    'pcs' => 1,
                    'note' => $component->note,
                    'properties' => [
                        'serial_number' => $component->serialNumber,
                        'task_item_id' => $component->taskItemId,
                        'component_type_id' => $component->componentTypeId,
                        'component_type_title' => $component->componentTypeTitle,
                        'vehicle_code' => $component->vehicleCode,
                        'vehicle_model_id' => $component->vehicleModelId,
                        'vehicle_model_title' => $component->vehicleModelTitle,
                        'slot_id' => $component->slotId,
                        'slot_position' => $component->slotPosition,
                        'slot_section' => $component->slotSection,
                    ],
                ];
            })
            ->toArray();
    }
}