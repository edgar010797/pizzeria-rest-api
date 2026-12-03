<?php

namespace Tests\Feature\V1\Admin\AdminDiscountsControllerTests;

use Tests\TestCase;
use App\Models\Discounts;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminDiscountsControllerShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_discounts_show_expect_http_ok_and_returns_correct_structure(): void
    {
        $response = $this->actingAs($this->admin)->getJson(route('v1.admin.discounts.show', 1));
        $response->assertOk();
        $response->assertJsonStructure([
            'data' => [
                'id',
                'discount_amount',
                'discount_percentage',
                'date_start',
                'date_end',
                'published',
            ]
        ]);
    }

    public function test_admin_discounts_show_expect_http_not_found_and_returns_error(): void
    {
        Discounts::truncate();
        $response = $this->actingAs($this->admin)->getJson(route('v1.admin.discounts.show', 1));
        $response->assertNotFound();
        $response->assertJsonStructure([
            'error'
        ]);
    }

    public function test_admin_discounts_show_expect_http_forbidden_and_returns_error(): void
    {
        $response = $this->actingAs($this->user)->getJson(route('v1.admin.discounts.show', 1));
        $response->assertForbidden();
        $response->assertJsonStructure([
            'error'
        ]);
    }
}
