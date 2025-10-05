<?php
require_once "config.php";

// Получаем данные из формы
$device_type = trim($_POST['device_type']);
$device_model = trim($_POST['device_model']);
$problem_description = trim($_POST['problem_description']);
$desired_date = $_POST['desired_date'];

// Массив для ошибок
$errors = [];

// Валидация данных
if (empty($device_type)) {
    $errors[] = "Введите тип устройства.";
}
if (empty($device_model)) {
    $errors[] = "Введите модель устройства.";
}
if (empty($problem_description)) {
    $errors[] = "Введите описание проблемы.";
}
if (empty($desired_date)) {
    $errors[] = "Выберите дату обращения.";
}

// Если есть ошибки — выводим их
if (count($errors) > 0) {
    echo "<h3>Обнаружены ошибки:</h3><ul>";
    foreach ($errors as $error) {
        echo "<li>$error</li>";
    }
    echo "</ul><a href='form.html'>Вернуться к форме</a>";
    exit;
}

// Безопасная вставка данных (Prepared Statement)
$stmt = $conn->prepare("INSERT INTO service_requests (device_type, device_model, problem_description, desired_date) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $device_type, $device_model, $problem_description, $desired_date);

if ($stmt->execute()) {
    echo "<h2>✅ Заявка успешно отправлена!</h2>";
    echo "<p><a href='form.html'>Вернуться к форме</a></p>";
} else {
    echo "<h3>❌ Ошибка при сохранении данных: " . $conn->error . "</h3>";
}

$stmt->close();
$conn->close();
?>
