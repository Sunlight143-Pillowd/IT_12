<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\CustomerCredit;
use App\Models\Expense;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\Role;
use App\Models\Sale;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaffModulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_cashier_records_sale_payment_and_reduces_inventory(): void
    {
        $cashierRole = Role::query()->where('slug', 'cashier')->firstOrFail();
        $cashier = User::factory()->create(['role_id' => $cashierRole->id]);
        $product = Product::factory()->create([
            'price' => 1250,
            'stock_quantity' => 4,
        ]);
        $this->assertTrue($cashier->hasPermission('sales.create'));

        $response = $this->actingAs($cashier)->post(route('pos.checkout'), [
            'cart_json' => json_encode([
                ['product_id' => $product->id, 'quantity' => 2],
            ], JSON_THROW_ON_ERROR),
            'payment_method' => 'cash',
            'payment_amount' => 2500,
        ]);

        $response->assertRedirect();
        $sale = Sale::query()->sole();
        $response->assertRedirect(route('pos.receipt', $sale));
        $this->assertSame('2500.00', $sale->total_amount);
        $this->assertDatabaseHas('sale_items', [
            'sale_id' => $sale->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'subtotal' => 2500,
        ]);
        $this->assertDatabaseHas('sale_payments', [
            'sale_id' => $sale->id,
            'method' => 'cash',
            'amount' => 2500,
            'amount_tendered' => 2500,
        ]);
        $this->assertSame(2, $product->fresh()->stock_quantity);
    }

    public function test_cashier_cannot_open_inventory_management(): void
    {
        $cashierRole = Role::query()->where('slug', 'cashier')->firstOrFail();
        $cashier = User::factory()->create(['role_id' => $cashierRole->id]);

        $this->actingAs($cashier)
            ->get(route('inventory.index'))
            ->assertForbidden();
    }

    public function test_credit_payment_reduces_balance_and_rejects_overpayment(): void
    {
        $cashierRole = Role::query()->where('slug', 'cashier')->firstOrFail();
        $cashier = User::factory()->create(['role_id' => $cashierRole->id]);
        $this->assertTrue($cashier->hasPermission('credit.manage'));
        $customer = Customer::factory()->create();
        $credit = CustomerCredit::factory()->for($customer)->create([
            'amount_due' => 500,
            'balance_due' => 500,
        ]);

        $this->actingAs($cashier)
            ->post(route('credits.payments.store', $credit), ['amount' => 200])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertSame('300.00', $credit->fresh()->balance_due);
        $this->assertDatabaseHas('credit_payments', [
            'customer_credit_id' => $credit->id,
            'received_by' => $cashier->id,
            'amount' => 200,
        ]);

        $this->from(route('customers.index'))
            ->post(route('credits.payments.store', $credit), ['amount' => 301])
            ->assertRedirect(route('customers.index'))
            ->assertSessionHasErrors([
                'amount' => 'Payment cannot exceed the outstanding credit balance.',
            ]);

        $this->assertSame('300.00', $credit->fresh()->balance_due);
        $this->assertDatabaseCount('credit_payments', 1);
    }

    public function test_staff_roles_can_open_their_assigned_back_office_modules(): void
    {
        $cashier = $this->userWithRole('cashier');
        $inventoryStaff = $this->userWithRole('inventory');
        $technicalStaff = $this->userWithRole('technical');
        $owner = $this->userWithRole('owner');

        $this->actingAs($cashier)->get(route('customers.index'))->assertOk();
        $this->actingAs($technicalStaff)->get(route('pos.index'))->assertForbidden();
        $this->actingAs($inventoryStaff)->get(route('suppliers.index'))->assertOk();
        $this->actingAs($technicalStaff)->get(route('warranty.index'))->assertOk();
        $this->actingAs($owner)->get(route('employees.index'))->assertOk();
        $this->actingAs($owner)->get(route('roles.index'))->assertOk();
        $this->actingAs($owner)->get(route('expenses.index'))->assertOk();
        $this->actingAs($owner)->get(route('reports.index'))->assertOk();
    }

    public function test_employee_can_remove_a_staff_member_while_preserving_their_account_history(): void
    {
        $cashierRole = Role::query()->where('slug', 'cashier')->firstOrFail();
        $technicalRole = Role::query()->where('slug', 'technical')->firstOrFail();
        $cashier = User::factory()->create(['role_id' => $cashierRole->id]);
        $technicalStaff = User::factory()->create(['role_id' => $technicalRole->id]);
        $quotation = Quotation::create([
            'employee_id' => $technicalStaff->id,
            'customer_name' => 'Historical Quotation Customer',
            'total_amount' => 1000,
        ]);

        $this->actingAs($cashier)
            ->get(route('employees.index'))
            ->assertOk()
            ->assertSee($technicalStaff->name)
            ->assertSee('Remove from directory')
            ->assertDontSee('Create Employee Account');

        $this->actingAs($cashier)
            ->post(route('employees.store'), [])
            ->assertForbidden();

        $this->actingAs($cashier)
            ->post(route('employees.archive', $technicalStaff))
            ->assertRedirect(route('employees.index', ['status' => 'active']));

        $this->assertFalse($technicalStaff->fresh()->is_active);
        $this->assertModelExists($technicalStaff->fresh());
        $this->assertModelExists($quotation->fresh());
        $this->assertDatabaseHas('quotations', [
            'id' => $quotation->id,
            'employee_id' => $technicalStaff->id,
        ]);

        $this->actingAs($cashier)
            ->get(route('employees.index', ['status' => 'inactive']))
            ->assertOk()
            ->assertSee($technicalStaff->name)
            ->assertSee('Restore to directory');

        $this->actingAs($cashier)
            ->post(route('employees.restore', $technicalStaff))
            ->assertRedirect(route('employees.index', ['status' => 'inactive']));

        $this->assertTrue($technicalStaff->fresh()->is_active);
    }

    public function test_owner_can_remove_a_staff_member_from_the_directory(): void
    {
        $ownerRole = Role::query()->where('slug', 'owner')->firstOrFail();
        $cashierRole = Role::query()->where('slug', 'cashier')->firstOrFail();
        $owner = User::factory()->create(['role_id' => $ownerRole->id]);
        $cashier = User::factory()->create(['role_id' => $cashierRole->id]);

        $this->actingAs($owner)
            ->post(route('employees.archive', $cashier))
            ->assertRedirect(route('employees.index', ['status' => 'active']));

        $this->assertFalse($cashier->fresh()->is_active);
    }

    public function test_staff_cannot_remove_their_own_account_or_an_owner_account(): void
    {
        $cashierRole = Role::query()->where('slug', 'cashier')->firstOrFail();
        $ownerRole = Role::query()->where('slug', 'owner')->firstOrFail();
        $cashier = User::factory()->create(['role_id' => $cashierRole->id]);
        $owner = User::factory()->create(['role_id' => $ownerRole->id]);

        $this->actingAs($cashier)
            ->post(route('employees.archive', $cashier))
            ->assertSessionHasErrors('employee');

        $this->actingAs($cashier)
            ->post(route('employees.archive', $owner))
            ->assertForbidden();

        $this->assertTrue($cashier->fresh()->is_active);
        $this->assertTrue($owner->fresh()->is_active);
    }

    public function test_customer_cannot_open_the_staff_directory(): void
    {
        $customerRole = Role::query()->where('slug', 'customer')->firstOrFail();
        $customer = User::factory()->create(['role_id' => $customerRole->id]);

        $this->actingAs($customer)
            ->get(route('employees.index'))
            ->assertForbidden();
    }

    public function test_guest_is_redirected_from_the_staff_directory(): void
    {
        $this->get(route('employees.index'))
            ->assertRedirect(route('login'));
    }

    public function test_owner_can_record_expenses_and_view_them_in_reports(): void
    {
        $owner = $this->userWithRole('owner');
        $customer = Customer::factory()->create();
        CustomerCredit::factory()->for($customer)->create([
            'credit_date' => today(),
            'amount_due' => 50,
            'balance_due' => 50,
        ]);

        $this->actingAs($owner)
            ->post(route('expenses.store'), [
                'type' => 'Utilities',
                'description' => 'Monthly internet bill',
                'amount' => 1800,
                'expense_date' => today()->toDateString(),
                'budget_code' => 'OPS-01',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $expense = Expense::query()->sole();
        $this->assertSame('1800.00', $expense->amount);
        $this->assertSame($owner->id, $expense->recorded_by);
        $this->assertDatabaseHas('expenses', [
            'id' => $expense->id,
            'description' => 'Monthly internet bill',
            'budget_code' => 'OPS-01',
        ]);
        $this->actingAs($owner)
            ->get(route('reports.index', [
                'start' => today()->toDateString(),
                'end' => today()->toDateString(),
            ]))
            ->assertOk()
            ->assertSee('Utilities')
            ->assertSee('1,800.00')
            ->assertSee('₱50.00');
    }

    public function test_supplier_directory_shows_three_suppliers_per_page(): void
    {
        $owner = $this->userWithRole('owner');

        for ($number = 1; $number <= 4; $number++) {
            $label = str_pad((string) $number, 2, '0', STR_PAD_LEFT);
            Supplier::factory()->create(['name' => 'Pagination Supplier '.$label]);
        }

        $firstPage = $this->actingAs($owner)->get(route('suppliers.index'));

        $firstPage->assertViewHas('suppliers', fn ($suppliers): bool => $suppliers->perPage() === 3);
        $firstPage->assertSee('Pagination Supplier 01')
            ->assertSee('Pagination Supplier 03')
            ->assertDontSee('Pagination Supplier 04');

        $this->actingAs($owner)
            ->get(route('suppliers.index', ['page' => 2]))
            ->assertSee('Pagination Supplier 04');
    }

    public function test_recent_expenses_shows_five_records_per_page(): void
    {
        $owner = $this->userWithRole('owner');

        for ($number = 1; $number <= 6; $number++) {
            $label = str_pad((string) $number, 2, '0', STR_PAD_LEFT);
            $expenseDate = today()->subDays($number);

            Expense::factory()->create([
                'recorded_by' => $owner->id,
                'type' => 'Pagination Expense '.$label,
                'expense_date' => $expenseDate,
                'created_at' => $expenseDate,
                'updated_at' => $expenseDate,
            ]);
        }

        $firstPage = $this->actingAs($owner)->get(route('expenses.index'));

        $firstPage->assertViewHas('expenses', fn ($expenses): bool => $expenses->perPage() === 5);
        $firstPage->assertSee('Pagination Expense 01')
            ->assertSee('Pagination Expense 05')
            ->assertDontSee('Pagination Expense 06');

        $this->actingAs($owner)
            ->get(route('expenses.index', ['page' => 2]))
            ->assertSee('Pagination Expense 06');
    }

    public function test_staff_directory_shows_five_members_per_page(): void
    {
        $owner = $this->userWithRole('owner', ['name' => 'ZZZ Owner']);

        for ($number = 1; $number <= 6; $number++) {
            $label = str_pad((string) $number, 2, '0', STR_PAD_LEFT);
            $this->userWithRole('cashier', ['name' => 'Staff '.$label]);
        }

        $firstPage = $this->actingAs($owner)->get(route('employees.index'));

        $firstPage->assertViewHas('employees', fn ($employees): bool => $employees->perPage() === 5);
        $firstPage->assertSee('Staff 01')
            ->assertSee('Staff 05')
            ->assertDontSee('Staff 06');

        $this->actingAs($owner)
            ->get(route('employees.index', ['page' => 2]))
            ->assertSee('Staff 06');
    }
}
