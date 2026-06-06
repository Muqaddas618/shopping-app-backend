# Shopping App — Backend Setup Guide

## Requirements
- XAMPP (free): https://www.apachefriends.org/download.html
- Postman (free): https://www.postman.com/downloads/

---

## Step 1 — Install & Start XAMPP
1. Download and install XAMPP
2. Open XAMPP Control Panel
3. Start **Apache** and **MySQL**

---

## Step 2 — Place Backend Files
1. Open your XAMPP folder:
   - Windows: `C:\xampp\htdocs\`
   - Mac/Linux: `/opt/lampp/htdocs/`
2. Copy the entire `backend/` folder into `htdocs/`
3. Your path should be: `htdocs/backend/`

---

## Step 3 — Import the Database
1. Open browser → go to `http://localhost/phpmyadmin`
2. Click **Import** tab at the top
3. Click **Choose File** → select `backend/shopping_app.sql`
4. Click **Go**
5. You should see database `shopping_app` created with all tables and sample data

---

## Step 4 — Test the API (Postman)

### Base URL
```
http://localhost/backend/api/
```

### Test Endpoints (in this order):

**Register:**
- Method: POST
- URL: `http://localhost/backend/api/auth/register.php`
- Body (raw JSON):
```json
{ "name": "Ali Khan", "email": "ali@test.com", "password": "123456" }
```
- Expected: `{ "success": true, "data": { "token": "...", "user": {...} } }`

**Login:**
- Method: POST
- URL: `http://localhost/backend/api/auth/login.php`
- Body:
```json
{ "email": "ali@test.com", "password": "123456" }
```
- Copy the `token` from the response — you'll need it for protected routes

**Get Products:**
- Method: GET
- URL: `http://localhost/backend/api/products/read.php`
- No auth needed

**Get Categories:**
- Method: GET
- URL: `http://localhost/backend/api/categories/read.php`

**Add to Cart:** *(requires token)*
- Method: POST
- URL: `http://localhost/backend/api/cart/add.php`
- Headers: `Authorization: Bearer YOUR_TOKEN_HERE`
- Body:
```json
{ "product_id": 1, "quantity": 2 }
```

**View Cart:** *(requires token)*
- Method: GET
- URL: `http://localhost/backend/api/cart/view.php`
- Headers: `Authorization: Bearer YOUR_TOKEN_HERE`

**Place Order:** *(requires token)*
- Method: POST
- URL: `http://localhost/backend/api/orders/create.php`
- Headers: `Authorization: Bearer YOUR_TOKEN_HERE`
- Body:
```json
{ "address": "House 5, Street 3, Rawalpindi" }
```

**Order History:** *(requires token)*
- Method: GET
- URL: `http://localhost/backend/api/orders/history.php`
- Headers: `Authorization: Bearer YOUR_TOKEN_HERE`

---

## All API Endpoints Summary

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| POST | /auth/register.php | No | Register new user |
| POST | /auth/login.php | No | Login, returns JWT |
| GET | /products/read.php | No | All products (paginated) |
| GET | /products/read_one.php?id=1 | No | Single product |
| GET | /products/search.php?q=phone | No | Search products |
| GET | /products/featured.php | No | Featured products |
| GET | /categories/read.php | No | All categories |
| GET | /cart/view.php | Yes | View cart |
| POST | /cart/add.php | Yes | Add item to cart |
| PUT | /cart/update.php | Yes | Update item qty |
| DELETE | /cart/delete.php | Yes | Remove cart item |
| POST | /orders/create.php | Yes | Place order |
| GET | /orders/history.php | Yes | Order history |
| GET | /orders/detail.php?id=1 | Yes | Order details |

---

## Flutter Connection
In your Flutter app use:
- **Android Emulator:** `http://10.0.2.2/backend/api/`
- **Real Device (same WiFi):** `http://192.168.X.X/backend/api/` (your PC's local IP)

---

## Troubleshooting

**CORS error in Flutter?**
Every PHP file already has `setCorsHeaders()` called. Make sure Apache is running.

**"Database connection failed"?**
- Check XAMPP MySQL is started
- Open `config/database.php` and verify username is `root` and password is empty (XAMPP default)

**404 errors?**
- Make sure files are in `htdocs/backend/` not `htdocs/backend/backend/`
