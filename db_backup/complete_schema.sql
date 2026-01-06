-- Complete eClass Database Schema
-- Import this in phpMyAdmin

USE `eClass_db`;

-- Attendance Table
CREATE TABLE IF NOT EXISTS `attendance_tbl` (
  `attendance_ID` int(11) NOT NULL AUTO_INCREMENT,
  `s_ID` int(11) DEFAULT NULL,
  `student_entity_ID` int(11) DEFAULT NULL,
  `section_ID` int(11) DEFAULT NULL,
  `subject_ID` int(11) DEFAULT NULL,
  `sy_ID` int(11) DEFAULT NULL,
  `attendance_date` date DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`attendance_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Teacher Assignment Table
CREATE TABLE IF NOT EXISTS `teacher_assignment_tbl` (
  `assignment_ID` int(11) NOT NULL AUTO_INCREMENT,
  `teacher_ID` int(11) DEFAULT NULL,
  `section_ID` int(11) DEFAULT NULL,
  `subject_ID` int(11) DEFAULT NULL,
  `sy_ID` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`assignment_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Student Parent Table
CREATE TABLE IF NOT EXISTS `student_parent_tbl` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_entity_ID` int(11) DEFAULT NULL,
  `parent_ID` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
