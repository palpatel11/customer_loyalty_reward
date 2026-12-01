# Assumptions and Design Decisions

1. **Product and purchase proof:** Each physical box contains one factory-generated, unpredictable reward code under a scratch panel or inside the packaging. A customer enters the code after buying the box. Possession of a valid unused code is the initial proof-of-purchase signal. This is suitable for a prototype; a production deployment should integrate retailer POS receipts or validate purchase receipts to reduce resale/photographing risks.
2. **One code, one redemption:** Every code is unique and may be redeemed once. The database stores a SHA-256 hash, not the plaintext code. The admin sees the plaintext only immediately after generation and must securely provide it to packaging.
3. **Code format:** Codes are 12 random hexadecimal characters displayed in groups of four. They are case-insensitive and entered with hyphens.
4. **Points:** Each product has a configured fixed number of points per box. The admin chooses the value when generating a product batch. No purchase-price conversion is assumed.
5. **Customer identity:** Customers register with name, email and optional phone. Email is unique. Email ownership verification is outside this prototype.
6. **Rewards:** The factory admin creates rewards with a points cost and stock count. A successful redemption deducts points and decrements stock in one database transaction.
7. **Reward fulfilment:** Redemptions are recorded as approved. The customer contacts the factory to collect the physical voucher/gift; shipping and fulfilment integration are out of scope.
8. **Admin provisioning:** The first administrator is created through the one-time `install.php` setup page. The owner must delete that file after creating the account.
9. **Fraud monitoring:** Unknown, malformed, revoked or already-used codes create a fraud log entry. Admins can review recent events. IP/device fingerprinting, rate limiting, alerts and automated account blocking are future enhancements.
10. **Roles:** There are two roles: customer and admin. Only admins can access management pages.
11. **Technology:** PHP with PDO and MySQL is selected because the project is intended to run locally in XAMPP and is straightforward to demonstrate and explain.
12. **Deployment:** The initial target is local XAMPP. A public deployment URL is unavailable until the project is deployed to a PHP/MySQL host.
13. **Currency and geography:** Sample rewards use rupee voucher descriptions, but voucher fulfilment/value is determined by the factory owner.
14. **Data retention:** Customer and transaction records are retained for audit purposes. A production system should publish a privacy policy and retention schedule.

15. **Website content:** About and FAQ text is editable by admins; default copy is demonstration text and must be replaced with verified factory policies.
16. **Customer support:** Contact form submissions are stored in a support inbox for admins. Email notifications and live chat are not configured.
17. **QR handling:** Admin-generated product codes can be rendered as QR labels in the browser using a CDN library. Customers can scan with a camera on localhost/HTTPS when the browser permits; manual entry is a fallback. The QR contains the same one-time code and does not itself prove a retail transaction.
18. **Customer experiences:** No fabricated customer testimonials or real-world usage claims are included. The factory must collect genuine customer feedback and obtain consent before publishing testimonials.

19. **Illustrative experiences:** The home page uses fictional example journeys labelled as illustrative, not as verified customer reviews. Real testimonials may be published only after the factory obtains genuine feedback and explicit consent.
20. **Account settings:** Customers may update their display name, phone number and password after confirming the current password. Email changes and account recovery are out of scope.
21. **Concurrent reward claims:** The customer row is locked during reward redemption so simultaneous requests for one account cannot spend the same points balance twice.
