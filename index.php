<?php
require __DIR__ . '/config.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $festival_name = ($_POST["festival_name"]);
  $days = ($_POST["days"]);
  $city_id = ($_POST["city_id"]);
 

  $sql = "INSERT INTO exam_festivals (festival_name,days,city_id) VALUES (?, ?, ?)";
  $stmt = $pdo->prepare($sql);
  $stmt->execute([$festival_name,$days,$city_id]);

  header('Location:index.php');
  exit();

}




?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Festival and Cities</title>
	<link rel="stylesheet" href="style.css">
	
</head>
<body>
	<h1>Festivals</h1>


<form method="POST">

    <input type="text" name="festival_name"
           placeholder="Festival name" required>

    <input type="number" name="days"
           placeholder="days" required>

    <input type="number" name="city_id"
           placeholder="City Id" required>

    

    <button type="submit">Submit</button>

</form>

<h2> Festivals record</h2>

<table>

    <tr>
        <th>festival_name</th>
        <th>days</th>
        <th>city_name</th>

    </tr>

    <?php foreach ($exam_festivals as $festival) { ?>

    <tr>

        <td><?= htmlspecialchars($festival['festival_name']) ?></td>

        <td><?= htmlspecialchars($festival['days']) ?></td>

        <td><?= htmlspecialchars($festival['city_name']) ?></td>
        

    </tr>

    <?php } ?>

</table>

</body>
</html>




