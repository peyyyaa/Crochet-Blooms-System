-- ============================================================
--  CROCHET BLOOMS ORDER MANAGEMENT SYSTEM
--  MySQL / phpMyAdmin Queries
--  CCE104L Information Management – Final Project
-- ============================================================
--  Members:
--    Hannah Faye Bayno | Lord Zedric Cabuyoc
--    Geridyz Fermin    | Keith Alexander Vallente
-- ============================================================


SET FOREIGN_KEY_CHECKS = 0;

-- ============================================================
-- SECTION 0 – DATABASE CREATION
-- ============================================================

CREATE DATABASE IF NOT EXISTS crochet_blooms_db;
USE crochet_blooms_db;


-- ============================================================
-- SECTION 1 – TABLE CREATION
-- ============================================================

-- -----------------------------------------------
-- TABLE 1: Admin
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS Admin (
    Admin_ID        INT(6)          NOT NULL AUTO_INCREMENT,
    Admin_Name      VARCHAR(15)     NOT NULL,
    Admin_Role      VARCHAR(10)     NOT NULL,
    PRIMARY KEY (Admin_ID)
);

-- -----------------------------------------------
-- TABLE 2: Customer
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS Customer (
    Customer_ID     INT(6)          NOT NULL AUTO_INCREMENT,
    Customer_Name   VARCHAR(15)     NOT NULL,
    Customer_Address VARCHAR(100)   NOT NULL,
    Customer_Phone  INT(11)         NOT NULL,
    Customer_Email  VARCHAR(100)    NOT NULL UNIQUE,
    Customer_Password VARCHAR(255)  NOT NULL,
    Created_At      DATETIME        DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (Customer_ID)
);

-- -----------------------------------------------
-- TABLE 3: Product
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS Product (
    Product_ID      INT(6)          NOT NULL AUTO_INCREMENT,
    Product_Name    VARCHAR(20)     NOT NULL,
    Base_Price      DECIMAL(10,2)   NOT NULL,
    Description     VARCHAR(200)    NOT NULL,
    Stock           INT(100)        NOT NULL DEFAULT 0,
    PRIMARY KEY (Product_ID)
);

-- -----------------------------------------------
-- TABLE 4: Inventory
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS Inventory (
    Inventory_ID        INT(6)          NOT NULL AUTO_INCREMENT,
    Material_Name       VARCHAR(50)     NOT NULL,
    Quantity_Available  INT(100)        NOT NULL DEFAULT 0,
    Last_Updated        VARCHAR(50)     NOT NULL,
    PRIMARY KEY (Inventory_ID)
);

-- -----------------------------------------------
-- TABLE 5: Orders
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS Orders (
    Order_ID        INT(6)          NOT NULL AUTO_INCREMENT,
    Order_Date      VARCHAR(50)     NOT NULL,
    Order_Status    VARCHAR(20)     NOT NULL DEFAULT 'In Progress',
    Quantity        VARCHAR(100)    NOT NULL,
    Total_Amount    DECIMAL(10,2)   NOT NULL,
    Customer_ID     INT(6)          NOT NULL,
    PRIMARY KEY (Order_ID),
    FOREIGN KEY (Customer_ID) REFERENCES Customer(Customer_ID)
);

-- -----------------------------------------------
-- TABLE 6: Order_Product
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS Order_Product (
    OrderProduct_ID INT(6)          NOT NULL AUTO_INCREMENT,
    Order_ID        INT(6)          NOT NULL,
    Product_ID      INT(6)          NOT NULL,
    Quantity_Price  DECIMAL(10,2)   NOT NULL,
    PRIMARY KEY (OrderProduct_ID),
    FOREIGN KEY (Order_ID)   REFERENCES Orders(Order_ID),
    FOREIGN KEY (Product_ID) REFERENCES Product(Product_ID)
);

-- -----------------------------------------------
-- TABLE 7: Transaction
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS Transaction (
    Transaction_ID  INT(6)          NOT NULL AUTO_INCREMENT,
    Order_ID        INT(6)          NOT NULL,
    Transaction_Date VARCHAR(50)    NOT NULL,
    Payment_Proof   MEDIUMBLOB,
    Payment_Status  VARCHAR(20)     NOT NULL DEFAULT 'Pending',
    Total_Amount    DECIMAL(10,2)   NOT NULL,
    PRIMARY KEY (Transaction_ID),
    FOREIGN KEY (Order_ID) REFERENCES Orders(Order_ID)
);

