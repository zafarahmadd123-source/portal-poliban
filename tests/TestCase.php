<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function seedPortal(): void
    {
        config([
            'portal.admin.email' => 'admin@portal.test',
            'portal.admin.password' => 'password',
            'portal.editor.email' => 'editor@portal.test',
            'portal.editor.password' => 'password',
        ]);

        $this->seed();
    }
}
