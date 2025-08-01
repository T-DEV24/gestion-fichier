<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

require_once '../Model/User.php';
require_once '../Model/Archive.php';
$userModel = new User();
$archiveModel = new Archive();
$users = $userModel->getAllUsers();
$archives = $archiveModel->getAllArchives();
ob_start();
?>

<div class="container-fluid py-4">
    <!-- Admin Header -->
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h1 class="display-5 fw-bold text-primary">
                <i class="bi bi-speedometer2 me-2"></i>Tableau de bord Admin
            </h1>
            <p class="lead">
                Bienvenue, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong> !
                <span class="badge bg-primary ms-2">Administrateur</span>
            </p>
        </div>
    </div>
    
    <div class="row">
        <!-- Stats Cards -->
        <div class="col-md-4 mb-4">
            <div class="card bg-primary text-white shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Total Utilisateurs</h6>
                            <h2 class="my-2"><?php echo count($users); ?></h2>
                        </div>
                        <i class="bi bi-people-fill fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card bg-success text-white shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Total Archives</h6>
                            <h2 class="my-2"><?php echo count($archives); ?></h2>
                        </div>
                        <i class="bi bi-archive-fill fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card bg-info text-white shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Espace utilisé</h6>
                            <h2 class="my-2">
                                <?php 
                                    $totalSize = 0;
                                    foreach ($archives as $archive) {
                                        $totalSize += $archive['file_size'];
                                    }
                                    echo round($totalSize / (1024 * 1024), 2) . ' MB'; 
                                ?>
                            </h2>
                        </div>
                        <i class="bi bi-hdd-fill fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Créer un utilisateur -->
        <div class="col-lg-5 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h3 class="h5 my-1"><i class="bi bi-person-plus-fill me-2"></i>Créer un utilisateur</h3>
                </div>
                <div class="card-body">
                    <?php if (isset($_GET['success'])): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($_GET['success']); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($_GET['error']); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    <form method="POST" action="../Controller/AuthController.php">
                        <input type="hidden" name="action" value="create_user">
                        <div class="mb-3">
                            <label for="username" class="form-label">Nom d'utilisateur</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Mot de passe</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-key"></i></span>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label">Rôle</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-shield"></i></span>
                                <select class="form-select" id="role" name="role">
                                    <option value="user">Utilisateur</option>
                                    <option value="admin">Administrateur</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-plus-circle me-2"></i>Créer l'utilisateur
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Liste des utilisateurs -->
        <div class="col-lg-7 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                    <h3 class="h5 my-1"><i class="bi bi-people me-2"></i>Liste des utilisateurs</h3>
                    <span class="badge bg-light text-dark"><?php echo count($users); ?> utilisateur(s)</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Utilisateur</th>
                                    <th>Rôle</th>
                                    <th>Date de création</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td><span class="badge bg-secondary"><?php echo htmlspecialchars($user['id']); ?></span></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="bi <?php echo $user['role'] === 'admin' ? 'bi-person-fill-gear text-danger' : 'bi-person text-primary'; ?> me-2"></i>
                                                <span><?php echo htmlspecialchars($user['username']); ?></span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge <?php echo $user['role'] === 'admin' ? 'bg-danger' : 'bg-primary'; ?>">
                                                <?php echo htmlspecialchars($user['role']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($user['created_at']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des archives -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <h3 class="h5 my-1"><i class="bi bi-archive me-2"></i>Liste des archives</h3>
            <span class="badge bg-light text-dark"><?php echo count($archives); ?> archive(s)</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Titre</th>
                            <th>Description</th>
                            <th>Taille</th>
                            <th>Date de création</th>
                            <th>Utilisateur</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($archives)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <i class="bi bi-inbox fs-1 d-block mb-2 text-muted"></i>
                                    Aucune archive trouvée.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($archives as $archive): ?>
                                <tr>
                                    <td class="fw-bold"><?php echo htmlspecialchars($archive['title']); ?></td>
                                    <td>
                                        <?php 
                                            $desc = htmlspecialchars($archive['description'] ?? ''); 
                                            echo empty($desc) ? '<span class="text-muted fst-italic">Aucune description</span>' : $desc;
                                        ?>
                                    </td>
                                    <td><span class="badge bg-secondary"><?php echo round($archive['file_size'] / 1024, 2); ?> KB</span></td>
                                    <td><?php echo htmlspecialchars($archive['created_at']); ?></td>
                                    <td>
                                        <span class="badge bg-primary">
                                            <i class="bi bi-person me-1"></i>
                                            <?php echo htmlspecialchars($archive['username']); ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="view_archive.php?id=<?php echo $archive['id']; ?>" class="btn btn-sm btn-outline-info" title="Voir">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="<?php echo htmlspecialchars($archive['file_path']); ?>" class="btn btn-sm btn-outline-primary" download title="Télécharger">
                                                <i class="bi bi-download"></i>
                                            </a>
                                            <a href="../Controller/ArchiveController.php?action=delete&id=<?php echo $archive['id']; ?>" 
                                               class="btn btn-sm btn-outline-danger" 
                                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette archive ?');" 
                                               title="Supprimer">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<?php
$content = ob_get_clean();
require 'template.php';
?>