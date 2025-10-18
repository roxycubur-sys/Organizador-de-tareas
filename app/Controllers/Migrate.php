<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use Config\Services;


class Migrate extends BaseController
{
    public function index()
    {
        $migrate = \Config\Services::migrations();

        try {

            $migrate->latest();

            echo "migrated";

        } catch (Exception $e) {

            echo "<pre>" . $e->getMessage() .  "</pre>";

        }
    }
}