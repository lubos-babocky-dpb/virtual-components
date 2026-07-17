<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Stock\Operation;
use Dpb\UserAdmin\Models\User;
use Dpb\VirtualComponents\Mappers\InboundMapper;
use Dpb\VirtualComponents\Services\InboundCreationService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class InboundCreationFlowTest extends TestCase
{
    use DatabaseTransactions;

    public function test_it_creates_full_inbound_operation_from_form_data(): void
    {
        $user = User::firstOrCreate([
            'email' => 'test@dpb.sk',
        ], [
            'name' => 'Test User',
            'password' => bcrypt('password'),
        ]);

        $this->actingAs($user);

        $formData = [
            'created_at' => '2026-07-14 14:00:00',
            'order_number' => 'ORD-123',
            'order_id' => 1,
            'company_title' => 'Dopravny Podnik',
            'company_id' => 'DPB - test',
            'notes' => 'Testovaci zapis',
            'components' => [
                [
                    'material_id' => 999999022, // Simulating user selection in Filament repeater row
                    'note' => 'User custom override note', // Simulating user input in Filament repeater row
                    'original_data' => [
                        'serial_number' => 'SN-999503203',
                        'task_item_id' => 1,
                        'component_type_id' => 5,
                        'component_type_title' => 'Motor',
                        'vehicle_model_id' => 2,
                        'vehicle_model_title' => 'SOR X',
                        'slot_id' => 10,
                        'slot_position' => 1,
                        'slot_section' => 'A',
                        'dismounted_at' => '2026-07-14 12:30:00'
                    ]
                ]
            ]
        ];

        $mapper = $this->app->make(InboundMapper::class);
        $service = $this->app->make(InboundCreationService::class);
        
        $dto = $mapper->mapFromFormData($formData);
        $operation = $service->handle($dto);

        $this->assertInstanceOf(Operation::class, $operation);
        
        $this->assertDatabaseHas('dpb_stock_operations', [
            'id' => $operation->id,
            'note' => $formData['notes']
        ]);
        
        $this->assertDatabaseHas('dpb_stock_operation_items', [
            'operation_id' => $operation->id,
            'datahub_material_id' => 999999022,
            'note' => 'User custom override note',
        ]);
    }
}