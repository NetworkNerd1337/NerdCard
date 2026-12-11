<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use NerdCard\Card;

$card = new Card(title: 'NerdCard');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NerdCard</title>
    <style>
        body { font-family: system-ui, sans-serif; padding: 2rem; line-height: 1.5; }
        h1 { font-size: 1.5rem; margin-bottom: 0.5rem; }
        p { color: #444; }
    </style>
</head>
<body>
    <h1><?= htmlspecialchars($card->title) ?></h1>
    <p>Digital business card application. Secure authentication with MFA, admin portal, and per-user subfolder cards.</p>
</body>
</html>
