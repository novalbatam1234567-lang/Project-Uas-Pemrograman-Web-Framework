# Caffe O POS API Documentation

## Overview
This is the RESTful API documentation for the Caffe O Point of Sale system. The API provides endpoints for managing products, categories, customers, sales, and authentication.

## Base URL
```
http://localhost:8000/api
```

## Authentication
The API uses Laravel Sanctum for authentication. Most endpoints require authentication via Bearer token.

### Authentication Flow
1. Register a new user or login with existing credentials
2. Receive a Bearer token in the response
3. Include the token in the Authorization header for protected routes:
   ```
   Authorization: Bearer {token}
   ```

---

## Endpoints

### Authentication

#### Register
Create a new user account.

**Endpoint:** `POST /api/register`

**Request Body:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

**Response (201):**
```json
{
  "success": true,
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "created_at": "2024-01-01T00:00:00.000000Z",
      "updated_at": "2024-01-01T00:00:00.000000Z"
    },
    "token": "1|abc123xyz..."
  },
  "message": "User registered successfully"
}
```

#### Login
Authenticate with existing credentials.

**Endpoint:** `POST /api/login`

**Request Body:**
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

**Response (200):**
```json
{
  "success": true,
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "created_at": "2024-01-01T00:00:00.000000Z",
      "updated_at": "2024-01-01T00:00:00.000000Z"
    },
    "token": "1|abc123xyz..."
  },
  "message": "Login successful"
}
```

#### Logout
Logout the authenticated user.

**Endpoint:** `POST /api/logout`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Logout successful"
}
```

#### Get Current User
Get the currently authenticated user's information.

**Endpoint:** `GET /api/me`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z"
  }
}
```

---

### Products

#### Get All Products
Retrieve a paginated list of products.

**Endpoint:** `GET /api/products`

**Query Parameters:**
- `category_id` (optional) - Filter by category ID
- `search` (optional) - Search by product name
- `is_active` (optional) - Filter by active status (true/false)
- `per_page` (optional) - Items per page (default: 15)

**Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "category_id": 1,
      "category": {
        "id": 1,
        "name": "Food",
        "slug": "food",
        "icon": "utensils"
      },
      "name": "Nasi Goreng",
      "slug": "nasi-goreng",
      "description": "Fried rice with vegetables",
      "image": "https://example.com/image.jpg",
      "price": 25000,
      "cost_price": 15000,
      "stock": 50,
      "min_stock": 10,
      "max_stock": 100,
      "sku": "NG001",
      "barcode": "1234567890",
      "is_active": true,
      "created_at": "2024-01-01T00:00:00.000000Z",
      "updated_at": "2024-01-01T00:00:00.000000Z"
    }
  ],
  "meta": {
    "current_page": 1,
    "per_page": 15,
    "total": 100,
    "last_page": 7
  }
}
```

#### Get Single Product
Retrieve details of a specific product.

**Endpoint:** `GET /api/products/{id}`

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "category_id": 1,
    "category": {
      "id": 1,
      "name": "Food",
      "slug": "food",
      "icon": "utensils"
    },
    "name": "Nasi Goreng",
    "slug": "nasi-goreng",
    "description": "Fried rice with vegetables",
    "image": "https://example.com/image.jpg",
    "price": 25000,
    "cost_price": 15000,
    "stock": 50,
    "min_stock": 10,
    "max_stock": 100,
    "sku": "NG001",
    "barcode": "1234567890",
    "is_active": true,
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z"
  }
}
```

#### Create Product
Create a new product (requires authentication).

**Endpoint:** `POST /api/products`

**Headers:**
```
Authorization: Bearer {token}
```

**Request Body:**
```json
{
  "category_id": 1,
  "name": "Nasi Goreng",
  "slug": "nasi-goreng",
  "description": "Fried rice with vegetables",
  "image": "https://example.com/image.jpg",
  "price": 25000,
  "cost_price": 15000,
  "stock": 50,
  "min_stock": 10,
  "max_stock": 100,
  "sku": "NG001",
  "barcode": "1234567890",
  "is_active": true
}
```

