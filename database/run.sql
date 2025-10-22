CREATE DATABASE IF NOT EXISTS `forum` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `forum`;

DROP TABLE IF EXISTS `testy3`;

CREATE TABLE `testy3` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `email` VARCHAR( 100 ) NOT NULL,
    `password` VARCHAR( 60 ) NOT NULL
);

DROP TABLE IF EXISTS `account_data`;

CREATE TABLE `account_data`(
    `id` INT NOT NULL,
    `firstname` VARCHAR( 20 ) NOT NULL,
    `lastname` VARCHAR( 30 ) NOT NULL,
    `birth` TIMESTAMP NOT NULL,
    CONSTRAINT `FK_ad_a` FOREIGN KEY ( `id` ) REFERENCES `account`( `id` )
);
