<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Kiểm tra các trang công khai cơ bản trả về HTTP 200.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/phim')->assertStatus(200);
        $this->get('/dang-nhap')->assertStatus(200);
        $this->get('/dang-ky')->assertStatus(200);
    }
}
