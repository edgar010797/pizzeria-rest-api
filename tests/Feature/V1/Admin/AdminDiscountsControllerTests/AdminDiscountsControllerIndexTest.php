<?php

namespace Tests\Feature\V1\Admin\AdminDiscountsControllerTests;

use Tests\TestCase;
use App\Models\Discounts;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminDiscountsControllerIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_discounts_index_expect_http_ok_and_returns_correct_structure(): void
    {
        $response = $this->actingAs($this->admin)->getJson(route('v1.admin.discounts.index'));
        $response->assertOk();
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'discount_amount',
                    'discount_percentage',
                    'date_start',
                    'date_end',
                    'published',
                ]
            ],
            'meta' => [
                'total'
            ]
        ]);
    }

    public function test_admin_discounts_index_expect_http_forbidden_and_returns_error(): void
    {
        $response = $this->actingAs($this->user)->getJson(route('v1.admin.discounts.index'));
        $response->assertForbidden();
        $response->assertJsonStructure([
            'error'
        ]);
    }
}
