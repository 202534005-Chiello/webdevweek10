<?php
declare(strict_types=1);
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method tidak diizinkan.");
}

$title = trim($_POST["title"] ?? "");
$content = trim($_POST["content"] ?? "");

if ($title === "" || $content === "") {
    http_response_code(422);
    exit("Judul dan isi wajib diisi.");
}

if (mb_strlen($title) > 150) {
    http_response_code(422);
    exit("Judul maksimal 150 karakter.");
}

try {
    require __DIR__ . "/database.php";

    $stmt = $pdo->prepare(
        "INSERT INTO posts (title, content)
         VALUES (:title, :content)"
    );

    $stmt->execute([
        "title" => $title,
        "content" => $content,
    ]);

    header("Location: index.php", true, 303);
    exit;

} catch (PDOException $e) {

    if ($e->getCode() === "23000") {
        http_response_code(409);
        exit("Judul catatan sudah digunakan.");
    }

    http_response_code(503);
    exit("Database tidak tersedia atau terjadi kesalahan.");
}