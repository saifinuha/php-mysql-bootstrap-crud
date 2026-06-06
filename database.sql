create database `crud_with_login`;

use `crud_with_login`;

CREATE TABLE `user` (
  `id` int(9) NOT NULL auto_increment,
  `name` varchar(100),
  `email` varchar(100),
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'user',  
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB;

CREATE TABLE `products` (
  `id` int(11) NOT NULL auto_increment,
  `name` varchar(100) NOT NULL,
  `qty` int(5) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `user_id` int(11) NOT NULL,
  PRIMARY KEY  (`id`),
  CONSTRAINT FK_products_1
  FOREIGN KEY (user_id) REFERENCES user(id)
  ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;
