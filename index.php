<?php
$file = 'data.txt';

// 投稿処理
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?: '匿名';
    $message = trim($_POST['message']);

    if ($message !== '') {
        $entry = htmlspecialchars($name) . "\t" . htmlspecialchars($message) . "\t" . date('Y-m-d H:i:s') . "\n";
        file_put_contents($file, $entry, FILE_APPEND);
    }
}

// 投稿の読み込み
$posts = file_exists($file) ? file($file, FILE_IGNORE_NEW_LINES) : [];
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>🍄 ファイル掲示板</title>
</head>
<body>
    <h1>🍄 ファイル保存型掲示板</h1>
    <form method="post">
        名前: <input type="text" name="name"><br>
        本文: <br>
        <textarea name="message" rows="4" cols="40" required></textarea><br>
        <button type="submit">投稿する</button>
    </form>

    <hr>

    <?php foreach (array_reverse($posts) as $line): ?>
        <?php list($name, $message, $time) = explode("\t", $line); ?>
        <div>
            <strong><?= $name ?></strong>：
            <?= nl2br($message) ?><br>
            <small><?= $time ?></small>
        </div>
        <hr>
    <?php endforeach; ?>
</body>
</html>

