CREATE DATABASE IF NOT EXISTS property_crm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE property_crm;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    phone VARCHAR(30) NULL,
    role ENUM('Admin','Manager','Sales Agent','Receptionist') NOT NULL DEFAULT 'Sales Agent',
    password_hash VARCHAR(255) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_users_role (role)
) ENGINE=InnoDB;

CREATE TABLE lead_sources (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE customers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    lead_source_id INT UNSIGNED NULL,
    assigned_agent INT UNSIGNED NULL,
    name VARCHAR(140) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    whatsapp VARCHAR(30) NULL,
    email VARCHAR(160) NULL,
    address TEXT NULL,
    date_of_birth DATE NULL,
    occupation VARCHAR(120) NULL,
    company VARCHAR(140) NULL,
    buying_purpose ENUM('Self Living','Investment','Rental Income','Future Construction','Gift') DEFAULT 'Self Living',
    budget_min DECIMAL(12,2) NULL,
    budget_max DECIMAL(12,2) NULL,
    stretch_budget DECIMAL(12,2) NULL,
    down_payment_ready TINYINT(1) NOT NULL DEFAULT 0,
    loan_required TINYINT(1) NOT NULL DEFAULT 0,
    monthly_income DECIMAL(12,2) NULL,
    existing_emi DECIMAL(12,2) NULL,
    property_type VARCHAR(80) NULL,
    bedrooms INT NULL,
    preferred_locations TEXT NULL,
    amenities TEXT NULL,
    private_notes TEXT NULL,
    status ENUM('New','Interested','Site Visit','Negotiation','Booked','Lost') NOT NULL DEFAULT 'New',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_customers_source FOREIGN KEY (lead_source_id) REFERENCES lead_sources(id) ON DELETE SET NULL,
    CONSTRAINT fk_customers_agent FOREIGN KEY (assigned_agent) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_customers_phone (phone),
    INDEX idx_customers_email (email),
    INDEX idx_customers_status (status),
    INDEX idx_customers_assigned_agent (assigned_agent)
) ENGINE=InnoDB;

