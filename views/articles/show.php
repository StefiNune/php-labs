<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($article['title']); ?></title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background: #f0f2f5;
        }
        .article {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .article h1 {
            margin-top: 0;
            color: #1a2a6c;
        }
        .author {
            color: #666;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .author strong {
            color: #667eea;
        }
        .content {
            line-height: 1.6;
            color: #333;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: white;
            background: #667eea;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            transition: background 0.3s;
        }
        .back-link:hover {
            background: #5a67d8;
        }
    </style>
</head>
<body>
    <div class="article">
        <h1><?php echo htmlspecialchars($article['title']); ?></h1>
        
        <div class="author">
            <strong>✍️ Автор:</strong> <?php echo htmlspecialchars($author['nickname']); ?>
        </div>
        
        <div class="content">
            <?php echo nl2br(htmlspecialchars($article['content'])); ?>
        </div>
        
        <a href="/articles" class="back-link">← Назад к списку статей</a>
    </div>
</body>
</html>