<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
require 'db.php';

// 模擬 AI 自動計算推薦分數 (1-5分)
function calculateAiScore($eco_tag, $best_season, $description) {
    $score = 2;
    $text = $eco_tag . ' ' . $description;

    $keywords = ['海龜', '珊瑚礁', '鯨豚', '保育', '生態', '濕地', '藍眼淚', '復育', '紅樹林'];
    $matchCount = 0;
    foreach ($keywords as $kw) {
        if (mb_strpos($text, $kw) !== false) {
            $matchCount++;
        }
    }
    if ($matchCount >= 2) {
        $score += 2;
    } elseif ($matchCount == 1) {
        $score += 1;
    }

    if ($best_season === '全年' || mb_strlen(trim($description)) >= 15) {
        $score += 1;
    }

    return min(5, max(1, $score));
}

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

// 權限檢查：非管理員且非建立者，直接擋掉
if ($_SESSION['role'] !== 'admin' && $spot['created_by'] != $_SESSION['user_id']) {
    die("權限不足！您只能編輯自己新增的資料。 <a href='index.php'>返回列表</a>");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $region = $_POST['region'];
    $eco_tag = $_POST['eco_tag'];
    $best_season = $_POST['best_season'];
    $description = $_POST['description'];

    // 更新內容時，重新計算 AI 分數
    $ai_score = calculateAiScore($eco_tag, $best_season, $description);

    $stmt = $pdo->prepare("UPDATE eco_spots SET name=?, region=?, eco_tag=?, best_season=?, ai_score=?, description=? WHERE id=?");
    $stmt->execute([
        $name,
        $region,
        $eco_tag,
        $best_season,
        $ai_score,
        $description,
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
            <h3 class="mb-2">編輯推薦景點</h3>
            <p class="text-muted small mb-4">目前 AI 評分：<?= str_repeat('⭐', $spot['ai_score']) ?> (<?= $spot['ai_score'] ?> 分) — 儲存後將依最新內容重新評分。</p>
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
                <div class="mb-3">
                    <label class="form-label">適合季節</label>
                    <select name="best_season" class="form-select">
                        <?php foreach (['全年', '春夏', '秋冬', '春秋'] as $s): ?>
                            <option value="<?= $s ?>" <?= $spot['best_season'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">簡介</label>
                    <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($spot['description']) ?></textarea>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">返回列表</a>
                    <button type="submit" class="btn btn-primary">更新並重新計算 AI 分數</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>