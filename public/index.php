<?php require __DIR__ . '/../app/init.php';
// №67: заполните $tickets результатом SELECT из tickets по id DESC.
// №68, участник C: добавьте фильтр GET status. Пустое значение означает все записи.
// Разрешённые непустые значения: new, in_progress, done. Остальные отклоните с кодом 400.
$stmt = $pdo->query('SELECT id, title, room, status FROM tickets ORDER BY id DESC')
$tickets = $stmt->fetchAll();
?>
<!doctype html><html lang="ru"><head><meta charset="utf-8"><title>Заявки кабинета</title>
<link rel="stylesheet" href="style.css"></head><body><main>
<h1>Заявки кабинета</h1><nav><a href="index.php">Список</a> <a href="create.php">Создать заявку</a></nav>
<p>Каркас запускается. Получение записей и фильтр реализует команда.</p>
<!-- №68: добавьте сюда форму фильтра со списком статусов. -->
<table><thead><tr><th>Номер</th><th>Тема</th><th>Кабинет</th><th>Статус</th></tr></thead><tbody>
<?php foreach ($tickets as $ticket): ?>
<tr><td><?= e($ticket['id']) ?></td>
<td><a href="ticket.php?id=<?= e($ticket['id']) ?>"><?= e($ticket['title']) ?></a></td>
<td><?= e($ticket['room']) ?></td><td><?= e($ticket['status']) ?></td></tr>
<?php endforeach; ?>
</tbody></table></main></body></html>
