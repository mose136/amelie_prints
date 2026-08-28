CREATE DATABASE IF NOT EXISTS amelie_prints CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE amelie_prints;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) UNIQUE NOT NULL,
 password VARCHAR(255) NOT NULL, email VARCHAR(100), phone VARCHAR(20),
 full_name VARCHAR(100) NOT NULL, role ENUM('Admin','Manager','Staff','Viewer') NOT NULL DEFAULT 'Staff',
 is_active BOOLEAN DEFAULT 1, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE customers (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(100),
 phone VARCHAR(20), address TEXT, is_active BOOLEAN DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE products (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, description TEXT,
 category ENUM('T-Shirt','Mug','Design Service','Other') NOT NULL DEFAULT 'Other',
 base_price DECIMAL(10,2) DEFAULT 0, is_active BOOLEAN DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE product_variants (
 id INT AUTO_INCREMENT PRIMARY KEY, product_id INT NOT NULL, size ENUM('XS','S','M','L','XL','XXL','OneSize','N/A') DEFAULT 'N/A',
 color VARCHAR(30), sku VARCHAR(50) UNIQUE NOT NULL, stock_quantity INT DEFAULT 0, reorder_point INT DEFAULT 5,
 cost_per_unit DECIMAL(10,2) DEFAULT 0, is_active BOOLEAN DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 INDEX(product_id), FOREIGN KEY(product_id) REFERENCES products(id)
) ENGINE=InnoDB;

CREATE TABLE suppliers (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, contact_person VARCHAR(100),
 email VARCHAR(100), phone VARCHAR(20), address TEXT, lead_time_days INT DEFAULT 7, is_active BOOLEAN DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE raw_materials (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL,
 unit ENUM('kg','liters','sheets','rolls','pieces') NOT NULL DEFAULT 'pieces',
 stock_quantity INT DEFAULT 0, reorder_point INT DEFAULT 10, cost_per_unit DECIMAL(10,2) DEFAULT 0,
 supplier_id INT NULL, is_active BOOLEAN DEFAULT 1, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 FOREIGN KEY(supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE orders (
 id INT AUTO_INCREMENT PRIMARY KEY, order_number VARCHAR(20) UNIQUE NOT NULL, customer_id INT NOT NULL,
 order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP, delivery_deadline DATE,
 status ENUM('Draft','Design Pending','Design Approved','Prepress','Printing','Finishing','QC','Ready for Collection','Delivered','Cancelled') DEFAULT 'Draft',
 priority ENUM('Normal','Urgent') DEFAULT 'Normal', total_amount DECIMAL(10,2) DEFAULT 0,
 discount_amount DECIMAL(10,2) DEFAULT 0, tax_amount DECIMAL(10,2) DEFAULT 0, final_amount DECIMAL(10,2) DEFAULT 0,
 deposit_paid DECIMAL(10,2) DEFAULT 0, balance_due DECIMAL(10,2) DEFAULT 0,
 payment_status ENUM('Unpaid','Deposit Paid','Partially Paid','Fully Paid') DEFAULT 'Unpaid',
 design_file VARCHAR(255), design_notes TEXT, assigned_designer_id INT NULL, internal_notes TEXT, created_by INT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 INDEX(order_number), INDEX(status), FOREIGN KEY(customer_id) REFERENCES customers(id),
 FOREIGN KEY(assigned_designer_id) REFERENCES users(id) ON DELETE SET NULL, FOREIGN KEY(created_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE order_items (
 id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, product_variant_id INT NOT NULL, quantity INT NOT NULL,
 unit_price DECIMAL(10,2) DEFAULT 0, total_price DECIMAL(10,2) DEFAULT 0, cost_breakdown JSON NULL,
 status ENUM('Pending','In Progress','Completed','Cancelled') DEFAULT 'Pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE, FOREIGN KEY(product_variant_id) REFERENCES product_variants(id)
) ENGINE=InnoDB;

CREATE TABLE production_tasks (
 id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, assigned_to INT NULL,
 stage ENUM('Design','Prepress','Printing','Finishing','QC','Packaging') NOT NULL,
 started_at DATETIME NULL, completed_at DATETIME NULL, notes TEXT,
 status ENUM('Pending','In Progress','Completed','Rework','Rejected') DEFAULT 'Pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE, FOREIGN KEY(assigned_to) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE outsourcing (
 id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, supplier_id INT NOT NULL,
 service_type ENUM('Lamination','Hot Stamping','Embroidery','Screen Making','Other') DEFAULT 'Other',
 cost DECIMAL(10,2) DEFAULT 0, materials_sent TEXT, date_sent DATE, date_received DATE NULL,
 status ENUM('Sent','In Progress','Received','QC Passed','QC Failed') DEFAULT 'Sent',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE, FOREIGN KEY(supplier_id) REFERENCES suppliers(id)
) ENGINE=InnoDB;

CREATE TABLE customer_invoices (
 id INT AUTO_INCREMENT PRIMARY KEY, invoice_number VARCHAR(20) UNIQUE NOT NULL, order_id INT NOT NULL, customer_id INT NOT NULL,
 issue_date DATE DEFAULT (CURRENT_DATE), due_date DATE, subtotal DECIMAL(10,2) DEFAULT 0, tax DECIMAL(10,2) DEFAULT 0,
 discount DECIMAL(10,2) DEFAULT 0, total_amount DECIMAL(10,2) DEFAULT 0, deposit_amount DECIMAL(10,2) DEFAULT 0,
 balance_due DECIMAL(10,2) DEFAULT 0, status ENUM('Draft','Sent','Paid','Overdue','Cancelled') DEFAULT 'Draft',
 payment_method ENUM('Cash','M-Pesa','Bank Transfer','Card','Other') NULL, payment_date DATETIME NULL, notes TEXT,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 FOREIGN KEY(order_id) REFERENCES orders(id), FOREIGN KEY(customer_id) REFERENCES customers(id)
) ENGINE=InnoDB;

CREATE TABLE supplier_purchase_orders (
 id INT AUTO_INCREMENT PRIMARY KEY, po_number VARCHAR(20) UNIQUE NOT NULL, supplier_id INT NOT NULL,
 order_date DATE DEFAULT (CURRENT_DATE), expected_delivery_date DATE, status ENUM('Draft','Sent','Received','Partially Received','Cancelled') DEFAULT 'Draft',
 total_amount DECIMAL(10,2) DEFAULT 0, notes TEXT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, FOREIGN KEY(supplier_id) REFERENCES suppliers(id)
) ENGINE=InnoDB;

CREATE TABLE purchase_order_items (
 id INT AUTO_INCREMENT PRIMARY KEY, purchase_order_id INT NOT NULL, raw_material_id INT NOT NULL,
 quantity_ordered INT NOT NULL, quantity_received INT DEFAULT 0, unit_cost DECIMAL(10,2) DEFAULT 0, total_cost DECIMAL(10,2) DEFAULT 0,
 FOREIGN KEY(purchase_order_id) REFERENCES supplier_purchase_orders(id) ON DELETE CASCADE,
 FOREIGN KEY(raw_material_id) REFERENCES raw_materials(id)
) ENGINE=InnoDB;

CREATE TABLE expenses (
 id INT AUTO_INCREMENT PRIMARY KEY, category ENUM('Rent','Utilities','Salaries','Marketing','Transportation','Maintenance','Office Supplies','Insurance','Other') NOT NULL,
 amount DECIMAL(10,2) NOT NULL, date DATE NOT NULL, description TEXT, receipt_image VARCHAR(255), paid_by INT NULL,
 notes TEXT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 FOREIGN KEY(paid_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE stock_transactions (
 id INT AUTO_INCREMENT PRIMARY KEY, product_variant_id INT NULL, raw_material_id INT NULL,
 transaction_type ENUM('Purchase Receipt','Sale Deduction','Wastage','Return','Adjustment','Transfer') NOT NULL,
 quantity_change INT NOT NULL, previous_quantity INT NOT NULL, new_quantity INT NOT NULL,
 reference VARCHAR(100), reason TEXT, created_by INT NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(product_variant_id) REFERENCES product_variants(id), FOREIGN KEY(raw_material_id) REFERENCES raw_materials(id),
 FOREIGN KEY(created_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE audit_logs (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NULL, action ENUM('Create','Update','Delete','Login','Logout','View') NOT NULL,
 model_name VARCHAR(100), object_id INT, object_repr VARCHAR(200), changes JSON NULL, ip_address VARCHAR(45),
 timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Demo admin: username admin, password Admin@12345
INSERT INTO users(username,password,email,full_name,role) VALUES
('admin','$2y$12$QgTSNqgaD7iQUTxNHEiv7uA/5H93jpHZKwBheLcODQfg/BcKYAnLC','admin@example.com','System Administrator','Admin');

INSERT INTO customers(name,email,phone) VALUES ('Walk-in Customer','', '');
INSERT INTO products(name,description,category,base_price) VALUES
('Custom T-Shirt','Custom printed T-shirt','T-Shirt',1000),
('Custom Mug','Custom printed mug','Mug',700),
('Graphic Design','Graphic design service','Design Service',500);
INSERT INTO product_variants(product_id,size,color,sku,stock_quantity,reorder_point,cost_per_unit)
SELECT id,'M','White','TS-M-WHITE',20,5,450 FROM products WHERE name='Custom T-Shirt';
INSERT INTO product_variants(product_id,size,color,sku,stock_quantity,reorder_point,cost_per_unit)
SELECT id,'OneSize','White','MUG-WHITE',20,5,300 FROM products WHERE name='Custom Mug';
INSERT INTO product_variants(product_id,size,color,sku,stock_quantity,reorder_point,cost_per_unit)
SELECT id,'N/A','N/A','DESIGN-SERVICE',0,0,0 FROM products WHERE name='Graphic Design';
