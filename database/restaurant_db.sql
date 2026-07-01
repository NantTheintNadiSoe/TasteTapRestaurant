-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 01, 2026 at 05:50 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `restaurant_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `CustomerID` int(11) NOT NULL,
  `CustomerName` varchar(30) NOT NULL,
  `UserName` varchar(30) NOT NULL,
  `Email` varchar(30) NOT NULL,
  `Password` varchar(30) NOT NULL,
  `PhoneNumber` varchar(30) NOT NULL,
  `Address` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`CustomerID`, `CustomerName`, `UserName`, `Email`, `Password`, `PhoneNumber`, `Address`) VALUES
(1, 'Sophia Taylor', 'Sophia', 'Su123@gmail.com', 'Su123#12sy', '098978897678', 'Yangon'),
(2, 'David Brown', 'David', 'Phoo123@gmail.com', 'Phoo123#123', '09989767899', 'Yangon'),
(4, 'Olivia Davis', 'Olivia', 'Olivia123@gmail.com', 'Olivia12#23', '0988475868', 'Yangon'),
(6, 'Emily Johnson', 'Emily', 'Emily123@gmail.com', 'Emily123@12', '0989888878', 'Yangon'),
(7, 'Jessica Taylor', 'Jessica', 'Jessica123@gmail.com', 'Jessica123@12', '0957684933', 'Yangon'),
(8, 'Jessica Taylor', 'Taylor', 'Jessica123@gmail.com 	', 'Jessiac123@12', '09768998767', 'Yangon'),
(9, 'Ella Theint', 'Ella', 'Ella@gmail.com', 'Ella123#12', '09958475858', 'Yangon');

-- --------------------------------------------------------

--
-- Table structure for table `delivery`
--

CREATE TABLE `delivery` (
  `DeliveryCode` varchar(20) NOT NULL,
  `StaffID` int(11) NOT NULL,
  `DeliveryDate` date NOT NULL,
  `DeliveryTime` time NOT NULL,
  `DeliveryAddress` varchar(50) NOT NULL,
  `DeliveryStatus` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `delivery`
--

INSERT INTO `delivery` (`DeliveryCode`, `StaffID`, `DeliveryDate`, `DeliveryTime`, `DeliveryAddress`, `DeliveryStatus`) VALUES
('Dl-000001', 1, '2024-07-14', '08:00:00', '123 Example Road, Hlaing Township', 'Confirmed'),
('Dl-000002', 2, '2024-07-14', '10:00:00', '789 Kaba Aye Pagoda Road Mayangone Township', 'Confirmed'),
('Dl-000003', 2, '2024-07-15', '09:00:00', 'Lanmadaw', 'Confirmed');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `FeedbackID` int(11) NOT NULL,
  `CustomerID` int(11) NOT NULL,
  `FeedbackDate` date NOT NULL,
  `Feedback` varchar(100) NOT NULL,
  `Rating` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`FeedbackID`, `CustomerID`, `FeedbackDate`, `Feedback`, `Rating`) VALUES
(1, 0, '2024-06-10', 'gggghhyusiodo', 4),
(2, 2, '2024-06-12', 'hjjkk', 3),
(3, 1, '2024-07-07', 'I like your food so much. But I think your service is a little horrible.', 3),
(4, 7, '2024-07-07', 'I like your food so much. But I think your service is a little horrible.', 3),
(5, 7, '2024-07-14', 'The service was excellent, and the food was delicious.', 5);

-- --------------------------------------------------------

--
-- Table structure for table `food`
--

CREATE TABLE `food` (
  `FoodID` int(11) NOT NULL,
  `MenuID` int(11) NOT NULL,
  `FoodName` varchar(100) NOT NULL,
  `FoodImage` varchar(255) NOT NULL,
  `Price` int(11) NOT NULL,
  `Quantity` int(11) NOT NULL,
  `Discount` int(11) NOT NULL,
  `Rating` int(11) NOT NULL,
  `Ingredient` varchar(200) NOT NULL,
  `Calorie` varchar(30) NOT NULL,
  `Description` varchar(100) NOT NULL,
  `Status` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `food`
--

INSERT INTO `food` (`FoodID`, `MenuID`, `FoodName`, `FoodImage`, `Price`, `Quantity`, `Discount`, `Rating`, `Ingredient`, `Calorie`, `Description`, `Status`) VALUES
(9, 1, 'Mohinga', 'images/_mohinga.jpg', 1000, 30, 5, 4, 'Rice noodles, fish broth, lemongrass, banana stem', '400kcal', 'Traditional Myanmar fish soup', 'Available'),
(10, 1, 'Shan Noodle', 'images/_shannoodle.jpg', 2500, 30, 0, 3, 'noodles, chicken, tomatoes, garlic', '350Kcal', 'Shan-Style noodle with chicken', 'Available'),
(13, 2, 'Thai Red Prawn Curry', 'images/_Thairedcurryprawn.jpg', 5000, 10, 0, 5, 'Prawns, red curry paste, coconut milk, bell peppers, bamboo shoots, Thai basil, fish sauce, palm sugar, lime leaves', '500Kcal', 'Medium', 'Available'),
(14, 11, 'Roast Chicken', 'images/_roastedchicken.jpg', 10000, 30, 0, 4, 'Chicken, Olive oil, Garlic, Herbs, Lemon', '500', 'Whole roast chicken seasoned with garlic and herbs', 'Available'),
(15, 2, 'Beef Steak', 'images/_beef.jpg', 10000, 30, 0, 3, 'Beef steak, Salt, Pepper, Garlic, Butter', '700', 'Juicy beef steak cooked to perfection with garlic butter', 'Available'),
(16, 11, 'Grilled Salmon', 'images/_grilled-salmon.jpg', 8000, 50, 0, 3, 'Salmon fillet, Olive oil, Lemon, Garlic, Herbs', '450', 'Grilled salmon fillet served with lemon garlic sauce and herbs', 'Available'),
(17, 2, 'Grilled Chicken with Vegetables', 'images/_Grilled-Chicken.jpg', 12000, 50, 0, 4, 'Chicken breast, mixed vegetables (carrots, broccoli, bell peppers), olive oil, garlic, herbs, salt, pepper', '450 Kcal', 'A healthy and delicious grilled chicken breast served with a medley of fresh vegetables. Perfectly s', 'Available'),
(18, 2, 'Spaghetti Bolognese', 'images/_spaghetti.jpeg', 15000, 30, 0, 3, 'Spaghetti, ground beef, tomatoes, onions, garlic, olive oil, basil, oregano, salt, pepper', '500Kcal', 'A hearty and satisfying meal', 'Available'),
(19, 13, 'Cappuccino', 'images/_cappuccino.jpg', 2500, 30, 0, 3, 'Coffee, sugar, milk', '150Kcal', 'Perfect coffee', 'Available'),
(20, 12, 'Orange Juice', 'images/_orangejuice.jpg', 1500, 50, 0, 3, 'oranges', '100Kcal', 'Fresh Juice with Vitamin C', 'Available'),
(21, 10, 'Spring Rolls', 'images/_springroll.jpg', 5000, 50, 0, 5, 'Rice Paper, Vegetables, Shrimp, Herbs', '150Kcal', 'Fresh spring roll', 'Available'),
(22, 1, 'Pancake', 'images/_pancake.jpg', 4000, 50, 0, 4, 'Flour, Milk, Eggs, banana, Baking Powder, Sugar, Butter', '200Kcal', 'Pancake with banana', 'Available'),
(23, 8, 'Chocolate Cake', 'images/_chocolatecakes.jpg', 10000, 50, 0, 4, 'Flour, Baking Powder, Sugar, Cocoa, Eggs, Milk, Butter', '600Kcal', 'Medium', 'Available'),
(24, 13, 'Green Tea', 'images/_greentea.jpeg', 1000, 50, 0, 3, 'Green Tea Leaves, Water', '0Kcal', 'Hot Green tea', 'Available'),
(25, 9, 'Grilled Cheese Sandwich', 'images/_grilledcheesesandwich.jpg', 5000, 30, 0, 3, 'Bread, Cheese, Butter', '400Kcal', 'medium size', 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `menutype`
--

CREATE TABLE `menutype` (
  `MenuID` int(11) NOT NULL,
  `MenuTypeName` varchar(50) NOT NULL,
  `MenuTypeImage` varchar(255) NOT NULL,
  `Status` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menutype`
