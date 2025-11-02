CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  txn_ref VARCHAR(64) NOT NULL UNIQUE,
  customer_name VARCHAR(255),
  customer_email VARCHAR(255),
  amount INT,
  currency VARCHAR(10),
  status VARCHAR(32),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  jazzcash_response TEXT
);