**Response (201):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "category_id": 1,
    "category": {
      "id": 1,
      "name": "Food",
      "slug": "food",
      "icon": "utensils"
    },
    "name": "Nasi Goreng",
    "slug": "nasi-goreng",
    "description": "Fried rice with vegetables",
    "image": "https://example.com/image.jpg",
    "price": 25000,
    "cost_price": 15000,
    "stock": 50,
    "min_stock": 10,
    "max_stock": 100,
    "sku": "NG001",
    "barcode": "1234567890",
    "is_active": true,
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z"
  },
  "message": "Product created successfully"
}
```

#### Update Product
Update an existing product (requires authentication).

**Endpoint:** `PUT /api/products/{id}`

**Headers:**
```
Authorization: Bearer {token}
```

**Request Body:**
```json
{
  "name": "Nasi Goreng Spesial",
  "price": 30000,
  "stock": 60
}
```

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "category_id": 1,
    "category": {
      "id": 1,
      "name": "Food",
      "slug": "food",
      "icon": "utensils"
    },
    "name": "Nasi Goreng Spesial",
    "slug": "nasi-goreng",
    "description": "Fried rice with vegetables",
    "image": "https://example.com/image.jpg",
    "price": 30000,
    "cost_price": 15000,
    "stock": 60,
    "min_stock": 10,
    "max_stock": 100,
    "sku": "NG001",
    "barcode": "1234567890",
    "is_active": true,
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z"
  },
  "message": "Product updated successfully"
}
```

#### Delete Product
Delete a product (requires authentication).

**Endpoint:** `DELETE /api/products/{id}`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Product deleted successfully"
}
```

#### Update Product Stock
Update product stock (requires authentication).

**Endpoint:** `POST /api/products/{id}/stock`

**Headers:**
```
Authorization: Bearer {token}
```

**Request Body:**
```json
{
  "quantity": 10,
  "operation": "add"
}
```

**Operations:**
- `add` - Add quantity to current stock
- `subtract` - Subtract quantity from current stock
- `set` - Set stock to specific quantity

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "category_id": 1,
    "category": {
      "id": 1,
      "name": "Food",
      "slug": "food",
      "icon": "utensils"
    },
    "name": "Nasi Goreng",
    "slug": "nasi-goreng",
    "description": "Fried rice with vegetables",
    "image": "https://example.com/image.jpg",
    "price": 25000,
    "cost_price": 15000,
    "stock": 60,
    "min_stock": 10,
    "max_stock": 100,
    "sku": "NG001",
    "barcode": "1234567890",
    "is_active": true,
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z"
  },
  "message": "Stock updated successfully"
}
```

---

### Categories

#### Get All Categories
Retrieve all categories with their products.

**Endpoint:** `GET /api/categories`

**Query Parameters:**
- `is_active` (optional) - Filter by active status (true/false)

**Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Food",
      "slug": "food",
      "icon": "utensils",
      "order": 1,
      "is_active": true,
      "products": [
        {
          "id": 1,
          "name": "Nasi Goreng",
          "slug": "nasi-goreng",
          "description": "Fried rice with vegetables",
          "image": "https://example.com/image.jpg",
          "price": 25000,
          "cost_price": 15000,
          "stock": 50,
          "min_stock": 10,
          "max_stock": 100,
          "sku": "NG001",
          "barcode": "1234567890",
          "is_active": true,
          "created_at": "2024-01-01T00:00:00.000000Z",
          "updated_at": "2024-01-01T00:00:00.000000Z"
        }
      ],
      "products_count": 10,
      "created_at": "2024-01-01T00:00:00.000000Z",
      "updated_at": "2024-01-01T00:00:00.000000Z"
    }
  ]
}
```

#### Get Single Category
Retrieve details of a specific category.

**Endpoint:** `GET /api/categories/{id}`

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Food",
    "slug": "food",
    "icon": "utensils",
    "order": 1,
    "is_active": true,
    "products": [
      {
        "id": 1,
        "name": "Nasi Goreng",
        "slug": "nasi-goreng",
        "description": "Fried rice with vegetables",
        "image": "https://example.com/image.jpg",
        "price": 25000,
        "cost_price": 15000,
        "stock": 50,
        "min_stock": 10,
        "max_stock": 100,
        "sku": "NG001",
        "barcode": "1234567890",
        "is_active": true,
        "created_at": "2024-01-01T00:00:00.000000Z",
        "updated_at": "2024-01-01T00:00:00.000000Z"
      }
    ],
    "products_count": 10,
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z"
  }
}
```

#### Create Category
Create a new category (requires authentication).

**Endpoint:** `POST /api/categories`

**Headers:**
```
Authorization: Bearer {token}
```

**Request Body:**
```json
{
  "name": "Food",
  "slug": "food",
  "icon": "utensils",
  "order": 1,
  "is_active": true
}
```

