<?php
date_default_timezone_set('Europe/Moscow');

$visitsCount = 0;
$firstVisit = '';
$lastVisit = '';
$currentTimestamp = time();
$currentDateString = date('Y-m-d H:i:s', $currentTimestamp);

$cookieExpiry = $currentTimestamp + (30 * 24 * 60 * 60);

if (isset($_COOKIE['visits_count'])) {
    $visitsCount = (int)$_COOKIE['visits_count'] + 1;
} else {
    $visitsCount = 1;
}

if (isset($_COOKIE['first_visit'])) {
    $firstVisit = (string)$_COOKIE['first_visit'];
} else {
    $firstVisit = $currentDateString;
}

if (isset($_COOKIE['last_visit'])) {
    $lastVisit = (string)$_COOKIE['last_visit'];
} else {
    $lastVisit = 'Это ваше первое посещение этой страницы!';
}

setcookie('visits_count', (string)$visitsCount, $cookieExpiry, '/');
setcookie('first_visit', $firstVisit, $cookieExpiry, '/');
setcookie('last_visit', $currentDateString, $cookieExpiry, '/');
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Счётчик посещений</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f4f9; color: #333; }
        .counter-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-width: 450px; }
        h1 { color: #4A90E2; font-size: 24px; margin-bottom: 20px; }
        p { font-size: 16px; line-height: 1.6; margin: 10px 0; }
        strong { color: #000; }
    </style>
</head>
<body>
    <div class="counter-card">
        <h1>Статистика ваших посещений</h1>
        <p>Количество визитов: <strong><?php echo $visitsCount ?></strong></p>
        <p>Дата первого визита: <strong><?php echo htmlspecialchars($firstVisit) ?></strong></p>
        <p>Дата предыдущего визита: <strong><?php echo htmlspecialchars($lastVisit) ?></strong></p>
    </div>
</body>
</html>