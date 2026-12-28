<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
require 'db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM eco_spots WHERE id = ?");
$stmt->execute([$id]);
$spot = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$spot) {
    die("找不到該筆資料！");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE eco_spots SET name=?, region=?, eco_tag=?, best_season=?, ai_score=?, description=? WHERE id=?");
    $stmt->execute([
        $_POST['name'],
        $_POST['region'],
        $_POST['eco_tag'],
        $_POST['best_season'],
        $_POST['ai_score'],
        $_POST['description'],
        $id
    ]);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>編輯景點 - 海洋生態旅遊系統</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">
    <div class="container" style="max-width: 600px;">
        <div class="card shadow-sm p-4">
            <h3 class="mb-4">編輯推薦景點</h3>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">景點名稱</label>
                    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($spot['name']) ?>" required>
                </div>
                <div class="row mb-3">
                    <div class="col">
                        <label class="form-label">地區</label>
                        <input type="text" name="region" class="form-control" value="<?= htmlspecialchars($spot['region']) ?>" required>
                    </div>
                    <div class="col">
                        <label class="form-label">生態特色標籤</label>
                        <input type="text" name="eco_tag" class="form-control" value="<?= htmlspecialchars($spot['eco_tag']) ?>" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col">
                        <label class="form-label">適合季節</label>
                        <select name="best_season" class="form-select">
                            <?php foreach (['全年', '春夏', '秋冬', '春秋'] as $s): ?>
                                <option value="<?= $s ?>" <?= $spot['best_season'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col">
                        <label class="form-label">AI 推薦分數 (1-5)</label>
                        <select name="ai_score" class="form-select">
                            <?php for ($i = 5; $i >= 1; $i--): ?>
                                <option value="<?= $i ?>" <?= $spot['ai_score'] == $i ? 'selected' : '' ?>><?= $i ?> 分</option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">簡介</label>
                    <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($spot['description']) ?></textarea>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">返回列表</a>
                    <button type="submit" class="btn btn-primary">更新資料</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>