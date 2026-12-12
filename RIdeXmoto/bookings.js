const bookings = JSON.parse(localStorage.getItem("ridexBookings") || "[]");
const body = document.getElementById("bookings-body");
const count = document.getElementById("booking-count");
const tableWrap = document.getElementById("bookings-table-wrap");
const empty = document.getElementById("empty-bookings");

count.textContent = bookings.length;
if (bookings.length) {
    tableWrap.hidden = false;
    empty.hidden = true;
    bookings.slice().reverse().forEach(booking => {
        const row = document.createElement("tr");
        const values = [
            booking.bookingNumber, booking.fullname, booking.motorcycle,
            booking.rentalDate, booking.returnDate, booking.license ? "Yes" : "No",
            booking.dateSubmitted
        ];
        values.forEach(value => {
            const cell = document.createElement("td");
            cell.textContent = value || "-";
            row.appendChild(cell);
        });
        const action = document.createElement("td");
        const remove = document.createElement("button");
        remove.type = "button";
        remove.textContent = "Delete";
        remove.addEventListener("click", () => {
            const index = bookings.findIndex(item => item.bookingNumber === booking.bookingNumber);
            if (index !== -1) bookings.splice(index, 1);
            localStorage.setItem("ridexBookings", JSON.stringify(bookings));
            location.reload();
        });
        action.appendChild(remove);
        row.appendChild(action);
        body.appendChild(row);
    });
}
