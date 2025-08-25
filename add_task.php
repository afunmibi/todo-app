<?php
include 'db_conn.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $priority = $_POST['priority'];
    $deadline = $_POST['deadline'] ? $_POST['deadline'] : null;
    $recurring = isset($_POST['recurring']) ? 1 : 0;
    $frequency = $recurring ? $_POST['frequency'] : null;
    $notes = $_POST['notes'];

    $file_attachment = null;
    if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] == 0) {
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $file_attachment = $target_dir . basename($_FILES["attachment"]["name"]);
        move_uploaded_file($_FILES["attachment"]["tmp_name"], $file_attachment);
    }

    $sql = "INSERT INTO tasks (title, description, priority, deadline, recurring, frequency, notes, file_attachment)
            VALUES ('$title', '$description', '$priority', " . ($deadline ? "'$deadline'" : "NULL") . ", $recurring, " .
            ($frequency ? "'$frequency'" : "NULL") . ", '$notes', " . ($file_attachment ? "'$file_attachment'" : "NULL") . ")";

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
    <title>Add Task - Divine-Love Bags</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 text-white p-4">
        <h1 class="text-2xl font-bold">Add New Task</h1>
    </nav>
    <a href="index.php" class="mx-2">Back</a>
    <div class="container mx-auto p-4">
        <form method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded shadow">
            <label class="block mb-2">Title:</label>
            <input type="text" name="title" required class="border p-2 w-full mb-4">

            <label class="block mb-2">Description:</label>
            <textarea name="description" class="border p-2 w-full mb-4"></textarea>

            <label class="block mb-2">Priority:</label>
            <select name="priority" class="border p-2 w-full mb-4">
                <option value="low">Low</option>
                <option value="medium" selected>Medium</option>
                <option value="high">High</option>
            </select>

            <label class="block mb-2">Deadline:</label>
            <input type="date" name="deadline" class="border p-2 w-full mb-4">

            <label class="block mb-2">
                <input type="checkbox" name="recurring" id="recurring"> Recurring Task
            </label>
            <select name="frequency" id="frequency" class="border p-2 w-full mb-4 hidden">
                <option value="daily">Daily</option>
                <option value="weekly">Weekly</option>
                <option value="monthly">Monthly</option>
            </select>

            <label class="block mb-2">Notes:</label>
            <textarea name="notes" class="border p-2 w-full mb-4"></textarea>

            <label class="block mb-2">Attachment:</label>
            <input type="file" name="attachment" class="border p-2 w-full mb-4">

            <button type="submit" class="bg-blue-500 text-white px-4 py-2">Add Task</button>
        </form>
    </div>
    <script>
        document.getElementById('recurring').addEventListener('change', function() {
            document.getElementById('frequency').classList.toggle('hidden', !this.checked);
        });
    </script>
</body>
</html>