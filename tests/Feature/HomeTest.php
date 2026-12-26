<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomeTest extends TestCase
{
    public function test_the_home_page_responds(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<h1>Habit Tracker</h1>', false);
    }
}
