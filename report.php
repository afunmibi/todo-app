<?php
include 'db_conn.php';

// Get tasks completed in the last week
$last_week = date('Y-m-d', strtotime('-1 week'));
$sql = "SELECT * FROM tasks WHERE status = 'completed' AND updated_at >= '$last_week'";
$result = $conn->query($sql);
$completed_tasks = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $completed_tasks[] = $row;
    }
}

$total_completed = count($completed_tasks);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weekly Report - Divine-Love Bags</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 text-white p-4">
        <h1 class="text-2xl font-bold">Weekly Report</h1>
    </nav>
    <a href="index.php" class="mx-2">Back</a>
    <div class="container mx-auto p-4 bg-white rounded shadow">

        <h2 class="text-xl font-bold mb-4">Tasks Completed in the Last Week: <?= $total_completed ?></h2>
        <ul>
            <?php foreach ($completed_tasks as $task): ?>
                <li class="border-b py-2">
                    <h4 class="font-bold"><?= $task['title'] ?></h4>
                    <p>Completed on: <?= $task['updated_at'] ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</body>
</html>