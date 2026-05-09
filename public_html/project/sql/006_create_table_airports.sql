CREATE TABLE `IT202-SP26-Airports` (
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `api_id` VARCHAR(20) UNIQUE NULL,
    `icao` VARCHAR(10),
    `iata` VARCHAR(10),
    `airport_name` VARCHAR(255) NOT NULL,
    `city` VARCHAR(100),
    `state_region` VARCHAR(100),
    `country_code` VARCHAR(10),
    `country_name` VARCHAR(100),
    `latitude` DECIMAL(10,7),
    `longitude` DECIMAL(10,7),
    `timezone` VARCHAR(100),
    `created` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `modified` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `is_api` TINYINT(1) DEFAULT '1'
)