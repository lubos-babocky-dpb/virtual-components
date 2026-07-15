<?php
declare(strict_types=1);
namespace Dpb\VirtualComponents\Mappers;

use Carbon\Carbon;
use Dpb\VirtualComponents\DTOs\InboundCreationDTO;
use Exception;
use Illuminate\Support\Collection;

class InboundMapper
{
    public function __construct(
        private readonly DismountedComponentMapper $dismountedComponentMapper
    ) {}

    public function mapFromFormData(
        array $formData
    ): InboundCreationDTO {
        return new InboundCreationDTO(
            createdAt: is_string($formData['created_at'] ?? null)
                ? Carbon::parse($formData['created_at'])
                : Carbon::now(),
            orderNumber: $formData['order_number'] ?? null,
            orderId: $formData['order_id'],
            companyTitle: $formData['company_title'] ?? null,
            companyId: $formData['company_id'] ?? null,
            note: $formData['notes'] ?? null,
            components: $this->mapComponentsFromFormData($formData['components'] ?? [])
        );
    }

    private function mapComponentsFromFormData(
        array $components
    ): Collection {
        return (new Collection($components))
            ->map(function (array $item) {
                $dto = $this->dismountedComponentMapper->mapFromArray($item['original_data']);

                if (isset($item['material_id'])) {
                    $dto = $dto->withMaterialId((int) $item['material_id']);
                }

                if (isset($item['note'])) {
                    $dto = $dto->withNote($item['note']);
                }

                return $dto;
            });
    }

    public function mapToEloquentInboundAttributes(
        InboundCreationDTO $inboundCreationDTO
    ): array {
        return [

        ];
    }
}