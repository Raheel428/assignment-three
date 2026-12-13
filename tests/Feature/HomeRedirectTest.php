<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomeRedirectTest extends TestCase
{
    public function test_homepage_redirects_to_project_list(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/projects');
    }
}
