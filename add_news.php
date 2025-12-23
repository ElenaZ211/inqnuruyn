<?php
session_start();
require_once 'classes/database.php';
require_once 'classes/news.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();
$news = new News($db);

if ($_POST) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $author_id = $_SESSION['user_id'];

    if ($news->create($title, $content, $author_id)) {
        header("Location: index3.php");
    } else {
        echo "Սխալ տեղի ունեցավ նորությունը հրապարակելիս:";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ավելացնել նորություն</title>
</head>
<body>
    <h2>Ստեղծել նոր թեմա</h2>
    <form method="post">
        <input type="text" name="title" placeholder="Վերնագիր" required style="width: 300px;"><br><br>
        <textarea name="content" placeholder="Բովանդակություն" rows="5" style="width: 300px;" required></textarea><br><br>
        <button type="submit">Հրապարակել</button>
    </form>
    <br>
    <a href="index3.php">Վերադառնալ գլխավոր էջ</a>
</body>
</html>