**Response (201):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Food",
    "slug": "food",
    "icon": "utensils",
    "order": 1,
    "is_active": true,
    "products": [],
    "products_count": 0,
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z"
  },
  "message": "Category created successfully"
}
```

#### Update Category
Update an existing category (requires authentication).

**Endpoint:** `PUT /api/categories/{id}`

**Headers:**
```
Authorization: Bearer {token}
```

**Request Body:**
```json
{
  "name": "Food & Beverages",
  "order": 2
}
```

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Food & Beverages",
    "slug": "food",
    "icon": "utensils",
    "order": 2,
    "is_active": true,
    "products": [],
    "products_count": 0,
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z"
  },
  "message": "Category updated successfully"
}
```

#### Delete Category
Delete a category (requires authentication).

**Endpoint:** `DELETE /api/categories/{id}`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Category deleted successfully"
}
```

---

### Customers

#### Get All Customers
Retrieve a paginated list of customers.

**Endpoint:** `GET /api/customers`

**Headers:**
```
Authorization: Bearer {token}
```

**Query Parameters:**
- `search` (optional) - Search by name, phone, or email
- `per_page` (optional) - Items per page (default: 15)

**Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "John Doe",
      "phone": "08123456789",
      "email": "john@example.com",
      "address": "Jl. Example No. 123",
      "points": 100,
      "sales": [],
      "sales_count": 5,
      "total_spent": 500000,
      "created_at": "2024-01-01T00:00:00.000000Z",
      "updated_at": "2024-01-01T00:00:00.000000Z"
    }
  ],
  "meta": {
    "current_page": 1,
    "per_page": 15,
    "total": 50,
    "last_page": 4
  }
}
```

#### Get Single Customer
Retrieve details of a specific customer.

**Endpoint:** `GET /api/customers/{id}`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "John Doe",
    "phone": "08123456789",
    "email": "john@example.com",
    "address": "Jl. Example No. 123",
    "points": 100,
    "sales": [],
    "sales_count": 5,
    "total_spent": 500000,
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z"
  }
}
```

#### Create Customer
Create a new customer (requires authentication).

**Endpoint:** `POST /api/customers`

**Headers:**
```
Authorization: Bearer {token}
```

**Request Body:**
```json
{
  "name": "John Doe",
  "phone": "08123456789",
  "email": "john@example.com",
  "address": "Jl. Example No. 123",
  "points": 0
}
```

**Response (201):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "John Doe",
    "phone": "08123456789",
    "email": "john@example.com",
    "address": "Jl. Example No. 123",
    "points": 0,
    "sales": [],
    "sales_count": 0,
    "total_spent": 0,
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z"
  },
  "message": "Customer created successfully"
}
```

#### Update Customer
Update an existing customer (requires authentication).

**Endpoint:** `PUT /api/customers/{id}`

**Headers:**
```
Authorization: Bearer {token}
```

**Request Body:**
```json
{
  "name": "John Smith",
  "phone": "08198765432"
}
```

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "John Smith",
    "phone": "08198765432",
    "email": "john@example.com",
    "address": "Jl. Example No. 123",
    "points": 0,
    "sales": [],
    "sales_count": 0,
    "total_spent": 0,
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z"
  },
  "message": "Customer updated successfully"
}
```

#### Delete Customer
Delete a customer (requires authentication).

**Endpoint:** `DELETE /api/customers/{id}`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Customer deleted successfully"
}
```

#### Add Customer Points
Add loyalty points to a customer (requires authentication).

**Endpoint:** `POST /api/customers/{id}/points`

**Headers:**
```
Authorization: Bearer {token}
```

