<?php
$motorcycles = [
    [
        "name" => "Yamaha NMAX",
        "price" => 800,
        "description" => "Comfortable for everyday rides and longer trips.",
        "icon" => "🏍️"
    ],
    [
        "name" => "Honda Click",
        "price" => 600,
        "description" => "Light and practical for city travel.",
        "icon" => "🛵"
    ],
    [
        "name" => "Suzuki Raider",
        "price" => 700,
        "description" => "A compact motorcycle for daily use.",
        "icon" => "🏍️"
    ]
];

$search = trim($_GET["search"] ?? "");
$filteredMotorcycles = [];

foreach ($motorcycles as $motorcycle) {
    if ($search === "" || stripos($motorcycle["name"], $search) !== false) {
        $filteredMotorcycles[] = $motorcycle;
    }
}

function safeOutput($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Motorcycles | RideX Motorental</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>RideX Motorental</h1>
    <nav aria-label="Main navigation">
        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a class="active" href="motorcycles.php" aria-current="page">Motorcycles</a>
        <a href="booking.php">Booking</a>
        <a href="bookings.php">Bookings</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>
<main class="page-content">
    <h2 class="center">Available Motorcycles</h2>
    <p class="center">Choose a motorcycle or search by its name.</p>

    <form class="search-form" action="motorcycles.php" method="get">
        <label for="search">Search Motorcycle</label>
        <input type="search" id="search" name="search" value="<?php echo safeOutput($search); ?>" placeholder="Example: Yamaha">
        <button type="submit">Search</button>
        <a class="clear-search" href="motorcycles.php">Show All</a>
    </form>

    <div class="product-container">
        <?php if (count($filteredMotorcycles) > 0): ?>
            <?php foreach ($filteredMotorcycles as $motorcycle): ?>
                <div class="product-card">
                    <div class="bike-icon" aria-hidden="true"><?php echo safeOutput($motorcycle["icon"]); ?></div>
                    <h3><?php echo safeOutput($motorcycle["name"]); ?></h3>
                    <p class="price">₱<?php echo number_format($motorcycle["price"]); ?> / day</p>
                    <p><?php echo safeOutput($motorcycle["description"]); ?></p>
                    <a href="booking.php?motorcycle=<?php echo urlencode($motorcycle["name"]); ?>" class="button">Rent Now</a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="no-results">No motorcycles matched your search.</p>
        <?php endif; ?>
    </div>
</main>
<footer>© 2026 RideX Motorental</footer>
</body>
</html>
