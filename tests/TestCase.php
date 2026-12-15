<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    /**
     * An admin who can reach the Filament panel.
     *
     * Built directly rather than through a factory: the project has no
     * database/factories directory, and one user is all any of these tests need.
     */
    protected function admin(): User
    {
        return User::create([
            'name' => 'Test Admin',
            'email' => 'admin@orhues.test',
            'password' => 'password',
            'is_admin' => true,
        ]);
    }
}
