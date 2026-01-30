<?php
/**
 * PE Mimarlık - Admin Settings (Comprehensive)
 */
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

$settingsFile = __DIR__ . '/../data/settings.json';
$settings = [];
$message = '';
$messageType = '';

// Load settings
if (file_exists($settingsFile)) {
    $settings = json_decode(file_get_contents($settingsFile), true);
}

// Handle file uploads
function handleImageUpload($inputName, $targetDir, $fileName) {
    if (isset($_FILES[$inputName]) && $_FILES[$inputName]['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../' . $targetDir;
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileExt = strtolower(pathinfo($_FILES[$inputName]['name'], PATHINFO_EXTENSION));
        $allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($fileExt, $allowedExts)) {
            $targetPath = $uploadDir . '/' . $fileName . '.' . $fileExt;
            if (move_uploaded_file($_FILES[$inputName]['tmp_name'], $targetPath)) {
                return $targetDir . '/' . $fileName . '.' . $fileExt;
            }
        }
    }
    return null;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update site settings
    $settings['site']['name']['tr'] = $_POST['site_name_tr'] ?? '';
    $settings['site']['name']['en'] = $_POST['site_name_en'] ?? '';
    $settings['site']['tagline']['tr'] = $_POST['tagline_tr'] ?? '';
    $settings['site']['tagline']['en'] = $_POST['tagline_en'] ?? '';

    // Multiple emails
    $settings['site']['emails']['aziz'] = $_POST['email_aziz'] ?? '';
    $settings['site']['emails']['selim'] = $_POST['email_selim'] ?? '';

    // Multiple phones
    $settings['site']['phones']['aziz'] = $_POST['phone_aziz'] ?? '';
    $settings['site']['phones']['selim'] = $_POST['phone_selim'] ?? '';

    // Address
    $settings['site']['address']['tr'] = $_POST['address_tr'] ?? '';
    $settings['site']['address']['en'] = $_POST['address_en'] ?? '';
    $settings['site']['address']['maps_url'] = $_POST['maps_url'] ?? '';

    // Social media
    $settings['site']['social']['instagram'] = $_POST['instagram'] ?? '';
    $settings['site']['social']['linkedin'] = $_POST['linkedin'] ?? '';
    $settings['site']['social']['facebook'] = $_POST['facebook'] ?? '';

    // Hero section
    $settings['hero']['title']['tr'] = $_POST['hero_title_tr'] ?? '';
    $settings['hero']['title']['en'] = $_POST['hero_title_en'] ?? '';
    $settings['hero']['subtitle']['tr'] = $_POST['hero_subtitle_tr'] ?? '';
    $settings['hero']['subtitle']['en'] = $_POST['hero_subtitle_en'] ?? '';

    // About section
    $settings['about']['description']['tr'] = $_POST['about_tr'] ?? '';
    $settings['about']['description']['en'] = $_POST['about_en'] ?? '';

    // Team member 1
    $settings['about']['team'][0]['name'] = $_POST['team1_name'] ?? '';
    $settings['about']['team'][0]['title']['tr'] = $_POST['team1_title_tr'] ?? '';
    $settings['about']['team'][0]['title']['en'] = $_POST['team1_title_en'] ?? '';
    $settings['about']['team'][0]['bio']['tr'] = $_POST['team1_bio_tr'] ?? '';
    $settings['about']['team'][0]['bio']['en'] = $_POST['team1_bio_en'] ?? '';

    // Team member 2
    $settings['about']['team'][1]['name'] = $_POST['team2_name'] ?? '';
    $settings['about']['team'][1]['title']['tr'] = $_POST['team2_title_tr'] ?? '';
    $settings['about']['team'][1]['title']['en'] = $_POST['team2_title_en'] ?? '';
    $settings['about']['team'][1]['bio']['tr'] = $_POST['team2_bio_tr'] ?? '';
    $settings['about']['team'][1]['bio']['en'] = $_POST['team2_bio_en'] ?? '';

    // Footer
    $settings['footer']['copyright_start'] = $_POST['copyright_start'] ?? '2007';
    $settings['footer']['copyright_end'] = $_POST['copyright_end'] ?? date('Y');

    // Handle logo upload
    $logoPath = handleImageUpload('logo', 'assets/images', 'logo');
    if ($logoPath) {
        $settings['site']['logo'] = $logoPath;
    }

    // Handle team photos
    $team1Photo = handleImageUpload('team1_photo', 'assets/images', 'aziz-aksoy');
    if ($team1Photo) {
        $settings['about']['team'][0]['image'] = $team1Photo;
    }

    $team2Photo = handleImageUpload('team2_photo', 'assets/images', 'selim-sahatciu');
    if ($team2Photo) {
        $settings['about']['team'][1]['image'] = $team2Photo;
    }

    file_put_contents($settingsFile, json_encode($settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    $message = 'Ayarlar başarıyla kaydedildi!';
    $messageType = 'success';

    // Reload settings
    $settings = json_decode(file_get_contents($settingsFile), true);
}

// Default values
$hero = $settings['hero'] ?? [];
$footer = $settings['footer'] ?? [];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ayarlar | PE Mimarlık Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/admin.css">
    <style>
        .image-preview {
            max-width: 150px;
            max-height: 150px;
            border-radius: 8px;
            margin-top: 10px;
            border: 2px solid #e5e7eb;
        }
        .image-upload-wrapper {
            display: flex;
            align-items: flex-start;
            gap: 20px;
        }
        .image-upload-wrapper .form-group {
            flex: 1;
        }
        .current-image {
            text-align: center;
        }
        .current-image p {
            font-size: 12px;
            color: #6b7280;
            margin-top: 5px;
        }
        .section-divider {
            border-top: 2px solid #e5e7eb;
            margin: 2rem 0;
            padding-top: 1.5rem;
        }
        .team-member-card {
            background: #f9fafb;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }
        .team-member-card h3 {
            margin-bottom: 1rem;
            color: #374151;
            font-size: 1.1rem;
        }
        .tabs {
            display: flex;
            gap: 0;
            margin-bottom: 1.5rem;
            border-bottom: 2px solid #e5e7eb;
        }
        .tab {
            padding: 0.75rem 1.5rem;
            cursor: pointer;
            border: none;
            background: none;
            font-size: 0.95rem;
            color: #6b7280;
            border-bottom: 2px solid transparent;
            margin-bottom: -2px;
            transition: all 0.2s;
        }
        .tab:hover {
            color: #374151;
        }
        .tab.active {
            color: #111827;
            border-bottom-color: #111827;
            font-weight: 500;
        }
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
        }
    </style>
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
                <a href="projects.php" class="sidebar__link">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Projeler
                </a>
                <a href="settings.php" class="sidebar__link sidebar__link--active">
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
                <h1>Site Ayarları</h1>
            </header>

            <?php if ($message): ?>
            <div class="alert alert--<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <div class="tabs">
                <button class="tab active" data-tab="general">Genel</button>
                <button class="tab" data-tab="contact">İletişim</button>
                <button class="tab" data-tab="hero">Ana Sayfa</button>
                <button class="tab" data-tab="about">Hakkımızda</button>
                <button class="tab" data-tab="team">Ekip</button>
            </div>

            <form method="POST" enctype="multipart/form-data">

                <!-- GENERAL TAB -->
                <div id="tab-general" class="tab-content active">
                    <div class="card">
                        <div class="card__header">
                            <h2>Site Bilgileri</h2>
                        </div>
                        <div class="card__body">
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Site Adı (TR)</label>
                                    <input type="text" name="site_name_tr" class="form-input" value="<?php echo htmlspecialchars($settings['site']['name']['tr'] ?? ''); ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Site Adı (EN)</label>
                                    <input type="text" name="site_name_en" class="form-input" value="<?php echo htmlspecialchars($settings['site']['name']['en'] ?? ''); ?>">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Slogan (TR)</label>
                                    <input type="text" name="tagline_tr" class="form-input" value="<?php echo htmlspecialchars($settings['site']['tagline']['tr'] ?? ''); ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Slogan (EN)</label>
                                    <input type="text" name="tagline_en" class="form-input" value="<?php echo htmlspecialchars($settings['site']['tagline']['en'] ?? ''); ?>">
                                </div>
                            </div>

                            <div class="section-divider"></div>

                            <h3 style="margin-bottom: 1rem;">Logo</h3>
                            <div class="image-upload-wrapper">
                                <div class="form-group">
                                    <label class="form-label">Yeni Logo Yükle</label>
                                    <input type="file" name="logo" class="form-input" accept="image/*">
                                    <small style="color: #6b7280; margin-top: 5px; display: block;">PNG veya JPG formatında (önerilen: şeffaf arka plan)</small>
                                </div>
                                <?php if (!empty($settings['site']['logo'])): ?>
                                <div class="current-image">
                                    <img src="../<?php echo htmlspecialchars($settings['site']['logo']); ?>" alt="Logo" class="image-preview">
                                    <p>Mevcut Logo</p>
                                </div>
                                <?php endif; ?>
                            </div>

                            <div class="section-divider"></div>

                            <h3 style="margin-bottom: 1rem;">Footer</h3>
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Copyright Başlangıç Yılı</label>
                                    <input type="text" name="copyright_start" class="form-input" value="<?php echo htmlspecialchars($footer['copyright_start'] ?? '2007'); ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Copyright Bitiş Yılı</label>
                                    <input type="text" name="copyright_end" class="form-input" value="<?php echo htmlspecialchars($footer['copyright_end'] ?? date('Y')); ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CONTACT TAB -->
                <div id="tab-contact" class="tab-content">
                    <div class="card">
                        <div class="card__header">
                            <h2>E-posta Adresleri</h2>
                        </div>
                        <div class="card__body">
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Aziz Aksoy E-posta</label>
                                    <input type="email" name="email_aziz" class="form-input" value="<?php echo htmlspecialchars($settings['site']['emails']['aziz'] ?? ''); ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Selim Sahatçiu E-posta</label>
                                    <input type="email" name="email_selim" class="form-input" value="<?php echo htmlspecialchars($settings['site']['emails']['selim'] ?? ''); ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card__header">
                            <h2>Telefon Numaraları</h2>
                        </div>
                        <div class="card__body">
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Aziz Aksoy Telefon</label>
                                    <input type="text" name="phone_aziz" class="form-input" value="<?php echo htmlspecialchars($settings['site']['phones']['aziz'] ?? ''); ?>" placeholder="+90 5XX XXX XX XX">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Selim Sahatçiu Telefon</label>
                                    <input type="text" name="phone_selim" class="form-input" value="<?php echo htmlspecialchars($settings['site']['phones']['selim'] ?? ''); ?>" placeholder="+90 5XX XXX XX XX">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card__header">
                            <h2>Adres</h2>
                        </div>
                        <div class="card__body">
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Adres (TR)</label>
                                    <input type="text" name="address_tr" class="form-input" value="<?php echo htmlspecialchars($settings['site']['address']['tr'] ?? ''); ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Adres (EN)</label>
                                    <input type="text" name="address_en" class="form-input" value="<?php echo htmlspecialchars($settings['site']['address']['en'] ?? ''); ?>">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Google Maps URL</label>
                                <input type="url" name="maps_url" class="form-input" value="<?php echo htmlspecialchars($settings['site']['address']['maps_url'] ?? ''); ?>" placeholder="https://maps.google.com/?q=...">
                                <small style="color: #6b7280; margin-top: 5px; display: block;">Adrese tıklandığında açılacak Google Maps linki</small>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card__header">
                            <h2>Sosyal Medya</h2>
                        </div>
                        <div class="card__body">
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Instagram URL</label>
                                    <input type="url" name="instagram" class="form-input" value="<?php echo htmlspecialchars($settings['site']['social']['instagram'] ?? ''); ?>" placeholder="https://instagram.com/...">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">LinkedIn URL</label>
                                    <input type="url" name="linkedin" class="form-input" value="<?php echo htmlspecialchars($settings['site']['social']['linkedin'] ?? ''); ?>" placeholder="https://linkedin.com/...">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Facebook URL</label>
                                <input type="url" name="facebook" class="form-input" value="<?php echo htmlspecialchars($settings['site']['social']['facebook'] ?? ''); ?>" placeholder="https://facebook.com/...">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- HERO TAB -->
                <div id="tab-hero" class="tab-content">
                    <div class="card">
                        <div class="card__header">
                            <h2>Ana Sayfa Hero Bölümü</h2>
                        </div>
                        <div class="card__body">
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Başlık (TR)</label>
                                    <input type="text" name="hero_title_tr" class="form-input" value="<?php echo htmlspecialchars($hero['title']['tr'] ?? 'Mekanlarınızı Tasarlıyoruz'); ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Başlık (EN)</label>
                                    <input type="text" name="hero_title_en" class="form-input" value="<?php echo htmlspecialchars($hero['title']['en'] ?? 'We Design Your Spaces'); ?>">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Alt Başlık (TR)</label>
                                    <input type="text" name="hero_subtitle_tr" class="form-input" value="<?php echo htmlspecialchars($hero['subtitle']['tr'] ?? 'İç Mimarlık ve Dekorasyon Çözümleri'); ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Alt Başlık (EN)</label>
                                    <input type="text" name="hero_subtitle_en" class="form-input" value="<?php echo htmlspecialchars($hero['subtitle']['en'] ?? 'Interior Architecture and Decoration Solutions'); ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ABOUT TAB -->
                <div id="tab-about" class="tab-content">
                    <div class="card">
                        <div class="card__header">
                            <h2>Hakkımızda Metni</h2>
                        </div>
                        <div class="card__body">
                            <div class="form-group">
                                <label class="form-label">Hakkımızda (TR)</label>
                                <textarea name="about_tr" class="form-textarea" rows="8"><?php echo htmlspecialchars($settings['about']['description']['tr'] ?? ''); ?></textarea>
                                <small style="color: #6b7280; margin-top: 5px; display: block;">Paragrafları ayırmak için boş satır bırakın</small>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Hakkımızda (EN)</label>
                                <textarea name="about_en" class="form-textarea" rows="8"><?php echo htmlspecialchars($settings['about']['description']['en'] ?? ''); ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TEAM TAB -->
                <div id="tab-team" class="tab-content">
                    <div class="card">
                        <div class="card__header">
                            <h2>Kurucu Ortaklar</h2>
                        </div>
                        <div class="card__body">

                            <!-- Team Member 1 -->
                            <div class="team-member-card">
                                <h3>Kurucu Ortak 1</h3>

                                <div class="image-upload-wrapper">
                                    <div style="flex: 2;">
                                        <div class="form-group">
                                            <label class="form-label">İsim</label>
                                            <input type="text" name="team1_name" class="form-input" value="<?php echo htmlspecialchars($settings['about']['team'][0]['name'] ?? ''); ?>">
                                        </div>
                                        <div class="form-row" style="margin-top: 1rem;">
                                            <div class="form-group">
                                                <label class="form-label">Ünvan (TR)</label>
                                                <input type="text" name="team1_title_tr" class="form-input" value="<?php echo htmlspecialchars($settings['about']['team'][0]['title']['tr'] ?? ''); ?>">
                                            </div>
                                            <div class="form-group">
                                                <label class="form-label">Ünvan (EN)</label>
                                                <input type="text" name="team1_title_en" class="form-input" value="<?php echo htmlspecialchars($settings['about']['team'][0]['title']['en'] ?? ''); ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="current-image" style="flex: 1;">
                                        <?php if (!empty($settings['about']['team'][0]['image'])): ?>
                                        <img src="../<?php echo htmlspecialchars($settings['about']['team'][0]['image']); ?>" alt="Kurucu 1" class="image-preview">
                                        <p>Mevcut Fotoğraf</p>
                                        <?php else: ?>
                                        <div style="width: 100px; height: 100px; background: #e5e7eb; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #9ca3af;">
                                            <svg width="40" height="40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        </div>
                                        <p>Fotoğraf Yok</p>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="form-group" style="margin-top: 1rem;">
                                    <label class="form-label">Yeni Fotoğraf Yükle</label>
                                    <input type="file" name="team1_photo" class="form-input" accept="image/*">
                                </div>

                                <div class="form-row" style="margin-top: 1rem;">
                                    <div class="form-group">
                                        <label class="form-label">Biyografi (TR)</label>
                                        <textarea name="team1_bio_tr" class="form-textarea" rows="3"><?php echo htmlspecialchars($settings['about']['team'][0]['bio']['tr'] ?? ''); ?></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Biyografi (EN)</label>
                                        <textarea name="team1_bio_en" class="form-textarea" rows="3"><?php echo htmlspecialchars($settings['about']['team'][0]['bio']['en'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- Team Member 2 -->
                            <div class="team-member-card">
                                <h3>Kurucu Ortak 2</h3>

                                <div class="image-upload-wrapper">
                                    <div style="flex: 2;">
                                        <div class="form-group">
                                            <label class="form-label">İsim</label>
                                            <input type="text" name="team2_name" class="form-input" value="<?php echo htmlspecialchars($settings['about']['team'][1]['name'] ?? ''); ?>">
                                        </div>
                                        <div class="form-row" style="margin-top: 1rem;">
                                            <div class="form-group">
                                                <label class="form-label">Ünvan (TR)</label>
                                                <input type="text" name="team2_title_tr" class="form-input" value="<?php echo htmlspecialchars($settings['about']['team'][1]['title']['tr'] ?? ''); ?>">
                                            </div>
                                            <div class="form-group">
                                                <label class="form-label">Ünvan (EN)</label>
                                                <input type="text" name="team2_title_en" class="form-input" value="<?php echo htmlspecialchars($settings['about']['team'][1]['title']['en'] ?? ''); ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="current-image" style="flex: 1;">
                                        <?php if (!empty($settings['about']['team'][1]['image'])): ?>
                                        <img src="../<?php echo htmlspecialchars($settings['about']['team'][1]['image']); ?>" alt="Kurucu 2" class="image-preview">
                                        <p>Mevcut Fotoğraf</p>
                                        <?php else: ?>
                                        <div style="width: 100px; height: 100px; background: #e5e7eb; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #9ca3af;">
                                            <svg width="40" height="40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        </div>
                                        <p>Fotoğraf Yok</p>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="form-group" style="margin-top: 1rem;">
                                    <label class="form-label">Yeni Fotoğraf Yükle</label>
                                    <input type="file" name="team2_photo" class="form-input" accept="image/*">
                                </div>

                                <div class="form-row" style="margin-top: 1rem;">
                                    <div class="form-group">
                                        <label class="form-label">Biyografi (TR)</label>
                                        <textarea name="team2_bio_tr" class="form-textarea" rows="3"><?php echo htmlspecialchars($settings['about']['team'][1]['bio']['tr'] ?? ''); ?></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Biyografi (EN)</label>
                                        <textarea name="team2_bio_en" class="form-textarea" rows="3"><?php echo htmlspecialchars($settings['about']['team'][1]['bio']['en'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn--primary" style="margin-top: 1.5rem;">Tüm Ayarları Kaydet</button>
            </form>
        </main>
    </div>

    <script>
        // Tab functionality
        document.querySelectorAll('.tab').forEach(tab => {
            tab.addEventListener('click', () => {
                // Remove active from all tabs
                document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));

                // Add active to clicked tab
                tab.classList.add('active');
                document.getElementById('tab-' + tab.dataset.tab).classList.add('active');
            });
        });
    </script>
</body>
</html>
