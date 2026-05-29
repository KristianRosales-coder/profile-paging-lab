<?php

namespace App\Controllers;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;
use CodeIgniter\Test\DatabaseTestTrait; // 🗄️ Import the Database Test Trait

class HomeTest extends CIUnitTestCase
{
    use FeatureTestTrait;
    use DatabaseTestTrait; // 🛡️ Tell the test runner to manage a database context

    // 🚀 THESE ARE KEY: Force the migration runner to build tables before testing
    protected $migrate     = true;
    protected $refresh     = true;
    protected $namespace   = 'App'; 

    /**
     * 🎯 Objective: Write a test that verifies the homepage returns HTTP 200
     */
    public function testHomePage()
    {
        // 1. Simulate a GET request visiting your home URL path '/'
        $result = $this->get('/');

        // 2. Add an assertion rule checking if the status code returned equals 200 OK
        $result->assertStatus(200);
    }
}