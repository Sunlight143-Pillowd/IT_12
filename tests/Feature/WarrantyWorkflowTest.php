<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductUnit;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WarrantyWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_warranty_search_filters_product_units_by_product_and_serial_number(): void
    {
        $technicalRole = Role::query()->where('slug', 'technical')->firstOrFail();
        $technicalStaff = User::factory()->create(['role_id' => $technicalRole->id]);
        $firstProduct = Product::factory()->create(['name' => 'Warranty Test CPU']);
        $secondProduct = Product::factory()->create(['name' => 'Warranty Test GPU']);
        ProductUnit::factory()->for($firstProduct)->create(['serial_number' => 'CPU-SERIAL-001']);
        ProductUnit::factory()->for($firstProduct)->create(['serial_number' => 'CPU-SERIAL-002']);
        ProductUnit::factory()->for($secondProduct)->create(['serial_number' => 'GPU-SERIAL-001']);

        $this->actingAs($technicalStaff)
            ->get(route('warranty.index', ['product_id' => $firstProduct->id]))
            ->assertOk()
            ->assertSee('CPU-SERIAL-001')
            ->assertSee('CPU-SERIAL-002')
            ->assertDontSee('GPU-SERIAL-001');

        $this->get(route('warranty.index', ['serial_number' => 'SERIAL-001']))
            ->assertOk()
            ->assertSee('CPU-SERIAL-001')
            ->assertSee('GPU-SERIAL-001')
            ->assertDontSee('CPU-SERIAL-002');

        $this->get(route('warranty.index', [
            'product_id' => $firstProduct->id,
            'serial_number' => 'SERIAL-001',
        ]))
            ->assertOk()
            ->assertSee('CPU-SERIAL-001')
            ->assertDontSee('CPU-SERIAL-002')
            ->assertDontSee('GPU-SERIAL-001');
    }
}
