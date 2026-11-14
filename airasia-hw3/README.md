## Use Case Traceability

The following table maps each HW3 use case to the PHP pages and database tables used to implement it.

| Use case                          | PHP page or pages | Database table | Test evidence |
|-----------|---|---|---|
| View a List of Gift Cards         | `card-list.php`   | `GIFTCARD` | Opened the gift card list and confirmed that seeded gift cards appeared. 
| View Details of One Gift Card     | `card-details.php` | `GIFTCARD` | Selected a gift card and confirmed that its individual details displayed correctly. 
| Add a Gift Card                   | `card-add.php`    | `GIFTCARD` | Submitted valid Gift Card data and confirmed the new record appeared on `card-list.php`. 
| Update a Gift Card                | `card-update.php`   | `GIFTCARD` | Updated an existing Gift Card and confirmed the changes appeared in its details. 
| Delete a Gift Card                | `card-delete.php` | `GIFTCARD` | Deleted a Gift Card and confirmed it no longer appeared in the gift card list. 