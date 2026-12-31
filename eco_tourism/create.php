<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
require 'db.php';

// 模擬 AI 自動計算推薦分數 (1-5分)
function calculateAiScore($eco_tag, $best_season, $description) {
    $score = 2; // 基礎分
    $text = $eco_tag . ' ' . $description;

    // 偵測高價值海洋生態關鍵字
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

    // 季節優勢或簡介豐富度加分
    if ($best_season === '全年' || mb_strlen(trim($description)) >= 15) {
        $score += 1;
    }

    return min(5, max(1, $score));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $region = $_POST['region'];
    $eco_tag = $_POST['eco_tag'];
    $best_season = $_POST['best_season'];
    $description = $_POST['description'];

    // 由系統(AI)自動評分
    $ai_score = calculateAiScore($eco_tag, $best_season, $description);

    $stmt = $pdo->prepare("INSERT INTO eco_spots (name, region, eco_tag, best_season, ai_score, description, created_by) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $name,
        $region,
        $eco_tag,
        $best_season,
        $ai_score,
        $description,
        $_SESSION['user_id']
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
            <h3 class="mb-2">新增推薦景點</h3>
            <p class="text-muted small mb-4">✨ 提示：送出後，系統將依生態標籤、季節與簡介內容<strong>自動產生 AI 推薦分數</strong>。</p>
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
                <div class="mb-3">
                    <label class="form-label">適合季節</label>
                    <select name="best_season" class="form-select">
                        <option value="全年">全年</option>
                        <option value="春夏">春夏</option>
                        <option value="秋冬">秋冬</option>
                        <option value="春秋">春秋</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">簡介</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="輸入詳細的海洋生態特色與環境教育價值..."></textarea>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">返回列表</a>
                    <button type="submit" class="btn btn-success">儲存並由 AI 評分</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>