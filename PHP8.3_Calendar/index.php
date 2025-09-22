<?php
// index.php - Página principal para agendar eventos
session_start();
if (!isset($_SESSION['events'])) {
    $_SESSION['events'] = [];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = isset($_POST['title']) ? $_POST['title'] : '';
    $date = isset($_POST['date']) ? $_POST['date'] : '';
    if ($title && $date) {
        $_SESSION['events'][] = [
            'title' => $title,
            'date' => $date
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agenda de Eventos</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 40px auto; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 2px 8px #ccc; }
        h1 { text-align: center; }
        form { margin-bottom: 24px; }
        input, button { padding: 8px; margin: 4px 0; width: 100%; box-sizing: border-box; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Agenda de Eventos</h1>
        <form method="post">
            <label for="title">Título del evento:</label>
            <input type="text" id="title" name="title" required>
            <label for="date">Fecha:</label>
            <input type="date" id="date" name="date" required>
            <button type="submit">Agendar evento</button>
        </form>
        <h2>Eventos agendados</h2>
        <table>
            <tr><th>Título</th><th>Fecha</th></tr>
            <?php foreach ($_SESSION['events'] as $event): ?>
                <tr>
                    <td><?= htmlspecialchars($event['title']) ?></td>
                    <td><?= htmlspecialchars($event['date']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>
