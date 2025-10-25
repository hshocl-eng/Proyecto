<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Dashboard</h2>
            <div>
                <span class="badge bg-primary fs-6">Hola, <?= $user['name'] ?></span>
            </div>
        </div>

        <?php if (session('success')): ?>
            <div class="alert alert-success"><?= session('success') ?></div>
        <?php endif; ?>

        <!-- Tarjetas de estadísticas -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4><?= count($recentTasks) ?></h4>
                                <p class="mb-0">Tareas Totales</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-tasks fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4>0</h4>
                                <p class="mb-0">Completadas</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-check-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4>0</h4>
                                <p class="mb-0">Pendientes</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-clock fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tareas Recientes -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Tareas Recientes</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($recentTasks)): ?>
                    <div class="list-group">
                        <?php foreach ($recentTasks as $task): ?>
                            <div class="list-group-item">
                                <div class="d-flex w-100 justify-content-between">
                                    <p class="mb-1"><?= esc($task['description']) ?></p>
                                    <small><?= date('M j, Y', strtotime($task['created_at'])) ?></small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted">No hay tareas recientes.</p>
                    <a href="/tasks" class="btn btn-primary">Crear mi primera tarea</a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Acciones rápidas -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-plus-circle fa-3x text-primary mb-3"></i>
                        <h5>Crear Nueva Tarea</h5>
                        <p class="text-muted">Agrega una nueva tarea a tu lista</p>
                        <a href="/tasks" class="btn btn-primary">Crear Tarea</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-list fa-3x text-success mb-3"></i>
                        <h5>Ver Todas las Tareas</h5>
                        <p class="text-muted">Revisa tu lista completa de tareas</p>
                        <a href="/tasks" class="btn btn-success">Ver Tareas</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
