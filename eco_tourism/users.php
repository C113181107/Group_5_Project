<?php
session_start();
// 只有管理員可以進入
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("權限不足，僅限管理員查看！ <a href='index.php'>返回列表</a>");
}
require 'db.php';

$users = $pdo->query("SELECT id, username, role, created_at FROM users ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>會員管理 - 海洋生態旅遊系統</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-4">
    <div class="container" style="max-width: 800px;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>👥 註冊會員清單</h3>
            <a href="index.php" class="btn btn-secondary">返回景點列表</a>
        </div>
        <div class="card shadow-sm">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>帳號</th>
                        <th>權限角色</th>
                        <th>註冊時間</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= $u['id'] ?></td>
                        <td><strong><?= htmlspecialchars($u['username']) ?></strong></td>
                        <td>
                            <?php if ($u['role'] === 'admin'): ?>
                                <span class="badge bg-danger">管理員</span>
                            <?php else: ?>
                                <span class="badge bg-primary">一般會員</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $u['created_at'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>