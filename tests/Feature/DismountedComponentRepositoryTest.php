<?php

declare(strict_types=1);

namespace Tests\Feature;

use Carbon\CarbonImmutable;
use Dpb\VirtualComponents\DTOs\DismountedComponentDTO;
use Dpb\VirtualComponents\Repositories\DismountedComponentRepository;
use Tests\TestCase;

class DismountedComponentRepositoryTest extends TestCase
{
    private DismountedComponentRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->repository = $this->app->make(DismountedComponentRepository::class);
    }

    public function test_database_schema_and_mapping_matches_dto_structure(): void
    {
        $results = $this->repository->findPendingDismounts();

        $this->assertNotEmpty(
            $results,
            'Repozitár vrátil prázdnu kolekciu. Pre overenie mapovania schémy sú v DB potrebné testovacie dáta.'
        );

        $this->assertContainsOnlyInstancesOf(
            DismountedComponentDTO::class, 
            $results,
            'Výsledok obsahuje neočakávané objekty. Mapovanie na DTO zlyhalo.'
        );

        /** @var DismountedComponentDTO $item */
        $item = $results->first();

        $this->assertIsString($item->serialNumber, 'Database column mapped to serialNumber must be of type string.');
        $this->assertIsInt($item->taskItemId, 'Database column mapped to taskItemId must be of type integer.');
        $this->assertIsInt($item->componentTypeId, 'Database column mapped to componentTypeId must be of type integer.');
        $this->assertIsString($item->componentTypeTitle, 'Database column mapped to componentTypeTitle must be of type string.');
        $this->assertIsString($item->vehicleCode, 'Database column mapped to vehicleCode must be of type string.');
        $this->assertIsInt($item->vehicleModelId, 'Database column mapped to vehicleModelId must be of type integer.');
        $this->assertIsString($item->vehicleModelTitle, 'Database column mapped to vehicleModelTitle must be of type string.');
        $this->assertIsInt($item->slotId, 'Database column mapped to slotId must be of type integer.');
        $this->assertIsInt($item->slotPosition, 'Database column mapped to slotPosition must be of type integer.');
        $this->assertIsString($item->slotSection, 'Database column mapped to slotSection must be of type string.');
        
        $this->assertInstanceOf(CarbonImmutable::class, $item->dismountedAt);
        
        $this->assertTrue(
            is_string($item->note) || is_null($item->note), 
            'Database column mapped to note must be string or null.'
        );
    }
}