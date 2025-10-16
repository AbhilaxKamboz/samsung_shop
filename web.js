document.addEventListener("DOMContentLoaded", function() {
    const addToCartButtons = document.querySelectorAll('.add-to-cart');
    const cartItemsContainer = document.querySelector('.cart-items');
    const cartTotal = document.getElementById('cart-total');
    const clearCartButton = document.getElementById('clear-cart');

    let cart = [];

    addToCartButtons.forEach(button => {
        button.addEventListener('click', function(event) {
            const product = event.target.closest('.product');
            const productId = product.getAttribute('data-id');
            const productName = product.querySelector('h4').innerText;
            const productPrice = parseFloat(product.querySelector('.price').innerText.replace('₹', ''));

            const itemExists = cart.find(item => item.id === productId);
            if (itemExists) {
                itemExists.quantity++;
            } else {
                cart.push({
                    id: productId,
                    name: productName,
                    price: productPrice,
                    quantity: 1
                });
            }

            renderCart();
        });
    });

    function renderCart() {
        cartItemsContainer.innerHTML = '';
        let totalPrice = 0;

        cart.forEach(item => {
            const listItem = document.createElement('li');
            listItem.innerText = `${item.name} x${item.quantity} - ₹${item.price * item.quantity}`;
            cartItemsContainer.appendChild(listItem);
            totalPrice += item.price * item.quantity;
        });

        cartTotal.innerText = totalPrice.toFixed(2);
    }

    clearCartButton.addEventListener('click', function() {
        cart = [];
        renderCart();
    });
});
