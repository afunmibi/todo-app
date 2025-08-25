<?php
include 'db_conn.php';

// Handle task status update (including recurring logic)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $task_id = $_POST['task_id'];
    $new_status = $_POST['status'];

    // Get current task details
    $sql = "SELECT * FROM tasks WHERE id = $task_id";
    $result = $conn->query($sql);
    $task = $result->fetch_assoc();

    // Update status
    $sql = "UPDATE tasks SET status = '$new_status' WHERE id = $task_id";
    $conn->query($sql);

    // If completed and recurring, create new task
    if ($new_status == 'completed' && $task['recurring'] == 1) {
        $new_deadline = null;
        if ($task['deadline']) {
            $deadline_date = new DateTime($task['deadline']);
            switch ($task['frequency']) {
                case 'daily':
                    $deadline_date->modify('+1 day');
                    break;
                case 'weekly':
                    $deadline_date->modify('+1 week');
                    break;
                case 'monthly':
                    $deadline_date->modify('+1 month');
                    break;
            }
            $new_deadline = $deadline_date->format('Y-m-d');
        }

        $sql = "INSERT INTO tasks (title, description, priority, deadline, status, recurring, frequency, notes, file_attachment)
                VALUES ('" . $task['title'] . "', '" . $task['description'] . "', '" . $task['priority'] . "', " .
                ($new_deadline ? "'$new_deadline'" : "NULL") . ", 'to_do', 1, '" . $task['frequency'] . "', '" . $task['notes'] . "', '" . $task['file_attachment'] . "')";
        $conn->query($sql);
    }

    header("Location: index.php");
    exit();
}

