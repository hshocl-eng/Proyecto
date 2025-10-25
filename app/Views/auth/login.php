<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión</h4>
            </div>
            <div class="card-body">
                <?php if (session('error')): ?>
                    <div class="alert alert-danger"><?= session('error') ?></div>
                <?php endif; ?>

                <?php if (session('success')): ?>
                    <div class="alert alert-success"><?= session('success') ?></div>
                <?php endif; ?>

                <form method="POST" action="/login/attempt">
                    <div class="mb-3">
                        <label for="email" class="form-label">Correo Electrónico</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="admin@escuela.com" required readonly>
                        <small class="text-muted">Usuario de prueba pre-cargado</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="password" name="password" 
                               value="password123" required readonly>
                        <small class="text-muted">Contraseña de prueba pre-cargada</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
                    </button>
                </form>
                
                <hr>
                
                <div class="text-center">
                    <p>¿No tienes cuenta? <a href="/register">Regístrate aquí</a></p>
                </div>

                <div class="mt-3 p-3 bg-light rounded">
                    <h6>💡 Credenciales de Prueba:</h6>
                    <p class="mb-1"><strong>Email:</strong> admin@escuela.com</p>
                    <p class="mb-0"><strong>Contraseña:</strong> password123</p>
                </div>
            </div>
        </div>
    </div>
</div>