-- -----------------------------------------------
-- TABLE 8: Logs (Auto-logging)
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS Logs (
    Log_ID          INT(6)          NOT NULL AUTO_INCREMENT,
    Action_Type     VARCHAR(20)     NOT NULL,
    Table_Name      VARCHAR(50)     NOT NULL,
    Record_ID       INT(6),
    Action_Details  VARCHAR(255),
    Action_Time     DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (Log_ID)
);


-- ============================================================
-- SECTION 2 – SAMPLE DATA (for testing)
-- ============================================================

INSERT INTO Admin (Admin_Name, Admin_Role) VALUES
    ('Hannah', 'Owner'),
    ('Peter', 'Manager');

INSERT INTO Customer (Customer_Name, Customer_Address, Customer_Phone, Customer_Email, Customer_Password) VALUES
    ('Hannah Faye', 'Km.22, Prk 10-A, Los Amigos', 63765765576, 'hannahb123@yahoo.com', '$2y$10$JQkE6dU0oWYZ5hE5bqV4DOKjU0x4QxW9E7Y8y3pX1v8w0z2oW1zEe'),
    ('Peter Berida', 'Rose Street, Barangay Uliyano', 6345345353, 'petervinberida2342@yahoo.com', '$2y$10$K8lP7fV9mN3qW5rT1sX2ZOe6uI9jL4kM2nO5pQ8rS1tU4vV7wW3xY'),
    ('Lord Cabuyoc', 'Matina, Davao City', 6356756757, 'lordzed435@yahoo.com', '$2y$10$Z2aB5cD8eF1gH4iJ7kL0MoN9pQ2rS5tU8vV1wX4yZ7aB0cD3eF6gH'),
    ('Keith Hamilton', 'Uyangguren, Davao City', 6323534553, 'alexanderhamilton@yahoo.com', '$2y$10$I3tU6vW9xY2zA5bC8dE1FoG4hJ7kL0mN3oP6qR9sT2uV5wX8yZ1aB');

INSERT INTO Product (Product_Name, Base_Price, Description, Stock) VALUES
    ('Sunrise Bloom',  320.00, 'Type A | 1 Sunflower, 1 Rose', 10),
    ('Violet Whispers',1100.00,'Type C (Pink) | 7 Lily, 7 Daisy, 7 Realistic Tulip', 5),
    ('Rose Charm',     1300.00,'Type B | 3 Realistic Rose, 5 Mini Flowers, 1 Leaf Stem', 8),
    ('Golden Petals',  1800.00,'Type D | Sunflower arrangement with accents', 3),
    ('Blush Garden',   1950.00,'Type A | 3 Realistic Tulips, 3 Roses, 3 Daisies', 6),
    ('Blue Meadow',     800.00,'Type B | Blue floral crochet arrangement', 7),
    ('Fairy Kissed',    750.00,'Type C | Pastel mixed bouquet', 4),
    ('Sunbeam Kiss',    250.00,'Type D (White) | 1 Tulip, 1 Lavender', 12);

INSERT INTO Inventory (Material_Name, Quantity_Available, Last_Updated) VALUES
    ('Red Milk Cotton Yarn',    0,  '2025-10-09'),
    ('Pink Milk Cotton Yarn',   23, '2025-10-08'),
    ('White Milk Cotton Yarn',  12, '2025-10-08'),
    ('Chenille Yarn',           15, '2025-10-08'),
    ('Bouquet Wrappers',        30, '2025-10-07'),
    ('Bouquet Box',             10, '2025-10-06');

INSERT INTO Orders (Order_Date, Order_Status, Quantity, Total_Amount, Customer_ID) VALUES
    ('2025-10-08', 'In Progress', '1', 320.00,  1),
    ('2025-10-08', 'In Progress', '1', 1950.00, 2);

INSERT INTO Order_Product (Order_ID, Product_ID, Quantity_Price) VALUES
    (1, 1, 320.00),
    (2, 5, 1950.00);

INSERT INTO Transaction (Order_ID, Transaction_Date, Payment_Status, Total_Amount) VALUES
    (1, '2025-10-08', 'Paid', 320.00),
    (2, '2025-10-08', 'Paid', 1950.00);


