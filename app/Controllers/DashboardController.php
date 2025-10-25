<?php

namespace App\Controllers;

use App\Models\TaskModel;

class DashboardController extends BaseController
{
    protected $taskModel;

    public function __construct()
    {
        $this->taskModel = new TaskModel();
    }

    public function index()
    {
        // Verificar que el usuario esté logueado
        if (!session('is_logged_in')) {
            return redirect()->to('/login')->with('error', 'Debes iniciar sesión');
        }

        $userId = session('id');
        
        $data = [
            'title' => 'Dashboard - Task Organizer',
            'page' => 'dashboard',
            'user' => [
                'name' => session('name'),
                'email' => session('email')
            ],
            'recentTasks' => $this->taskModel->where('user_id', $userId)->orderBy('created_at', 'DESC')->findAll(5)
        ];

        return $this->render('dashboard/index', $data);
    }

    protected function render($view, $data = [])
    {
        return view('templates/header', $data) . 
               view($view, $data) . 
               view('templates/footer', $data);
    }
}
