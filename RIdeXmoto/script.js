const form = document.getElementById("booking-form");
const motorcycleSelect = document.getElementById("motorcycle");
const rentalDateInput = document.getElementById("rental-date");
const returnDateInput = document.getElementById("return-date");
const estimate = document.getElementById("rental-estimate");
const message = document.getElementById("booking-message");

function showRentalEstimate() {
    if (!motorcycleSelect || !rentalDateInput || !returnDateInput || !estimate) return;

    const option = motorcycleSelect.options[motorcycleSelect.selectedIndex];
    const dailyPrice = Number(option.getAttribute("data-price"));
    if (!motorcycleSelect.value || !rentalDateInput.value || !returnDateInput.value) {
        estimate.textContent = "Select a motorcycle and rental dates to see an estimate.";
        return;
    }
    if (returnDateInput.value < rentalDateInput.value) {
        estimate.textContent = "Return date cannot be earlier than rental date.";
        return;
    }
    const start = new Date(rentalDateInput.value + "T00:00:00");
    const end = new Date(returnDateInput.value + "T00:00:00");
    const days = Math.floor((end - start) / 86400000) + 1;
    estimate.textContent = "Estimated total: ₱" + (days * dailyPrice).toLocaleString() + " for " + days + " day(s).";
}

const params = new URLSearchParams(window.location.search);
if (motorcycleSelect && params.has("motorcycle")) {
    const requested = params.get("motorcycle");
    if ([...motorcycleSelect.options].some(option => option.value === requested)) {
        motorcycleSelect.value = requested;
    }
}

if (form) {
    [motorcycleSelect, rentalDateInput, returnDateInput].forEach(input => {
        input.addEventListener("change", showRentalEstimate);
    });

    form.addEventListener("submit", event => {
        event.preventDefault();
        if (!form.reportValidity()) return;

        if (returnDateInput.value < rentalDateInput.value) {
            message.textContent = "Return date cannot be earlier than rental date.";
            return;
        }

        const data = {
            fullname: form.fullname.value.trim(),
            address: form.address.value.trim(),
            birthday: form.birthday.value,
            motorcycle: form.motorcycle.value,
            rentalDate: form.rental_date.value,
            returnDate: form.return_date.value,
            license: form.license.checked,
            dateSubmitted: new Date().toLocaleString()
        };

        const bookings = JSON.parse(localStorage.getItem("ridexBookings") || "[]");
        data.bookingNumber = bookings.length + 1;
        bookings.push(data);
        localStorage.setItem("ridexBookings", JSON.stringify(bookings));

        message.textContent = "Sample booking saved in this browser. Open the Bookings page to view it.";
        form.reset();
        estimate.textContent = "Select a motorcycle and rental dates to see an estimate.";
    });
}