-- ============================================================
-- SECTION 3 – TRIGGERS
-- ============================================================

DELIMITER $$

-- -----------------------------------------------
-- TRIGGER 1: Prevent selling out-of-stock products
--            (Validation Trigger)
-- -----------------------------------------------
CREATE TRIGGER trg_prevent_out_of_stock
BEFORE INSERT ON Order_Product
FOR EACH ROW
BEGIN
    DECLARE current_stock INT;

    SELECT Stock INTO current_stock
    FROM Product
    WHERE Product_ID = NEW.Product_ID;

    IF current_stock <= 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'ERROR: Cannot add item – product is out of stock.';
    END IF;
END$$

-- -----------------------------------------------
-- TRIGGER 2: Prevent negative stock values
--            (Validation Trigger)
-- -----------------------------------------------
CREATE TRIGGER trg_prevent_negative_stock
BEFORE UPDATE ON Product
FOR EACH ROW
BEGIN
    IF NEW.Stock < 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'ERROR: Stock cannot be set to a negative value.';
    END IF;
END$$

-- -----------------------------------------------
-- TRIGGER 3: Auto-update product stock after a sale
--            (Automation Trigger)
-- -----------------------------------------------
CREATE TRIGGER trg_auto_update_stock_after_sale
AFTER INSERT ON Order_Product
FOR EACH ROW
BEGIN
    UPDATE Product
    SET Stock = Stock - 1
    WHERE Product_ID = NEW.Product_ID;
END$$

-- -----------------------------------------------
-- TRIGGER 4: Auto-log INSERT actions on Orders
--            (Logging Trigger)
-- -----------------------------------------------
CREATE TRIGGER trg_log_order_insert
AFTER INSERT ON Orders
FOR EACH ROW
BEGIN
    INSERT INTO Logs (Action_Type, Table_Name, Record_ID, Action_Details, Action_Time)
    VALUES (
        'INSERT',
        'Orders',
        NEW.Order_ID,
        CONCAT('New order placed. Customer_ID: ', NEW.Customer_ID,
               ' | Total: ', NEW.Total_Amount,
               ' | Status: ', NEW.Order_Status),
        NOW()
    );
END$$

-- -----------------------------------------------
-- TRIGGER 5: Auto-log UPDATE actions on Orders
--            (Logging Trigger)
-- -----------------------------------------------
CREATE TRIGGER trg_log_order_update
AFTER UPDATE ON Orders
FOR EACH ROW
BEGIN
    INSERT INTO Logs (Action_Type, Table_Name, Record_ID, Action_Details, Action_Time)
    VALUES (
        'UPDATE',
        'Orders',
        NEW.Order_ID,
        CONCAT('Order updated. Old Status: ', OLD.Order_Status,
               ' → New Status: ', NEW.Order_Status),
        NOW()
    );
END$$

-- -----------------------------------------------
-- TRIGGER 6: Auto-log DELETE actions on Orders
--            (Logging Trigger)
-- -----------------------------------------------
CREATE TRIGGER trg_log_order_delete
AFTER DELETE ON Orders
FOR EACH ROW
BEGIN
    INSERT INTO Logs (Action_Type, Table_Name, Record_ID, Action_Details, Action_Time)
    VALUES (
        'DELETE',
        'Orders',
        OLD.Order_ID,
        CONCAT('Order deleted. Customer_ID: ', OLD.Customer_ID,
               ' | Total was: ', OLD.Total_Amount),
        NOW()
    );
END$$

-- -----------------------------------------------
-- TRIGGER 7: Auto-generate transaction timestamp
--            (Automation Trigger)
-- -----------------------------------------------
CREATE TRIGGER trg_auto_transaction_timestamp
BEFORE INSERT ON Transaction
FOR EACH ROW
BEGIN
    IF NEW.Transaction_Date IS NULL OR NEW.Transaction_Date = '' THEN
        SET NEW.Transaction_Date = DATE_FORMAT(NOW(), '%Y-%m-%d %H:%i:%s');
    END IF;
END$$

