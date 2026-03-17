let cart = [];
let totalPrice = 0;

function showCart() {
  document.getElementById('cart-container').style.display = 'block';
}

function hideCart() {
  document.getElementById('cart-container').style.display = 'none';
}

function addToCart(name, price, image) {
  const existingItem = cart.find(item => item.name === name);
  if (existingItem) {
    existingItem.quantity++;
  } else {
    cart.push({ name, price, image, quantity: 1 });
  }
  updateCart();
}

function updateCart() {
  const cartItemsList = document.getElementById('cart-items');
  const totalPriceElement = document.getElementById('total-price');
  cartItemsList.innerHTML = '';
  totalPrice = 0;

  for (const item of cart) {
    const li = document.createElement('li');
    const img = document.createElement('img');
    img.src = item.image;
    img.alt = item.name;

    const itemInfo = document.createElement('div');
    itemInfo.classList.add('item-info');
    itemInfo.textContent = `${item.name} - $${item.price}`;

    const itemQuantity = document.createElement('div');
    itemQuantity.classList.add('item-quantity');

    const decrementButton = document.createElement('button');
    decrementButton.textContent = '-';
    decrementButton.onclick = () => updateQuantity(item, -1);

    const quantitySpan = document.createElement('span');
    quantitySpan.textContent = item.quantity;

    const incrementButton = document.createElement('button');
    incrementButton.textContent = '+';
    incrementButton.onclick = () => updateQuantity(item, 1);

    itemQuantity.appendChild(decrementButton);
    itemQuantity.appendChild(quantitySpan);
    itemQuantity.appendChild(incrementButton);

    li.appendChild(img);
    li.appendChild(itemInfo);
    li.appendChild(itemQuantity);
    cartItemsList.appendChild(li);

    totalPrice += item.price * item.quantity;
  }

  totalPriceElement.textContent = totalPrice.toFixed(2);
}

function updateQuantity(item, change) {
  item.quantity += change;
  if (item.quantity === 0) {
    cart = cart.filter(cartItem => cartItem !== item);
  }
  updateCart();
}

const closeButton = document.getElementById('close-button');
closeButton.addEventListener('click', hideCart);
function showCart() {
  const cartContainer = document.getElementById('cart-container');
  cartContainer.style.display = 'block';
  cartContainer.classList.add('show');
  
}

function hideCart() {
  const cartContainer = document.getElementById('cart-container');
  cartContainer.classList.remove('show');
  setTimeout(() => {
    cartContainer.style.display = 'none';
  }, 300); // Delay to allow the animation to complete
}