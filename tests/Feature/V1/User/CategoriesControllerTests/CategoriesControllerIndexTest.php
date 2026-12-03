<?php

namespace Tests\Feature\V1\User\CategoriesControllerTests;

use Tests\TestCase;
use App\Models\Categories;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CategoriesControllerIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_index_expect_http_ok_and_returns_correct_structure(): void
    {
        $response = $this->getJson(route('v1.categories.index'));
        $response->assertOk();
        $response->assertJsonCount(3, 'data');
        $response->assertJsonStructure([
            'data' => [
                '*' => [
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
            ],
            'meta' => [
                'total'
            ]
        ]);
    }
}
