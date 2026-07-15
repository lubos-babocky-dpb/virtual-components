<?php
declare(strict_types=1);
namespace Dpb\VirtualComponents\Services;

use App\Models\Stock\Operation;
use Dpb\VirtualComponents\Builders\InboundPayloadBuilder;
use Dpb\VirtualComponents\DTOs\InboundCreationDTO;
use Dpb\VirtualComponents\Repositories\InboundCreationRepository;

class InboundCreationService
{
    public function __construct(
        private readonly InboundCreationRepository $inboundCreationRepository
    ) {}

    public function handle(InboundCreationDTO $inboundCreationDTO): Operation
    {
        $builder = new InboundPayloadBuilder($inboundCreationDTO);
        return $this->inboundCreationRepository->store(
            inboundData: $builder->toInboundEloquentAttributes(),
            operationData: $builder->toOperationEloquentAttributes(),
            itemsData: $builder->toArrayOfItemsEloquentAttributes()
        );
    }
}