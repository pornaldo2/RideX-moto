<?php
class Booking
{
    private string $file;

    public function __construct(string $file)
    {
        $this->file = $file;

        $folder = dirname($this->file);

        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        if (!file_exists($this->file)) {
            file_put_contents($this->file, "[]");
        }
    }

    public function addBooking(array $booking): bool
    {
        $savedText = file_get_contents($this->file);
        $bookings = json_decode($savedText, true);

        if (!is_array($bookings)) {
            $bookings = [];
        }

        $booking["bookingNumber"] = count($bookings) + 1;
        $booking["dateSubmitted"] = date("Y-m-d H:i:s");
        $bookings[] = $booking;

        $jsonText = json_encode($bookings, JSON_PRETTY_PRINT);

        return file_put_contents($this->file, $jsonText, LOCK_EX) !== false;
    }
}
?>
