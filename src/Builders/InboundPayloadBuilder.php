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
            ->map(fn(DismountedComponentDTO $component, int $key) => [
                'sorting' => $key,
                'datahub_material_id' => 999999022,
                'pcs' => 1,
                'note' => $component->note,
                'properties' => [
                    'serial_number' => $component->serialNumber
                ],
            ])
            ->toArray();
    }
}