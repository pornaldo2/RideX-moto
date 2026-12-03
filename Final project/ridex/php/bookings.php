<?php
require_once "classes/Booking.php";

function safeOutput($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

$file = __DIR__ . "/storage/bookings.json";
if (!file_exists($file)) {
    file_put_contents($file, "[]");
}
$bookings = json_decode(file_get_contents($file), true);
if (!is_array($bookings)) {
    $bookings = [];
}
$bookings = array_reverse($bookings);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookings | RideX Motorental</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>RideX Motorental</h1>
    <nav aria-label="Main navigation">
        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="motorcycles.php">Motorcycles</a>
        <a href="booking.php">Booking</a>
        <a class="active" href="bookings.php" aria-current="page">Bookings</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>
<main class="page-content">
    <h2 class="center">Submitted Bookings</h2>
    <p class="center">Rental requests submitted through the booking form appear here.</p>
    <p class="booking-count"><strong>Total bookings:</strong> <?php echo count($bookings); ?></p>
    <?php if (count($bookings) > 0): ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Booking #</th>
                        <th>Customer</th>
                        <th>Address</th>
                        <th>Birthday</th>
                        <th>Motorcycle</th>
                        <th>Rental Date</th>
                        <th>Return Date</th>
                        <th>License</th>
                        <th>Date Submitted</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td><?php echo safeOutput($booking["bookingNumber"] ?? "-"); ?></td>
                            <td><?php echo safeOutput($booking["fullname"] ?? "-"); ?></td>
                            <td><?php echo safeOutput($booking["address"] ?? "-"); ?></td>
                            <td><?php echo safeOutput($booking["birthday"] ?? "-"); ?></td>
                            <td><?php echo safeOutput($booking["motorcycle"] ?? "-"); ?></td>
                            <td><?php echo safeOutput($booking["rentalDate"] ?? "-"); ?></td>
                            <td><?php echo safeOutput($booking["returnDate"] ?? "-"); ?></td>
                            <td><?php echo !empty($booking["license"]) ? "Yes" : "No"; ?></td>
                            <td><?php echo safeOutput($booking["dateSubmitted"] ?? "-"); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="content-box center">
            <h3>No bookings yet</h3>
            <p>Once a customer submits the booking form, the record will show up here.</p>
            <a href="booking.php" class="button">Create a Test Booking</a>
        </div>
    <?php endif; ?>
    <p class="privacy-note">For this classroom project, use sample information only. This page displays booking details and should not be published publicly without adding administrator login protection.</p>
</main>
<footer>© 2026 RideX Motorental</footer>
</body>
</html>
