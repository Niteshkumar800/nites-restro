let cart = [];
let total = 0;

function addToCart(item, price) {
  cart.push({ item, price });
  total += price;
  renderCart();
}

function removeFromCart(index) {
  total -= cart[index].price;
  cart.splice(index, 1);
  renderCart();
}

function renderCart() {
  const cartList = document.getElementById('cart-items');
  cartList.innerHTML = '';
  cart.forEach((item, index) => {
    const li = document.createElement('li');
    li.innerHTML = `${item.item} - ₹${item.price} 
      <button onclick="removeFromCart(${index})">X</button>`;
    cartList.appendChild(li);
  });
  document.getElementById('total').textContent = total;
}

function placeOrder() {
  if (cart.length === 0) {
    alert("Your cart is empty.");
    return;
  }

  const name = document.getElementById('cust-name').value.trim();
  const phone = document.getElementById('cust-phone').value.trim();
  const email = document.getElementById('cust-email').value.trim();
  const address = document.getElementById('cust-address').value.trim();

  if (!name || !phone || !email || !address) {
    alert("Please fill in all customer details and delivery address.");
    return;
  }

  if (!/^\d{10}$/.test(phone)) {
    alert("Please enter a valid 10-digit phone number.");
    return;
  }

  const paymentMethod = document.querySelector('input[name="payment"]:checked').value;
  const summary = cart.map(i => i.item).join(', ');

  document.getElementById('order-status').textContent =
    `Order placed successfully! 🥳
Customer: ${name}, Phone: ${phone}, Email: ${email}
Delivery Address: ${address}
Items: ${summary} | Total: ₹${total} | Payment: ${paymentMethod}`;

  // Clear cart & form
  cart = [];
  total = 0;
  renderCart();
  document.getElementById('customer-form').reset();

  // Scroll to order status
  document.getElementById('order-status').scrollIntoView({ behavior: 'smooth' });
}

// Initialize cart empty state on page load
document.addEventListener('DOMContentLoaded', () => {
  renderCart();
});
