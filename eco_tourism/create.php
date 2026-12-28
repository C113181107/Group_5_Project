<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO eco_spots (name, region, eco_tag, best_season, ai_score, description) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['name'],
        $_POST['region'],
        $_POST['eco_tag'],
        $_POST['best_season'],
        $_POST['ai_score'],
        $_POST['description']
    ]);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>新增景點 - 海洋生態旅遊系統</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">
    <div class="container" style="max-width: 600px;">
        <div class="card shadow-sm p-4">
            <h3 class="mb-4">新增推薦景點</h3>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">景點名稱</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="row mb-3">
                    <div class="col">
                        <label class="form-label">地區</label>
                        <input type="text" name="region" class="form-control" placeholder="例：屏東縣" required>
                    </div>
                    <div class="col">
                        <label class="form-label">生態特色標籤</label>
                        <input type="text" name="eco_tag" class="form-control" placeholder="例：海龜共游、珊瑚礁" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col">
                        <label class="form-label">適合季節</label>
                        <select name="best_season" class="form-select">
                            <option value="全年">全年</option>
                            <option value="春夏">春夏</option>
                            <option value="秋冬">秋冬</option>
                            <option value="春秋">春秋</option>
                        </select>
                    </div>
                    <div class="col">
                        <label class="form-label">AI 推薦分數 (1-5)</label>
                        <select name="ai_score" class="form-select">
                            <option value="5">5 分 (極力推薦)</option>
                            <option value="4">4 分 (推薦)</option>
                            <option value="3">3 分 (普通)</option>
                            <option value="2">2 分</option>
                            <option value="1">1 分</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">簡介</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">返回列表</a>
                    <button type="submit" class="btn btn-success">儲存新增</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>