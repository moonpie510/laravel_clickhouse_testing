<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;
use Tests\BaseFeatureTest;

class PostControllerTest extends BaseFeatureTest
{
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/post');
        dd($response->json());

        $response->assertStatus(200);
    }
}
