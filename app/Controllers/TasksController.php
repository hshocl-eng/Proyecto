<?php

namespace App\Controllers;

use App\Models\TaskModel;

class TasksController extends BaseController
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
            'title' => 'Mis Tareas - Task Organizer',
            'page' => 'tasks',
            'tasks' => $this->taskModel->where('user_id', $userId)->orderBy('created_at', 'DESC')->findAll()
        ];

        return $this->render('tasks/index', $data);
    }

    protected function render($view, $data = [])
    {
        return view('templates/header', $data) . 
               view($view, $data) . 
               view('templates/footer', $data);
    }
}
