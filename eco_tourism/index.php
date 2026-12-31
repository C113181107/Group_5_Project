<?php

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
require 'db.php';

// 處理刪除（加入權限檢查）
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    // 如果是管理員，直接允許刪除任何資料
    if ($_SESSION['role'] === 'admin') {
        $stmt = $pdo->prepare("DELETE FROM eco_spots WHERE id = ?");
        $stmt->execute([$id]);
    } else {
        // 一般使用者，只能刪除 created_by 等於自己 user_id 的資料
        $stmt = $pdo->prepare("DELETE FROM eco_spots WHERE id = ? AND created_by = ?");
        $stmt->execute([$id, $_SESSION['user_id']]);
    }

    header("Location: index.php");
    exit;
}

// 處理搜尋篩選（加上 LEFT JOIN 查出建立者帳號）
$search = $_GET['search'] ?? '';
if ($search) {
    $stmt = $pdo->prepare("
        SELECT eco_spots.*, users.username AS creator_name 
        FROM eco_spots 
        LEFT JOIN users ON eco_spots.created_by = users.id 
        WHERE eco_spots.name LIKE ? OR eco_spots.eco_tag LIKE ? OR eco_spots.region LIKE ? 
        ORDER BY eco_spots.ai_score DESC, eco_spots.id DESC
    ");
    $stmt->execute(["%$search%", "%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query("
        SELECT eco_spots.*, users.username AS creator_name 
        FROM eco_spots 
        LEFT JOIN users ON eco_spots.created_by = users.id 
        ORDER BY eco_spots.ai_score DESC, eco_spots.id DESC
    ");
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
            <div class="text-white d-flex align-items-center">
                <span>
                    歡迎，<?= htmlspecialchars($_SESSION['username']) ?>
                    (<?= $_SESSION['role'] === 'admin' ? '管理員' : '一般會員' ?>)
                </span>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="users.php" class="btn btn-sm btn-light ms-3">會員清單</a>
                <?php endif; ?>
                <span class="mx-2">|</span>
                <a href="logout.php" class="text-white text-decoration-underline">登出</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <form method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control" placeholder="搜尋景點、地區或標籤..."
                    value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn btn-outline-primary text-nowrap">搜尋</button>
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
                            <th>建立者</th>
                            <th width="140">操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($spots as $spot): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($spot['name']) ?></strong></td>
                                <td><?= htmlspecialchars($spot['region']) ?></td>
                                <td><span
                                    class="badge bg-info text-dark"><?= htmlspecialchars($spot['eco_tag']) ?></span></td>
                                <td><?= htmlspecialchars($spot['best_season']) ?></td>
                                <td><?= str_repeat('⭐', $spot['ai_score']) ?> (<?= $spot['ai_score'] ?>)</td>
                                <td><?= htmlspecialchars(mb_strimwidth($spot['description'], 0, 50, '...')) ?></td>
                                <td>
                            <?php if ($spot['creator_name']): ?>
                                <span class="badge bg-secondary"><?= htmlspecialchars($spot['creator_name']) ?></span>
                            <?php else: ?>
                                <span class="badge bg-dark">系統預設</span>
                            <?php endif; ?>
                                </td>
                                <td>
                            <?php

                            // 判斷是否有權限：是管理員 OR 這筆資料是自己建立的
                            $canEdit = ($_SESSION['role'] === 'admin' || $spot['created_by'] == $_SESSION['user_id']);
                            ?>
                            <?php if ($canEdit): ?>
                                <a href="edit.php?id=<?= $spot['id'] ?>" class="btn btn-sm btn-warning">編輯</a>
                                <a href="index.php?delete=<?= $spot['id'] ?>" class="btn btn-sm btn-danger"
                                    onclick="return confirm('確定要刪除此景點嗎？');">刪除</a>
                            <?php else: ?>
                                <span class="text-muted small">僅限瀏覽</span>
                            <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($spots)): ?>
                            <tr><td colspan="8" class="text-center py-4 text-muted">目前沒有符合條件的資料</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>