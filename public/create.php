<?php require __DIR__ . '/../app/init.php';
$errors = [];
$values = ['title' => '', 'description' => '', 'room' => ''];
// №67, второй спринт. Реализуйте POST до вывода HTML:
// 1. Вызовите require_csrf(). Убедитесь, что три входных значения являются строками.
// 2. Сохраните trim-значения в $values. Проверьте длины через text_length().
// 3. При ошибках добавьте сообщения в $errors. Запись создавать нельзя.
// 4. При успехе выполните подготовленный INSERT с параметрами.
// 5. Выполните header('Location: index.php'); затем exit;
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
