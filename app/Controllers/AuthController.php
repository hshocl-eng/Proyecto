<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        helper(['form', 'url']);
    }

    public function login()
    {
        // Si ya está logueado, redirigir al dashboard
        if (session('is_logged_in')) {
            return redirect()->to('/dashboard');
        }

        $data = [
            'title' => 'Iniciar Sesión - Task Organizer',
            'page' => 'login'
        ];

        return $this->render('auth/login', $data);
    }

    public function register()
    {
        // Si ya está logueado, redirigir al dashboard
        if (session('is_logged_in')) {
            return redirect()->to('/dashboard');
        }

        $data = [
            'title' => 'Registrarse - Task Organizer',
            'page' => 'register'
        ];

        return $this->render('auth/register', $data);
    }

    public function attemptLogin()
    {
        $email = 'admin@escuela.com'; // Usuario de prueba
        $password = 'password123';    // Contraseña de prueba

        $user = $this->userModel->where('email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {
            // Crear sesión
            $sessionData = [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'is_admin' => $user['is_admin'],
                'is_logged_in' => true
            ];
            session()->set($sessionData);

            return redirect()->to('/dashboard')->with('success', '¡Bienvenido ' . $user['name'] . '!');
        }

        return redirect()->to('/login')->with('error', 'Credenciales incorrectas');
    }

    public function attemptRegister()
    {
        // Datos de ejemplo para registro
        $userData = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'is_active' => true
        ];

        if ($this->userModel->save($userData)) {
            return redirect()->to('/login')->with('success', '¡Registro exitoso! Ya puedes iniciar sesión.');
        }

        return redirect()->to('/register')->with('error', 'Error en el registro');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/')->with('success', 'Sesión cerrada correctamente');
    }

    protected function render($view, $data = [])
    {
        return view('templates/header', $data) . 
               view($view, $data) . 
               view('templates/footer', $data);
    }
}
