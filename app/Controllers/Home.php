<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        // Mostrar página de inicio personalizada directamente
        $data = [
            'title' => 'Task Organizer - Sistema Escolar'
        ];
        
        return view('templates/header', $data) . '
        <div class="row justify-content-center text-center">
            <div class="col-md-8">
                <div class="jumbotron bg-light p-5 rounded">
                    <h1 class="display-4">¡Bienvenido a Task Organizer!</h1>
                    <p class="lead">Sistema de gestión de tareas escolares</p>
                    <hr class="my-4">
                    <p>Esta es tu aplicación funcionando correctamente.</p>
                    
                    <div class="mt-4">
                        <a class="btn btn-primary btn-lg me-3" href="/login">
                            <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
                        </a>
                        <a class="btn btn-outline-primary btn-lg" href="/register">
                            <i class="fas fa-user-plus me-2"></i>Registrarse
                        </a>
                    </div>
                </div>
                
                <div class="row mt-5">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5><i class="fas fa-tasks text-primary"></i> Gestiona Tareas</h5>
                                <p>Crea y organiza tus tareas escolares</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5><i class="fas fa-users text-success"></i> Multi-usuario</h5>
                                <p>Sistema para profesores y estudiantes</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5><i class="fas fa-mobile-alt text-info"></i> Responsive</h5>
                                <p>Accede desde cualquier dispositivo</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        ' . view('templates/footer');
    }
}
