# Assumptions

1. **One code per physical box:** Every sellable box receives a unique random token. This makes purchase claims attributable to a single unit.
2. **No bill upload in the MVP:** The factory controls code placement and distribution, so possession of a valid unused box token is treated as proof of purchase. A real rollout should test packaging and retailer risks.
3. **One-time redemption:** A product code can award points only once, regardless of which customer submits it first.
4. **Points are product-defined:** Each product has a points-per-box value configured by an administrator. Customers cannot choose or modify the points amount.
5. **Two roles:** The MVP supports customer and admin roles. Factory staff roles and granular permissions are outside the first version.
6. **Customers self-register:** Public registration creates customer accounts only. Admin accounts are provisioned through the database seeder for local development; production admin provisioning must be restricted.
7. **Rewards are fixed-cost catalogue items:** An active reward has a name, description and points cost. Coupon fulfilment and discount validation at a retailer are not integrated yet.
8. **Code generation reveals raw tokens once:** The database stores token hashes, not raw tokens. The factory must securely transfer generated tokens into its QR/packaging process.
9. **Code is submitted manually in MVP:** The scan form accepts the QR token text. Camera scanning and QR image printing are future enhancements.
10. **MySQL is the target database:** The application uses Laravel migrations and database transactions, and the assignment setup assumes MySQL/MariaDB.
11. **Currency and factory identity are configurable later:** The demo uses generic sample products and does not assume a real factory or brand.
12. **No points expiry in MVP:** Earned points remain in the customer balance until redeemed. A production programme may need expiry rules and customer notices.
