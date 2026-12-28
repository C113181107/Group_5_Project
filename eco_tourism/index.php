<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
require 'db.php';

// 處理刪除
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM eco_spots WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: index.php");
    exit;
}

// 處理搜尋篩選
$search = $_GET['search'] ?? '';
if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM eco_spots WHERE name LIKE ? OR eco_tag LIKE ? OR region LIKE ? ORDER BY ai_score DESC, id DESC");
    $stmt->execute(["%$search%", "%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM eco_spots ORDER BY ai_score DESC, id DESC");
}
$spots = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>海洋生態旅遊與環境教育推薦系統</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary mb-4">
        <div class="container">
            <span class="navbar-brand">🌊 AI 海洋生態旅遊推薦系統</span>
            <div class="text-white">
                歡迎，<?= htmlspecialchars($_SESSION['username']) ?> |
                <a href="logout.php" class="text-white text-decoration-underline ms-2">登出</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <form method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control" placeholder="搜尋景點、地區或標籤..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn btn-outline-primary">搜尋</button>
                <?php if ($search): ?><a href="index.php" class="btn btn-outline-secondary">清除</a><?php endif; ?>
            </form>
            <a href="create.php" class="btn btn-success">+ 新增推薦景點</a>
        </div>

        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>景點名稱</th>
                            <th>地區</th>
                            <th>生態標籤</th>
                            <th>適合季節</th>
                            <th>AI 推薦分數</th>
                            <th>簡介</th>
                            <th width="140">操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($spots as $spot): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($spot['name']) ?></strong></td>
                            <td><?= htmlspecialchars($spot['region']) ?></td>
                            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($spot['eco_tag']) ?></span></td>
                            <td><?= htmlspecialchars($spot['best_season']) ?></td>
                            <td><?= str_repeat('⭐', $spot['ai_score']) ?> (<?= $spot['ai_score'] ?>)</td>
                            <td><?= htmlspecialchars(mb_strimwidth($spot['description'], 0, 50, '...')) ?></td>
                            <td>
                                <a href="edit.php?id=<?= $spot['id'] ?>" class="btn btn-sm btn-warning">編輯</a>
                                <a href="index.php?delete=<?= $spot['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('確定要刪除此景點嗎？');">刪除</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($spots)): ?>
                        <tr><td colspan="7" class="text-center py-4 text-muted">目前沒有符合條件的資料</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>