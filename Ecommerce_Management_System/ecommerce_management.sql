-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2024 at 04:20 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ecommerce_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `description`) VALUES
(1, 'Electronics', 'Devices and gadgets like phones, laptops, etc.'),
(2, 'Clothing', 'Apparel including shirts, pants, etc.'),
(3, 'Home Appliances', 'Appliances for household use like refrigerators, washing machines, etc.'),
(4, 'Books', 'Printed and digital books across various genres.');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `Cid` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mobile` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`Cid`, `first_name`, `last_name`, `email`, `mobile`) VALUES
(1, 'John', 'Doe', 'john.doe@example.com', '1234567890'),
(2, 'Jane', 'Smith', 'jane.smith@example.com', '9876543210'),
(3, 'Roberte', 'Johnson', 'robert.johnson@example.com', '1029384756');

-- --------------------------------------------------------

--
-- Table structure for table `customeraddress`
--

CREATE TABLE `customeraddress` (
  `address_id` int(11) NOT NULL,
  `Cid` int(11) DEFAULT NULL,
  `Street` varchar(100) DEFAULT NULL,
  `City` varchar(50) DEFAULT NULL,
  `State` varchar(50) DEFAULT NULL,
  `Address_type` enum('shipping','billing') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customeraddress`
--

INSERT INTO `customeraddress` (`address_id`, `Cid`, `Street`, `City`, `State`, `Address_type`) VALUES
(35, 1, '123 Elm Street', 'New York', 'New York', 'shipping'),
(36, 1, '456 Oak Avenue', 'New York', 'New York', 'billing'),
(37, 2, '789 Pine Road', 'Los Angeles', 'California', 'shipping'),
(38, 2, '101 Maple Lane', 'Los Angeles', 'California', 'billing'),
(39, 3, '321 Birch Drive', 'Chicago', 'Illinois', 'shipping'),
(40, 3, '654 Cedar Blvd', 'Chicago', 'Illinois', 'billing');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `OrderId` int(11) NOT NULL,
  `Cid` int(11) DEFAULT NULL,
  `TotalAmount` decimal(10,2) DEFAULT NULL,
  `Status` varchar(50) DEFAULT NULL,
  `ShippingAddress` varchar(255) DEFAULT NULL,
  `PaymentMethod` varchar(50) DEFAULT NULL,
  `OrderDate` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`OrderId`, `Cid`, `TotalAmount`, `Status`, `ShippingAddress`, `PaymentMethod`, `OrderDate`) VALUES
(6, 1, 99.99, 'Pending', '123 Main St, Dhaka, Bangladesh', 'Credit Card', '2024-11-01'),
(7, 2, 150.50, 'Shipped', '456 Secondary Rd, Chittagong, Bangladesh', 'PayPal', '2024-11-02'),
(8, 3, 220.75, 'Delivered', '789 Pine Ave, Sylhet, Bangladesh', 'Credit Card', '2024-11-03');

-- --------------------------------------------------------

--
-- Table structure for table `premiumcustomer`
--

