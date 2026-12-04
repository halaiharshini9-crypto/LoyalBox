# AI Usage Log

> Complete this file honestly as you work. The entries below are suggested prompts and review checkpoints for this starter implementation. Do not claim an AI mistake occurred unless you actually observed it and corrected it.

## Key prompts / interactions
1. "Design a customer loyalty rewards system for a factory that sells boxed physical products. Identify user roles and workflows."
2. "Propose a normalized Laravel/MySQL schema for customers, products, unique product codes, redemptions and reward transactions."
3. "Create Laravel registration and login flows with customer-only public registration."
4. "Implement admin-only product and unique code management."
5. "Implement one-time product code redemption using a database transaction and row locking."
6. "Review whether a customer can manipulate the points awarded by changing browser input."
7. "Create customer reward balance, transaction history and reward redemption pages."
8. "Create a responsive premium SaaS interface with separate customer and admin navigation."

## Required AI error review — fill after testing
The assignment requires at least two real cases where AI was wrong, how you noticed, and how you fixed them. Use this template only after observing a real issue:

### Error case 1
- AI output:
- What was wrong:
- How I noticed (test, error message, or code review):
- Correction made:
- Retest result:

### Error case 2
- AI output:
- What was wrong:
- How I noticed (test, error message, or code review):
- Correction made:
- Retest result:

## Human review checklist
- [ ] I reviewed every migration and relationship.
- [ ] I tested customer registration and login.
- [ ] I confirmed public registration cannot create an admin.
- [ ] I tested an invalid product code.
- [ ] I tested a valid product code.
- [ ] I tried to redeem the same code twice.
- [ ] I tested reward redemption with insufficient points.
- [ ] I checked admin pages while logged in as a customer.
- [ ] I recorded two actual AI errors and their corrections.
