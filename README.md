<img width="2720" height="1530" alt="海洋生態旅遊系統開發架構" src="https://github.com/user-attachments/assets/5b946e51-c7a1-4cc6-8c7c-1e2ff2abecdb" />

---

### 1. 資料夾結構

請在您的網頁根目錄（例如 XAMPP 的 `htdocs`）建立一個資料夾 `eco_tourism/`，裡面放入以下檔案：

```text
eco_tourism/
├── db.php          # 資料庫連線設定
├── database.sql    # SQL 建表語法（匯入 MySQL 用）
├── login.php       # 登入頁面
├── register.php    # 註冊頁面
├── logout.php      # 登出處理
├── index.php       # 主列表頁（Read + Delete + 簡單篩選）
├── create.php      # 新增景點頁面（Create）
└── edit.php        # 編輯景點頁面（Update）

```

---

### 2. 資料庫建置 (`database.sql`)

請開啟 phpMyAdmin，執行以下 SQL 語法（會自動建立資料庫與 2 張資料表，並附贈 3 筆範例資料）：

```sql
CREATE DATABASE IF NOT EXISTS eco_tourism_db DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE eco_tourism_db;

-- 使用者資料表
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 海洋生態旅遊景點資料表
CREATE TABLE eco_spots (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL COMMENT '景點名稱',
    region VARCHAR(50) NOT NULL COMMENT '地區',
    eco_tag VARCHAR(50) NOT NULL COMMENT '生態特色標籤',
    best_season VARCHAR(50) NOT NULL COMMENT '適合季節',
    ai_score TINYINT NOT NULL DEFAULT 5 COMMENT 'AI推薦分數(1-5)',
    description TEXT COMMENT '簡介',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 預設範例景點資料
INSERT INTO eco_spots (name, region, eco_tag, best_season, ai_score, description) VALUES
('小琉球潮間帶', '屏東縣', '海龜共游', '全年', 5, '豐富的潮間帶生物與高密度的綠蠵龜棲息地，適合環境教育導覽。'),
('高美濕地', '台中市', '紅樹林與鳥類', '秋冬', 4, '台灣著名的濕地生態區，擁有豐富的招潮蟹與候鳥資源。'),
('野柳地質公園', '新北市', '海岸地形', '春秋', 4, '奇特的風化與海蝕地形，如女王頭，適合作為地質與海洋環境教材。');

```

---

### 3. 資料庫連線 (`db.php`)

請依您的本機環境調整帳號密碼（XAMPP 預設帳號為 `root`，密碼為空字串 `''`）：

```php
<?php
$host = 'localhost';
$dbname = 'eco_tourism_db';
$user = 'root';
$pass = ''; // 若使用 MAMP 請改為 'root'

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("資料庫連線失敗: " . $e->getMessage());
}
?>

```

---

### 4. 帳號系統 (`register.php`, `login.php`, `logout.php`)

#### `register.php`（註冊頁）

```php
<?php
require 'db.php';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->execute([$username, $password]);
        header("Location: login.php?registered=1");
        exit;
    } catch (PDOException $e) {
        $msg = "帳號已存在或發生錯誤！";
    }
}
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>註冊 - 海洋生態旅遊系統</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height: 100vh;">
    <div class="card shadow-sm p-4" style="width: 100%; max-width: 400px;">
        <h3 class="text-center mb-3">註冊帳號</h3>
        <?php if ($msg): ?><div class="alert alert-danger"><?= $msg ?></div><?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">帳號</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">密碼</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">註冊</button>
        </form>
        <div class="text-center mt-3"><a href="login.php">已有帳號？前往登入</a></div>
    </div>
</body>
</html>

```

#### `login.php`（登入頁）

```php
<?php
session_start();
require 'db.php';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: index.php");
        exit;
    } else {
        $msg = "帳號或密碼錯誤！";
    }
}
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>登入 - 海洋生態旅遊系統</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height: 100vh;">
    <div class="card shadow-sm p-4" style="width: 100%; max-width: 400px;">
        <h3 class="text-center mb-3">系統登入</h3>
        <?php if (isset($_GET['registered'])): ?><div class="alert alert-success">註冊成功，請登入！</div><?php endif; ?>
        <?php if ($msg): ?><div class="alert alert-danger"><?= $msg ?></div><?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">帳號</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">密碼</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">登入</button>
        </form>
        <div class="text-center mt-3"><a href="register.php">還沒有帳號？前往註冊</a></div>
    </div>
</body>
</html>

```

#### `logout.php`（登出處理）

```php
<?php
session_start();
session_destroy();
header("Location: login.php");
exit;
?>

```

---

### 5. CRUD 主功能 (`index.php`, `create.php`, `edit.php`)

#### `index.php`（列表查詢、關鍵字篩選與刪除）

```php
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

```

#### `create.php`（新增景點）

```php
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

```

#### `edit.php`（編輯景點）

```php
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

```

---

### 6. 啟動步驟

1. 啟動您的 **XAMPP / Laragon / MAMP**（確保 Apache 與 MySQL 皆為啟動狀態）。
2. 進入 phpMyAdmin，匯入或執行上述 `database.sql`。
3. 瀏覽器開啟 `http://localhost/eco_tourism/register.php`，先註冊一組帳號。
4. 登入後即可測試完整的 **查詢、搜尋、新增、編輯、刪除** 功能！
