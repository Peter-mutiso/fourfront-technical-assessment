Laravel Money Tracker API
Overview

This is a backend-only Money Tracker API built with Laravel 12 and PHP 8.5.
The system allows users to manage multiple wallets (accounts) and track transactions (income and expenses).

Key features:

Create users

Create wallets for users

Add transactions (income/expense) to wallets

View user profile with all wallets and total balance

View individual wallet details with transactions and balance

Installation

Clone the repository

git clone <your-repo-url>
cd <project-folder>

Install dependencies

composer install

Set up environment

cp .env.example .env
php artisan key:generate

Update .env with your database connection (SQLite, MySQL, etc.).

Run migrations

php artisan migrate

Start server

php artisan serve

The API will run at http://127.0.0.1:8000.

API Endpoints
Users

Create User

POST /api/users
Content-Type: application/json

{
  "name": "Peter Mutiso",
  "email": "peter@example.com",
  "password": "password123"
}

Get User Profile

GET /api/users/{id}

Response:

{
  "user": "Peter Mutiso",
  "wallets": [
    {
      "id": 1,
      "name": "Personal Wallet",
      "balance": 1000
    }
  ],
  "total_balance": 1000
}
Wallets

Create Wallet

POST /api/wallets
Content-Type: application/json

{
  "user_id": 1,
  "name": "Business Wallet"
}

Get Wallet Details

GET /api/wallets/{id}

Response:

{
  "id": 1,
  "name": "Business Wallet",
  "user_id": 1,
  "balance": 500,
  "transactions": [
    {
      "id": 1,
      "wallet_id": 1,
      "type": "income",
      "amount": 500
    }
  ]
}
Transactions

Create Transaction

POST /api/transactions
Content-Type: application/json

{
  "wallet_id": 1,
  "type": "income",
  "amount": 200
}

Get Transactions of a Wallet

GET /api/wallets/{walletId}/transactions

Response:

{
  "wallet_id": 1,
  "wallet_name": "Business Wallet",
  "transactions": [
    {
      "id": 1,
      "wallet_id": 1,
      "type": "income",
      "amount": 200
    }
  ]
}
Validation Rules

User

name → required string

email → required, valid email, unique

password → required, minimum 6 characters

Wallet

user_id → required, must exist

name → required string

Transaction

wallet_id → required, must exist

type → required, must be income or expense

amount → required, numeric, positive

Database Structure

users → id, name, email, password, timestamps

wallets → id, user_id, name, timestamps

transactions → id, wallet_id, type, amount, timestamps

Relationships

User → hasMany Wallet

Wallet → belongsTo User

Wallet → hasMany Transaction

Transaction → belongsTo Wallet

Technologies Used

Laravel 12

PHP 8.5

SQLite (default, can use MySQL/PostgreSQL)

Postman for API testing

Testing

Use Postman or any API client to test endpoints. Example requests are provided above.

Commit History

Created user and wallet migrations

Added UserController with store & show methods

Implemented WalletController

Implemented TransactionController with validation

Added API routes and testing