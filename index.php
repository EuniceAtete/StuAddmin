<?php
$file = file_get_contents("data.json");

$file = file_exists("data.json") ? file_get_contents("data.json") : '';
$enrolled_students = json_decode($file, true) ?? [];

if($_SERVER['REQUEST_METHOD'] == "POST"){
    $newStudent = [
        "name" => $_POST["name"],
        "email" => $_POST["email"],
        "city" => $_POST["city"]
    ];
    $enrolled_students[] = $newStudent;

    file_put_contents("data.json", json_encode($enrolled_students, JSON_PRETTY_PRINT));

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css"> 
    <title>Enrolled Students' List</title>

</head>
<body>
    <h2>Add New Student</h2>
    <form method="POST" action="index.php">
        <input type="text" name="name" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="city" placeholder="City" required>
        <button type="submit">Add Student</button>
    </form>
    
<h2>Enrolled Students</h2>
<table>
    <tr>
    <th>Name</th>
    <th>Email</th>
    <th>City</th>
    </tr>
    <?php foreach($enrolled_students as $student): ?>
        <tr>
            <td><?php echo htmlspecialchars($student['name']); ?></td>
            <td><?php echo htmlspecialchars($student['email']); ?></td>
            <td><?php echo htmlspecialchars($student['city']); ?></td>
        </tr>
    <?php endforeach; ?>
    </table>
</body>
</html>