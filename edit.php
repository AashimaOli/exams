<?php
require 'connect.php';


$id = filter_var($_GET['id'] ?? "", FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id < 1) {
    header('Location: index.php');
    exit;
}


$sql = "SELECT * FROM exam_buses WHERE bus_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$exam_cities) {
    header('Location: index.php');
    exit;
}


$sql = "SELECT * FROM exam_cities";
$stmt = $pdo->query($sql);
$categories = $stmt->fetchAll();

$error = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
    $bus_name = trim($_POST['bus_name'] ?? "");
    $seats = trim($_POST['seats'] ?? "");
    $city_id = trim($_POST['city_id'] ?? "");

    if ($bus_name === "" || $seats === "" 
        || $city_id === "") {

        $error = "All fields are required";

    } elseif (filter_var($seats, FILTER_VALIDATE_INT) === false || $seats < 0) {

        $error = "Invalid seats";

    

    } else {

        $sql = "UPDATE exam_buses
                SET bus_name = ?, seats = ?, city_id = ?
                WHERE bus_id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $bus_name,
            $seats,
            $city_id,
        ]);

        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit City</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Edit City</h1>

    <div class="container">

        <form method="POST" action="">

            <label>City Names:</label>
            <input type="text" name="city_name"
                value="<?= htmlspecialchars($exam_cities['city_name']) ?>"
                required>

            <br><br>

                <br><br>

            <label>Seats:</label>
            <input type="number" name="Seats"
                value="<?= htmlspecialchars($exam_cities['bus__id']) ?>"
                required>


            <label>City ID:</label>
            <input type="number" name="city_id"
                <ol>
                  <li>For Kathmandu</li>
                  <li>for Pokhara</li>
                  <li>for Dharan</li> 
                  <li>for Butwal</li>

                </ol>
                value="<?= htmlspecialchars($exam_cities['city_id']) ?>"
                required>



            <br><br>

            <label>Buses:</label>
            <select name="bus_id" required>

                <?php foreach ($categories as $category): ?>

                    <option value="<?= htmlspecialchars($exam_buses['bus__id']) ?>"
                        <?= $exam_cities['bus__id'] == $exam_cities['city_id'] ? 'selected' : '' ?>>

                        <?= htmlspecialchars($exam_buses['city_name']) ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <br><br>

            <button type="submit">Update City</button>

            <a href="index.php">Cancel</a>

        </form>

        <?php if (!empty($error)): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

    </div>

</body>
</html>