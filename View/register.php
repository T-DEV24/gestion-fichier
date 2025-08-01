<?php
ob_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Archivers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #0e86d4;
        }
        
        body {
            background-color: #f5f7fa;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .register-container {
            max-width: 450px;
            width: 100%;
            padding: 20px;
        }
        
        .register-card {
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            border: none;
        }
        
        .register-header {
            background-color: var(--primary-color);
            color: white;
            padding: 25px;
            text-align: center;
        }
        
        .register-logo {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .register-title {
            font-size: 1.75rem;
            font-weight: 600;
            margin-bottom: 0;
        }
        
        .register-body {
            padding: 30px;
        }
        
        .form-control {
            padding: 12px;
            font-size: 1rem;
            border-radius: 6px;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(14, 134, 212, 0.25);
        }
        
        .register-btn {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            padding: 12px;
            font-weight: 600;
            border-radius: 6px;
            width: 100%;
            margin-top: 10px;
        }
        
        .register-btn:hover {
            background-color: #0a6baa;
            border-color: #0a6baa;
        }
        
        .register-footer {
            text-align: center;
            padding-top: 15px;
            border-top: 1px solid #eee;
            margin-top: 20px;
        }
        
        .alert {
            animation: fadeIn 0.5s;
        }
        
        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(-10px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        
        .input-group-text {
            background-color: #f8f9fa;
            border-right: none;
        }
        
        .input-group .form-control {
            border-left: none;
        }
        
        .password-requirements {
            font-size: 0.85rem;
            color: #6c757d;
            margin-top: 8px;
        }
        
        .password-requirements ul {
            padding-left: 20px;
            margin-bottom: 0;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="card register-card">
            <div class="register-header">
                <div class="register-logo">
                    <i class="bi bi-archive-fill"></i>
                </div>
                <h1 class="register-title">Archivers</h1>
                <p class="mb-0">Système de gestion d'archives</p>
            </div>
            
            <div class="register-body">
                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <?php echo htmlspecialchars($_GET['error']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <h2 class="text-center mb-4">Créer un compte</h2>
                
                <form method="POST" action="../Controller/AuthController.php" id="registerForm">
                    <input type="hidden" name="action" value="register">
                    
                    <div class="mb-3">
                        <label for="username" class="form-label">Nom d'utilisateur</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control" id="username" name="username" 
                                   placeholder="Choisissez un nom d'utilisateur" required minlength="3">
                        </div>
                        <div class="form-text">Le nom d'utilisateur doit contenir au moins 3 caractères</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Mot de passe</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-key"></i></span>
                            <input type="password" class="form-control" id="password" name="password" 
                                   placeholder="Choisissez un mot de passe" required minlength="6">
                        </div>
                        <div class="password-requirements">
                            <p class="mb-1">Le mot de passe doit :</p>
                            <ul>
                                <li>Contenir au moins 6 caractères</li>
                                <li>Être sécurisé et mémorisable</li>
                            </ul>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary register-btn">
                        <i class="bi bi-person-plus me-2"></i>Créer mon compte
                    </button>
                </form>
                
                <div class="register-footer">
                    <a href="login.php" class="text-decoration-none">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Déjà un compte ? Se connecter
                    </a>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-3 text-muted small">
            &copy; <?php echo date('Y'); ?> Archivers - Tous droits réservés
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
            
            // Simple form validation
            const form = document.getElementById('registerForm');
            form.addEventListener('submit', function(event) {
                const username = document.getElementById('username').value;
                const password = document.getElementById('password').value;
                
                let isValid = true;
                
                if (username.length < 3) {
                    isValid = false;
                }
                
                if (password.length < 6) {
                    isValid = false;
                }
                
                if (!isValid) {
                    event.preventDefault();
                    const alertDiv = document.createElement('div');
                    alertDiv.className = 'alert alert-danger alert-dismissible fade show';
                    alertDiv.innerHTML = `
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Veuillez vérifier que les champs sont correctement remplis.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    `;
                    form.prepend(alertDiv);
                }
            });
        });
    </script>
</body>
</html>
<?php
ob_end_flush();
?>