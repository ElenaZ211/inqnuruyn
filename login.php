<?php 
session_start();
require_once 'classes/database.php';
require_once 'classes/user.php';

$db = (new Database())->getConnection();
$user = new User($db);
$error = "";

if ($_POST) {
    if ($user->login($_POST['username'], $_POST['password'])) {
        header("Location: index3.php");
        exit;
    } else {
        $error = "Մուտքանունը կամ գաղտնաբառը սխալ է:";
    }
}
?>
<!DOCTYPE html>
<html lang="hy">
<head>
    <meta charset="UTF-8">
    <title>Մուտք</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); width: 320px; }
        h2 { text-align: center; color: #1c1e21; margin-bottom: 20px; }
        input { width: 100%; padding: 12px; margin: 8px 0; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #42b72a; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; font-weight: bold; margin-top: 10px; }
        button:hover { background: #36a420; }
        .error-msg { background: #ffebe8; color: #f02849; padding: 10px; border-radius: 6px; margin-bottom: 15px; text-align: center; font-size: 14px; border: 1px solid #f02849; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Մուտք գործել</h2>
        <?php if($error): ?> <div class="error-msg"><?php echo $error; ?></div> <?php endif; ?>
        <form method="post">
            <input type="text" name="username" placeholder="Մուտքանուն" required>
            <input type="password" name="password" placeholder="Գաղտնաբառ" required>
            <button type="submit">Մուտք</button>
        </form>
        <hr style="margin: 20px 0; border: 0; border-top: 1px solid #ddd;">
        <p style="text-align:center;"><a href="register.php" style="text-decoration:none; color: #1877f2; font-weight: bold;">Ստեղծել նոր հաշիվ</a></p>
    </div>
</body>
</html>