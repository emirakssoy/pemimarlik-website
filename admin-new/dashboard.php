<?php
/**
 * PE Mimarlık - Admin Dashboard
 */
session_start();

// Check login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

// Load projects data
$projectsFile = __DIR__ . '/../data/projects.json';
$projects = [];
if (file_exists($projectsFile)) {
    $data = json_decode(file_get_contents($projectsFile), true);
    $projects = $data['projects'] ?? [];
}

// Count by category
$counts = [
    'total' => count($projects),
    'alkent' => count(array_filter($projects, fn($p) => $p['category'] === 'alkent')),
    'villa' => count(array_filter($projects, fn($p) => $p['category'] === 'villa')),
    'magaza' => count(array_filter($projects, fn($p) => $p['category'] === 'magaza')),
    'fuar' => count(array_filter($projects, fn($p) => $p['category'] === 'fuar')),
    'insaat' => count(array_filter($projects, fn($p) => $p['category'] === 'insaat')),
];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | PE Mimarlık Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/admin.css">
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar__logo">
                <h2>PE Mimarlık</h2>
                <span>Admin Panel</span>
            </div>
            <nav class="sidebar__nav">
                <a href="dashboard.php" class="sidebar__link sidebar__link--active">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Dashboard
                </a>
                <a href="projects.php" class="sidebar__link">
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

        <!-- Main Content -->
        <main class="main">
            <header class="main__header">
                <h1>Dashboard</h1>
                <a href="../tr/index.html" target="_blank" class="btn btn--outline">Siteyi Gör</a>
            </header>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-card__icon">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                    <div class="stat-card__content">
                        <h3><?php echo $counts['total']; ?></h3>
                        <p>Toplam Proje</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-card__icon" style="background: #fef3c7; color: #d97706;">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    </div>
                    <div class="stat-card__content">
                        <h3><?php echo $counts['villa']; ?></h3>
                        <p>Villa Projesi</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-card__icon" style="background: #dbeafe; color: #2563eb;">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    </div>
                    <div class="stat-card__content">
                        <h3><?php echo $counts['magaza']; ?></h3>
                        <p>Magaza Projesi</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-card__icon" style="background: #dcfce7; color: #16a34a;">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <div class="stat-card__content">
                        <h3><?php echo $counts['fuar']; ?></h3>
                        <p>Fuar Standı</p>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card__header">
                    <h2>Hızlı Erişim</h2>
                </div>
                <div class="card__body">
                    <div class="quick-actions">
                        <a href="projects.php?action=new" class="quick-action">
                            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Yeni Proje Ekle
                        </a>
                        <a href="projects.php" class="quick-action">
                            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Projeleri Yönet
                        </a>
                        <a href="settings.php" class="quick-action">
                            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Site Ayarları
                        </a>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card__header">
                    <h2>Son Projeler</h2>
                    <a href="projects.php" class="btn btn--sm">Tümü</a>
                </div>
                <div class="card__body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Görsel</th>
                                <th>Başlık</th>
                                <th>Kategori</th>
                                <th>İşlem</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($projects, 0, 5) as $project): ?>
                            <tr>
                                <td><img src="../<?php echo htmlspecialchars($project['thumbnail']); ?>" alt="" style="width: 60px; height: 40px; object-fit: cover; border-radius: 4px;"></td>
                                <td><?php echo htmlspecialchars($project['title']['tr']); ?></td>
                                <td><span class="badge"><?php echo ucfirst($project['category']); ?></span></td>
                                <td><a href="projects.php?edit=<?php echo $project['id']; ?>" class="btn btn--sm btn--outline">Düzenle</a></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