-- -----------------------------------------------
-- TRIGGER 8: Auto-log INSERT on Transaction
--            (Logging Trigger)
-- -----------------------------------------------
CREATE TRIGGER trg_log_transaction_insert
AFTER INSERT ON Transaction
FOR EACH ROW
BEGIN
    INSERT INTO Logs (Action_Type, Table_Name, Record_ID, Action_Details, Action_Time)
    VALUES (
        'INSERT',
        'Transaction',
        NEW.Transaction_ID,
        CONCAT('Payment recorded for Order_ID: ', NEW.Order_ID,
               ' | Amount: ', NEW.Total_Amount,
               ' | Status: ', NEW.Payment_Status),
        NOW()
    );
END$$

DELIMITER ;


-- ============================================================
-- SECTION 3 SAMPLE – Trigger Execution Demonstration
-- ============================================================

-- Verify stock prevention (should raise an error for out-of-stock items):
-- UPDATE Product SET Stock = 0 WHERE Product_ID = 1;
-- INSERT INTO Order_Product (Order_ID, Product_ID, Quantity_Price) VALUES (1, 1, 320.00);
-- Expected: ERROR 45000 – product is out of stock.

-- Verify logging after new order:
-- INSERT INTO Orders (Order_Date, Order_Status, Quantity, Total_Amount, Customer_ID)
-- VALUES ('2025-10-10', 'In Progress', '2', 640.00, 3);
-- SELECT * FROM Logs ORDER BY Log_ID DESC LIMIT 5;


-- ============================================================
-- SECTION 4 – SQL FUNCTIONS
-- ============================================================

DELIMITER $$

-- -----------------------------------------------
-- FUNCTION 1: fn_product_stock(product_id)
--   Returns the current stock of a given product.
-- -----------------------------------------------
CREATE FUNCTION fn_product_stock(p_product_id INT)
RETURNS INT
DETERMINISTIC
READS SQL DATA
BEGIN
    DECLARE v_stock INT DEFAULT 0;

    SELECT Stock INTO v_stock
    FROM Product
    WHERE Product_ID = p_product_id;

    RETURN IFNULL(v_stock, 0);
END$$

-- -----------------------------------------------
-- FUNCTION 2: fn_order_total(order_id)
--   Returns the total amount for a given order.
-- -----------------------------------------------
CREATE FUNCTION fn_order_total(p_order_id INT)
RETURNS DECIMAL(10,2)
DETERMINISTIC
READS SQL DATA
BEGIN
    DECLARE v_total DECIMAL(10,2) DEFAULT 0.00;

    SELECT SUM(op.Quantity_Price) INTO v_total
    FROM Order_Product op
    WHERE op.Order_ID = p_order_id;

    RETURN IFNULL(v_total, 0.00);
END$$

-- -----------------------------------------------
-- FUNCTION 3: fn_daily_sales(sale_date)
--   Returns total revenue for a specific date.
-- -----------------------------------------------
CREATE FUNCTION fn_daily_sales(p_date VARCHAR(50))
RETURNS DECIMAL(10,2)
DETERMINISTIC
READS SQL DATA
BEGIN
    DECLARE v_sales DECIMAL(10,2) DEFAULT 0.00;

    SELECT SUM(Total_Amount) INTO v_sales
    FROM Transaction
    WHERE Transaction_Date LIKE CONCAT(p_date, '%')
      AND Payment_Status = 'Paid';

    RETURN IFNULL(v_sales, 0.00);
END$$

DELIMITER ;


-- ============================================================
-- SECTION 4 SAMPLE – Function SELECT Queries
-- (Run these manually in phpMyAdmin SQL tab after import)
-- ============================================================

-- Check current stock of Product ID 1 (Sunrise Bloom):
-- SELECT fn_product_stock(1) AS current_stock_product_1;

-- Get computed total of Order ID 1:
-- SELECT fn_order_total(1) AS order_total_order_1;

-- Get total daily sales for October 8, 2025:
-- SELECT fn_daily_sales('2025-10-08') AS daily_sales_oct8;


-- ============================================================
-- SECTION 5 – STORED PROCEDURES
-- ============================================================

DELIMITER $$

-- -----------------------------------------------
-- PART A: PRODUCT & INVENTORY PROCEDURES
-- -----------------------------------------------

