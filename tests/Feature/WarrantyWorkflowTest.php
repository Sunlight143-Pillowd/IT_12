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

    public function test_warranty_search_filters_product_units_by_category_and_serial_number(): void
    {
        $technicalRole = Role::query()->where('slug', 'technical')->firstOrFail();
        $technicalStaff = User::factory()->create(['role_id' => $technicalRole->id]);
        $firstProduct = Product::factory()->create(['name' => 'Warranty Test CPU', 'category' => 'CPU']);
        $secondProduct = Product::factory()->create(['name' => 'Warranty Test GPU', 'category' => 'GPU']);
        ProductUnit::factory()->for($firstProduct)->create(['serial_number' => 'CPU-SERIAL-001']);
        ProductUnit::factory()->for($firstProduct)->create(['serial_number' => 'CPU-SERIAL-002']);
        ProductUnit::factory()->for($secondProduct)->create(['serial_number' => 'GPU-SERIAL-001']);

        $this->actingAs($technicalStaff)
            ->get(route('warranty.index', ['category' => 'CPU']))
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
            'category' => 'CPU',
            'serial_number' => 'SERIAL-001',
        ]))
            ->assertOk()
            ->assertSee('CPU-SERIAL-001')
            ->assertDontSee('CPU-SERIAL-002')
            ->assertDontSee('GPU-SERIAL-001');

        $this->get(route('warranty.index'))
            ->assertOk()
            ->assertSee('All categories')
            ->assertSee('Ready to Ship')
            ->assertSee('Gaming')
            ->assertSee('Thin & Light')
            ->assertSee('Performance')
            ->assertSee('Peripherals')
            ->assertSee('Displays')
            ->assertSee('CPU')
            ->assertSee('MotherBoard');

        $this->get(route('warranty.index', ['category' => '']))
            ->assertOk()
            ->assertSee('CPU-SERIAL-001')
            ->assertSee('CPU-SERIAL-002')
            ->assertSee('GPU-SERIAL-001');
    }

    public function test_warranty_category_filter_matches_mother_board_variants(): void
    {
        $technicalRole = Role::query()->where('slug', 'technical')->firstOrFail();
        $technicalStaff = User::factory()->create(['role_id' => $technicalRole->id]);
        $motherboard = Product::factory()->create([
            'name' => 'Warranty Motherboard',
            'category' => 'Mother Board',
        ]);
        $cpu = Product::factory()->create([
            'name' => 'Warranty CPU',
            'category' => 'CPU',
        ]);
        ProductUnit::factory()->for($motherboard)->create(['serial_number' => 'MB-SERIAL-001']);
        ProductUnit::factory()->for($cpu)->create(['serial_number' => 'CPU-SERIAL-001']);

        $this->actingAs($technicalStaff)
            ->get(route('warranty.index', ['category' => 'Motherboard']))
            ->assertOk()
            ->assertSee('MB-SERIAL-001')
            ->assertDontSee('CPU-SERIAL-001');
    }
}
