<?php
session_start();
require 'db.php';

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

$conn = mysqli_connect("mysql-db", "root", "root123", "myapp");
$role = $_SESSION['role'];
$username = $_SESSION['username'];
$message = '';

// Удалить сотрудника
if (isset($_GET['delete']) && $role == 'admin') {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM employees WHERE id=$id");
    $message = "✅ Сотрудник удалён!";
}

// Изменить сотрудника — сохранить
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_id'])) {
    $id = intval($_POST['edit_id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $position = mysqli_real_escape_string($conn, $_POST['position']);
    $salary = floatval($_POST['salary']);
    mysqli_query($conn, "UPDATE employees SET name='$name', position='$position', salary=$salary WHERE id=$id");
    $message = "✅ Данные обновлены!";
}

// Добавить сотрудника
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['new_name'])) {
    $name = mysqli_real_escape_string($conn, $_POST['new_name']);
    $position = mysqli_real_escape_string($conn, $_POST['new_position']);
    $salary = floatval($_POST['new_salary']);
    mysqli_query($conn, "INSERT INTO employees (name, position, salary) VALUES ('$name', '$position', $salary)");
    $message = "✅ Сотрудник добавлен!";
}

$edit_id = isset($_GET['edit']) ? intval($_GET['edit']) : 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Панель управления</title>
    <style>
        body { font-family: Arial; margin: 20px; background: #f0f0f0; }
        .header { background: #333; color: white; padding: 15px 20px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; }
        .role-badge { padding: 5px 15px; border-radius: 20px; font-size: 14px; }
        .admin { background: #4CAF50; }
        .manager { background: #FF9800; }
        .readonly { background: #2196F3; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; margin-top: 20px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        th { background: #333; color: white; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #eee; }
        tr:hover { background: #f9f9f9; }
        .btn { padding: 6px 14px; border: none; border-radius: 5px; cursor: pointer; color: white; font-size: 13px; text-decoration: none; display: inline-block; }
        .btn-delete { background: #f44336; }
        .btn-edit { background: #2196F3; }
        .btn-save { background: #4CAF50; }
        .btn-cancel { background: #9E9E9E; }
        .logout { background: #f44336; color: white; padding: 8px 20px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; }
        .info-box { background: white; padding: 15px 20px; border-radius: 8px; margin-top: 20px; border-left: 4px solid #4CAF50; }
        .message { background: #dff0d8; color: #3c763d; padding: 10px 20px; border-radius: 8px; margin-top: 15px; }
        .add-form { background: white; padding: 20px; border-radius: 8px; margin-top: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        input[type=text], input[type=number] { padding: 8px; border: 1px solid #ddd; border-radius: 5px; width: 200px; }
        .edit-input { padding: 5px; border: 1px solid #ddd; border-radius: 4px; width: 130px; }
    </style>
</head>
<body>

<div class="header">
    <h2>📊 Панель управления</h2>
    <div>
        <span>👤 <?php echo $username; ?></span>
        <span class="role-badge <?php echo $role; ?>" style="margin: 0 15px;">
            <?php echo strtoupper($role); ?>
        </span>
        <a href="logout.php" class="logout">Выйти</a>
    </div>
</div>

<?php if($message): ?>
<div class="message"><?php echo $message; ?></div>
<?php endif; ?>

<div class="info-box">
    <?php if($role == 'admin'): ?>
        ✅ Вы <b>Администратор</b> — можете видеть, добавлять, изменять и удалять
    <?php elseif($role == 'manager'): ?>
        🟡 Вы <b>Менеджер</b> — можете видеть и изменять
    <?php else: ?>
        🔵 Вы <b>Наблюдатель</b> — только просмотр
    <?php endif; ?>
</div>

<!-- Таблица сотрудников -->
<table>
    <tr>
        <th>ID</th>
        <th>Имя</th>
        <th>Должность</th>
        <th>Зарплата</th>
        <?php if($role == 'admin' || $role == 'manager'): ?>
        <th>Действия</th>
        <?php endif; ?>
    </tr>
    <?php
    $result = mysqli_query($conn, "SELECT * FROM employees");
    while($row = mysqli_fetch_assoc($result)):
    ?>
    <tr>
        <?php if($edit_id == $row['id'] && ($role == 'admin' || $role == 'manager')): ?>
        <!-- Режим редактирования -->
        <form method="POST">
            <input type="hidden" name="edit_id" value="<?php echo $row['id']; ?>">
            <td><?php echo $row['id']; ?></td>
            <td><input class="edit-input" type="text" name="name" value="<?php echo $row['name']; ?>"></td>
            <td><input class="edit-input" type="text" name="position" value="<?php echo $row['position']; ?>"></td>
            <td><input class="edit-input" type="number" name="salary" value="<?php echo $row['salary']; ?>"></td>
            <td>
                <button class="btn btn-save" type="submit">💾 Сохранить</button>
                <a class="btn btn-cancel" href="dashboard.php">Отмена</a>
            </td>
        </form>
        <?php else: ?>
        <!-- Обычный режим -->
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['position']; ?></td>
        <td><?php echo $row['salary']; ?></td>
        <?php if($role == 'admin' || $role == 'manager'): ?>
        <td>
            <?php if($role == 'admin'): ?>
            <a class="btn btn-delete" href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Удалить?')">🗑 Удалить</a>
            <?php endif; ?>
            <a class="btn btn-edit" href="?edit=<?php echo $row['id']; ?>">✏️ Изменить</a>
        </td>
        <?php endif; ?>
        <?php endif; ?>
    </tr>
    <?php endwhile; ?>
</table>

<!-- Форма добавления нового сотрудника -->
<?php if($role == 'admin' || $role == 'manager'): ?>
<div class="add-form">
    <h3>➕ Добавить сотрудника</h3>
    <form method="POST">
        <input type="text" name="new_name" placeholder="Имя" required>
        <input type="text" name="new_position" placeholder="Должность" required>
        <input type="number" name="new_salary" placeholder="Зарплата" required>
        <button class="btn btn-save" type="submit">Добавить</button>
    </form>
</div>
<?php endif; ?>

</body>
</html>