-- Database Updates for Package Detail Page Support
-- Run this to update your existing database

-- Add terms_conditions field to packages table
ALTER TABLE `ts_packages`
ADD COLUMN `terms_conditions` TEXT DEFAULT NULL AFTER `tour_exclusions`;

-- Update testimonials table to have proper image fields
ALTER TABLE `ts_testimonials`
CHANGE COLUMN `image` `image_url` varchar(500) DEFAULT NULL,
ADD COLUMN `filename` varchar(255) DEFAULT NULL AFTER `image_url`;

-- Update rating field to be integer instead of decimal
ALTER TABLE `ts_testimonials`
CHANGE COLUMN `rating` `rating` int(11) DEFAULT 5;

-- Add breadcrumb field to packages
ALTER TABLE `ts_packages`
ADD COLUMN `breadcrumb_title` varchar(255) DEFAULT NULL AFTER `name`;
