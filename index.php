<?php
$books = array(
    "Lap trinh PHP",
    "Co so du lieu MySQL",
    "Phat trien phan mem nguon mo"
);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bookstore</title>
</head>
<body>
    <h1>BOOKSTORE</h1>
    <h2>Danh sach sach</h2>
    <ul>
        <?php foreach ($books as $book): ?>
            <li><?php echo htmlspecialchars($book); ?></li>
        <?php endforeach; ?>
        <h2>Ca 4</h2>
    </ul>
</body>
</html>