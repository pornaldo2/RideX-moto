<?php
require_once "classes/Booking.php";

function safeOutput($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

$message = "";
$messageType = "";

$selectedMotorcycle = trim($_GET["motorcycle"] ?? "");
$allowedMotorcycles = ["Yamaha NMAX", "Honda Click", "Suzuki Raider"];

if (!in_array($selectedMotorcycle, $allowedMotorcycles, true)) {
    $selectedMotorcycle = "";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullname = trim($_POST["fullname"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $birthday = trim($_POST["birthday"] ?? "");
    $motorcycle = trim($_POST["motorcycle"] ?? "");
    $rentalDate = trim($_POST["rental_date"] ?? "");
    $returnDate = trim($_POST["return_date"] ?? "");
    $license = isset($_POST["license"]);

    $validMotorcycles = ["Yamaha NMAX", "Honda Click", "Suzuki Raider"];

    $rentalDateObject = DateTime::createFromFormat("!Y-m-d", $rentalDate);
    $returnDateObject = DateTime::createFromFormat("!Y-m-d", $returnDate);
    $birthdayObject = ($birthday === "") ? true : DateTime::createFromFormat("!Y-m-d", $birthday);

    $validRentalDate = $rentalDateObject && $rentalDateObject->format("Y-m-d") === $rentalDate;
    $validReturnDate = $returnDateObject && $returnDateObject->format("Y-m-d") === $returnDate;
    $validBirthday = ($birthdayObject === true) || ($birthdayObject && $birthdayObject->format("Y-m-d") === $birthday);

    if ($fullname === "" || $address === "" || $motorcycle === "" || $rentalDate === "" || $returnDate === "") {
        $message = "Please complete all required fields.";
        $messageType = "error";
    } elseif (strlen($fullname) > 100 || strlen($address) > 200) {
        $message = "Please keep your name and address within the allowed length.";
        $messageType = "error";
    } elseif (!in_array($motorcycle, $validMotorcycles, true)) {
        $message = "Please choose a valid motorcycle.";
        $messageType = "error";
    } elseif (!$validRentalDate || !$validReturnDate || !$validBirthday) {
        $message = "Please enter valid dates.";
        $messageType = "error";
    } elseif ($returnDate < $rentalDate) {
        $message = "Return date cannot be earlier than rental date.";
        $messageType = "error";
    } else {
        $newBooking = [
            "fullname" => $fullname,
            "address" => $address,
            "birthday" => $birthday,
            "motorcycle" => $motorcycle,
            "rentalDate" => $rentalDate,
            "returnDate" => $returnDate,
            "license" => $license
        ];

        $booking = new Booking(__DIR__ . "/storage/bookings.json");

        if ($booking->addBooking($newBooking)) {
            $message = "Your booking request was submitted successfully!";
            $messageType = "success";
        } else {
            $message = "The booking could not be saved. Please try again.";
            $messageType = "error";
        }
    }

    $selectedMotorcycle = $motorcycle;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Send a motorcycle rental booking request to RideX Motorental.">
    <title>Booking | RideX Motorental</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>RideX Motorental</h1>
    <nav aria-label="Main navigation">
        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="motorcycles.php">Motorcycles</a>
        <a class="active" href="booking.php" aria-current="page">Booking</a>
        <a href="bookings.php">Bookings</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>
<main class="page-content">
    <h2 class="center">Book Your Motorcycle</h2>
    <p class="center">Fill out the form below to send your booking request.</p>

    <?php if ($message !== ""): ?>
        <p class="form-message <?php echo safeOutput($messageType); ?>" role="status">
            <?php echo safeOutput($message); ?>
        </p>
    <?php endif; ?>

    <form id="booking-form" method="post" action="booking.php">
        <label for="fullname">Full Name *</label>
        <input type="text" id="fullname" name="fullname" maxlength="100" autocomplete="name" required>

        <label for="address">Home Address *</label>
        <input type="text" id="address" name="address" maxlength="200" autocomplete="street-address" required>

        <label for="birthday">Birthday</label>
        <input type="date" id="birthday" name="birthday">

        <label for="motorcycle">Choose Motorcycle *</label>
        <select id="motorcycle" name="motorcycle" required>
            <option value="">Select a motorcycle</option>
            <option value="Yamaha NMAX" data-price="800" <?php if ($selectedMotorcycle === "Yamaha NMAX") echo "selected"; ?>>Yamaha NMAX - ₱800/day</option>
            <option value="Honda Click" data-price="600" <?php if ($selectedMotorcycle === "Honda Click") echo "selected"; ?>>Honda Click - ₱600/day</option>
            <option value="Suzuki Raider" data-price="700" <?php if ($selectedMotorcycle === "Suzuki Raider") echo "selected"; ?>>Suzuki Raider - ₱700/day</option>
        </select>

        <label for="rental-date">Rental Date *</label>
        <input type="date" id="rental-date" name="rental_date" required>

        <label for="return-date">Return Date *</label>
        <input type="date" id="return-date" name="return_date" required>

        <p id="rental-estimate" class="estimate">Select a motorcycle and rental dates to see an estimate.</p>

        <label class="check-label">
            <input type="checkbox" name="license" value="yes">
            I have a valid driver's license and can present it to the staff.
        </label>

        <button type="submit">Submit Booking</button>
        <p id="booking-message" role="status" aria-live="polite"></p>
    </form>
    <p class="privacy-note">This classroom project stores sample booking details in a JSON file. Do not enter real sensitive personal information.</p>
</main>
<footer>© 2026 RideX Motorental</footer>
<script src="script.js"></script>
</body>
</html>
