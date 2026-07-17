<?php
declare(strict_types=1);
namespace Dpb\VirtualComponents\Repositories;

use Dpb\VirtualComponents\Mappers\DismountedComponentMapper;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;

class DismountedComponentRepository
{
    public function __construct(
        private readonly DismountedComponentMapper $dismountedComponentMapper,
        private readonly ConnectionInterface $dbConnection
    ) {}
    public function findPendingDismounts(): Collection
    {
        return $this->dismountedComponentMapper
            ->mapCollection(
                dismountedComponentsCollection: $this->fetchDataFromExternalDB()
            );
    }

    public function streamPendingDismounts(): LazyCollection
    {
        return $this->streamAllDataFromExternalDB();
    }

    private function fetchDataFromExternalDB(): Collection {
        return $this->dbConnection
            ->table('asset_movements as am')
            ->join('assets as a', 'am.asset_id', '=', 'a.id')
            ->join('asset_types as at', 'a.type_id', '=', 'at.id')
            ->join('tsk_task_items as tti', 'am.task_item_id', '=', 'tti.id')
            ->join('tms_task_assignments as tta', 'tti.task_id', '=', 'tta.task_id')
            ->join('asset_slots as sl', 'am.slot_id', '=', 'sl.id')
            ->join('fleet_vehicles as v', 'tta.subject_id', '=', 'v.id')
            ->join('fleet_vehicle_models as vm', 'v.model_id', '=', 'vm.id')
            ->whereNotNull('am.task_item_id')
            ->select([
                'a.serial_number',
                'tti.id as task_item_id',
                'at.id as component_type_id',
                'at.title as component_type_title',
                'v.code as vehicle_code',
                'vm.id as vehicle_model_id',
                'vm.title as vehicle_model_title',
                'sl.id as slot_id',
                'sl.order_number as slot_position',
                'sl.section as slot_section',
                'tti.date as dismounted_at'
            ])
            ->where(column: 'am.id', operator: '>', value: 99900)
            ->orderBy('tti.date', 'desc')
            ->get();
    }

    private function streamAllDataFromExternalDB(): LazyCollection {
        return $this->dbConnection
            ->table('asset_movements as am')
            ->join('assets as a', 'am.asset_id', '=', 'a.id')
            ->join('asset_types as at', 'a.type_id', '=', 'at.id')
            ->join('tsk_task_items as tti', 'am.task_item_id', '=', 'tti.id')
            ->join('tms_task_assignments as tta', 'tti.task_id', '=', 'tta.task_id')
            ->join('asset_slots as sl', 'am.slot_id', '=', 'sl.id')
            ->join('fleet_vehicles as v', 'tta.subject_id', '=', 'v.id')
            ->join('fleet_vehicle_models as vm', 'v.model_id', '=', 'vm.id')
            ->whereNotNull('am.task_item_id')
            ->select([
                'a.serial_number',
                'tti.id as task_item_id',
                'at.id as component_type_id',
                'at.title as component_type_title',
                'v.code as vehicle_code',
                'vm.id as vehicle_model_id',
                'vm.title as vehicle_model_title',
                'sl.id as slot_id',
                'sl.order_number as slot_position',
                'sl.section as slot_section',
                'tti.date as dismounted_at'
            ])
            ->orderBy('tti.date', 'desc')
            ->limit(100)
            ->lazy(chunkSize: 500);
    }
}