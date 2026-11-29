## Use Case Traceability

The following table maps each HW3 use case to the PHP pages and database tables used to implement it.

| Use case                          | PHP page or pages | Database table | Test evidence |
|-----------|---|---|---|
| View a List of Gift Cards         | `card-list.php`   | `GIFTCARD` | Opened the gift card list and confirmed that seeded gift cards appeared. 
| View Details of One Gift Card     | `card-details.php` | `GIFTCARD` | Selected a gift card and confirmed that its individual details displayed correctly. 
| Add a Gift Card                   | `card-add.php`    | `GIFTCARD` | Submitted valid Gift Card data and confirmed the new record appeared on `card-list.php`. 
| Add a Customer                    | `cust-add.php`    | `USER`, `ACCOUNT` | Admin-only form validates a unique username, stores a password hash, and creates a Standard account with zero points. |
| View Customer Profile and Points  | `customer-profile.php` | `USER`, `ACCOUNT` | Customer-only view reads the signed-in user's account points from the linked account. |
| Redeem a Gift Card                | `redeem.php`, `process-redemption.php` | `USER`, `ACCOUNT`, `GIFTCARD`, `REDEMPTION` | Authenticated users confirm a gift card redemption; point deduction and redemption history are committed together. |
| Update a Gift Card                | `card-update.php`   | `GIFTCARD` | Updated an existing Gift Card and confirmed the changes appeared in its details. 
| Delete a Gift Card                | `card-delete.php` | `GIFTCARD` | Deleted a Gift Card and confirmed it no longer appeared in the gift card list. 
| Log in to the system	            | login.php, authenticate.php |	USER	| Successful login with the required Admin and Customer accounts
Log out of the system	            | logout.php | 	Session only	| User is returned to the Login page and cannot reopen a protected page
Add a new customer	                | cust-add.php	| USER, ACCOUNT if required	| New customer can be created with a hashed password
View customer profile and points	| customer-profile.php	| USER, ACCOUNT	| Customer sees only their own account information
Redeem a Gift Card	                | redeem.php, process-redemption.php   |	ACCOUNT, GIFTCARD, REDEMPTION	| Successful redemption inserts a record and reduces points