<?php
namespace App\Controllers;

use CodeIgniter\Controller;

class BaseController extends Controller
{
    protected $helpers = ['form', 'url'];
    
    public function initController($request, $response, $logger)
    {
        parent::initController($request, $response, $logger);
    }
    
    protected function render($view, $data = [])
    {
        return view('templates/header', $data) . view($view, $data) . view('templates/footer', $data);
    }
}
