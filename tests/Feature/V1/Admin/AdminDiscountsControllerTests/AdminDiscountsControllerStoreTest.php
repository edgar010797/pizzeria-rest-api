<?php

namespace Tests\Feature\V1\Admin\AdminDiscountsControllerTests;

use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AdminDiscountsControllerStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_discounts_store_expect_http_created_and_returns_correct_structure(): void
    {
        $start = Carbon::yesterday()->format('Y-m-d H:i:s');
        $end = Carbon::yesterday()->addMonths(2)->format('Y-m-d H:i:s');
        $response = $this->actingAs($this->admin)->postJson(route('v1.admin.discounts.store', [
            'discount_amount' => null,
            'discount_percentage' => '99',
            'date_start' => $start,
            'date_end' => $end,
            'published' => true
        ]));
        $response->assertCreated();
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

    public function test_admin_discounts_store_expect_http_unprocessable_and_returns_message_and_errors(): void
    {
        $start = Carbon::yesterday()->format('Y-m-d H:i:s');
        $end = Carbon::yesterday()->addMonths(2)->format('Y-m-d H:i:s');

        $response = $this->actingAs($this->admin)->postJson(route('v1.admin.discounts.store', [
            'discount_amount' => null,
            'discount_percentage' => '99',
            'date_start12' => $start,
            'date_end' => $end,
            'published' => true
        ]));
        $response->assertUnprocessable();
        $response->assertJsonStructure([
            'message',
            'errors' => [],
        ]);
    }

    public function test_admin_discounts_store_expect_http_forbidden_and_returns_error(): void
    {
        $start = Carbon::yesterday()->format('Y-m-d H:i:s');
        $end = Carbon::yesterday()->addMonths(2)->format('Y-m-d H:i:s');

        $response = $this->actingAs($this->user)->postJson(route('v1.admin.discounts.store', [
            'discount_amount' => null,
            'discount_percentage' => '99',
            'date_start' => $start,
            'date_end' => $end,
            'published' => true
        ]));
        $response->assertForbidden();
        $response->assertJsonStructure([
            'error'
        ]);
    }

    public function test_admin_discounts_store_expect_http_unauthorized_and_returns_error(): void
    {
        $start = Carbon::yesterday()->format('Y-m-d H:i:s');
        $end = Carbon::yesterday()->addMonths(2)->format('Y-m-d H:i:s');

        $response = $this->postJson(route('v1.admin.discounts.store', [
            'discount_amount' => null,
            'discount_percentage' => '99',
            'date_start' => $start,
            'date_end' => $end,
            'published' => true
        ]));
        $response->assertUnauthorized();
        $response->assertJsonStructure([
            'error'
        ]);
    }
}
