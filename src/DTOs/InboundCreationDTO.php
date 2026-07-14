<?php
declare(strict_types=1);
namespace Dpb\VirtualComponents\DTOs;

use Carbon\Carbon;
use Illuminate\Support\Collection;

readonly class InboundCreationDTO
{
    /**
     * @param Collection<int, DismountedComponentDTO> $components
     */
    public function __construct(
        public Carbon $createdAt,
        public ?string $orderNumber,
        public ?int $orderId,
        public ?string $companyTitle,
        public ?string $companyId,
        public ?string $note,
        public Collection $components,
    ) {}
}