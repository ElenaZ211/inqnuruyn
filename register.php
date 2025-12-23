<?php 
session_start();
require_once 'classes/database.php';
require_once 'classes/user.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);
$message = ""; $msg_class = "";

if ($_POST) {
    if ($user->register($_POST['username'], $_POST['password'])) {
        $message = "Գրանցումը հաջողվեց: <a href='login.php'>Մուտք գործել</a>";
        $msg_class = "success";
    } else {
        $message = "Սխալ. Այս օգտանունը արդեն զբաղված է:";
        $msg_class = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="hy">
<head>
    <meta charset="UTF-8">
    <title>Գրանցում</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); width: 320px; }
        h2 { text-align: center; color: #1c1e21; margin-bottom: 20px; }
        input { width: 100%; padding: 12px; margin: 8px 0; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #1877f2; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; font-weight: bold; margin-top: 10px; }
        button:hover { background: #166fe5; }
        .msg { padding: 10px; border-radius: 6px; margin-bottom: 15px; text-align: center; font-size: 14px; }
        .success { background: #e7f3ff; color: #1877f2; border: 1px solid #1877f2; }
        .error { background: #ffebe8; color: #f02849; border: 1px solid #f02849; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Ստեղծել հաշիվ</h2>
        <?php if($message): ?> <div class="msg <?php echo $msg_class; ?>"><?php echo $message; ?></div> <?php endif; ?>
        <form method="post">
            <input type="text" name="username" placeholder="Մուտքանուն" required>
            <input type="password" name="password" placeholder="Գաղտնաբառ" required>
            <button type="submit">Գրանցվել</button>
        </form>
        <p style="text-align:center; font-size: 14px; color: #606770;">Արդեն ունե՞ք հաշիվ: <a href="login.php" style="text-decoration:none; color: #1877f2;">Մուտք</a></p>
    </div>
</body>
</html>