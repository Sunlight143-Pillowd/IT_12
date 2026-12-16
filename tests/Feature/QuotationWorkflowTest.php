<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\PcBuild;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuotationWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_saved_quotation_can_be_viewed_with_its_purpose_and_items(): void
    {
        $user = User::factory()->create(['email' => 'employee@davaobosscomputer.com']);
        $product = Product::factory()->create(['name' => 'Quotation Monitor']);
        $quotation = Quotation::create([
            'employee_id' => $user->id,
            'customer_name' => 'Quotation Customer',
            'customer_address' => '123 Main Street, Davao City',
            'customer_contact' => '09170000000',
            'notes' => 'Explain the workstation configuration and price.',
            'total_amount' => 5000,
        ]);
        $quotation->items()->create([
            'product_id' => $product->id,
            'product_name' => 'Quotation Monitor',
            'unit_price' => 2500,
            'quantity' => 2,
            'subtotal' => 5000,
        ]);

        $index = $this->actingAs($user)->get(route('quotation.index'));
        $index->assertOk();
        $index->assertSee(route('quotation.show', $quotation), false);
        $index->assertSee('>View</a>', false);
        $index->assertSee(route('quotation.builds', $quotation), false);
        $index->assertSee('>Build PC</a>', false);
        $index->assertSee('VAT included');
        $index->assertSee('name="customer_address"', false);

        $detail = $this->actingAs($user)->get(route('quotation.show', $quotation));
        $detail->assertOk();
        $detail->assertSee('Quotation Customer');
        $detail->assertSee('123 Main Street, Davao City');
        $detail->assertSee('Explain the workstation configuration and price.');
        $detail->assertSee('Quotation Monitor');
        $detail->assertSee('₱5,000.00');
        $detail->assertSee('VAT (12%, included)');
        $detail->assertSee('₱535.71');
    }

    public function test_quotation_form_saves_the_customer_address(): void
    {
        $employee = User::factory()->create(['email' => 'employee@davaobosscomputer.com']);
        $product = Product::factory()->create(['price' => 2500, 'stock_quantity' => 10]);

        $response = $this->actingAs($employee)->post(route('quotation.store'), [
            'cart_json' => json_encode([
                ['product_id' => $product->id, 'quantity' => 1],
            ], JSON_THROW_ON_ERROR),
            'customer_name' => 'Quotation Customer',
            'customer_address' => '123 Main Street, Davao City',
        ]);

        $response->assertRedirect(route('quotation.index'));
        $this->assertDatabaseHas('quotations', [
            'customer_name' => 'Quotation Customer',
            'customer_address' => '123 Main Street, Davao City',
        ]);
    }

    public function test_quotation_builds_show_all_records_matching_the_customer_email(): void
    {
        $employee = User::factory()->create(['email' => 'employee@davaobosscomputer.com']);
        $customer = User::factory()->create(['email' => 'pc.customer@example.com']);
        $quotation = Quotation::create([
            'employee_id' => $employee->id,
            'customer_name' => 'PC Build Customer',
            'customer_contact' => 'PC.Customer@example.com',
            'total_amount' => 1000,
        ]);
        PcBuild::create([
            'build_number' => 'PC-CUSTOMER-0001',
            'customer_name' => 'PC Build Customer',
            'customer_email' => 'pc.customer@example.com',
            'status' => 'accepted',
            'user_id' => $customer->id,
        ]);
        PcBuild::create([
            'build_number' => 'PC-OTHER-0001',
            'customer_name' => 'PC Build Customer',
            'customer_email' => 'another.customer@example.com',
            'status' => 'pending',
        ]);

        $this->actingAs($employee)
            ->get(route('quotation.builds', $quotation))
            ->assertOk()
            ->assertSee('PC-CUSTOMER-0001')
            ->assertDontSee('PC-OTHER-0001');
    }

    public function test_quotation_builds_resolve_a_phone_contact_to_the_registered_customer_email(): void
    {
        $employee = User::factory()->create(['email' => 'employee@davaobosscomputer.com']);
        Customer::create([
            'name' => 'Phone Build Customer',
            'email' => 'phone.customer@example.com',
            'phone' => '0917-000-1234',
            'loyalty_tier' => 'Regular',
        ]);
        $quotation = Quotation::create([
            'employee_id' => $employee->id,
            'customer_name' => 'Phone Build Customer',
            'customer_contact' => '0917-000-1234',
            'total_amount' => 1000,
        ]);
        PcBuild::create([
            'build_number' => 'PC-PHONE-CUSTOMER-0001',
            'customer_name' => 'Phone Build Customer',
            'customer_email' => 'phone.customer@example.com',
            'status' => 'building',
        ]);
        PcBuild::create([
            'build_number' => 'PC-PHONE-OTHER-0001',
            'customer_name' => 'Another Customer',
            'customer_email' => 'another.customer@example.com',
            'status' => 'pending',
        ]);

        $this->actingAs($employee)
            ->get(route('quotation.builds', $quotation))
            ->assertOk()
            ->assertSee('PC-PHONE-CUSTOMER-0001')
            ->assertDontSee('PC-PHONE-OTHER-0001');
    }

    public function test_quotation_builds_fall_back_to_customer_name_when_contact_is_missing(): void
    {
        $employee = User::factory()->create(['email' => 'employee@davaobosscomputer.com']);
        $quotation = Quotation::create([
            'employee_id' => $employee->id,
            'customer_name' => 'Name Only Customer',
            'customer_contact' => null,
            'total_amount' => 1000,
        ]);
        PcBuild::create([
            'build_number' => 'PC-NAME-CUSTOMER-0001',
            'customer_name' => 'Name Only Customer',
            'status' => 'accepted',
        ]);
        PcBuild::create([
            'build_number' => 'PC-NAME-OTHER-0001',
            'customer_name' => 'Another Customer',
            'status' => 'pending',
        ]);

        $this->actingAs($employee)
            ->get(route('quotation.builds', $quotation))
            ->assertOk()
            ->assertSee('PC-NAME-CUSTOMER-0001')
            ->assertDontSee('PC-NAME-OTHER-0001');
    }
}