-- PROCEDURE 1: sp_add_product
--   Adds a new product to the Product table.
-- -----------------------------------------------
CREATE PROCEDURE sp_add_product(
    IN p_name        VARCHAR(20),
    IN p_price       DECIMAL(10,2),
    IN p_description VARCHAR(200),
    IN p_stock       INT
)
BEGIN
    INSERT INTO Product (Product_Name, Base_Price, Description, Stock)
    VALUES (p_name, p_price, p_description, p_stock);

    SELECT LAST_INSERT_ID() AS new_product_id,
           p_name           AS product_name,
           p_price          AS base_price,
           p_stock          AS stock;
END$$

-- -----------------------------------------------
-- PROCEDURE 2: sp_update_product
--   Updates details of an existing product.
-- -----------------------------------------------
CREATE PROCEDURE sp_update_product(
    IN p_product_id  INT,
    IN p_name        VARCHAR(20),
    IN p_price       DECIMAL(10,2),
    IN p_description VARCHAR(200),
    IN p_stock       INT
)
BEGIN
    UPDATE Product
    SET Product_Name = p_name,
        Base_Price   = p_price,
        Description  = p_description,
        Stock        = p_stock
    WHERE Product_ID = p_product_id;

    SELECT ROW_COUNT() AS rows_affected;
END$$

-- -----------------------------------------------
-- PROCEDURE 3: sp_delete_product
--   Deletes a product by ID (if no active orders).
-- -----------------------------------------------
CREATE PROCEDURE sp_delete_product(
    IN p_product_id INT
)
BEGIN
    DECLARE v_order_count INT;

    SELECT COUNT(*) INTO v_order_count
    FROM Order_Product
    WHERE Product_ID = p_product_id;

    IF v_order_count > 0 THEN
        SELECT 'ERROR: Cannot delete product – it is linked to existing orders.' AS message;
    ELSE
        DELETE FROM Product WHERE Product_ID = p_product_id;
        SELECT 'SUCCESS: Product deleted.' AS message;
    END IF;
END$$

-- -----------------------------------------------
-- PROCEDURE 4: sp_get_products
--   Retrieves all products (optionally filtered by name).
-- -----------------------------------------------
CREATE PROCEDURE sp_get_products(
    IN p_filter VARCHAR(20)
)
BEGIN
    IF p_filter IS NULL OR p_filter = '' THEN
        SELECT * FROM Product ORDER BY Product_ID;
    ELSE
        SELECT * FROM Product
        WHERE Product_Name LIKE CONCAT('%', p_filter, '%')
        ORDER BY Product_ID;
    END IF;
END$$


-- -----------------------------------------------
-- PART B: SALES & TRANSACTION PROCEDURES
-- -----------------------------------------------

-- PROCEDURE 5: sp_create_order
--   Creates a new order for a customer.
-- -----------------------------------------------
CREATE PROCEDURE sp_create_order(
    IN p_customer_id   INT,
    IN p_order_date    VARCHAR(50),
    IN p_quantity      VARCHAR(100),
    IN p_total_amount  DECIMAL(10,2),
    OUT p_new_order_id INT
)
BEGIN
    INSERT INTO Orders (Order_Date, Order_Status, Quantity, Total_Amount, Customer_ID)
    VALUES (p_order_date, 'In Progress', p_quantity, p_total_amount, p_customer_id);

    SET p_new_order_id = LAST_INSERT_ID();

    SELECT p_new_order_id AS new_order_id,
           p_customer_id  AS customer_id,
           p_order_date   AS order_date,
           'In Progress'  AS status,
           p_total_amount AS total_amount;
END$$

-- -----------------------------------------------
-- PROCEDURE 6: sp_add_order_item
--   Adds a product item to an existing order.
-- -----------------------------------------------
CREATE PROCEDURE sp_add_order_item(
    IN p_order_id      INT,
    IN p_product_id    INT,
    IN p_quantity_price DECIMAL(10,2)
)
BEGIN
    DECLARE v_order_exists INT;
    DECLARE v_product_stock INT;

    SELECT COUNT(*) INTO v_order_exists FROM Orders WHERE Order_ID = p_order_id;
    SELECT Stock    INTO v_product_stock FROM Product WHERE Product_ID = p_product_id;

    IF v_order_exists = 0 THEN
        SELECT 'ERROR: Order not found.' AS message;
    ELSEIF v_product_stock <= 0 THEN
        SELECT 'ERROR: Product is out of stock.' AS message;
    ELSE
        INSERT INTO Order_Product (Order_ID, Product_ID, Quantity_Price)
        VALUES (p_order_id, p_product_id, p_quantity_price);

        SELECT 'SUCCESS: Item added to order.' AS message,
               LAST_INSERT_ID()                AS order_product_id;
    END IF;
