<?php

namespace Tests\Feature\V1\User\CategoriesControllerTests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CategoriesControllerShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_show_expect_http_ok_and_returns_correct_structure(): void
    {
        $response = $this->getJson(route('v1.categories.show', 1));
        $response->assertOk();
        $response->assertJsonStructure([

            'data' => [
                'id',
                'name',
                'pagetitle',
                'description',
                'meta_title',
                'meta_description',
                'meta_keyword',
                'parent',
                'children',
            ]
        ]);
    }

    public function test_categories_show_expect_http_not_found_and_returns_error(): void
    {
        $response = $this->getJson(route('v1.categories.show', 0));
        $response->assertNotFound();
        $response->assertJsonStructure([

            'error'
        ]);
    }
}
