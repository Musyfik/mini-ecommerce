# API Testing Documentation

| ID | Endpoint | Method | Scenario | Expected Status | Result |
|----|----------|--------|----------|----------------|--------|
| API001 | /api/products | GET | Get product list | 200 OK | Pass |
| API002 | /api/cart | GET | Get user cart items | 200 OK | Pass |
| API003 | /api/cart | POST | Add product valid (Positive) | 201 Created | Pass |
| API004 | /api/cart | POST | Add with qty minus (Negative) | 422 Validation Error | Pass |
| API005 | /api/cart | POST | Add with invalid product id (Negative) | 422 Validation Error | Pass |
| API006 | /api/cart | POST | Add with qty kosong (Negative) | 422 Validation Error | Pass |