--

INSERT INTO `menutype` (`MenuID`, `MenuTypeName`, `MenuTypeImage`, `Status`) VALUES
(1, 'Breakfast', 'images/_breakfast.jpeg', 'Available'),
(2, 'Main Course', 'images/_maincourse.webp', 'Available'),
(8, 'Dessert', 'images/_dessert1.jpg', 'Available'),
(9, 'Lunch', 'images/_lunch.jpg', 'Available'),
(10, 'Appetizer', 'images/_appetizers.jpg', 'Available'),
(11, 'Dinner', 'images/_dinner.jpg', 'Available'),
(12, 'Juice', 'images/_juices.jpg', 'Available'),
(13, 'Coffee&Tea', 'images/_coffeetea.jpg', 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `orderdetails`
--

CREATE TABLE `orderdetails` (
  `OrderCode` varchar(20) NOT NULL,
  `FoodID` int(11) NOT NULL,
  `Price` int(11) NOT NULL,
  `Quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orderdetails`
--

INSERT INTO `orderdetails` (`OrderCode`, `FoodID`, `Price`, `Quantity`) VALUES
('Or-000002', 9, 1000, 5),
('Or-000002', 10, 2500, 2),
('Or-000003', 9, 1000, 3),
('Or-000004', 10, 2500, 5),
('Or-000005', 9, 1000, 2),
('Or-000005', 10, 2500, 3),
('Or-000006', 13, 5000, 4),
('Or-000007', 15, 10000, 2),
('Or-000007', 18, 15000, 2),
('Or-000008', 17, 12000, 2);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `OrderCode` varchar(20) NOT NULL,
  `OrderDate` date NOT NULL,
  `CustomerID` int(11) NOT NULL,
  `DeliveryCode` varchar(20) NOT NULL,
  `PaymentType` varchar(30) NOT NULL,
  `TotalQuantity` int(11) NOT NULL,
  `TotalAmount` int(11) NOT NULL,
  `TaxAmount` int(11) NOT NULL,
  `Status` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`OrderCode`, `OrderDate`, `CustomerID`, `DeliveryCode`, `PaymentType`, `TotalQuantity`, `TotalAmount`, `TaxAmount`, `Status`) VALUES
('Or-000001', '2024-07-13', 4, 'Dl-000001', 'COD', 5, 4750, 250, 'Pending'),
('Or-000002', '2024-07-13', 4, 'Dl-000002', 'COD', 7, 9750, 500, 'Confirmed'),
('Or-000003', '2024-07-13', 1, 'Dl-000001', 'Master', 3, 2850, 150, 'Confirmed'),
('Or-000004', '2024-07-13', 1, 'Dl-000001', 'COD', 5, 12500, 625, 'Confirmed'),
('Or-000005', '2024-07-13', 1, 'Dl-000002', 'COD', 5, 9400, 475, 'Confirmed'),
('Or-000006', '2024-07-14', 1, 'Dl-000003', 'COD', 4, 20000, 1000, 'Confirmed'),
('Or-000007', '2024-07-17', 7, 'Dl-000004', 'COD', 4, 50000, 2500, 'Confirmed'),
('Or-000008', '2024-07-17', 7, 'Dl-000005', 'COD', 2, 24000, 1200, 'Confirmed');

-- --------------------------------------------------------

--
-- Table structure for table `reservationdetail`
--

CREATE TABLE `reservationdetail` (
  `ReservationCode` varchar(20) NOT NULL,
  `TableID` int(11) NOT NULL,
  `Prepaid` int(11) NOT NULL,
  `PaymentMethod` varchar(50) NOT NULL,
  `Status` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservationdetail`
--

INSERT INTO `reservationdetail` (`ReservationCode`, `TableID`, `Prepaid`, `PaymentMethod`, `Status`) VALUES
('R_000001', 2, 10000, '0', ''),
('R_000011', 2, 4000, 'credit_card', 'Pending'),
('R_000011', 2, 4000, 'credit_card', 'Pending'),
('R_000012', 4, 8000, 'credit_card', 'Pending'),
('R_000015', 2, 4000, 'credit_card', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `ReservationCode` varchar(20) NOT NULL,
  `CustomerID` int(11) NOT NULL,
  `ReservationDate` date NOT NULL,
  `Name` varchar(50) NOT NULL,
  `Email` varchar(30) NOT NULL,
  `PhoneNumber` varchar(30) NOT NULL,
  `Hour` time NOT NULL,
  `NumberOfGuests` int(11) NOT NULL,
  `SpecialRequests` varchar(100) NOT NULL,
  `Fees` int(11) NOT NULL,
  `Prepaid` int(11) NOT NULL,
  `Status` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`ReservationCode`, `CustomerID`, `ReservationDate`, `Name`, `Email`, `PhoneNumber`, `Hour`, `NumberOfGuests`, `SpecialRequests`, `Fees`, `Prepaid`, `Status`) VALUES
('R_000001', 1, '2024-06-18', ' 	Sophia Taylor', 'Su123@gmail.com', '09836374890', '09:00:00', 5, 'Birthday Cake', 0, 0, 'Pending'),
('R_000002', 2, '2024-06-30', 'Jackson', 'Jackson123@gmail.com', '098895', '00:00:00', 2, 'Birthday Cake', 0, 0, 'Pending'),
('R_000003', 2, '2024-06-30', 'Sophia Taylor', 'Sophia123@gmail.com', '0995869', '09:00:00', 6, 'Birthday Cake', 2000, 0, 'Pending'),
('R_000004', 2, '2024-07-01', 'Sophia Taylor', 'John123@gmail.com', '0957684933', '10:00:00', 5, 'Birthday Cake', 2000, 0, 'Pending'),
('R_000005', 2, '2024-07-01', 'Jackson', 'Jessica123@gmail.com', '0957684933', '10:00:00', 5, 'Birthday Cake', 0, 0, 'Pending'),
('R_000006', 8, '2024-06-30', 'Taylor', 'Jessica123@gmail.com', '0957684933', '10:00:00', 5, 'Birthday Cake', 2000, 10000, 'Pending'),
('R_000007', 8, '2024-06-30', 'Taylor', 'Jessica123@gmail.com', '0957684933', '10:00:00', 5, 'Birthday Cake', 2000, 10000, 'Pending'),
('R_000008', 4, '2024-06-30', 'Olive', 'oliva@gmail.com', '09934738237', '00:00:00', 5, 'BirthdayCake', 2000, 10000, 'Pending'),
('R_000009', 4, '2024-06-30', 'Olive', 'Olivia123@gmail.com', '0959685968', '00:00:00', 5, 'Birthday Cake', 2000, 10000, 'Pending'),
('R_000010', 7, '2024-06-30', 'Jackson', 'oliva@gmail.com', '09934738237', '00:00:00', 2, 'Birthday Cake', 2000, 4000, 'Pending'),
('R_000011', 2, '2024-06-30', 'Jackson', 'oliva@gmail.com', '0959685968', '11:00:00', 2, 'Birthday Cake', 2000, 4000, 'Pending'),
('R_000012', 9, '2024-07-01', 'Ella Theint', 'Ella@gmail.com', '09958475858', '09:00:00', 4, 'Birthday Cake', 2000, 8000, 'Pending'),
('R_000013', 6, '2024-06-30', 'Emily Johnson', 'Emily123@gmail.com', '0989888878', '10:00:00', 2, 'Birthday Cake', 2000, 4000, 'Pending'),
('R_000014', 9, '2024-07-01', 'Ella Theint', 'Emily123@gmail.com', '0959685968', '00:00:00', 2, 'Birthday Cake', 2000, 4000, 'Pending'),
('R_000015', 4, '2024-07-15', 'Olive', 'oliva@gmail.com', '0959685968', '09:00:00', 2, 'Please prepare a vegan meal for one guest.', 2000, 4000, 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `schedule`
--

CREATE TABLE `schedule` (
  `ScheduleCode` varchar(20) NOT NULL,
  `StaffID` int(11) NOT NULL,
  `ScheduleDate` date NOT NULL,
  `ShiftType` varchar(50) NOT NULL,
  `StartTime` time NOT NULL,
  `EndTime` time NOT NULL,
  `BreakTime` time NOT NULL,
  `Description` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schedule`
--

INSERT INTO `schedule` (`ScheduleCode`, `StaffID`, `ScheduleDate`, `ShiftType`, `StartTime`, `EndTime`, `BreakTime`, `Description`) VALUES
('Sc_000001', 1, '2024-07-08', 'Morning', '06:00:00', '00:00:00', '09:00:00', 'He will offer breakfast and early lunch preparation.'),
('Sc_000002', 2, '2024-07-08', 'Afternoon', '00:00:00', '18:00:00', '15:00:00', 'He will offer lunch. '),
('Sc_000003', 1, '2024-07-08', 'Night', '18:00:00', '22:00:00', '20:00:00', 'He offers dinner.'),
('Sc_000004', 1, '2024-07-07', 'Morning', '06:00:00', '00:00:00', '09:00:00', 'He offers breakfast and early lunch preparation.'),
('Sc_000005', 0, '2024-07-09', 'Evening', '15:00:00', '19:00:00', '17:00:00', 'He will offer dinner'),
('Sc_000006', 0, '2024-07-14', 'Morning', '06:00:00', '12:00:00', '09:00:00', 'He offers breakfast and lunch'),
('Sc_000007', 1, '2024-07-14', 'Night', '18:00:00', '23:00:00', '21:00:00', 'He Provides dinner for customer'),
('Sc_000008', 0, '2024-07-14', 'Select Shift Type', '19:00:00', '12:00:00', '22:00:00', 'He provides dinner for customer'),
('Sc_000009', 0, '2024-07-14', 'Morning', '06:00:00', '00:00:00', '09:00:00', 'He will provide breakfast and lunch.');

-- --------------------------------------------------------

--
-- Table structure for table `scheduledetails`
--

CREATE TABLE `scheduledetails` (
  `ScheduleCode` varchar(20) NOT NULL,
  `TownshipID` int(11) NOT NULL,
  `AssignedDate` date NOT NULL,
  `Status` varchar(30) NOT NULL,
  `Description` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `scheduledetails`
--

INSERT INTO `scheduledetails` (`ScheduleCode`, `TownshipID`, `AssignedDate`, `Status`, `Description`) VALUES
('', 9, '2024-06-16', 'pending', 'Night Shift'),
('Sc_000004', 9, '2024-07-07', 'In Progress', 'Staff shifts are currently in progress.'),
('Sc_000005', 0, '2024-07-07', 'In Progress', 'He is currently in progress'),
('Sc_000006', 10, '2024-07-13', 'In Progress', 'Staff shifts are currently in progress'),
('Sc_000007', 9, '2024-07-14', 'In Progress', ''),
('Sc_000008', 0, '2024-07-14', 'In Progress', '');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `StaffID` int(11) NOT NULL,
  `StaffName` varchar(30) NOT NULL,
  `StaffImage` varchar(255) NOT NULL,
  `UserName` varchar(30) NOT NULL,
  `Email` varchar(30) NOT NULL,
  `Password` varchar(30) NOT NULL,
  `PhoneNumber` varchar(30) NOT NULL,
  `DateOfBirth` date NOT NULL,
  `Address` varchar(50) NOT NULL,
  `Position` varchar(50) NOT NULL,
  `StartDate` date NOT NULL,
  `Experience` varchar(50) NOT NULL,
  `Salary` int(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`StaffID`, `StaffName`, `StaffImage`, `UserName`, `Email`, `Password`, `PhoneNumber`, `DateOfBirth`, `Address`, `Position`, `StartDate`, `Experience`, `Salary`) VALUES
(1, 'Thomas Htet', '', 'Thomas', 'Thomas123@gmail.com', 'Thomas123@12', '09887988689', '2000-12-15', 'Yangon', 'Manger', '2023-06-05', '2 years', 700000),
(2, 'John Smith', 'images/_john.png', 'John', 'John123@gmail.com', 'John123#23', '09836475869', '1998-04-09', 'Yangon', 'Manger', '2022-06-01', '2 years', 500000),
(4, 'Adam Fan', 'images/_adam.png', 'Adam', 'Adam123@gmail.com', 'Adam123#123', '09974564535', '2002-01-08', 'Yangon', 'Admin', '2024-07-15', '2 years', 500000);

-- --------------------------------------------------------

--
-- Table structure for table `tables`
--

CREATE TABLE `tables` (
  `TableID` int(11) NOT NULL,
  `TableNumber` int(30) NOT NULL,
  `Capacity` int(30) NOT NULL,
  `Location` varchar(30) NOT NULL,
  `Status` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tables`
--

INSERT INTO `tables` (`TableID`, `TableNumber`, `Capacity`, `Location`, `Status`) VALUES
(1, 1, 4, 'Window Side', 'Active'),
(2, 2, 2, 'Near Entrance', 'Available'),
(4, 3, 4, 'Private room', 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `temp_delivery`
--

CREATE TABLE `temp_delivery` (
  `DeliveryCode` varchar(20) NOT NULL,
  `DeliveryDate` date NOT NULL,
  `DeliveryTime` time NOT NULL,
  `DeliveryAddress` varchar(50) NOT NULL,
  `DeliveryStatus` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `temp_delivery`
--

INSERT INTO `temp_delivery` (`DeliveryCode`, `DeliveryDate`, `DeliveryTime`, `DeliveryAddress`, `DeliveryStatus`) VALUES
('Dl-000001', '2024-07-14', '08:00:00', '123 Example Road, Hlaing Township', 'Confirmed'),
('Dl-000002', '2024-07-14', '10:00:00', '789 Kaba Aye Pagoda Road Mayangone Township', 'Confirmed'),
('Dl-000003', '2024-07-15', '09:00:00', 'Lanmadaw', 'Confirmed'),
('Dl-000004', '2024-07-17', '18:00:00', 'Lanmadaw', 'Pending'),
('Dl-000005', '2024-07-17', '18:00:00', '789 Kaba Aye Pagoda Road Mayangone Township', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `township`
--

CREATE TABLE `township` (
  `TownshipID` int(11) NOT NULL,
  `TownshipName` varchar(30) NOT NULL,
  `City` varchar(30) NOT NULL,
  `StreetAddress` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `township`
--

INSERT INTO `township` (`TownshipID`, `TownshipName`, `City`, `StreetAddress`) VALUES
(8, 'Kamayut', 'Yangon', 'No.123 Pyay Road'),
(9, 'Lanmadaw', 'Yangon', 'No. 123, Lanmadaw Street'),
(10, 'Hlaing Township', 'Yangon', '123 Example Road'),
(11, 'Dagon', 'Yangon', 'No. 47, Alan Pya Pagoda Road');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`CustomerID`);

--
-- Indexes for table `delivery`
--
ALTER TABLE `delivery`
  ADD PRIMARY KEY (`DeliveryCode`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`FeedbackID`);

--
-- Indexes for table `food`
--
ALTER TABLE `food`
  ADD PRIMARY KEY (`FoodID`);

--
-- Indexes for table `menutype`
--
ALTER TABLE `menutype`
  ADD PRIMARY KEY (`MenuID`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`OrderCode`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`ReservationCode`);

--
-- Indexes for table `schedule`
--
ALTER TABLE `schedule`
  ADD PRIMARY KEY (`ScheduleCode`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`StaffID`);

--
-- Indexes for table `tables`
--
ALTER TABLE `tables`
  ADD PRIMARY KEY (`TableID`);

--
-- Indexes for table `temp_delivery`
--
ALTER TABLE `temp_delivery`
  ADD PRIMARY KEY (`DeliveryCode`);

--
-- Indexes for table `township`
--
ALTER TABLE `township`
  ADD PRIMARY KEY (`TownshipID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `CustomerID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `FeedbackID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `food`
--
ALTER TABLE `food`
  MODIFY `FoodID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `menutype`
--
ALTER TABLE `menutype`
  MODIFY `MenuID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `StaffID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tables`
--
ALTER TABLE `tables`
  MODIFY `TableID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `township`
--
ALTER TABLE `township`
  MODIFY `TownshipID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
