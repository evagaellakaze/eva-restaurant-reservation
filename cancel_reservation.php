<?php

$file = __DIR__ . "/reservations.json";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: view_reservations.php");
    exit;
}

$id = $_POST["id"] ?? "";

$reservations = json_decode(
    file_get_contents($file),
    true
);

if (!is_array($reservations)) {
    $reservations = [];
}

$updatedReservations = [];

foreach ($reservations as $reservation) {

    if ($reservation["id"] !== $id) {
        $updatedReservations[] = $reservation;
    }
}

file_put_contents(
    $file,
    json_encode($updatedReservations, JSON_PRETTY_PRINT),
    LOCK_EX
);

header("Location: view_reservations.php");
exit;