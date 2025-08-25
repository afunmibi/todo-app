<?php
include 'db_conn.php';

$task_id = $_GET['id'];
$sql = "SELECT * FROM tasks WHERE id = $task_id";
$result = $conn->query($sql);
$task = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $priority = $_POST['priority'];
    $deadline = $_POST['deadline'] ? $_POST['deadline'] : null;
    $recurring = isset($_POST['recurring']) ? 1 : 0;
    $frequency = $recurring ? $_POST['frequency'] : null;
    $notes = $_POST['notes'];

    $file_attachment = $task['file_attachment'];
    if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] == 0) {
        $target_dir = "uploads/";
        $file_attachment = $target_dir . basename($_FILES["attachment"]["name"]);
        move_uploaded_file($_FILES["attachment"]["tmp_name"], $file_attachment);
    }

    $sql = "UPDATE tasks SET 
            title = '$title', 
            description = '$description', 
            priority = '$priority', 
            deadline = " . ($deadline ? "'$deadline'" : "NULL") . ", 
            recurring = $recurring, 
            frequency = " . ($frequency ? "'$frequency'" : "NULL") . ", 
            notes = '$notes', 
            file_attachment = " . ($file_attachment ? "'$file_attachment'" : "NULL") . " 
            WHERE id = $task_id";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task - Divine-Love Bags</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 text-white p-4">
        <h1 class="text-2xl font-bold">Edit Task</h1>
    </nav>
    <div class="container mx-auto p-4">
        <form method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded shadow">
            <label class="block mb-2">Title:</label>
            <input type="text" name="title" value="<?= $task['title'] ?>" required class="border p-2 w-full mb-4">

            <label class="block mb-2">Description:</label>
            <textarea name="description" class="border p-2 w-full mb-4"><?= $task['description'] ?></textarea>

            <label class="block mb-2">Priority:</label>
            <select name="priority" class="border p-2 w-full mb-4">
                <option value="low" <?= $task['priority'] == 'low' ? 'selected' : '' ?>>Low</option>
                <option value="medium" <?= $task['priority'] == 'medium' ? 'selected' : '' ?>>Medium</option>
                <option value="high" <?= $task['priority'] == 'high' ? 'selected' : '' ?>>High</option>
            </select>

            <label class="block mb-2">Deadline:</label>
            <input type="date" name="deadline" value="<?= $task['deadline'] ?>" class="border p-2 w-full mb-4">

            <label class="block mb-2">
                <input type="checkbox" name="recurring" id="recurring" <?= $task['recurring'] ? 'checked' : '' ?>> Recurring Task
            </label>
            <select name="frequency" id="frequency" class="border p-2 w-full mb-4 <?= $task['recurring'] ? '' : 'hidden' ?>">
                <option value="daily" <?= $task['frequency'] == 'daily' ? 'selected' : '' ?>>Daily</option>
                <option value="weekly" <?= $task['frequency'] == 'weekly' ? 'selected' : '' ?>>Weekly</option>
                <option value="monthly" <?= $task['frequency'] == 'monthly' ? 'selected' : '' ?>>Monthly</option>
            </select>

            <label class="block mb-2">Notes:</label>
            <textarea name="notes" class="border p-2 w-full mb-4"><?= $task['notes'] ?></textarea>

            <label class="block mb-2">Attachment (current: <?= $task['file_attachment'] ? basename($task['file_attachment']) : 'None' ?>):</label>
            <input type="file" name="attachment" class="border p-2 w-full mb-4">

            <button type="submit" class="bg-blue-500 text-white px-4 py-2">Update Task</button>
        </form>
    </div>
    <script>
        document.getElementById('recurring').addEventListener('change', function() {
            document.getElementById('frequency').classList.toggle('hidden', !this.checked);
        });
    </script>
</body>
</html>