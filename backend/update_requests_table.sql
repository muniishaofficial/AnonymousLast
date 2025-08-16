-- Add meeting_type column to existing Requests table
ALTER TABLE Requests ADD COLUMN meeting_type ENUM('online', 'offline') DEFAULT 'online' AFTER description;
