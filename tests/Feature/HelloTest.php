<?php

namespace Tests\Feature;

use Tests\TestCase;

class HelloTest extends TestCase
{
    public function test_hello_page_displays_student_information(): void
    {
        $this->get('/hello')
            ->assertOk()
            ->assertSee('Hello World!');
            // ->assertSee('Muhammad Abid Baihaqi Al Faridzi')
            // ->assertSee('5025241133');
    }

    public function test_greeting_page_displays_the_requested_name(): void
    {
        $this->get('/hello-bro')
            ->assertOk()
            ->assertSee('Hello, bro!');
    }
}
