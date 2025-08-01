<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header('Location: login.php');
    exit();
}

require_once '../Model/Archive.php';
$archiveModel = new Archive();
$archives = isset($_SESSION['search_results']) ? $_SESSION['search_results'] : $archiveModel->getAllArchives();
unset($_SESSION['search_results']);
ob_start();
?>

<div class="container py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="display-5 fw-bold text-primary">Tableau de bord</h1>
            <p class="lead">Bienvenue, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong> !</p>
        </div>
    </div>

    <div class="row">
        <!-- Formulaire d'upload -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h3 class="h5 my-1"><i class="bi bi-cloud-upload me-2"></i>Uploader une archive</h3>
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
                    <form method="POST" action="../Controller/ArchiveController.php" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="upload">
                        <div class="mb-3">
                            <label for="title" class="form-label">Titre</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="file" class="form-label">Fichier</label>
                            <input type="file" class="form-control" id="file" name="file" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-upload me-2"></i>Uploader
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Formulaire de recherche -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-secondary text-white">
                    <h3 class="h5 my-1"><i class="bi bi-search me-2"></i>Rechercher des archives</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="../Controller/ArchiveController.php">
                        <input type="hidden" name="action" value="search">
                        <div class="mb-3">
                            <label for="search_term" class="form-label">Rechercher (titre, description, utilisateur)</label>
                            <input type="text" class="form-control" id="search_term" name="search_term" placeholder="Entrez vos termes de recherche...">
                        </div>
                        <div class="mb-3">
                            <label for="date" class="form-label">Date de création</label>
                            <input type="date" class="form-control" id="date" name="date">
                        </div>
                        <button type="submit" class="btn btn-secondary w-100">
                            <i class="bi bi-search me-2"></i>Rechercher
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des archives -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <h3 class="h5 my-1"><i class="bi bi-archive me-2"></i>Liste des archives</h3>
            <span class="badge bg-light text-dark"><?php echo count($archives); ?> résultat(s)</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Titre</th>
                            <th>Description</th>
                            <th>Taille</th>
                            <th>Date</th>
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
                                    <td><?php echo htmlspecialchars($archive['description'] ?? ''); ?></td>
                                    <td><span class="badge bg-secondary"><?php echo round($archive['file_size'] / 1024, 2); ?> KB</span></td>
                                    <td><?php echo htmlspecialchars($archive['created_at']); ?></td>
                                    <td><?php echo htmlspecialchars($archive['username']); ?></td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="view_archive.php?id=<?php echo $archive['id']; ?>" class="btn btn-sm btn-outline-info">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="<?php echo htmlspecialchars($archive['file_path']); ?>" class="btn btn-sm btn-outline-primary" download>
                                                <i class="bi bi-download"></i>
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