**Request Body:**
```json
{
  "points": 50
}
```

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "John Doe",
    "phone": "08123456789",
    "email": "john@example.com",
    "address": "Jl. Example No. 123",
    "points": 150,
    "sales": [],
    "sales_count": 0,
    "total_spent": 0,
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z"
  },
  "message": "Points added successfully"
}
```

---

### Sales

#### Get All Sales
Retrieve a paginated list of sales.

**Endpoint:** `GET /api/sales`

**Headers:**
```
Authorization: Bearer {token}
```

**Query Parameters:**
- `customer_id` (optional) - Filter by customer ID
- `status` (optional) - Filter by status (pending, completed, cancelled)
- `date_from` (optional) - Filter sales from this date (YYYY-MM-DD)
- `date_to` (optional) - Filter sales until this date (YYYY-MM-DD)
- `per_page` (optional) - Items per page (default: 15)

**Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "invoice_number": "INV-20240101-0001",
      "customer_id": 1,
      "customer": {
        "id": 1,
        "name": "John Doe",
        "phone": "08123456789"
      },
      "customer_name": "John Doe",
      "customer_phone": "08123456789",
      "user_id": 1,
      "user": {
        "id": 1,
        "name": "Cashier"
      },
      "order_type": "dine_in",
      "subtotal": 50000,
      "discount": 0,
      "tax": 5000,
      "service_charge": 2500,
      "take_away_fee": 0,
      "total": 57500,
      "payment_method": "cash",
      "paid_amount": 60000,
      "change_amount": 2500,
      "status": "completed",
      "notes": null,
      "sale_items": [
        {
          "id": 1,
          "product_id": 1,
          "product": {
            "id": 1,
            "name": "Nasi Goreng",
            "image": "https://example.com/image.jpg"
          },
          "product_name": "Nasi Goreng",
          "price": 25000,
          "quantity": 2,
          "subtotal": 50000,
          "notes": null
        }
      ],
      "created_at": "2024-01-01T00:00:00.000000Z",
      "updated_at": "2024-01-01T00:00:00.000000Z"
    }
  ],
  "meta": {
    "current_page": 1,
    "per_page": 15,
    "total": 100,
    "last_page": 7
  }
}
```

#### Get Single Sale
Retrieve details of a specific sale.

**Endpoint:** `GET /api/sales/{id}`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "invoice_number": "INV-20240101-0001",
    "customer_id": 1,
    "customer": {
      "id": 1,
      "name": "John Doe",
      "phone": "08123456789"
    },
    "customer_name": "John Doe",
    "customer_phone": "08123456789",
    "user_id": 1,
    "user": {
      "id": 1,
      "name": "Cashier"
    },
    "order_type": "dine_in",
    "subtotal": 50000,
    "discount": 0,
    "tax": 5000,
    "service_charge": 2500,
    "take_away_fee": 0,
    "total": 57500,
    "payment_method": "cash",
    "paid_amount": 60000,
    "change_amount": 2500,
    "status": "completed",
    "notes": null,
    "sale_items": [
      {
        "id": 1,
        "product_id": 1,
        "product": {
          "id": 1,
          "name": "Nasi Goreng",
          "image": "https://example.com/image.jpg"
        },
        "product_name": "Nasi Goreng",
        "price": 25000,
        "quantity": 2,
        "subtotal": 50000,
        "notes": null
      }
    ],
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z"
  }
}
```

#### Create Sale
Create a new sale (requires authentication).

**Endpoint:** `POST /api/sales`

**Headers:**
```
Authorization: Bearer {token}
```

**Request Body:**
```json
{
  "customer_id": 1,
  "customer_name": "John Doe",
  "customer_phone": "08123456789",
  "order_type": "dine_in",
  "items": [
    {
      "product_id": 1,
      "quantity": 2,
      "price": 25000,
      "notes": "Extra spicy"
    }
  ],
  "discount": 0,
  "tax": 5000,
  "service_charge": 2500,
  "take_away_fee": 0,
  "payment_method": "cash",
  "paid_amount": 60000,
  "notes": "Customer request"
}
```

**Response (201):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "invoice_number": "INV-20240101-0001",
    "customer_id": 1,
    "customer": {
      "id": 1,
      "name": "John Doe",
      "phone": "08123456789"
    },
    "customer_name": "John Doe",
    "customer_phone": "08123456789",
    "user_id": 1,
    "user": {
      "id": 1,
      "name": "Cashier"
    },
    "order_type": "dine_in",
    "subtotal": 50000,
    "discount": 0,
    "tax": 5000,
    "service_charge": 2500,
    "take_away_fee": 0,
    "total": 57500,
    "payment_method": "cash",
    "paid_amount": 60000,
    "change_amount": 2500,
    "status": "completed",
    "notes": "Customer request",
    "sale_items": [
      {
        "id": 1,
        "product_id": 1,
        "product": {
          "id": 1,
          "name": "Nasi Goreng",
          "image": "https://example.com/image.jpg"
        },
        "product_name": "Nasi Goreng",
        "price": 25000,
        "quantity": 2,
        "subtotal": 50000,
        "notes": "Extra spicy"
      }
    ],
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z"
  },
  "message": "Sale created successfully"
}
```

#### Update Sale
Update an existing sale (requires authentication).

