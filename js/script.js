document.getElementById('bookingForm').addEventListener('submit', function(e) {
    e.preventDefault(); // Prevent form submission

    // Display confirmation message
    document.getElementById('confirmation').textContent = "Thank you for booking with us! We will send the confirmation details to your email.";
    document.getElementById('confirmation').style.display = 'block';

    // Clear form fields
    document.getElementById('bookingForm').reset();
});

const stars = document.querySelectorAll('.stars i');
stars.forEach((star, index) => {
    star.addEventListener('click', () => {
        stars.forEach((s, i) => {
            if (i <= index) {
                s.classList.add('active');
            } else {
                s.classList.remove('active');
            }
        });
    });
});