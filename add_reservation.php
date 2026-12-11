<?php

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $date = $_POST["date"] ?? "";
    $time = $_POST["time"] ?? "";
    $guests = (int)($_POST["guests"] ?? 0);

    $file = __DIR__ . "/reservations.json";

    $reservations = json_decode(
        file_get_contents($file),
        true
    );

    if (!is_array($reservations)) {
        $reservations = [];
    }

    $start = strtotime("$date $time");

    if (
        $name === "" ||
        !$start ||
        $start <= time() ||
        $guests < 1 ||
        $guests > 4
    ) {
        $message = "Please enter valid reservation details.";
    } else {

        $availableTable = null;

        for ($table = 1; $table <= 5; $table++) {

            $occupied = false;

            foreach ($reservations as $reservation) {

                if ((int)$reservation["table"] !== $table) {
                    continue;
                }

                $existingStart = strtotime(
                    $reservation["date"] . " " .
                    $reservation["time"]
                );

                if (
                    $existingStart !== false &&
                    abs($start - $existingStart) < 7200
                ) {
                    $occupied = true;
                    break;
                }
            }

            if (!$occupied) {
                $availableTable = $table;
                break;
            }
        }

        if ($availableTable === null) {

            $message = "Sorry, no tables are available.";

        } else {

            $reservation = [
                "id" => bin2hex(random_bytes(8)),
                "customer" => $name,
                "date" => $date,
                "time" => $time,
                "guests" => $guests,
                "table" => $availableTable
            ];

            $reservations[] = $reservation;

            $saved = file_put_contents(
                $file,
                json_encode($reservations, JSON_PRETTY_PRINT),
                LOCK_EX
            );

            if ($saved === false) {
                $message = "Could not save the reservation.";
            } else {
                $message = "Reservation successful! Table " .
                           $availableTable . " assigned.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Reservation</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Add Reservation</h1>

    <p><?= htmlspecialchars($message) ?></p>

    <form method="POST">

        <label>Customer Name:</label>
        <input type="text" name="name" required>

        <label>Reservation Date:</label>
        <input type="date" name="date" required>

        <label>Reservation Time:</label>
        <input type="time" name="time" required>

        <label>Number of Guests (1-4):</label>
        <input type="number"
               name="guests"
               min="1"
               max="4"
               required>

        <button type="submit">Book Table</button>

    </form>

    <a href="index.php">Back to Home</a>

</div>

</body>
</html>