<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require_once '../Model/Archive.php';
$archiveModel = new Archive();
$archive = $archiveModel->getArchiveById($_GET['id']);
if (!$archive) {
    header('Location: dashboard.php?error=Archive non trouvée.');
    exit();
}

ob_start();
?>

<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo $_SESSION['role'] === 'admin' ? 'admin_dashboard.php' : 'dashboard.php'; ?>">Tableau de bord</a></li>
            <li class="breadcrumb-item active" aria-current="page">Détails de l'archive</li>
        </ol>
    </nav>
    
    <div class="row">
        <div class="col-md-8">
            <h1 class="h2 mb-4">
                <i class="bi bi-file-earmark-text me-2"></i>
                <?php echo htmlspecialchars($archive['title']); ?>
            </h1>
        </div>
        <div class="col-md-4 text-md-end mb-4">
            <a href="<?php echo htmlspecialchars($archive['file_path']); ?>" class="btn btn-primary" download>
                <i class="bi bi-download me-2"></i>Télécharger
            </a>
            <a href="<?php echo $_SESSION['role'] === 'admin' ? 'admin_dashboard.php' : 'dashboard.php'; ?>" class="btn btn-outline-secondary ms-2">
                <i class="bi bi-arrow-left me-2"></i>Retour
            </a>
        </div>
    </div>
    
    <div class="row">
        <!-- Metadata Card -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-primary text-white">
                    <h3 class="h5 my-1"><i class="bi bi-info-circle me-2"></i>Informations</h3>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span><i class="bi bi-person me-2 text-primary"></i>Utilisateur</span>
                            <span class="badge bg-primary rounded-pill"><?php echo htmlspecialchars($archive['username']); ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span><i class="bi bi-calendar me-2 text-primary"></i>Date</span>
                            <span><?php echo htmlspecialchars($archive['created_at']); ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span><i class="bi bi-hdd me-2 text-primary"></i>Taille</span>
                            <span class="badge bg-secondary rounded-pill"><?php echo round($archive['file_size'] / 1024, 2); ?> KB</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span><i class="bi bi-file-earmark me-2 text-primary"></i>Type</span>
                            <span class="badge bg-info rounded-pill">
                                <?php echo strtoupper(pathinfo($archive['file_path'], PATHINFO_EXTENSION)); ?>
                            </span>
                        </li>
                    </ul>
                    
                    <?php if (!empty($archive['description'])): ?>
                        <div class="mt-4">
                            <h6 class="fw-bold"><i class="bi bi-chat-square-text me-2 text-primary"></i>Description</h6>
                            <p class="card-text"><?php echo htmlspecialchars($archive['description']); ?></p>
                        </div>
                    <?php else: ?>
                        <div class="mt-4">
                            <h6 class="fw-bold"><i class="bi bi-chat-square-text me-2 text-primary"></i>Description</h6>
                            <p class="text-muted fst-italic">Aucune description disponible</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Preview Card -->
        <div class="col-md-8 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-info text-white">
                    <h3 class="h5 my-1"><i class="bi bi-eye me-2"></i>Aperçu du document</h3>
                </div>
                <div class="card-body">
                    <?php
                    $fileExtension = strtolower(pathinfo($archive['file_path'], PATHINFO_EXTENSION));
                    $fileIcon = 'bi-file-earmark';
                    
                    // Assign appropriate icon based on file type
                    if ($fileExtension === 'pdf') {
                        $fileIcon = 'bi-file-earmark-pdf';
                    } elseif ($fileExtension === 'txt') {
                        $fileIcon = 'bi-file-earmark-text';
                    } elseif (in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif'])) {
                        $fileIcon = 'bi-file-earmark-image';
                    } elseif (in_array($fileExtension, ['doc', 'docx'])) {
                        $fileIcon = 'bi-file-earmark-word';
                    } elseif (in_array($fileExtension, ['xls', 'xlsx'])) {
                        $fileIcon = 'bi-file-earmark-excel';
                    } elseif (in_array($fileExtension, ['ppt', 'pptx'])) {
                        $fileIcon = 'bi-file-earmark-ppt';
                    } elseif (in_array($fileExtension, ['zip', 'rar', '7z'])) {
                        $fileIcon = 'bi-file-earmark-zip';
                    }
                    
                    if (in_array($fileExtension, ['pdf'])) {
                        echo '<div class="ratio ratio-16x9 bg-light">';
                        echo '<embed src="' . htmlspecialchars($archive['file_path']) . '" type="application/pdf" width="100%" height="100%" class="rounded">';
                        echo '</div>';
                    } elseif (in_array($fileExtension, ['txt'])) {
                        echo '<div class="bg-light p-3 rounded" style="max-height: 500px; overflow-y: auto;">';
                        echo '<pre class="mb-0">' . htmlspecialchars(file_get_contents($archive['file_path'])) . '</pre>';
                        echo '</div>';
                    } elseif (in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif'])) {
                        echo '<div class="text-center bg-light p-3 rounded">';
                        echo '<img src="' . htmlspecialchars($archive['file_path']) . '" class="img-fluid rounded" alt="' . htmlspecialchars($archive['title']) . '">';
                        echo '</div>';
                    } else {
                        echo '<div class="text-center p-5 bg-light rounded">';
                        echo '<i class="bi ' . $fileIcon . ' display-1 text-secondary mb-3"></i>';
                        echo '<h4 class="text-secondary">Aperçu non disponible</h4>';
                        echo '<p class="text-muted">Le type de fichier (' . htmlspecialchars($fileExtension) . ') ne peut pas être affiché.</p>';
                        echo '<a href="' . htmlspecialchars($archive['file_path']) . '" class="btn btn-primary mt-2" download>';
                        echo '<i class="bi bi-download me-2"></i>Télécharger pour visualiser';
                        echo '</a>';
                        echo '</div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
    
    <?php if ($_SESSION['role'] === 'admin'): ?>
    <!-- Admin Actions -->
    <div class="card shadow-sm border-0 mb-4 bg-light">
        <div class="card-body">
            <h5><i class="bi bi-gear-fill me-2"></i>Actions administrateur</h5>
            <div class="d-flex gap-2">
                <a href="../Controller/ArchiveController.php?action=delete&id=<?php echo $archive['id']; ?>" 
                   class="btn btn-danger" 
                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette archive ?');">
                    <i class="bi bi-trash me-2"></i>Supprimer l'archive
                </a>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Add Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<?php
$content = ob_get_clean();
require 'template.php';
?>