<?php
// Session başlat
session_start();

// Kullanıcı giriş yapmamışsa login sayfasına yönlendir
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Veritabanı bağlantısını dahil et
require_once 'config/database.php';

// Kullanıcı bilgilerini session'dan al
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// KULLANICININ TÜM GÖREVLERİNİ ÇEK
$sql = "SELECT * FROM tasks WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$tasks = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// İSTATİSTİKLER
$total_tasks = count($tasks);
$completed_tasks = count(array_filter($tasks, function($task) {
    return $task['is_completed'] == 1;
}));
$pending_tasks = $total_tasks - $completed_tasks;
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Görev Yönetim Sistemi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">📝 To-Do System</a>
        <div class="navbar-nav ms-auto">
                <span class="navbar-text text-white me-3">
                    👤 <strong><?php echo htmlspecialchars($username); ?></strong>
                </span>
            <a class="btn btn-outline-light btn-sm" href="logout.php">Çıkış Yap</a>
        </div>
    </div>
</nav>

<!-- Ana İçerik -->
<div class="container mt-4">

    <!-- Başarı/Hata Mesajları -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php
            echo $_SESSION['success'];
            unset($_SESSION['success']);
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php
            echo $_SESSION['error'];
            unset($_SESSION['error']);
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- İstatistik Kartları -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card text-center border-primary">
                <div class="card-body">
                    <h2 class="display-4 text-primary"><?php echo $total_tasks; ?></h2>
                    <p class="text-muted mb-0">Toplam Görev</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-center border-success">
                <div class="card-body">
                    <h2 class="display-4 text-success"><?php echo $completed_tasks; ?></h2>
                    <p class="text-muted mb-0">Tamamlanan</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-center border-warning">
                <div class="card-body">
                    <h2 class="display-4 text-warning"><?php echo $pending_tasks; ?></h2>
                    <p class="text-muted mb-0">Bekleyen</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Görev Ekleme Butonu -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>📋 Görevlerim</h4>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTaskModal">
            ➕ Yeni Görev Ekle
        </button>
    </div>

    <!-- Görev Listesi -->
    <div class="row">
        <?php if (empty($tasks)): ?>
            <!-- Görev yoksa -->
            <div class="col-12">
                <div class="alert alert-info text-center" role="alert">
                    <h5>📭 Henüz görev eklemediniz!</h5>
                    <p class="mb-0">Yukarıdaki "Yeni Görev Ekle" butonuna tıklayarak ilk görevinizi ekleyin.</p>
                </div>
            </div>
        <?php else: ?>
            <!-- Görevler varsa listele -->
            <?php foreach ($tasks as $task): ?>
                <div class="col-md-6 mb-3">
                    <div class="card h-100 <?php echo $task['is_completed'] ? 'border-success' : 'border-warning'; ?>">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <h5 class="card-title <?php echo $task['is_completed'] ? 'text-decoration-line-through text-muted' : ''; ?>">
                                    <?php echo $task['is_completed'] ? '✅ ' : '⏳ '; ?>
                                    <?php echo htmlspecialchars($task['title']); ?>
                                </h5>
                                <span class="badge <?php echo $task['is_completed'] ? 'bg-success' : 'bg-warning'; ?>">
                                        <?php echo $task['is_completed'] ? 'Tamamlandı' : 'Bekliyor'; ?>
                                    </span>
                            </div>

                            <?php if (!empty($task['description'])): ?>
                                <p class="card-text text-muted">
                                    <?php echo nl2br(htmlspecialchars($task['description'])); ?>
                                </p>
                            <?php endif; ?>

                            <p class="card-text">
                                <small class="text-muted">
                                    📅 <?php echo date('d.m.Y H:i', strtotime($task['created_at'])); ?>
                                </small>
                            </p>

                            <div class="d-flex gap-2">
                                <?php if (!$task['is_completed']): ?>
                                    <a href="actions/update_task.php?id=<?php echo $task['id']; ?>"
                                       class="btn btn-success btn-sm"
                                       onclick="return confirm('Bu görevi tamamlandı olarak işaretlemek istediğinizden emin misiniz?')">
                                        ✓ Tamamla
                                    </a>
                                <?php endif; ?>
                                <a href="actions/delete_task.php?id=<?php echo $task['id']; ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Bu görevi silmek istediğinizden emin misiniz?')">
                                    🗑️ Sil
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</div>

<!-- Görev Ekleme Modal -->
<div class="modal fade" id="addTaskModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="actions/add_task.php">
                <div class="modal-header">
                    <h5 class="modal-title">➕ Yeni Görev Ekle</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- Görev Başlığı -->
                    <div class="mb-3">
                        <label for="title" class="form-label">Görev Başlığı *</label>
                        <input type="text"
                               class="form-control"
                               id="title"
                               name="title"
                               placeholder="Örn: Markete git"
                               required>
                    </div>

                    <!-- Görev Açıklaması -->
                    <div class="mb-3">
                        <label for="description" class="form-label">Açıklama (Opsiyonel)</label>
                        <textarea class="form-control"
                                  id="description"
                                  name="description"
                                  rows="3"
                                  placeholder="Görev detayları..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-primary">Kaydet</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>