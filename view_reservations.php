<?php

$file = __DIR__ . "/reservations.json";

$reservations = json_decode(
    file_get_contents($file),
    true
);

if (!is_array($reservations)) {
    $reservations = [];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Reservations</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Current Reservations</h1>

    <table>

        <tr>
            <th>Customer</th>
            <th>Date</th>
            <th>Time</th>
            <th>Guests</th>
            <th>Table</th>
            <th>Action</th>
        </tr>

        <?php foreach ($reservations as $reservation): ?>

        <tr>

            <td>
                <?= htmlspecialchars($reservation["customer"]) ?>
            </td>

            <td>
                <?= htmlspecialchars($reservation["date"]) ?>
            </td>

            <td>
                <?= htmlspecialchars($reservation["time"]) ?>
            </td>

            <td>
                <?= (int)$reservation["guests"] ?>
            </td>

            <td>
                <?= (int)$reservation["table"] ?>
            </td>

            <td>
                <form action="cancel_reservation.php"
                      method="POST">

                    <input type="hidden"
                           name="id"
                           value="<?= htmlspecialchars($reservation["id"]) ?>">

                    <button type="submit">
                        Cancel
                    </button>

                </form>
            </td>

        </tr>

        <?php endforeach; ?>

    </table>

    <a href="index.php">Back to Home</a>

</div>

</body>
</html>