<?php
declare(strict_types=1);
namespace Dpb\VirtualComponents\Repositories;

use App\Models\Stock\Operation;
use App\Models\Stock\OperationDetails\Inbound;
use Illuminate\Support\Facades\DB;

class InboundCreationRepository
{
    public function store(
        array $inboundData,
        array $operationData,
        array $itemsData
    ): Operation {
        return DB::transaction(function() use ($inboundData, $operationData, $itemsData) {
            $inbound = Inbound::create($inboundData);
            $operation = $inbound->operation()->create($operationData);
            foreach ($itemsData as $item) {
                $operation->items()->create($item);
            }
            return $operation;
        });
    }
}