# Mini Ecommerce System

Modern Mini Ecommerce application built using Laravel, Blade, Tailwind CSS, and MySQL.

This project was created as a personal portfolio project focused on Fullstack Development and Software Quality Assurance (SQA) practices including manual testing, API testing, bug analysis, and validation testing.

---

# Features

## Authentication
- Login
- Register
- Logout

## Product Management
- Product list
- Product detail page
- Product category filter
- Product search
- Pagination

## Shopping Cart
- Add to cart
- Update quantity
- Remove item
- Cart summary

## Checkout
- Dummy checkout system
- Order summary
- Automatic stock reduction
- Database transaction protection

## Validation & Protection
- Quantity cannot be negative
- Prevent invalid stock quantity
- Cart cannot checkout when empty
- Double click add-to-cart protection

## API
- GET /api/products
- GET /api/cart
- POST /api/cart

---

# Technologies Used

- Laravel
- Blade
- Tailwind CSS
- MySQL
- JavaScript
- Postman

---

# Software Quality Assurance (SQA)

This project includes QA documentation and testing process such as:

- Manual Testing
- Functional Testing
- Validation Testing
- Edge Case Testing
- API Testing
- Bug Reporting
- Screenshot Evidence Documentation

---

# Testing Documentation

Documentation is available inside the `sqa/documentation` directory.

**Includes:**
- `test-case.md`
- `bug-report.md`
- `api-testing.md`

### Screenshots
Project screenshots are available inside: `/sqa/documentation/Screenshots`

**Includes:**
- Product list
- Shopping cart
- Checkout page
- Validation testing
- API testing evidence

### API Testing
Postman collection is available inside: `/postman`

---

# Installation

To run this project locally, follow these steps:

```bash
git clone <repository-url>
cd mini-ecommerce
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

---

# QA Testing Highlights

Some testing scenarios performed in this project:
- Product search testing
- Cart functionality testing
- Checkout flow testing
- Quantity validation testing
- Stock validation testing
- Double-click add-to-cart testing
- API validation testing
- Edge case testing

---

# Learning Outcome

Through this project I learned:
- Ecommerce transaction flow
- Cart and checkout logic
- Database transaction handling
- API development and testing
- Validation and edge case testing
- Bug analysis and QA documentation workflow

---

# Author

Personal portfolio project created for learning Fullstack Development and Software Quality Assurance (SQA).
