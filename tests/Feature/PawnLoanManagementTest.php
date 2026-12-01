<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\pawn_loans;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PawnLoanManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_loan_summary_and_recent_loans(): void
    {
        $this->actingAs(User::factory()->create());

        pawn_loans::create([
            'customer_id_no' => 'CUST001',
            'customer_name' => 'Alex Rivera',
            'item_category' => 'Jewelry',
            'item_description' => 'Gold ring',
            'appraised_value' => 10000,
            'loan_amount' => 6000,
            'monthly_interest_rate' => 5,
            'loan_date' => Carbon::today()->toDateString(),
            'maturity_date' => Carbon::today()->addDays(3)->toDateString(),
            'interest_due' => 300,
            'loan_status' => 'active',
        ]);

        $this->get('/dashboard')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('dashboard')
                ->where('stats.activeLoans', 1)
                ->where('stats.portfolioValue', 6000)
                ->where('stats.interestDue', 300)
                ->where('stats.dueSoon', 1)
                ->where('stats.customers', 1)
                ->has('recentLoans', 1)
                ->where('recentLoans.0.customer_name', 'Alex Rivera'));
    }

    public function test_authenticated_user_can_create_a_loan_from_the_site(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/pawn-loans', [
            'customer_id_no' => ' cust-001 ',
            'customer_name' => 'Alex Rivera',
            'item_category' => 'Jewelry',
            'item_description' => '<b>Gold ring</b>',
            'appraised_value' => 10000,
            'loan_amount' => 6000,
            'monthly_interest_rate' => 5,
            'loan_date' => '2026-11-12',
            'maturity_date' => '2026-12-12',
            'loan_status' => 'active',
        ], ['Accept' => 'text/html'])
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('pawn_loans', [
            'customer_id_no' => 'CUST001',
            'item_description' => 'Gold ring',
            'interest_due' => 300,
        ]);
    }

    public function test_loan_amount_cannot_exceed_seventy_percent_of_appraised_value(): void
    {
        $this->actingAs(User::factory()->create());

        $this->postJson('/pawn-loans', [
            'customer_id_no' => 'CUST001',
            'customer_name' => 'Alex Rivera',
            'item_category' => 'Jewelry',
            'item_description' => 'Gold ring',
            'appraised_value' => 10000,
            'loan_amount' => 7000.01,
            'monthly_interest_rate' => 5,
            'loan_date' => '2026-11-12',
            'maturity_date' => '2026-12-12',
            'loan_status' => 'active',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('loan_amount');

        $this->assertDatabaseCount('pawn_loans', 0);
    }

    public function test_item_category_is_limited_to_supported_choices(): void
    {
        $this->actingAs(User::factory()->create());

        $this->postJson('/pawn-loans', [
            'customer_id_no' => 'CUST001',
            'customer_name' => 'Alex Rivera',
            'item_category' => 'Clothing',
            'item_description' => 'Jacket',
            'appraised_value' => 10000,
            'loan_amount' => 6000,
            'monthly_interest_rate' => 5,
            'loan_date' => '2026-11-12',
            'maturity_date' => '2026-12-12',
            'loan_status' => 'active',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('item_category');

        $this->assertDatabaseCount('pawn_loans', 0);
    }

    public function test_customer_ids_are_normalized_before_uniqueness_is_checked(): void
    {
        $this->actingAs(User::factory()->create());

        $this->postJson('/customers', [
            'customer_id_no' => ' cust-001 ',
            'customer_name' => 'Alex Rivera',
        ])->assertCreated()
            ->assertJsonPath('customer_id_no', 'CUST001');

        $this->postJson('/customers', [
            'customer_id_no' => 'CUST001',
            'customer_name' => 'Another Customer',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('customer_id_no');
    }

    public function test_pawned_item_crud_uses_the_configured_foreign_keys(): void
    {
        $this->actingAs(User::factory()->create());

        $customer = $this->postJson('/customers', [
            'customer_id_no' => 'CUST002',
            'customer_name' => 'Jamie Lee',
        ])->assertCreated()->json();

        $category = $this->postJson('/item-categories', [
            'categorgy_name' => 'Electronics',
        ])->assertCreated()->json();

        $item = $this->postJson('/pawned-items', [
            'customer_id' => $customer['id'],
            'category_id' => $category['category_id'],
            'item_description' => 'Laptop',
        ])->assertCreated()->json();

        $this->getJson('/pawned-items/'.$item['item_id'])
            ->assertOk()
            ->assertJsonPath('customer.customer_id_no', 'CUST002')
            ->assertJsonPath('category.categorgy_name', 'Electronics');

        $this->getJson('/pawned-items/'.$item['item_id'].'/edit')
            ->assertOk()
            ->assertJsonPath('item.item_id', $item['item_id'])
            ->assertJsonPath('categories.0.category_id', $category['category_id']);

        $this->deleteJson('/item-categories/'.$category['category_id'])
            ->assertConflict();
    }

    public function test_updating_a_loan_recalculates_interest_and_binds_the_resource_route(): void
    {
        $this->actingAs(User::factory()->create());

        $loan = pawn_loans::create([
            'customer_id_no' => 'CUST003',
            'customer_name' => 'Taylor Park',
            'item_category' => 'Jewelry',
            'item_description' => 'Watch',
            'appraised_value' => 10000,
            'loan_amount' => 6000,
            'monthly_interest_rate' => 5,
            'loan_date' => '2026-11-12',
            'maturity_date' => '2026-12-12',
            'interest_due' => 300,
            'loan_status' => 'active',
        ]);

        $this->patchJson('/pawn-loans/'.$loan->getKey(), ['loan_amount' => 5000])
            ->assertOk()
            ->assertJsonPath('loan_amount', '5000.00')
            ->assertJsonPath('interest_due', '250.00');

        $this->patchJson('/pawn-loans/'.$loan->getKey(), ['maturity_date' => '2026-11-11'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('maturity_date');
    }
}
