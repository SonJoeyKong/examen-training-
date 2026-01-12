-- Netfish Database Export voor XAMPP
-- Sla dit op als: C:\xampp\htdocs\netfish\netfish.sql

-- 1. Database aanmaken
CREATE DATABASE IF NOT EXISTS `netfish` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `netfish`;

-- 2. Videos tabel
CREATE TABLE `videos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titel` varchar(100) NOT NULL,
  `url` varchar(255) DEFAULT NULL,
  `jaar` int(4) DEFAULT NULL,
  `beschrijving` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Gebruikers tabel
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `naam` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `wachtwoord` varchar(255) NOT NULL,
  `is_admin` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Test data invoeren
INSERT INTO `videos` (`titel`, `jaar`, `beschrijving`) VALUES
('FEAR THE WALKING DEAD', 2015, 'In Los Angeles, een stad waar mensen komen om te ontsnappen aan hun verleden, volgen we een mysterieuze uitbraak.'),
('BLACKLIST', 2013, 'Een voormalige regeringsagent werkt samen met de FBI om gevaarlijke criminelen op te sporen.'),
('COLONY', 2016, 'In een bezet Los Angeles moeten een familie overleven onder buitenaardse bezetting.'),
('WALTERED WAY', 2018, 'Een leraar gaat undercover om drugsdealers op school te stoppen.');

INSERT INTO `users` (`naam`, `email`, `wachtwoord`, `is_admin`) VALUES
('Beheerder', 'mboRijnland@netfish.nl', '2c4s#', 1),
('Test Gebruiker', 'test@netfish.nl', 'wachtwoord123', 0);

-- 5. Indexen toevoegen voor snelheid
ALTER TABLE `videos` ADD INDEX `idx_titel` (`titel`);
ALTER TABLE `users` ADD UNIQUE INDEX `idx_email` (`email`);