<?php

namespace Tests;

use App\Models\Post;
use App\Models\User;
use Tests\TestCase;

class BaseFeatureTest extends TestCase
{
    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        User::query()->truncate();
        Post::query()->truncate();

        $this->user = User::query()->create(['name' => 'test', 'email' => 'test@mail.ru', 'password' => 'test']);
    }
}
