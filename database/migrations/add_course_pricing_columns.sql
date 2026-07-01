-- Add pricing promotion columns to courses
ALTER TABLE `courses`
    ADD COLUMN `discount` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'Discount percentage (0-100)' AFTER `price`,
    ADD COLUMN `offer` varchar(255) DEFAULT NULL COMMENT 'Promotional offer label' AFTER `discount`,
    ADD COLUMN `scholarship` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT 'Scholarship amount in BDT' AFTER `offer`;