END$$

-- -----------------------------------------------
-- PROCEDURE 7: sp_remove_order_item
--   Removes an item from an order and restores stock.
-- -----------------------------------------------
CREATE PROCEDURE sp_remove_order_item(
    IN p_order_product_id INT
)
BEGIN
    DECLARE v_product_id INT;
    DECLARE v_exists     INT;

    SELECT COUNT(*), Product_ID
    INTO   v_exists, v_product_id
    FROM   Order_Product
    WHERE  OrderProduct_ID = p_order_product_id;

    IF v_exists = 0 THEN
        SELECT 'ERROR: Order item not found.' AS message;
    ELSE
        DELETE FROM Order_Product WHERE OrderProduct_ID = p_order_product_id;

        -- Restore stock
        UPDATE Product SET Stock = Stock + 1 WHERE Product_ID = v_product_id;

        SELECT 'SUCCESS: Item removed and stock restored.' AS message;
    END IF;
END$$

-- -----------------------------------------------
-- PROCEDURE 8: sp_finalize_sale
--   Marks an order as Completed (shipped/delivered).
-- -----------------------------------------------
CREATE PROCEDURE sp_finalize_sale(
    IN p_order_id INT
)
BEGIN
    DECLARE v_exists INT;

    SELECT COUNT(*) INTO v_exists FROM Orders WHERE Order_ID = p_order_id;

    IF v_exists = 0 THEN
        SELECT 'ERROR: Order not found.' AS message;
    ELSE
        UPDATE Orders
        SET Order_Status = 'Completed'
        WHERE Order_ID = p_order_id;

        SELECT 'SUCCESS: Order finalized as Completed.' AS message,
               p_order_id AS order_id;
    END IF;
END$$

-- -----------------------------------------------
-- PROCEDURE 9: sp_process_payment
--   Records a payment transaction for an order.
-- -----------------------------------------------
CREATE PROCEDURE sp_process_payment(
    IN p_order_id         INT,
    IN p_payment_status   VARCHAR(20),
    IN p_total_amount     DECIMAL(10,2)
)
BEGIN
    DECLARE v_order_exists INT;

    SELECT COUNT(*) INTO v_order_exists FROM Orders WHERE Order_ID = p_order_id;

    IF v_order_exists = 0 THEN
        SELECT 'ERROR: Order not found – cannot process payment.' AS message;
    ELSE
        INSERT INTO Transaction (Order_ID, Transaction_Date, Payment_Status, Total_Amount)
        VALUES (
            p_order_id,
            DATE_FORMAT(NOW(), '%Y-%m-%d %H:%i:%s'),
            p_payment_status,
            p_total_amount
        );

        -- Update order status if fully paid
        IF p_payment_status = 'Paid' THEN
            UPDATE Orders SET Order_Status = 'Shipped' WHERE Order_ID = p_order_id;
        END IF;

        SELECT 'SUCCESS: Payment processed.' AS message,
               LAST_INSERT_ID()              AS transaction_id,
               p_order_id                   AS order_id,
               p_payment_status             AS payment_status,
               p_total_amount               AS amount_paid;
    END IF;
END$$

DELIMITER ;


-- ============================================================
-- SECTION 5 SAMPLE – Stored Procedure CALL Statements
-- (Run these manually in phpMyAdmin SQL tab after import)
-- ============================================================

-- Part A: Product & Inventory Procedures

-- Add a new product:
-- CALL sp_add_product('Daisy Dream', 460.00, 'Daisy mixed bouquet arrangement', 15);

-- Update a product (Product_ID = 1):
-- CALL sp_update_product(1, 'Sunrise Bloom', 350.00, 'Updated: 1 Sunflower, 1 Rose, 1 Lavender', 9);

-- Get all products:
-- CALL sp_get_products('');

-- Get products filtered by name:
-- CALL sp_get_products('Bloom');

-- Delete a product (only works if not linked to orders):
-- CALL sp_delete_product(9);

-- Part B: Sales & Transaction Procedures

