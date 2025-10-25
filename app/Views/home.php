<?= $this->extend('templates/header') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center text-center">
    <div class="col-md-8">
        <div class="jumbotron bg-light p-5 rounded">
            <h1 class="display-4">Bienvenido a Task Organizer</h1>
            <p class="lead">Sistema de organización de tareas escolares</p>
            <hr class="my-4">
            <p>Gestiona tus tareas de manera eficiente.</p>
            
            <div class="mt-4">
                <a class="btn btn-primary btn-lg me-3" href="/register">
                    <i class="fas fa-user-plus me-2"></i>Registrarse
                </a>
                <a class="btn btn-outline-primary btn-lg" href="/login">
                    <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
                </a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
