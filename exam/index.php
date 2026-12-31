
<?php
require __DIR__ . "/connect.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $hotel_name = $_POST["hotel_name"];
    $price = $_POST["price"];
    $city_id = $_POST["city_id"];

    try {

        $sql = "INSERT INTO exam_hotels
                (hotel_name, price, city_id)
                VALUES (?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([$hotel_name, $price, $city_id]);

    } catch (PDOException $e) {

        error_log($e->getMessage());
        exit("Something went wrong.");
    }
}

try {

    $sql = "SELECT city_id, city_name FROM exam_cities";

    $stmt = $pdo->query($sql);

    $cities = $stmt->fetchAll();

    $sql = "SELECT hotel_id, hotel_name, price, city_name
            FROM exam_hotels
            INNER JOIN exam_cities
            ON exam_hotels.city_id = exam_cities.city_id";

    $stmt = $pdo->query($sql);
    $cityWithhotel = $stmt->fetchAll();

}
catch (PDOException $e) {
    error_log($e->getMessage());
    exit("Something went wrong.");
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hotels</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Hotels</h1>

    <form method="post">
        <input type="text" name="hotel_name"
               placeholder="hotel_name" required>
        
        <input type="number" name="price"
               placeholder="price" required>
        <input type="number" name="city_id"
               placeholder="city_id" required>       

        <select name="city_id" required>
            <?php foreach ($cities as $city) { ?>
       
                <option value="<?= htmlspecialchars($city['city_id']) ?>">
                    <?= htmlspecialchars($city['city_name']) ?>
                </option>


            <?php } ?>

        </select>

        <button type="submit">Add Hotrls</button>

    </form>

    <table>
        <tr>
            <th>hotel_id</th>
            <th>hotel_name</th>
            <th>price</th>
            <th>city_name</th>
        </tr>

        <?php foreach ($cityWithhotel as $value) { ?>

        <tr>
            <td><?= htmlspecialchars($value["hotel_id"]) ?></td>
            <td><?= htmlspecialchars($value["hotel_name"]) ?></td>
            <td><?= htmlspecialchars($value["price"]) ?></td>
            <td><?= htmlspecialchars($value["city_name"]) ?></td>

        </tr>

        <?php } ?>

    </table>
</body>
</html>

