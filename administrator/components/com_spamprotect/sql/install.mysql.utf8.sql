CREATE TABLE IF NOT EXISTS `#__spamprotect_logs` (
	`id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
	`timestamp` DATETIME NOT NULL,
	`flag` VARCHAR(255) NULL DEFAULT '0' COMMENT 'Flags which triggered an action.',
	`action` VARCHAR(255) NULL DEFAULT '0',
	`ip` VARCHAR(255) NULL DEFAULT '0' COMMENT 'User ip.',
	`location` VARCHAR(255) NULL DEFAULT '0' COMMENT 'Country code.',
	`email` VARCHAR(254) NULL DEFAULT '0',
	`username` VARCHAR(255) NULL DEFAULT '0',
	`user_id` INT(11) NULL DEFAULT '0',
	INDEX `id` (`id`)
)
COLLATE='latin1_swedish_ci'
ENGINE=MyISAM;

