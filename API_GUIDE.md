# API Integration Guide

Complete guide for integrating with the Laravel Inventory Management API.

## Quick Start

### 1. Login and Get Token

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@inventory.com",
    "password": "admin123"
  }'
```

Response:
```json
{
  "user": {
    "id": 1,
    "name": "Admin User",
    "email": "admin@inventory.com",
    "role": "admin"
  },
  "token": "1|abc123xyz..."
}
```

### 2. Use Token in Subsequent Requests

```bash
curl http://localhost:8000/api/products \
  -H "Authorization: Bearer 1|abc123xyz..."
```

## Complete API Examples

### Authentication

**Login**
```javascript
fetch('http://localhost:8000/api/login', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    email: 'admin@inventory.com',
    password: 'admin123'
  })
})
.then(res => res.json())
.then(data => {
  localStorage.setItem('token', data.token);
  localStorage.setItem('user', JSON.stringify(data.user));
});
```

**Get Current User**
```javascript
fetch('http://localhost:8000/api/me', {
  headers: {
    'Authorization': `Bearer ${localStorage.getItem('token')}`
  }
})
.then(res => res.json())
.then(user => console.log(user));
```

**Logout**
```javascript
fetch('http://localhost:8000/api/logout', {
  method: 'POST',
  headers: {
    'Authorization': `Bearer ${localStorage.getItem('token')}`
  }
})
.then(() => {
  localStorage.removeItem('token');
  localStorage.removeItem('user');
});
```

### Products

**Get All Products**
```javascript
fetch('http://localhost:8000/api/products', {
  headers: {
    'Authorization': `Bearer ${token}`
  }
})
.then(res => res.json())
.then(products => console.log(products));
```

**Search Products**
```javascript
fetch('http://localhost:8000/api/products?search=mouse', {
  headers: { 'Authorization': `Bearer ${token}` }
})
.then(res => res.json())
.then(products => console.log(products));
```

**Create Product**
```javascript
fetch('http://localhost:8000/api/products', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'Authorization': `Bearer ${token}`
  },
  body: JSON.stringify({
    name: 'Wireless Keyboard',
    sku: 'ELEC-004',
    category_id: 1,
    quantity: 50,
    reorder_level: 15,
    unit_price: 49.99,
    supplier_id: 1,
    description: 'Bluetooth mechanical keyboard'
  })
})
.then(res => res.json())
.then(product => console.log('Created:', product));
```

**Update Product**
```javascript
fetch('http://localhost:8000/api/products/1', {
  method: 'PUT',
  headers: {
    'Content-Type': 'application/json',
    'Authorization': `Bearer ${token}`
  },
  body: JSON.stringify({
    quantity: 100,
    unit_price: 39.99
  })
})
.then(res => res.json())
.then(product => console.log('Updated:', product));
```

**Delete Product**
```javascript
fetch('http://localhost:8000/api/products/1', {
  method: 'DELETE',
  headers: { 'Authorization': `Bearer ${token}` }
})
.then(res => res.json())
.then(data => console.log(data.message));
```

**Get Low Stock Products**
```javascript
fetch('http://localhost:8000/api/products/low-stock', {
  headers: { 'Authorization': `Bearer ${token}` }
})
.then(res => res.json())
.then(products => console.log(products));
```

### Suppliers

**Get All Suppliers**
```javascript
fetch('http://localhost:8000/api/suppliers', {
  headers: { 'Authorization': `Bearer ${token}` }
})
.then(res => res.json())
.then(suppliers => console.log(suppliers));
```

**Create Supplier**
```javascript
fetch('http://localhost:8000/api/suppliers', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'Authorization': `Bearer ${token}`
  },
  body: JSON.stringify({
    name: 'New Supplier Co.',
    email: 'contact@newsupplier.com',
    phone: '+1-555-1234',
    address: '123 Main St, City, State 12345'
  })
})
.then(res => res.json())
.then(supplier => console.log('Created:', supplier));
```

### Categories

**Get All Categories**
```javascript
fetch('http://localhost:8000/api/categories', {
  headers: { 'Authorization': `Bearer ${token}` }
})
.then(res => res.json())
.then(categories => console.log(categories));
```

**Create Category**
```javascript
fetch('http://localhost:8000/api/categories', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'Authorization': `Bearer ${token}`
  },
  body: JSON.stringify({
    name: 'Office Equipment',
    description: 'Various office equipment and supplies'
  })
})
.then(res => res.json())
.then(category => console.log('Created:', category));
```

### Transactions

**Get All Transactions**
```javascript
fetch('http://localhost:8000/api/transactions', {
  headers: { 'Authorization': `Bearer ${token}` }
})
.then(res => res.json())
.then(transactions => console.log(transactions));
```

**Create Transaction (Stock In)**
```javascript
fetch('http://localhost:8000/api/transactions', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'Authorization': `Bearer ${token}`
  },
  body: JSON.stringify({
    product_id: 1,
    type: 'in',
    quantity: 100,
    reason: 'New stock arrival from supplier'
  })
})
.then(res => res.json())
.then(transaction => console.log('Created:', transaction));
```

**Create Transaction (Stock Out)**
```javascript
fetch('http://localhost:8000/api/transactions', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'Authorization': `Bearer ${token}`
  },
  body: JSON.stringify({
    product_id: 1,
    type: 'out',
    quantity: 10,
    reason: 'Sale to customer'
  })
})
.then(res => res.json())
.then(transaction => console.log('Created:', transaction));
```

**Create Transaction (Adjustment)**
```javascript
fetch('http://localhost:8000/api/transactions', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'Authorization': `Bearer ${token}`
  },
  body: JSON.stringify({
    product_id: 1,
    type: 'adjustment',
    quantity: 75,
    reason: 'Physical inventory count adjustment'
  })
})
.then(res => res.json())
.then(transaction => console.log('Created:', transaction));
```

**Get Recent Transactions (24h)**
```javascript
fetch('http://localhost:8000/api/transactions/recent', {
  headers: { 'Authorization': `Bearer ${token}` }
})
.then(res => res.json())
.then(transactions => console.log(transactions));
```

### Dashboard & Analytics

**Get Dashboard Stats**
```javascript
fetch('http://localhost:8000/api/dashboard/stats', {
  headers: { 'Authorization': `Bearer ${token}` }
})
.then(res => res.json())
.then(stats => {
  console.log('Total Products:', stats.total_products);
  console.log('Low Stock:', stats.low_stock_products);
  console.log('Total Value:', stats.total_inventory_value);
  console.log('Recent Transactions:', stats.recent_transactions_24h);
});
```

**Get Category Distribution**
```javascript
fetch('http://localhost:8000/api/dashboard/category-distribution', {
  headers: { 'Authorization': `Bearer ${token}` }
})
.then(res => res.json())
.then(distribution => console.log(distribution));
```

**Get Transaction Trends**
```javascript
fetch('http://localhost:8000/api/dashboard/transaction-trends?days=30', {
  headers: { 'Authorization': `Bearer ${token}` }
})
.then(res => res.json())
.then(trends => console.log(trends));
```

**Get Top Products by Value**
```javascript
fetch('http://localhost:8000/api/dashboard/top-products?limit=10', {
  headers: { 'Authorization': `Bearer ${token}` }
})
.then(res => res.json())
.then(products => console.log(products));
```

**Get Low Stock Alerts**
```javascript
fetch('http://localhost:8000/api/dashboard/low-stock-alert', {
  headers: { 'Authorization': `Bearer ${token}` }
})
.then(res => res.json())
.then(alerts => console.log(alerts));
```

### Users (Admin Only)

**Get All Users**
```javascript
fetch('http://localhost:8000/api/users', {
  headers: { 'Authorization': `Bearer ${token}` }
})
.then(res => res.json())
.then(users => console.log(users));
```

**Create User**
```javascript
fetch('http://localhost:8000/api/users', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'Authorization': `Bearer ${token}`
  },
  body: JSON.stringify({
    name: 'New User',
    email: 'newuser@example.com',
    password: 'password123',
    role: 'viewer'
  })
})
.then(res => res.json())
.then(user => console.log('Created:', user));
```

**Update User**
```javascript
fetch('http://localhost:8000/api/users/4', {
  method: 'PUT',
  headers: {
    'Content-Type': 'application/json',
    'Authorization': `Bearer ${token}`
  },
  body: JSON.stringify({
    name: 'Updated Name',
    role: 'manager'
  })
})
.then(res => res.json())
.then(user => console.log('Updated:', user));
```

**Delete User**
```javascript
fetch('http://localhost:8000/api/users/4', {
  method: 'DELETE',
  headers: { 'Authorization': `Bearer ${token}` }
})
.then(res => res.json())
.then(data => console.log(data.message));
```

## Error Handling

```javascript
fetch('http://localhost:8000/api/products', {
  headers: { 'Authorization': `Bearer ${token}` }
})
.then(async res => {
  if (!res.ok) {
    const error = await res.json();
    throw new Error(error.message || 'Request failed');
  }
  return res.json();
})
.then(products => console.log(products))
.catch(error => console.error('Error:', error.message));
```

## Response Codes

- `200` - Success
- `201` - Created
- `401` - Unauthorized (invalid/missing token)
- `403` - Forbidden (insufficient permissions)
- `404` - Not Found
- `422` - Validation Error
- `500` - Server Error

## Testing with Postman

1. Create a new collection
2. Add environment with `base_url` = `http://localhost:8000/api`
3. Add environment variable `token` for the auth token
4. Set Authorization header: `Bearer {{token}}`
5. Import all endpoints from this guide

## Rate Limiting

The API is rate-limited to 60 requests per minute per IP address. Exceeding this will result in a 429 response.

---

**Happy Coding! 🚀**
