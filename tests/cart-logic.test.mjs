import assert from 'node:assert/strict';

function addToCart(cart, id, name, price, stock) {
    const productId = Number(id);
    const productStock = Number(stock) || 0;
    const productPrice = Number(price) || 0;
    const existingItem = cart.find(item => Number(item.id) === productId);

    if (productId <= 0) return cart;
    if (productStock <= 0) return cart;

    if (existingItem) {
        if (existingItem.quantity >= productStock) return cart;
        existingItem.quantity += 1;
    } else {
        cart.push({
            id: productId,
            name,
            price: productPrice,
            quantity: 1,
            stock: productStock
        });
    }
    return cart;
}

function removeFromCart(cart, id) {
  const productId = Number(id);
  return cart.filter(item => Number(item.id) !== productId);
}

function updateQuantity(cart, id, change) {
  const productId = Number(id);
  const item = cart.find(item => Number(item.id) === productId);
  if (!item) return cart;
  const newQuantity = item.quantity + change;
  if (newQuantity <= 0) {
    return removeFromCart(cart, productId);
  }
  if (newQuantity > item.stock) {
    return cart;
  }
  item.quantity = newQuantity;
  return cart;
}

const cart = [{ id: 12, name: 'Produit', price: 100, quantity: 1, stock: 10 }];

const resultRemove = removeFromCart(cart, '12');
assert.deepEqual(resultRemove, [], 'La suppression ne doit pas dépendre du type de l\'id');

const cart2 = [{ id: 12, name: 'Produit', price: 100, quantity: 1, stock: 10 }];
const resultQty = updateQuantity(cart2, '12', 1);
assert.equal(resultQty[0].quantity, 2, 'La quantité doit être mise à jour même si l\'id est une chaîne');

const cart3 = [{ id: 12, name: 'Produit', price: 100, quantity: 9, stock: 10 }];
const resultLimit = updateQuantity(cart3, '12', 2);
assert.equal(resultLimit[0].quantity, 9, 'La quantité ne doit pas dépasser le stock disponible');

const cart4 = [{ id: 12, name: 'Produit', price: 100, quantity: 1, stock: 1 }];
const resultAdd = addToCart(cart4, '12', 'Produit', 100, 1);
assert.equal(resultAdd[0].quantity, 1, 'Le stock ne doit pas être dépassé lors d\'un ajout supplémentaire');

console.log('cart logic checks passed');
