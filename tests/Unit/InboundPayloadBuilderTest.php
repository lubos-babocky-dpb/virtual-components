<?php

namespace Tests\Unit;

use Tests\TestCase;
use Dpb\VirtualComponents\DTOs\InboundCreationDTO;
use Dpb\VirtualComponents\Builders\InboundPayloadBuilder;

class InboundPayloadBuilderTest extends TestCase
{
    public function test_it_correctly_maps_dto_to_eloquent_attributes()
    {
        // Arrange
        $dto = new InboundCreationDTO(
            createdAt: now(),
            orderNumber: 'ORD-123',
            orderId: 1,
            companyTitle: 'DPB a.s.',
            companyId: '12345',
            note: 'Testovacia poznámka',
            components: collect([])
        );

        $builder = new InboundPayloadBuilder($dto);

        // Act
        $result = $builder->toInboundEloquentAttributes();

        // Assert
        $this->assertEquals([
            // 'title' => 'Príjemka - DPB a.s.', // VYMAZAŤ, v DB neexistuje
            'order_nr'   => 'ORD-123',
            'order_id'   => 1, // PRIDAŤ, lebo Builder to reálne vracia
            'company'    => 'DPB a.s.',
            'company_id' => '12345',
        ], $result);
    }
}