// Fetch all tasks
$sql = "SELECT * FROM tasks ORDER BY deadline ASC, priority DESC";
$result = $conn->query($sql);
$tasks = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $tasks[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Divine-Love Bags To-Do List</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> <!-- For visualizations -->
</head>
<body class="bg-gray-100 font-sans">

    <!-- Navigation -->
    <nav class="bg-blue-600 text-white p-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold">Divine-Love Bags Task Manager</h1>
        <div>
            <a href="index.php" class="mx-2">Dashboard</a>
            <a href="add_task.php" class="mx-2">Add Task</a>
            <a href="report.php" class="mx-2">Weekly Report</a>
        </div>
    </nav>

    <!-- Dashboard -->
    <div class="container mx-auto p-4">
        <h2 class="text-xl font-bold mb-4">Task List</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- To Do -->
            <div class="bg-white p-4 rounded shadow">
                <h3 class="text-lg font-semibold mb-2">To Do</h3>
                <?php foreach ($tasks as $task): if ($task['status'] == 'to_do'): ?>
                    <div class="border-b py-2">
                        <h4 class="font-bold"><?= $task['title'] ?></h4>
                        <p>Priority: <?= ucfirst($task['priority']) ?></p>
                        <p>Deadline: <?= $task['deadline'] ?? 'None' ?></p>
                        <p>Recurring: <?= $task['recurring'] ? 'Yes (' . $task['frequency'] . ')' : 'No' ?></p>
                        <?php if ($task['file_attachment']): ?>
                            <a href="<?= $task['file_attachment'] ?>" class="text-blue-500">Attachment</a>
                        <?php endif; ?>
                        <form method="POST" class="mt-2">
                            <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                            <select name="status" class="border p-1">
                                <option value="to_do">To Do</option>
                                <option value="in_progress">In Progress</option>
                                <option value="completed">Completed</option>
                            </select>
                            <button type="submit" name="update_status" class="bg-blue-500 text-white px-2 py-1">Update</button>
                        </form>
                        <a href="edit_task.php?id=<?= $task['id'] ?>" class="text-green-500">Edit</a>
                        <a href="delete_task.php?id=<?= $task['id'] ?>" class="text-red-500 ml-2" onclick="return confirm('Are you sure?')">Delete</a>
                    </div>
                <?php endif; endforeach; ?>
            </div>

            <!-- In Progress -->
            <div class="bg-white p-4 rounded shadow">
                <h3 class="text-lg font-semibold mb-2">In Progress</h3>
                <?php foreach ($tasks as $task): if ($task['status'] == 'in_progress'): ?>
                    <div class="border-b py-2">
                        <h4 class="font-bold"><?= $task['title'] ?></h4>
                        <p>Priority: <?= ucfirst($task['priority']) ?></p>
                        <p>Deadline: <?= $task['deadline'] ?? 'None' ?></p>
                        <p>Recurring: <?= $task['recurring'] ? 'Yes (' . $task['frequency'] . ')' : 'No' ?></p>
                        <?php if ($task['file_attachment']): ?>
                            <a href="<?= $task['file_attachment'] ?>" class="text-blue-500">Attachment</a>
                        <?php endif; ?>
                        <form method="POST" class="mt-2">
                            <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                            <select name="status" class="border p-1">
                                <option value="to_do">To Do</option>
                                <option value="in_progress">In Progress</option>
                                <option value="completed">Completed</option>
                            </select>
                            <button type="submit" name="update_status" class="bg-blue-500 text-white px-2 py-1">Update</button>
                        </form>
                        <a href="edit_task.php?id=<?= $task['id'] ?>" class="text-green-500">Edit</a>
                        <a href="delete_task.php?id=<?= $task['id'] ?>" class="text-red-500 ml-2" onclick="return confirm('Are you sure?')">Delete</a>
                    </div>
                <?php endif; endforeach; ?>
            </div>

            <!-- Completed -->
            <div class="bg-white p-4 rounded shadow">
                <h3 class="text-lg font-semibold mb-2">Completed</h3>
                <?php foreach ($tasks as $task): if ($task['status'] == 'completed'): ?>
                    <div class="border-b py-2">
                        <h4 class="font-bold"><?= $task['title'] ?></h4>
                        <p>Priority: <?= ucfirst($task['priority']) ?></p>
                        <p>Deadline: <?= $task['deadline'] ?? 'None' ?></p>
                        <p>Recurring: <?= $task['recurring'] ? 'Yes (' . $task['frequency'] . ')' : 'No' ?></p>
                        <?php if ($task['file_attachment']): ?>
                            <a href="<?= $task['file_attachment'] ?>" class="text-blue-500">Attachment</a>
                        <?php endif; ?>
                        <form method="POST" class="mt-2">
                            <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                            <select name="status" class="border p-1">
                                <option value="to_do">To Do</option>
                                <option value="in_progress">In Progress</option>
                                <option value="completed">Completed</option>
                            </select>
                            <button type="submit" name="update_status" class="bg-blue-500 text-white px-2 py-1">Update</button>
                        </form>
                        <a href="edit_task.php?id=<?= $task['id'] ?>" class="text-green-500">Edit</a>
                        <a href="delete_task.php?id=<?= $task['id'] ?>" class="text-red-500 ml-2" onclick="return confirm('Are you sure?')">Delete</a>
                    </div>
                <?php endif; endforeach; ?>
            </div>
        </div>

        <!-- Visualization Dashboard -->
        <h2 class="text-xl font-bold my-4">Productivity Dashboard</h2>
        <canvas id="taskChart" class="w-full h-64"></canvas>
        <script>
            const ctx = document.getElementById('taskChart').getContext('2d');
            const taskChart = new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: ['To Do', 'In Progress', 'Completed'],
                    datasets: [{
                        data: [
                            <?= count(array_filter($tasks, fn($t) => $t['status'] == 'to_do')) ?>,
                            <?= count(array_filter($tasks, fn($t) => $t['status'] == 'in_progress')) ?>,
                            <?= count(array_filter($tasks, fn($t) => $t['status'] == 'completed')) ?>
                        ],
                        backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56']
                    }]
                },
                options: {
                    responsive: true
                }
            });
        </script>
    </div>

</body>
</html>