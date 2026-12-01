# Manual Test Plan

Run these tests after installing the database and creating an admin. Record the actual result and date; do not mark a test passed until you have performed it.

| ID | Test | Steps | Expected result | Actual result |
|---|---|---|---|---|
| T01 | Customer registration | Register with a new valid email and password of 8+ characters | Account created; password stored as hash | Not run |
| T02 | Duplicate email | Register again with same email | Friendly error; no duplicate user | Not run |
| T03 | Customer login | Sign in with correct customer credentials | Customer dashboard opens | Not run |
| T04 | Invalid login | Use incorrect password | Login rejected | Not run |
| T05 | Admin access control | Sign in as customer and open `/admin/index.php` | Access denied | Not run |
| T06 | Admin login | Sign in with admin credentials | Admin dashboard opens | Not run |
| T07 | Code generation | Admin creates product and a batch of 3 codes | Three random codes displayed once; hashes saved | Not run |
| T08 | Valid code | Customer redeems an unused generated code | Points credited once; code state becomes redeemed | Not run |
| T09 | Reuse code | Redeem the same code again | Rejected; no extra points; fraud log created | Not run |
| T10 | Invalid code | Enter a random code | Rejected; fraud log created | Not run |
| T11 | Rewards list | Open rewards page as customer | Active rewards and costs displayed | Not run |
| T12 | Insufficient balance | Try to redeem a reward costing more than balance | Redemption rejected; no stock/points changed | Not run |
| T13 | Valid reward | Redeem a reward with sufficient points | Points deducted and stock reduced once | Not run |
| T14 | Customer management | Admin deactivates customer | Customer cannot log in | Not run |
| T15 | CSRF | Submit a POST without valid token | Request rejected | Not run |
| T16 | Responsive UI | Open key pages at mobile viewport | Content remains usable without horizontal page overflow | Not run |
| T17 | About and FAQ | Open public pages | Page content loads from site_pages | Not run |
| T18 | Contact form | Submit valid support enquiry | Message appears in admin support inbox | Not run |
| T19 | Customer settings | Update name and phone | Profile values persist after refresh | Not run |
| T20 | Admin content editor | Change About/FAQ content | Public page reflects saved text | Not run |
| T21 | Admin website settings | Change site name/support details | Header and contact details reflect saved values | Not run |
| T22 | QR label output | Generate a product batch | QR labels encode generated one-time codes | Not run |
| T23 | QR camera scan | Scan a generated label on localhost/HTTPS | Code fills and is submitted for server verification | Not run |

## Test execution record
- Environment: [PHP version, MySQL version, browser]
- Date:
- Tester:
- Passed:
- Failed:
- Notes / screenshots:
