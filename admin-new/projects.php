<?php
/**
 * PE Mimarlık - Admin Projects Management
 */
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

$projectsFile = __DIR__ . '/../data/projects.json';
$projects = [];
$message = '';
$messageType = '';

// Load projects
if (file_exists($projectsFile)) {
    $data = json_decode(file_get_contents($projectsFile), true);
    $projects = $data['projects'] ?? [];
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'save') {
            // Save project
            $id = intval($_POST['id'] ?? 0);
            $isNew = $id === 0;

            if ($isNew) {
                $id = max(array_column($projects, 'id')) + 1;
            }

            $projectData = [
                'id' => $id,
                'category' => $_POST['category'] ?? 'alkent',
                'title' => [
                    'tr' => $_POST['title_tr'] ?? '',
                    'en' => $_POST['title_en'] ?? ''
                ],
                'description' => [
                    'tr' => $_POST['description_tr'] ?? '',
                    'en' => $_POST['description_en'] ?? ''
                ],
                'thumbnail' => $_POST['thumbnail'] ?? '',
                'images' => array_filter(explode("\n", str_replace("\r", "", $_POST['images'] ?? ''))),
                'featured' => isset($_POST['featured']),
                'year' => $_POST['year'] ?? date('Y')
            ];

            if ($isNew) {
                $projects[] = $projectData;
            } else {
                foreach ($projects as &$p) {
                    if ($p['id'] === $id) {
                        $p = $projectData;
                        break;
                    }
                }
            }

            file_put_contents($projectsFile, json_encode(['projects' => $projects], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            $message = $isNew ? 'Proje başarıyla eklendi!' : 'Proje başarıyla güncellendi!';
            $messageType = 'success';

        } elseif ($_POST['action'] === 'delete' && isset($_POST['id'])) {
            $deleteId = intval($_POST['id']);
            $projects = array_filter($projects, fn($p) => $p['id'] !== $deleteId);
            $projects = array_values($projects);
            file_put_contents($projectsFile, json_encode(['projects' => $projects], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            $message = 'Proje silindi!';
            $messageType = 'success';
        }
    }
}

// Check for edit mode
$editProject = null;
if (isset($_GET['edit'])) {
    $editId = intval($_GET['edit']);
    foreach ($projects as $p) {
        if ($p['id'] === $editId) {
            $editProject = $p;
            break;
        }
    }
}

$showForm = isset($_GET['action']) && $_GET['action'] === 'new' || $editProject !== null;
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projeler | PE Mimarlık Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/admin.css">
</head>
<body>
    <div class="admin-layout">
        <aside class="sidebar">
            <div class="sidebar__logo">
                <h2>PE Mimarlık</h2>
                <span>Admin Panel</span>
            </div>
            <nav class="sidebar__nav">
                <a href="dashboard.php" class="sidebar__link">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Dashboard
                </a>
                <a href="projects.php" class="sidebar__link sidebar__link--active">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Projeler
                </a>
                <a href="settings.php" class="sidebar__link">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Ayarlar
                </a>
            </nav>
            <div class="sidebar__footer">
                <a href="logout.php" class="sidebar__link sidebar__link--logout">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Çıkış Yap
                </a>
            </div>
        </aside>

        <main class="main">
            <header class="main__header">
                <h1><?php echo $showForm ? ($editProject ? 'Proje Düzenle' : 'Yeni Proje') : 'Projeler'; ?></h1>
                <?php if (!$showForm): ?>
                <a href="projects.php?action=new" class="btn btn--primary">+ Yeni Proje</a>
                <?php else: ?>
                <a href="projects.php" class="btn btn--outline">Geri Dön</a>
                <?php endif; ?>
            </header>

            <?php if ($message): ?>
            <div class="alert alert--<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <?php if ($showForm): ?>
            <!-- Project Form -->
            <div class="card">
                <div class="card__body">
                    <form method="POST">
                        <input type="hidden" name="action" value="save">
                        <input type="hidden" name="id" value="<?php echo $editProject['id'] ?? 0; ?>">

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Başlık (Türkçe)</label>
                                <input type="text" name="title_tr" class="form-input" value="<?php echo htmlspecialchars($editProject['title']['tr'] ?? ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Başlık (İngilizce)</label>
                                <input type="text" name="title_en" class="form-input" value="<?php echo htmlspecialchars($editProject['title']['en'] ?? ''); ?>" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Kategori</label>
                                <select name="category" class="form-select">
                                    <option value="alkent" <?php echo ($editProject['category'] ?? '') === 'alkent' ? 'selected' : ''; ?>>Alkent</option>
                                    <option value="villa" <?php echo ($editProject['category'] ?? '') === 'villa' ? 'selected' : ''; ?>>Villa</option>
                                    <option value="magaza" <?php echo ($editProject['category'] ?? '') === 'magaza' ? 'selected' : ''; ?>>Mağaza</option>
                                    <option value="fuar" <?php echo ($editProject['category'] ?? '') === 'fuar' ? 'selected' : ''; ?>>Fuar</option>
                                    <option value="insaat" <?php echo ($editProject['category'] ?? '') === 'insaat' ? 'selected' : ''; ?>>İnşaat</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Yıl</label>
                                <input type="text" name="year" class="form-input" value="<?php echo htmlspecialchars($editProject['year'] ?? date('Y')); ?>">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Açıklama (Türkçe)</label>
                                <textarea name="description_tr" class="form-textarea"><?php echo htmlspecialchars($editProject['description']['tr'] ?? ''); ?></textarea>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Açıklama (İngilizce)</label>
                                <textarea name="description_en" class="form-textarea"><?php echo htmlspecialchars($editProject['description']['en'] ?? ''); ?></textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Küçük Görsel (Thumbnail)</label>
                            <input type="text" name="thumbnail" class="form-input" value="<?php echo htmlspecialchars($editProject['thumbnail'] ?? ''); ?>" placeholder="VILLA/small/1.jpg">
                            <p class="form-hint">Ornek: VILLA/small/1.jpg veya MAGAZA/small/5.jpg</p>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Görseller (her satıra bir görsel yolu)</label>
                            <textarea name="images" class="form-textarea" rows="6" placeholder="VILLA/big/1.jpg&#10;VILLA/big/2.jpg&#10;VILLA/big/3.jpg"><?php echo htmlspecialchars(implode("\n", $editProject['images'] ?? [])); ?></textarea>
                            <p class="form-hint">Her satıra bir görsel yolu yazın. Ornek: VILLA/big/1.jpg</p>
                        </div>

                        <div class="form-group">
                            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                                <input type="checkbox" name="featured" <?php echo ($editProject['featured'] ?? false) ? 'checked' : ''; ?>>
                                <span>Öne Çıkan Proje</span>
                            </label>
                        </div>

                        <div style="display: flex; gap: 1rem;">
                            <button type="submit" class="btn btn--primary">Kaydet</button>
                            <a href="projects.php" class="btn btn--outline">İptal</a>
                        </div>
                    </form>
                </div>
            </div>

            <?php else: ?>
            <!-- Projects List -->
            <div class="projects-admin-grid">
                <?php foreach ($projects as $project): ?>
                <div class="project-admin-card">
                    <div class="project-admin-card__image">
                        <img src="../<?php echo htmlspecialchars($project['thumbnail']); ?>" alt="">
                    </div>
                    <div class="project-admin-card__body">
                        <h3 class="project-admin-card__title"><?php echo htmlspecialchars($project['title']['tr']); ?></h3>
                        <p class="project-admin-card__category"><?php echo ucfirst($project['category']); ?> <?php echo $project['featured'] ? '- Öne Çıkan' : ''; ?></p>
                        <div class="project-admin-card__actions">
                            <a href="projects.php?edit=<?php echo $project['id']; ?>" class="btn btn--sm btn--outline">Düzenle</a>
                            <form method="POST" style="display: inline;" onsubmit="return confirm('Bu projeyi silmek istediğinizden emin misiniz?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo $project['id']; ?>">
                                <button type="submit" class="btn btn--sm btn--danger">Sil</button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