CREATE TABLE customer_family (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    marital_status VARCHAR(40) NULL,
    number_of_children INT NULL,
    decision_maker VARCHAR(120) NULL,
    influencer VARCHAR(120) NULL,
    family_notes TEXT NULL,
    CONSTRAINT fk_family_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE customer_preferences (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    school_nearby TINYINT(1) DEFAULT 0,
    metro_nearby TINYINT(1) DEFAULT 0,
    gated_community TINYINT(1) DEFAULT 0,
    garden TINYINT(1) DEFAULT 0,
    club_house TINYINT(1) DEFAULT 0,
    CONSTRAINT fk_preferences_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE customer_notes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NULL,
    note TEXT NOT NULL,
    is_private TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_notes_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    CONSTRAINT fk_notes_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE properties (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    project_name VARCHAR(160) NOT NULL,
    builder VARCHAR(140) NOT NULL,
    property_type VARCHAR(80) NOT NULL,
    location VARCHAR(140) NOT NULL,
    price DECIMAL(12,2) NOT NULL,
    area_sqft INT NULL,
    bedrooms INT NULL,
    amenities TEXT NULL,
    description TEXT NULL,
    brochure_path VARCHAR(255) NULL,
    status ENUM('Available','Reserved','Booked','Sold') NOT NULL DEFAULT 'Available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_properties_status (status),
    INDEX idx_properties_location (location),
    INDEX idx_properties_price (price)
) ENGINE=InnoDB;

CREATE TABLE property_images (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    property_id INT UNSIGNED NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    alt_text VARCHAR(160) NULL,
    sort_order INT DEFAULT 0,
    CONSTRAINT fk_images_property FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE followups (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    assigned_agent INT UNSIGNED NULL,
    title VARCHAR(160) NOT NULL,
    type ENUM('Call','Meeting','Site Visit','Document Collection','Payment Follow-up') NOT NULL,
    followup_at DATETIME NOT NULL,
    notes TEXT NULL,
    status ENUM('Pending','Completed','Overdue') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_followups_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    CONSTRAINT fk_followups_agent FOREIGN KEY (assigned_agent) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_followups_date (followup_at),
    INDEX idx_followups_status (status)
) ENGINE=InnoDB;

CREATE TABLE communications (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    agent_id INT UNSIGNED NULL,
    type ENUM('Phone Call','WhatsApp','Email','Meeting','Voice Note') NOT NULL,
    notes TEXT NOT NULL,
    communicated_at DATETIME NOT NULL,
    CONSTRAINT fk_communications_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    CONSTRAINT fk_communications_agent FOREIGN KEY (agent_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE site_visits (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    property_id INT UNSIGNED NOT NULL,
    agent_id INT UNSIGNED NULL,
    visit_at DATETIME NOT NULL,
    family_members_present VARCHAR(255) NULL,
    feedback TEXT NULL,
    rating TINYINT UNSIGNED NULL,
    model_house_visited TINYINT(1) DEFAULT 0,
    amenities_explained TINYINT(1) DEFAULT 0,
    documents_shared TINYINT(1) DEFAULT 0,
    photos_taken TINYINT(1) DEFAULT 0,
    CONSTRAINT fk_visits_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    CONSTRAINT fk_visits_property FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
    CONSTRAINT fk_visits_agent FOREIGN KEY (agent_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE loan_tracking (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    bank_name VARCHAR(140) NULL,
    loan_amount DECIMAL(12,2) NULL,
    approval_status ENUM('Not Started','Documents Submitted','Verification','Approved','Disbursed','Rejected') DEFAULT 'Not Started',
    processing_stage VARCHAR(80) NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_loans_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE payments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    property_id INT UNSIGNED NULL,
    amount DECIMAL(12,2) NOT NULL,
    due_date DATE NULL,
    paid_at DATETIME NULL,
    payment_mode VARCHAR(80) NULL,
    transaction_id VARCHAR(120) NULL,
    receipt_path VARCHAR(255) NULL,
    status ENUM('Due','Paid','Overdue') DEFAULT 'Due',
    CONSTRAINT fk_payments_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    CONSTRAINT fk_payments_property FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE documents (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    document_type ENUM('Aadhaar','PAN','Salary Slip','Bank Statement','Loan Approval','Booking Form','Sale Agreement') NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    mime_type VARCHAR(120) NOT NULL,
    uploaded_by INT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_documents_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    CONSTRAINT fk_documents_user FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE notifications (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL,
    title VARCHAR(160) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_notifications_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE tasks (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL,
    title VARCHAR(160) NOT NULL,
    due_at DATETIME NULL,
    status ENUM('Pending','Completed') DEFAULT 'Pending',
    CONSTRAINT fk_tasks_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE activity_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL,
    action VARCHAR(80) NOT NULL,
    entity_type VARCHAR(80) NULL,
    entity_id BIGINT UNSIGNED NULL,
    ip_address VARCHAR(64) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_logs_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE customer_scores (
    customer_id INT UNSIGNED PRIMARY KEY,
    score TINYINT UNSIGNED NOT NULL DEFAULT 0,
    label VARCHAR(40) NOT NULL,
    priority VARCHAR(20) NOT NULL,
    reasons JSON NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_scores_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE settings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(120) NOT NULL UNIQUE,
    setting_value TEXT NULL
) ENGINE=InnoDB;

CREATE OR REPLACE VIEW agent_performance_view AS
SELECT user_id, metric, metric_value FROM (
    SELECT agent_id user_id, 'Calls Completed' metric, COUNT(*) metric_value
    FROM communications WHERE type = 'Phone Call' GROUP BY agent_id
) x
UNION ALL
SELECT assigned_agent, 'Follow-ups Done', COUNT(*) FROM followups WHERE status = 'Completed' GROUP BY assigned_agent
UNION ALL
SELECT agent_id, 'Site Visits', COUNT(*) FROM site_visits GROUP BY agent_id
UNION ALL
SELECT assigned_agent, 'Bookings', COUNT(*) FROM customers WHERE status = 'Booked' GROUP BY assigned_agent;

INSERT INTO users (name, email, role, password_hash) VALUES
('CRM Admin', 'admin@propertycrm.local', 'Admin', '$2y$10$1E.48aMk6yk1d/rpjhlbfu1b4W7xd7An1DszWAp0OPW0WXtreb3Zy');

INSERT INTO lead_sources (name) VALUES ('Walk-in'), ('Website'), ('Facebook Ads'), ('Referral'), ('Builder Campaign');

INSERT INTO properties (project_name, builder, property_type, location, price, area_sqft, bedrooms, amenities, description, status) VALUES
('Green Valley Villas', 'GreenBuild Estates', 'Villa', 'Gachibowli', 12500000, 2800, 4, 'Gated Community,Garden,Club House,School Nearby', 'Premium villa community for families and investors.', 'Available'),
('Sunrise Residency', 'UrbanNest Developers', 'Apartment', 'Madhapur', 7800000, 1420, 3, 'Metro Nearby,Club House,Gated Community', 'High-rise apartment project near IT offices.', 'Available'),
('Lake View Homes', 'BlueStone Realty', 'Apartment', 'Kondapur', 6400000, 1180, 2, 'Garden,School Nearby,Gated Community', 'Efficient apartment homes with strong rental potential.', 'Available');

INSERT INTO customers (lead_source_id, assigned_agent, name, phone, whatsapp, email, occupation, company, buying_purpose, budget_min, budget_max, stretch_budget, down_payment_ready, loan_required, monthly_income, existing_emi, property_type, bedrooms, preferred_locations, amenities, private_notes, status) VALUES
(1, 1, 'Rajesh Kumar', '9000000001', '9000000001', 'rajesh@example.com', 'IT Manager', 'TechWorks', 'Self Living', 7000000, 13000000, 14000000, 1, 1, 240000, 30000, 'Villa', 4, 'Gachibowli, Kondapur', 'Gated Community,Garden,School Nearby', 'Customer came with wife. Father is decision maker. Budget may increase by 5 Lakhs.', 'Negotiation'),
(2, 1, 'Kavya Reddy', '9000000002', '9000000002', 'kavya@example.com', 'Doctor', 'City Hospital', 'Investment', 6000000, 8500000, 9000000, 1, 0, 300000, 0, 'Apartment', 3, 'Madhapur', 'Metro Nearby,Club House', 'Premium investor profile. Wants high rental yield.', 'Interested');

INSERT INTO followups (customer_id, assigned_agent, title, type, followup_at, notes, status) VALUES
(1, 1, 'Call Rajesh', 'Call', DATE_ADD(NOW(), INTERVAL 2 HOUR), 'Confirm negotiation meeting and loan status.', 'Pending'),
(2, 1, 'Send Brochure to Kavya', 'Call', DATE_ADD(NOW(), INTERVAL 4 HOUR), 'Share Sunrise Residency brochure on WhatsApp.', 'Pending');

INSERT INTO communications (customer_id, agent_id, type, notes, communicated_at) VALUES
(1, 1, 'Phone Call', 'Discussed villa options and family decision process.', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(2, 1, 'WhatsApp', 'Shared apartment shortlist and pricing.', DATE_SUB(NOW(), INTERVAL 2 HOUR));

INSERT INTO site_visits (customer_id, property_id, agent_id, visit_at, family_members_present, feedback, rating, model_house_visited, amenities_explained, documents_shared) VALUES
(1, 1, 1, DATE_ADD(NOW(), INTERVAL 5 HOUR), 'Wife and father', 'Liked corner villa and clubhouse.', 5, 1, 1, 1);

INSERT INTO loan_tracking (customer_id, bank_name, loan_amount, approval_status, processing_stage) VALUES
(1, 'HDFC Bank', 8500000, 'Approved', 'Approved');

INSERT INTO notifications (user_id, title, message) VALUES
(1, 'New Lead Assigned', 'Kavya Reddy has been assigned to you.'),
(1, 'Loan Approved', 'Rajesh Kumar loan status is now approved.');
