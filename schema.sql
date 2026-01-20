-- schema.sql - create the database table required for the project

CREATE TABLE IF NOT EXISTS Orders (
  orderNumber INT NOT NULL AUTO_INCREMENT,
  firstName VARCHAR(50) NOT NULL,
  lastName VARCHAR(50) NOT NULL,
  phoneNumber VARCHAR(30) NOT NULL,
  city VARCHAR(100) NOT NULL,
  street VARCHAR(100) NOT NULL,
  postCode VARCHAR(20) NULL,
  floor VARCHAR(20) NULL,
  apartment VARCHAR(50) NOT NULL,
  notes TEXT NULL,
  orderDetails TEXT NULL,
  totalCost DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  createdAt TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (orderNumber)
);
