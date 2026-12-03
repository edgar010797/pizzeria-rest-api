<?php

namespace Tests\Feature\V1\Admin\AdminDiscountsControllerTests;

use App\Models\Discounts;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AdminDiscountsControllerUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_discounts_update_expect_http_accepted_and_returns_correct_structure(): void
    {
        $end = Carbon::yesterday()->addMonths(2)->format('Y-m-d H:i:s');
        $response = $this->actingAs($this->admin)->putJson(route('v1.admin.discounts.update', 1), [
            'date_end' => $end,
        ]);
        $response->assertAccepted();
        $response->assertJsonStructure([
            'message',
            'data' => [
                'id',
                'discount_amount',
                'discount_percentage',
                'date_start',
                'date_end',
                'published',
            ],
        ]);
    }

    public function test_admin_discounts_update_expect_http_not_found_and_returns_error(): void
    {
        $end = Carbon::yesterday()->addMonths(2)->format('Y-m-d H:i:s');
        Discounts::truncate();
        $response = $this->actingAs($this->admin)->putJson(route('v1.admin.discounts.update', 1), [
            'date_end' => $end,
        ]);
        $response->assertNotFound();
        $response->assertJsonStructure([
            'error'
        ]);
    }

    public function test_admin_discounts_update_expect_http_forbidden_and_returns_error(): void
    {
        $end = Carbon::yesterday()->addMonths(2)->format('Y-m-d H:i:s');
        $response = $this->actingAs($this->user)->putJson(route('v1.admin.discounts.update', 1), [
            'date_end' => $end,
        ]);
        $response->assertForbidden();
        $response->assertJsonStructure([
            'error'
        ]);
    }

    public function test_admin_discounts_update_expect_http_unauthorized_and_returns_error(): void
    {
        $end = Carbon::yesterday()->addMonths(2)->format('Y-m-d H:i:s');
        $response = $this->putJson(route('v1.admin.discounts.update', 1), [
            'date_end' => $end,
        ]);
        $response->assertUnauthorized();
        $response->assertJsonStructure([
            'error'
        ]);
    }
}
