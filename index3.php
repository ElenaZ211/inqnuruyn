<?php 
session_start();
require_once 'classes/database.php';
require_once 'classes/news.php';

$db = (new Database())->getConnection();
$news_obj = new News($db);
$all_news = $news_obj->readAll();
?>
<!DOCTYPE html>
<html lang="hy">
<head>
    <meta charset="UTF-8">
    <title>Բլոգ - Գլխավոր</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; color: #333; }
        nav { background: #2c3e50; padding: 15px 10%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .logo { color: white; font-size: 24px; font-weight: bold; text-decoration: none; }
        nav a { color: #ecf0f1; text-decoration: none; margin-left: 20px; font-size: 15px; transition: 0.3s; }
        nav a:hover { color: #3498db; }
        .btn-add { background: #27ae60; padding: 8px 15px; border-radius: 5px; color: white !important; }
        .container { max-width: 800px; margin: 40px auto; padding: 0 20px; }
        .news-card { background: white; padding: 25px; border-radius: 12px; margin-bottom: 25px; box-shadow: 0 2px 15px rgba(0,0,0,0.05); }
        .news-card h2 { margin-top: 0; color: #2c3e50; font-size: 22px; }
        .news-card p { line-height: 1.7; color: #4a4a4a; }
        .meta { display: block; margin-top: 15px; padding-top: 15px; border-top: 1px solid #eee; font-size: 13px; color: #999; }
        .welcome-msg { color: #ecf0f1; font-size: 14px; }
    </style>
</head>
<body>

<nav>
    <a href="index3.php" class="logo">BLOG.am</a>
    <div>
        <?php if(isset($_SESSION['user_id'])): ?>
            <span class="welcome-msg">Բարև, <b><?php echo $_SESSION['username']; ?></b></span>
            <a href="add_news.php" class="btn-add">➕ Ավելացնել</a>
            <a href="logout.php">Դուրս գալ</a>
        <?php else: ?>
            <a href="login.php">Մուտք</a>
            <a href="register.php">Գրանցվել</a>
        <?php endif; ?>
    </div>
</nav>

<div class="container">
    <h1 style="text-align: center; margin-bottom: 40px; color: #2c3e50;">Վերջին հրապարակումները</h1>
    
    <?php if ($all_news): ?>
        <?php foreach ($all_news as $item): ?>
            <div class="news-card">
                <h2><?php echo htmlspecialchars($item['title']); ?></h2>
                <p><?php echo nl2br(htmlspecialchars($item['content'])); ?></p>
                <span class="meta">✍️ Հեղինակ՝ <b><?php echo $item['author_name']; ?></b> | 📅 <?php echo $item['created_at']; ?></span>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="text-align:center; color: #888;">Նորություններ դեռ չկան:</p>
    <?php endif; ?>
</div>

</body>
</html>