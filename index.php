<?php

require 'connect.php';
   $sql = "SELECT b.bus_id, b.bus_name,
            b.seats
        FROM exam_buses AS b
        INNER JOIN exam_city AS c
        ON b.city_id = c.city_id";

$stmt = $pdo->query($sql);

$exam_cities = $stmt->fetchAll();



$sql = "SELECT * FROM exam_buses";

$stmt = $pdo->query($sql);
$exam_buses = $stmt->fetchAll();


$error = "";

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

        $sql = "INSERT INTO exam_buses
                (bus_name,  seats, city_id)
                VALUES (?,  ?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $bus_name,
            $seats,
            $city_id
        ]);

        header('Location: index.php');
        exit;

     <!DOCTYPE html>
      <html>
         <head>
      <title>City Buss</title>
      <link rel="stylesheet" href="style.css">
         </head>

            <body>

            <h1>Buses</h1>

          <!-- Bus table -->

          <div class="table-container">

              <table>

                  <tr>
                      <th>ID</th>
                      <th>bus_name</th>
                      <th>seats</th>
                      <th>city_id</th>
                     >
                  </tr>

                  <?php foreach ($products as $product): ?>

                      <tr>
                          <td><?= htmlspecialchars($exam_buses['bus_name']) ?></td>
                          <td><?= htmlspecialchars($exam_buses['seats']) ?></td>
                          <td>Rs. <?= htmlspecialchars($exam_buses['city_id']) ?></td>
                          <td>
                              <div class="actions">

                                  <a class="btn"
                                     href="edit.php?id=<?= htmlspecialchars($cities['buses']) ?>">
                                      Edit
                                  </a>


                              </div>
                          </td>
                      </tr>

                      <?php endforeach; ?>

              </table>

          </div>


            <h1>Add cities</h1>

          <form method="POST" action="">

              <label>City Name:</label>
              <input type="text" name="city_name" required>

              <br><br>

              <label>Seats:</label>
              <input type="number" name="seats" min="0" required>

              <br><br>

           

              <label>City ID:</label>

              <select name="city_id" required>

                  <option value="">Select city</option>

                  <?php foreach ($exam_cities as $city_name): ?>

                      <option value="<?= htmlspecialchars($exam_cities['city_id']) ?>">
                          <?= htmlspecialchars($exam_cities['city_name']) ?>
                      </option>

                  <?php endforeach; ?>

              </select>

              <br><br>

              <button type="submit">Add City</button>

              <?php if (!empty($error)): ?>
                  <p class="error">
                      <?= htmlspecialchars($error) ?>
                  </p>
              <?php endif; ?>

          </form>

      </body>
      </html>

