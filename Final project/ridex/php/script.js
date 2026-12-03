const form = document.getElementById("booking-form");
const motorcycleSelect = document.getElementById("motorcycle");
const rentalDateInput = document.getElementById("rental-date");
const returnDateInput = document.getElementById("return-date");
const estimate = document.getElementById("rental-estimate");

function showRentalEstimate() {
    if (!motorcycleSelect || !rentalDateInput || !returnDateInput || !estimate) {
        return;
    }

    const selectedOption = motorcycleSelect.options[motorcycleSelect.selectedIndex];
    const dailyPrice = Number(selectedOption.getAttribute("data-price"));
    const rentalDate = new Date(rentalDateInput.value);
    const returnDate = new Date(returnDateInput.value);

    if (!motorcycleSelect.value || !rentalDateInput.value || !returnDateInput.value) {
        estimate.textContent = "Select a motorcycle and rental dates to see an estimate.";
    } else if (returnDate < rentalDate) {
        estimate.textContent = "Return date cannot be earlier than rental date.";
    } else {
        const millisecondsPerDay = 1000 * 60 * 60 * 24;
        const rentalDays = Math.floor((returnDate - rentalDate) / millisecondsPerDay) + 1;
        const totalPrice = rentalDays * dailyPrice;

        estimate.textContent = "Estimated total: ₱" + totalPrice.toLocaleString() + " for " + rentalDays + " day(s).";
    }
}

if (form) {
    form.addEventListener("submit", function(event) {
        const requiredFields = form.querySelectorAll("[required]");
        let firstEmptyField = null;

        for (let i = 0; i < requiredFields.length; i++) {
            if (requiredFields[i].value.trim() === "") {
                firstEmptyField = requiredFields[i];
                break;
            }
        }

        if (firstEmptyField !== null) {
            event.preventDefault();
            firstEmptyField.focus();
            document.getElementById("booking-message").textContent = "Please complete all required fields.";
        } else if (returnDateInput.value < rentalDateInput.value) {
            event.preventDefault();
            document.getElementById("booking-message").textContent = "Return date cannot be earlier than rental date.";
        }
    });

    motorcycleSelect.addEventListener("change", showRentalEstimate);
    rentalDateInput.addEventListener("change", showRentalEstimate);
    returnDateInput.addEventListener("change", showRentalEstimate);
}
