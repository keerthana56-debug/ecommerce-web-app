// IndexedDB Cart
let db;
const request = indexedDB.open('offlineCartDB', 1);

request.onupgradeneeded = (event) => {
  db = event.target.result;
  const store = db.createObjectStore('cart', { keyPath: 'id', autoIncrement: true });
  store.createIndex('productId', 'productId', { unique: false });
};

request.onsuccess = (event) => {
  db = event.target.result;
  console.log("IndexedDB ready");
};

request.onerror = (event) => {
  console.error("IndexedDB error:", event.target.error);
};

// Add item to IndexedDB cart
function addToCart(productId, productName) {
  const transaction = db.transaction(['cart'], 'readwrite');
  const store = transaction.objectStore('cart');
  const item = { productId, productName, quantity: 1 };

  const addRequest = store.add(item);

  addRequest.onsuccess = () => {
    console.log("Added to cart:", item);
  };

  addRequest.onerror = (e) => {
    console.error("Add error:", e.target.error);
  };
}

// Test whether IndexedDB works
request.onsuccess = () => {
  db = request.result;
  console.log("IndexedDB opened successfully");

  // Test functions
  addToCart(1, "Product A");
  addToCart(2, "Product B");
  viewCart();
};
// View cart from IndexedDB
function viewCart() {
  const transaction = db.transaction(['cart'], 'readonly');
  const store = transaction.objectStore('cart');

  const getAllRequest = store.getAll();
  getAllRequest.onsuccess = (event) => {
    console.log("Cart items:", event.target.result);
  };

  getAllRequest.onerror = (e) => {
    console.error("Read error:", e.target.error);
  };
}
