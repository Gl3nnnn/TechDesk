-- Migration: Add submitted_by_name column to tickets table
-- This allows specifying a custom submitter name when creating tickets

ALTER TABLE `tickets` ADD COLUMN `submitted_by_name` VARCHAR(100) DEFAULT NULL AFTER `user_id`;