**Endpoint:** `PUT /api/sales/{id}`

**Headers:**
```
Authorization: Bearer {token}
```

**Request Body:**
```json
{
  "status": "cancelled",
  "notes": "Customer cancelled order"
}
```

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "invoice_number": "INV-20240101-0001",
    "customer_id": 1,
    "customer": {
      "id": 1,
      "name": "John Doe",
      "phone": "08123456789"
    },
    "customer_name": "John Doe",
    "customer_phone": "08123456789",
    "user_id": 1,
    "user": {
      "id": 1,
      "name": "Cashier"
    },
    "order_type": "dine_in",
    "subtotal": 50000,
    "discount": 0,
    "tax": 5000,
    "service_charge": 2500,
    "take_away_fee": 0,
    "total": 57500,
    "payment_method": "cash",
    "paid_amount": 60000,
    "change_amount": 2500,
    "status": "cancelled",
    "notes": "Customer cancelled order",
    "sale_items": [
      {
        "id": 1,
        "product_id": 1,
        "product": {
          "id": 1,
          "name": "Nasi Goreng",
          "image": "https://example.com/image.jpg"
        },
        "product_name": "Nasi Goreng",
        "price": 25000,
        "quantity": 2,
        "subtotal": 50000,
        "notes": "Extra spicy"
      }
    ],
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z"
  },
  "message": "Sale updated successfully"
}
```

#### Delete Sale
Delete a sale (requires authentication).

**Endpoint:** `DELETE /api/sales/{id}`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Sale deleted successfully"
}
```

#### Get Sales Statistics
Get sales statistics and analytics (requires authentication).

**Endpoint:** `GET /api/sales/stats`

**Headers:**
```
Authorization: Bearer {token}
```

**Query Parameters:**
- `date_from` (optional) - Filter stats from this date (YYYY-MM-DD)
- `date_to` (optional) - Filter stats until this date (YYYY-MM-DD)

**Response (200):**
```json
{
  "success": true,
  "data": {
    "total_sales": 100,
    "total_revenue": 5750000,
    "total_discount": 0,
    "average_order_value": 57500,
    "sales_by_payment_method": {
      "cash": {
        "count": 60,
        "total": 3450000
      },
      "debit": {
        "count": 25,
        "total": 1437500
      },
      "credit": {
        "count": 10,
        "total": 575000
      },
      "transfer": {
        "count": 5,
        "total": 287500
      }
    },
    "sales_by_order_type": {
      "dine_in": {
        "count": 70,
        "total": 4025000
      },
      "take_away": {
        "count": 30,
        "total": 1725000
      }
    }
  }
}
```

---

## Error Responses

All endpoints return error responses in the following format:

```json
{
  "success": false,
  "message": "Error message here"
}
```

### Common HTTP Status Codes
- `200` - Success
- `201` - Created
- `401` - Unauthorized (authentication required or invalid token)
- `404` - Not Found
- `422` - Validation Error
- `500` - Internal Server Error

### Validation Error Example
```json
{
  "success": false,
  "message": "The given data was invalid.",
  "errors": {
    "email": [
      "The email field is required."
    ],
    "password": [
      "The password must be at least 8 characters."
    ]
  }
}
```

---

## Setup Instructions

### Prerequisites
- PHP 8.1 or higher
- Composer
- MySQL or SQLite database
- Laravel 11.x

### Installation Steps

1. **Install Dependencies**
   ```bash
   composer install
   ```

2. **Install Laravel Sanctum**
   ```bash
   composer require laravel/sanctum
   php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
   ```

3. **Configure Environment**
   ```bash
   cp .env.example .env
   ```
   Edit `.env` file with your database credentials.

4. **Run Migrations**
   ```bash
   php artisan migrate
   ```

5. **Seed Database (Optional)**
   ```bash
   php artisan db:seed
   ```

6. **Start Development Server**
   ```bash
   php artisan serve
   ```

The API will be available at `http://localhost:8000/api`

---

## Testing the API

You can test the API using tools like:
- Postman
- Insomnia
- cURL
- Thunder Client (VS Code extension)

### Example cURL Commands

**Register:**
```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{"name":"John Doe","email":"john@example.com","password":"password123","password_confirmation":"password123"}'
```

**Login:**
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"john@example.com","password":"password123"}'
```

**Get Products (with token):**
```bash
curl -X GET http://localhost:8000/api/products \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

---

## Support

For issues or questions, please contact the development team.
