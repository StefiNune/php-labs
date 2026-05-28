<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>get_headers</title>
    <style>
        .main {
            display: flex;
            flex-direction: column;
            gap: 16px;
            align-items: center;
        }

        textarea {
            width: 100%;
        }
    </style>
</head>

<body>
    <main class="main">
        <?php
        $url = 'https://httpbin.org/post';
        $headers = get_headers($url);
        $output = implode("\n", $headers);
        ?>

        <h3>Заголовки ответа сервера (<?= $url ?>)</h3>
        <textarea rows="15" readonly><?= $output ?></textarea>

        <a class="link-back" href="index.php">← Вернуться к форме</a>
    </main>
</body>

</html>