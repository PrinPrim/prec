-- phpMyAdmin SQL Dump
-- version 2.10.3
-- http://www.phpmyadmin.net
-- 
-- โฮสต์: localhost
-- เวลาในการสร้าง: 
-- รุ่นของเซิร์ฟเวอร์: 5.0.51
-- รุ่นของ PHP: 5.2.6

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";

-- 
-- ฐานข้อมูล: `precdata`
-- 
CREATE DATABASE `precdata` DEFAULT CHARACTER SET tis620 COLLATE tis620_thai_ci;
USE `precdata`;

-- --------------------------------------------------------

-- 
-- โครงสร้างตาราง `court_case`
-- 

CREATE TABLE `court_case` (
  `id` int(11) NOT NULL auto_increment,
  `black_case` varchar(50) NOT NULL,
  `red_case` varchar(50) NOT NULL,
  `order_date` date NOT NULL,
  `due_date` date NOT NULL,
  `status_case` varchar(100) NOT NULL default 'รอดำเนินการ',
  `ems_no` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL default CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=tis620 AUTO_INCREMENT=16 ;

-- 
-- dump ตาราง `court_case`
-- 

INSERT INTO `court_case` VALUES (5, 'พ25/2569', 'พ25/2569', '2026-05-07', '2026-05-26', 'ออกหนังสือรับรองคดีแล้ว', '', '2026-05-28 10:06:08');
INSERT INTO `court_case` VALUES (13, 'พ25/2569', 'พ25/2569', '2026-05-28', '2026-05-28', 'รอดำเนินการ', '', '2026-05-28 10:17:07');
INSERT INTO `court_case` VALUES (15, 'พ25/2569', 'พ25/2569', '2026-05-09', '2026-05-27', 'รอดำเนินการ', '', '2026-05-28 10:19:37');

-- --------------------------------------------------------

-- 
-- โครงสร้างตาราง `person`
-- 

CREATE TABLE `person` (
  `id` int(11) NOT NULL auto_increment,
  `citizen_id` varchar(20) character set utf8 NOT NULL,
  `fullname` varchar(255) character set utf8 NOT NULL,
  `DATETIME` datetime NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=tis620 AUTO_INCREMENT=1 ;

-- 
-- dump ตาราง `person`
-- 

