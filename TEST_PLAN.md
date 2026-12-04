# Manual Test Plan

Run `php artisan migrate:fresh --seed` in a disposable local database before testing.

| ID | Test | Expected result | Result |
|---|---|---|---|
| T01 | Register a customer with valid details | Customer account created and logged in | To run |
| T02 | Register using an existing email | Validation rejects duplicate email | To run |
| T03 | Login with invalid password | Login rejected | To run |
| T04 | Customer opens admin URL | Access denied | To run |
| T05 | Admin adds product with valid SKU | Product saved | To run |
| T06 | Admin adds duplicate SKU | Validation rejects duplicate | To run |
| T07 | Admin generates unique product codes | Tokens displayed once; hashes stored | To run |
| T08 | Customer submits unknown code | No points awarded | To run |
| T09 | Customer submits valid unused code | Code redeemed and correct points awarded | To run |
| T10 | Customer submits same code again | Duplicate rejected; no extra points | To run |
| T11 | Customer redeems reward with enough points | Balance decreases and ledger entry created | To run |
| T12 | Customer redeems reward without enough points | Redemption rejected | To run |
| T13 | Submit scan form repeatedly | Throttle limits excessive requests | To run |

Record actual outcomes, screenshots and any defects discovered before submitting the assignment.
