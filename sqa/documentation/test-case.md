# Mini Ecommerce - Test Case

| ID | Module | Scenario | Test Type | Priority | Expected Result | Status |
|----|--------|----------|-----------|----------|----------------|--------|
| TC001 | Auth | Login valid | Positive | High | User berhasil login | Pass |
| TC002 | Product | Product list tampil | Functional | High | Product tampil | Pass |
| TC003 | Product | Search product | Functional | Medium | Product sesuai keyword | Pass |
| TC004 | Cart | Add to cart | Functional | High | Product masuk cart | Pass |
| TC005 | Cart | Quantity minus | Validation | High | Error validation tampil | Pass with note |
| TC006 | Cart | Remove cart item | Functional | Medium | Item terhapus | Pass |
| TC007 | Checkout | Checkout valid | Functional | High | Checkout berhasil | Pass |
| TC008 | Checkout | Checkout cart kosong | Negative | High | Error cart kosong | Pass |
| TC009 | Stock | Quantity melebihi stock | Validation | High | Error stock muncul | Pass |
| TC010 | Cart | Double click add to cart | Edge Case | Medium | Quantity tidak duplicate abnormal | Pass |