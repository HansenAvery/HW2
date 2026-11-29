-- Password values are hashes generated with PHP password_hash(..., PASSWORD_DEFAULT).
INSERT INTO USER (userName, password, firstName, lastName, role)
VALUES
    ('bsmith', '$2y$12$5lokx9NLj2aZXs0rAyE/DefLZjXkQ.BFGO/EX888xemkaMESIwGiO', 'Bob', 'Smith', 'Admin'),
    ('pjones', '$2y$12$IFf6shMP7Qp1gCiFs3oPcuYRIm14lt7d4U/dcNdivpJ3O9evjq.Q2', 'Paul', 'Jones', 'Customer');

INSERT INTO ACCOUNT (userId, accountType, points)
VALUES
    (1, 'Standard', 12000),
    (2, 'Premium', 25000);

INSERT INTO GIFTCARD (cardName, cardType, cardValue, points)
VALUES
    ('Amazon Gift Card $10', 'Shopping', 10.00, 1000),
    ('Amazon Gift Card $25', 'Shopping', 25.00, 2500),
    ('Amazon Gift Card $50', 'Shopping', 50.00, 5000),
    ('Walmart Gift Card $10', 'Shopping', 10.00, 1100),
    ('Walmart Gift Card $25', 'Shopping', 25.00, 2600),
    ('Target Gift Card $10', 'Shopping', 10.00, 1050),
    ('Target Gift Card $25', 'Shopping', 25.00, 2550),
    ('Starbucks Gift Card $5', 'Food & Beverage', 5.00, 550),
    ('Starbucks Gift Card $10', 'Food & Beverage', 10.00, 1050),
    ('McDonald''s Gift Card $10', 'Food & Beverage', 10.00, 1000),
    ('Uber Gift Card $15', 'Transportation', 15.00, 1600),
    ('Uber Gift Card $25', 'Transportation', 25.00, 2600),
    ('Airbnb Gift Card $25', 'Travel', 25.00, 2700),
    ('Airbnb Gift Card $50', 'Travel', 50.00, 5300),
    ('Netflix Gift Card $15', 'Entertainment', 15.00, 1550),
    ('Netflix Gift Card $30', 'Entertainment', 30.00, 3100),
    ('Spotify Gift Card $10', 'Entertainment', 10.00, 1050),
    ('PlayStation Store Gift Card $20', 'Gaming', 20.00, 2100),
    ('Xbox Gift Card $25', 'Gaming', 25.00, 2600),
    ('Apple Gift Card $50', 'Electronics', 50.00, 5200);