-- Create a new order (Customer_ID = 3):
-- CALL sp_create_order(3, '2025-10-10', '2', 2600.00, @new_order_id);
-- SELECT @new_order_id AS created_order_id;

-- Add an item to the new order:
-- CALL sp_add_order_item(@new_order_id, 3, 1300.00);
-- CALL sp_add_order_item(@new_order_id, 4, 1800.00);

-- Remove an order item (OrderProduct_ID = 3):
-- CALL sp_remove_order_item(3);

-- Process payment for an order:
-- CALL sp_process_payment(1, 'Paid', 320.00);

-- Finalize a sale (mark as Completed):
-- CALL sp_finalize_sale(1);


-- ============================================================
-- SECTION 6 – JOINING QUERIES
-- (Run these manually in phpMyAdmin SQL tab after import)
-- ============================================================

-- -----------------------------------------------
-- JOIN QUERY 1: Customer Order Summary
-- -----------------------------------------------
-- SELECT
--     o.Order_ID,
--     c.Customer_Name,
--     o.Order_Date,
--     o.Order_Status,
--     o.Total_Amount
-- FROM Orders o
-- INNER JOIN Customer c ON o.Customer_ID = c.Customer_ID;

-- -----------------------------------------------
-- JOIN QUERY 2: Sales Transaction Report
-- -----------------------------------------------
-- SELECT
--     t.Transaction_ID,
--     c.Customer_Name,
--     o.Order_ID,
--     o.Total_Amount,
--     t.Payment_Status,
--     t.Transaction_Date
-- FROM Transaction t
-- INNER JOIN Orders o    ON t.Order_ID   = o.Order_ID
-- INNER JOIN Customer c  ON o.Customer_ID = c.Customer_ID;

-- -----------------------------------------------
-- JOIN QUERY 3: Full Order Details with Products
-- -----------------------------------------------
-- SELECT
--     o.Order_ID,
--     c.Customer_Name,
--     p.Product_Name,
--     op.Quantity_Price,
--     o.Order_Status,
--     o.Order_Date
-- FROM Orders o
-- INNER JOIN Customer    c  ON o.Customer_ID  = c.Customer_ID
-- INNER JOIN Order_Product op ON o.Order_ID  = op.Order_ID
-- INNER JOIN Product     p  ON op.Product_ID  = p.Product_ID;

-- -----------------------------------------------
-- JOIN QUERY 4: Inventory Status Overview
-- -----------------------------------------------
-- SELECT
--     i.Inventory_ID,
--     i.Material_Name,
--     i.Quantity_Available,
--     i.Last_Updated,
--     CASE
--         WHEN i.Quantity_Available = 0 THEN 'Out of Stock'
--         WHEN i.Quantity_Available < 5 THEN 'Running Low'
--         ELSE 'Sufficient'
--     END AS Stock_Status
-- FROM Inventory i
-- ORDER BY i.Quantity_Available ASC;

-- -----------------------------------------------
-- JOIN QUERY 5: Admin – Orders & Transactions View
-- -----------------------------------------------
-- SELECT
--     a.Admin_Name,
--     a.Admin_Role,
--     o.Order_ID,
--     o.Order_Status,
--     t.Payment_Status,
--     t.Total_Amount
-- FROM Admin a
-- CROSS JOIN Orders o
-- INNER JOIN Transaction t ON o.Order_ID = t.Order_ID
-- ORDER BY o.Order_ID;


-- ============================================================
-- SECTION 7 – VIEW SAMPLE LOG RECORDS
-- (Run these manually in phpMyAdmin SQL tab after import)
-- ============================================================

-- View all log entries:
-- SELECT * FROM Logs ORDER BY Log_ID DESC;

-- View only INSERT actions:
-- SELECT * FROM Logs WHERE Action_Type = 'INSERT' ORDER BY Action_Time DESC;

-- View only UPDATE actions:
-- SELECT * FROM Logs WHERE Action_Type = 'UPDATE' ORDER BY Action_Time DESC;

-- View only DELETE actions:
-- SELECT * FROM Logs WHERE Action_Type = 'DELETE' ORDER BY Action_Time DESC;

-- ============================================================
-- END OF SCRIPT
-- ============================================================

SET FOREIGN_KEY_CHECKS = 1;
