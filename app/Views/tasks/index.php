<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Mis Tareas</h2>
    <a href="/tasks/create" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Nueva Tarea
    </a>
</div>

<?php if (session('success')): ?>
    <div class="alert alert-success"><?= session('success') ?></div>
<?php endif; ?>

<?php if (!empty($tasks)): ?>
    <div class="row">
        <?php foreach ($tasks as $task): ?>
        <div class="col-md-6 mb-3">
            <div class="card">
                <div class="card-body">
                    <p class="card-text"><?= esc($task['description']) ?></p>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <?= date('M j, Y g:i A', strtotime($task['created_at'])) ?>
                        </small>
                        <div>
                            <button class="btn btn-sm btn-outline-success">
                                <i class="fas fa-check"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="text-center py-5">
        <i class="fas fa-tasks fa-3x text-muted mb-3"></i>
        <h4 class="text-muted">No hay tareas</h4>
        <p class="text-muted">Comienza creando tu primera tarea</p>
        <a href="/tasks/create" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Crear Primera Tarea
        </a>
    </div>
<?php endif; ?>
