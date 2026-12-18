<?php require __DIR__ . '/../app/init.php';
$errors = [];
$values = ['title' => '', 'description' => '', 'room' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();

    foreach (['title', 'description', 'room'] as $field) {
        $input = $_POST[$field] ?? null;
        if (!is_string($input)) {
            $errors[] = 'Некорректные данные формы.';
            $input = '';
        }
        $values[$field] = trim($input);
    }

    $rules = [
        'title' => ['Тема', 80],
        'description' => ['Описание', 1000],
        'room' => ['Кабинет', 20],
    ];
    foreach ($rules as $field => [$label, $max]) {
        $length = text_length($values[$field]);
        if ($length < 1 || $length > $max) {
            $errors[] = $label . ': от 1 до ' . $max . ' символов.';
        }
    }

    // Здесь Шмелев добавит сохранение: if (!$errors) { INSERT, redirect, exit }
}
?>
<!doctype html><html lang="ru"><head><meta charset="utf-8"><title>Создать заявку</title>
<link rel="stylesheet" href="style.css"></head><body><main><h1>Создать заявку</h1>
<p>Обработку отправки формы реализует команда.</p>
<?php foreach ($errors as $error): ?><p role="alert"><?= e($error) ?></p><?php endforeach; ?>
<form method="post">
<?= csrf_field() ?>
<label>Тема <input name="title" maxlength="80" required value="<?= e($values['title']) ?>"></label>
<label>Кабинет <input name="room" maxlength="20" required value="<?= e($values['room']) ?>"></label>
<label>Описание <textarea name="description" maxlength="1000" required><?= e($values['description']) ?></textarea></label>
<button type="submit">Создать</button></form><a href="index.php">К списку</a></main></body></html>
