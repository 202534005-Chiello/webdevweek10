<?php
declare(strict_types=1);

$posts = [];
$error = "";

try {
    require __DIR__ . "/database.php";

    $stmt = $pdo->query(
        "SELECT id, title, content, created_at
         FROM posts
         ORDER BY id DESC"
    );

    $posts = $stmt->fetchAll();

} catch (PDOException $e) {
    http_response_code(503);
    $error = "Database tidak tersedia. Periksa koneksi MySQL.";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Daftar Catatan</title>
</head>
<body>

    <h1>Daftar Catatan</h1>

    <h2>Tambah Catatan</h2>

    <form action="create.php" method="POST">

        <label for="title">Judul</label><br>
        <input
            type="text"
            id="title"
            name="title"
            maxlength="150"
            required>
        <br><br>

        <label for="content">Isi Catatan</label><br>
        <textarea
            id="content"
            name="content"
            required
        ></textarea>
        <br><br>

        <button type="submit">Simpan Catatan</button>

    </form>

    <hr>

    <h2>Daftar Catatan Tersimpan</h2>

    <?php if ($error !== ""): ?>

        <p><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>

    <?php elseif ($posts === []): ?>

        <p>Belum ada catatan. Silakan tambahkan catatan pertama.</p>

    <?php else: ?>

        <?php foreach ($posts as $post): ?>

            <article>

                <h3>
                    <?= htmlspecialchars($post["title"], ENT_QUOTES, "UTF-8") ?>
                </h3>

                <p>
                    <?= nl2br(htmlspecialchars(
                        $post["content"],
                        ENT_QUOTES,
                        "UTF-8"
                    )) ?>
                </p>

                <small>
                    Dibuat: <?= htmlspecialchars($post["created_at"], ENT_QUOTES, "UTF-8") ?>
                </small>

            </article>

            <hr>

        <?php endforeach; ?>

    <?php endif; ?>

</body>
</html>

