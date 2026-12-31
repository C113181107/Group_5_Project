CREATE DATABASE IF NOT EXISTS eco_tourism_db DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE eco_tourism_db;

-- 使用者資料表
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 海洋生態旅遊景點資料表
CREATE TABLE IF NOT EXISTS eco_spots (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL COMMENT '景點名稱',
    region VARCHAR(50) NOT NULL COMMENT '地區',
    eco_tag VARCHAR(50) NOT NULL COMMENT '生態特色標籤',
    best_season VARCHAR(50) NOT NULL COMMENT '適合季節',
    ai_score TINYINT NOT NULL DEFAULT 5 COMMENT 'AI推薦分數(1-5)',
    description TEXT COMMENT '簡介',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 12 筆預設範例景點資料
INSERT INTO eco_spots (name, region, eco_tag, best_season, ai_score, description) VALUES
('小琉球潮間帶', '屏東縣', '海龜共游', '全年', 5, '豐富的潮間帶生物與高密度的綠蠵龜棲息地，適合環境教育導覽。'),
('高美濕地', '台中市', '紅樹林與鳥類', '秋冬', 4, '台灣著名的濕地生態區，擁有豐富的招潮蟹與候鳥資源。'),
('野柳地質公園', '新北市', '海岸地形', '春秋', 4, '奇特的風化與海蝕地形，如女王頭，適合作為地質與海洋環境教材。'),
('墾丁後壁湖珊瑚礁區', '屏東縣', '珊瑚礁生態', '春夏', 5, '熱帶魚與珊瑚礁群極為豐富，是海洋保育與浮潛環境教育的指標地點。'),
('澎湖七美雙心石滬', '澎湖縣', '傳統漁業', '春夏', 5, '結合百年石滬捕魚智慧與海洋永續理念，適合探討人與海的共生關係。'),
('花蓮石梯坪', '花蓮縣', '潮間帶與鯨豚', '春夏', 4, '擁有世界級的單面山與壺穴地形，也是東部賞鯨豚與海蝕平台觀察熱點。'),
('宜蘭龜山島周邊', '宜蘭縣', '鯨豚生態', '春夏', 5, '黑潮與海底溫泉交匯處，常見飛旋海豚與瓶鼻海豚出沒，生態價值極高。'),
('綠島大白沙與石朗', '台東縣', '珊瑚礁生態', '春夏', 5, '海水能見度極高，擁有世界級的軟硬珊瑚礁與豆丁海馬等微距生物。'),
('七股瀉湖與黑面琵鷺保護區', '台南市', '紅樹林與鳥類', '秋冬', 4, '每年秋冬有大量國際保育類黑面琵鷺度冬，是極佳的濕地生態教室。'),
('基隆潮境公園', '基隆市', '海洋復育', '春秋', 4, '鄰近海科館，曾為垃圾掩埋場，現成功轉型為海洋保育與海蝕平台示範區。'),
('高雄旗津貝殼館與海岸', '高雄市', '海岸地形', '秋冬', 3, '展示大量珍稀貝類標本，適合搭配海岸防風林與沙洲生態進行戶外教學。'),
('馬祖南竿藍眼淚保護區', '連江縣', '發光藻類', '春夏', 5, '每年春夏出現的夜光蟲生態奇景，搭配坑道與海岸地形極具環境教育意義。');