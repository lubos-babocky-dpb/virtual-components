<?php
declare(strict_types=1);
namespace Dpb\VirtualComponents\Services;

use App\Models\Stock\Operation;
use App\Models\Stock\OperationDetails\Inbound;
use Dpb\VirtualComponents\Builders\InboundPayloadBuilder;
use Dpb\VirtualComponents\DTOs\InboundCreationDTO;
use Dpb\VirtualComponents\Repositories\InboundCreationRepository;
use Illuminate\Support\Facades\DB;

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


        Inbound::create(attributes: $this->inboundMapper->mapToEloquentInboundAttributes(inboundCreationDTO: $dto));

        dd($dto);
        return DB::transaction(function () use ($dto) {
            $inboundDetails = Inbound::create([
                'title' => 'Príjemka - ' . ($dto->companyTitle ?? 'interná'),
                'order_nr' => $dto->orderNumber,
                'company' => $dto->companyTitle,
                'company_id' => $dto->companyId,
            ]);

            /** @var Operation $operation */
            $operation = $inboundDetails->operation()->create([
                'title' => 'Príjemka',
                'note' => $dto->notes,
                'created_at' => $dto->createdAt,
            ]);

            // 3. Vytvorenie položiek operácie (OperationItem)
            foreach ($dto->components as $index => $itemData) {
                $operation->items()->create([
                    'sorting' => $index,
                    // Tu namapujete vaše ID materiálu, napr. cez lookup zo serialNumber
                    'pcs' => 1, 
                    'unit' => 'ks',
                    'note' => $itemData['note'] ?? null,
                    'properties' => [
                        'serial_number' => $itemData['serial_number'] ?? null,
                    ],
                ]);
            }

            return $operation;
        });
    }
}