CREATE TABLE `premiumcustomer` (
  `PremiumCid` int(11) NOT NULL,
  `Cid` int(11) DEFAULT NULL,
  `MembershipDate` date DEFAULT NULL,
  `MembershipLevel` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `premiumcustomer`
--

INSERT INTO `premiumcustomer` (`PremiumCid`, `Cid`, `MembershipDate`, `MembershipLevel`) VALUES
(0, 3, '2024-12-09', 'Gold'),
(1, 1, '2023-01-15', 'Gold'),
(2, 2, '2023-02-20', 'Silver');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock_quantity` int(11) DEFAULT 0,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `category_id`, `price`, `stock_quantity`, `description`) VALUES
(1, 'Samsung Galaxy S2122333', 1, 799.99, 50, 'Latest model of Samsung Galaxy with 128GB storage and 5G support.'),
(2, 'Dell XPS 13', 1, 999.99, 30, 'High-end laptop with Intel Core i7, 16GB RAM, and 512GB SSD.'),
(3, 'Men\'s T-Shirt', 2, 19.99, 100, 'Comfortable cotton t-shirt available in various sizes.'),
(4, 'Women\'s Jeans', 2, 49.99, 60, 'Stylish and comfortable jeans for women, available in multiple sizes.'),
(5, 'Microwave Oven', 3, 120.00, 20, 'High-performance microwave oven with quick cooking features.');

-- --------------------------------------------------------

--
-- Table structure for table `rack_management`
--

CREATE TABLE `rack_management` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(100) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `rack_number` varchar(20) DEFAULT NULL,
  `shelf_position` varchar(20) DEFAULT NULL,
  `entry_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rack_management`
--

INSERT INTO `rack_management` (`product_id`, `product_name`, `category`, `quantity`, `rack_number`, `shelf_position`, `entry_date`) VALUES
(1, 'Smart Vacuum Flask', 'Electronics', 50, 'R1', 'S1', '2024-11-01'),
(2, 'Unisex Hoodie', 'Apparel', 30, 'R2', 'S3', '2024-11-02'),
(3, 'Wireless Earphones', 'Electronics', 20, 'R3', 'S2', '2024-11-03');

-- --------------------------------------------------------

--
-- Table structure for table `sales_and_billing`
--

CREATE TABLE `sales_and_billing` (
  `sale_id` int(11) NOT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `customer_email` varchar(100) DEFAULT NULL,
  `sale_date` date DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `payment_status` enum('Pending','Paid','Canceled') DEFAULT 'Pending',
  `payment_method` enum('Credit Card','Debit Card','Cash','Bank Transfer','Other') DEFAULT 'Cash',
  `billing_address` text DEFAULT NULL,
  `shipping_address` text DEFAULT NULL,
  `product_details` text DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `sale_status` enum('Completed','In Progress','Refunded') DEFAULT 'In Progress',
  `payment_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales_and_billing`
--

INSERT INTO `sales_and_billing` (`sale_id`, `customer_name`, `customer_email`, `sale_date`, `total_amount`, `payment_status`, `payment_method`, `billing_address`, `shipping_address`, `product_details`, `quantity`, `sale_status`, `payment_date`) VALUES
(1, 'John Doe', 'johndoe@example.com', '2024-11-25', 150.00, 'Paid', 'Credit Card', '1234 Elm St, Springfield, IL', '1234 Elm St, Springfield, IL', 'Vacuum Flask, 2L; T-shirt, M', 2, 'Completed', '2024-11-25'),
(2, 'Jane Smith', 'janesmith@example.com', '2024-11-24', 99.99, 'Pending', 'Cash', '4321 Oak St, Springfield, IL', '4321 Oak St, Springfield, IL', 'Smartphone Case, Black; Power Bank, 5000mAh', 3, 'In Progress', NULL),
(3, 'Mike Johnson', 'mikejohnson@example.com', '2024-11-23', 250.00, 'Paid', 'Debit Card', '5678 Pine St, Chicago, IL', '5678 Pine St, Chicago, IL', 'Laptop, 15.6\"; Wireless Mouse', 1, 'Completed', '2024-11-23'),
(4, 'Emily White', 'emilywhite@example.com', '2024-11-22', 75.00, 'Canceled', 'Bank Transfer', '9876 Birch St, Naperville, IL', '9876 Birch St, Naperville, IL', 'Headphones, Over-Ear', 1, 'Refunded', '2024-11-22'),
(5, 'Alex Green', 'alexgreen@example.com', '2024-11-21', 120.00, 'Paid', 'Credit Card', '6543 Maple St, Chicago, IL', '6543 Maple St, Chicago, IL', 'Smartwatch, Black; USB Charger', 1, 'Completed', '2024-11-21'),
(8, 'adfad', 'didar@gmail.com', '2024-12-20', 33.00, 'Paid', 'Credit Card', '160/2 Kuril', '160/2 Kuril', 'adsfad', 33, 'Completed', '2024-12-13'),
(9, 'adfad', 'didar@gmail.com', '2024-12-20', 33.00, 'Paid', 'Credit Card', '160/2 Kuril', '160/2 Kuril', 'adsfad', 33, 'Completed', '2024-12-13'),
(10, 'adfad', 'didar@gmail.com', '2024-12-20', 33.00, 'Paid', 'Credit Card', '160/2 Kuril', '160/2 Kuril', 'adsfad', 33, 'Completed', '2024-12-13'),
(11, 'adfad', 'didar@gmail.com', '2024-12-20', 33.00, 'Paid', 'Credit Card', '160/2 Kuril', '160/2 Kuril', 'adsfad', 33, 'Completed', '2024-12-13');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`Cid`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `customeraddress`
--
ALTER TABLE `customeraddress`
  ADD PRIMARY KEY (`address_id`),
  ADD KEY `Cid` (`Cid`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`OrderId`),
  ADD KEY `Cid` (`Cid`);

--
-- Indexes for table `premiumcustomer`
--
ALTER TABLE `premiumcustomer`
  ADD PRIMARY KEY (`PremiumCid`),
  ADD KEY `Cid` (`Cid`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `rack_management`
--
ALTER TABLE `rack_management`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `sales_and_billing`
--
ALTER TABLE `sales_and_billing`
  ADD PRIMARY KEY (`sale_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `Cid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `customeraddress`
--
ALTER TABLE `customeraddress`
  MODIFY `address_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `OrderId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `sales_and_billing`
--
ALTER TABLE `sales_and_billing`
  MODIFY `sale_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `customeraddress`
--
ALTER TABLE `customeraddress`
  ADD CONSTRAINT `customeraddress_ibfk_1` FOREIGN KEY (`Cid`) REFERENCES `customer` (`Cid`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`Cid`) REFERENCES `customer` (`Cid`) ON DELETE CASCADE;

--
-- Constraints for table `premiumcustomer`
--
ALTER TABLE `premiumcustomer`
  ADD CONSTRAINT `premiumcustomer_ibfk_1` FOREIGN KEY (`Cid`) REFERENCES `customer` (`Cid`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
