<?php
declare(strict_types=1);
namespace Dpb\VirtualComponents\DTOs;

use Carbon\CarbonImmutable;

readonly final class DismountedComponentDTO
{
    public function __construct(
        public string $serialNumber,
        public int $taskItemId,
        public int $componentTypeId,
        public string $componentTypeTitle,
        public string $vehicleCode,
        public int $vehicleModelId,
        public string $vehicleModelTitle,
        public int $slotId,
        public int $slotPosition,
        public string $slotSection,
        public CarbonImmutable $dismountedAt,
        public ?string $note = null,
        public ?int $materialId = null
    ) {}

    public function getTitle(): string
    {
        return sprintf(
            '%s %s/%s - %s: %s',
            $this->componentTypeTitle,
            $this->slotSection,
            $this->slotPosition,
            $this->vehicleCode,
            $this->vehicleModelTitle
        );
    }

    public function withNote(
        string $note
    ): self {
        return new self(
            serialNumber: $this->serialNumber,
            taskItemId: $this->taskItemId,
            componentTypeId: $this->componentTypeId,
            componentTypeTitle: $this->componentTypeTitle,
            vehicleCode: $this->vehicleCode,
            vehicleModelId: $this->vehicleModelId,
            vehicleModelTitle: $this->vehicleModelTitle,
            slotId: $this->slotId,
            slotPosition: $this->slotPosition,
            slotSection: $this->slotSection,
            dismountedAt: $this->dismountedAt,
            note: $note,
            materialId: $this->materialId
        );
    }

    public function withMaterialId(
        int $materialId
    ): self {
        return new self(
            serialNumber: $this->serialNumber,
            taskItemId: $this->taskItemId,
            componentTypeId: $this->componentTypeId,
            componentTypeTitle: $this->componentTypeTitle,
            vehicleCode: $this->vehicleCode,
            vehicleModelId: $this->vehicleModelId,
            vehicleModelTitle: $this->vehicleModelTitle,
            slotId: $this->slotId,
            slotPosition: $this->slotPosition,
            slotSection: $this->slotSection,
            dismountedAt: $this->dismountedAt,
            note: $this->note,
            materialId: $materialId
        );
    }
}