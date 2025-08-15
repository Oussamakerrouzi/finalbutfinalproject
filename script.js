// assets/js/script.js

document.addEventListener('DOMContentLoaded', () => {

    // --- Add to Cart / Wishlist Handler ---
    const productGallery = document.querySelector('.product-gallery');
    
    if (productGallery) {
        productGallery.addEventListener('click', (e) => {
            const target = e.target;
            
            if (target.classList.contains('btn-cart') || target.classList.contains('btn-wishlist')) {
                e.preventDefault();
                const productId = target.getAttribute('data-id');
                const action = target.classList.contains('btn-cart') ? 'add' : 'add';
                const handler = target.classList.contains('btn-cart') ? 'php/cart_handler.php' : 'php/wishlist_handler.php';

                // Use Fetch API to send data to the backend
                fetch(handler, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `action=${action}&product_id=${productId}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        showNotification(data.message);
                    } else {
                        showNotification('Error: ' + data.message, true);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('An unexpected error occurred.', true);
                });
            }
        });
    }
    
    // --- Checkout Form Validation ---
    const checkoutForm = document.getElementById('checkout-form');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', (e) => {
            let isValid = true;

            // Clear previous errors
            document.querySelectorAll('.error-message').forEach(el => el.style.display = 'none');

            // Validate Name
            const name = document.getElementById('name');
            if (name.value.trim() === '') {
                showError(name, 'Name is required.');
                isValid = false;
            }

            // Validate Email
            const email = document.getElementById('email');
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(email.value)) {
                showError(email, 'Please enter a valid email address.');
                isValid = false;
            }

            // Validate Address
            const address = document.getElementById('address');
            if (address.value.trim() === '') {
                showError(address, 'Address is required.');
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault(); // Stop form submission
            }
        });
    }

    // --- Helper Functions ---
    function showError(inputElement, message) {
        const errorElement = inputElement.nextElementSibling;
        errorElement.textContent = message;
        errorElement.style.display = 'block';
    }

    function showNotification(message, isError = false) {
        const notification = document.getElementById('notification');
        notification.textContent = message;
        notification.style.backgroundColor = isError ? '#e74c3c' : '#2ecc71';
        notification.classList.add('show');

        setTimeout(() => {
            notification.classList.remove('show');
        }, 3000); // Hide after 3 seconds
    }
});