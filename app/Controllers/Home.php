<?php namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        if (is_cli()) {
            return '';
        }
        

        return view('Home/index');
    }
}