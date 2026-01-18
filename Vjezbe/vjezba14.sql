CREATE TABLE `tvz_users` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE latin2_croatian_ci DEFAULT NULL,
  `lastname` varchar(50) COLLATE latin2_croatian_ci DEFAULT NULL,
  `username` varchar(100) COLLATE latin2_croatian_ci NOT NULL,
  `password` varchar(100) COLLATE latin2_croatian_ci NOT NULL,
  `about` text COLLATE latin2_croatian_ci DEFAULT NULL,
  `created` tinyint(1) UNSIGNED NOT NULL,
  `modified` tinyint(1) UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username_key` (`username`)
) ENGINE=InnoDB
DEFAULT CHARSET=latin2
COLLATE=latin2_croatian_ci;
