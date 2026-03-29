-- Migration: Add image field to sua table
-- This migration adds support for product images

ALTER TABLE sua ADD COLUMN hinh_anh VARCHAR(255) DEFAULT NULL AFTER mo_ta;
