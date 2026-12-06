-- =====================================================
-- Name: Abdullah Aljadani
-- ID: 2342239
-- CPIT-405 Lab 10 - NBA Player Stats
-- Database creation and sample data (MariaDB)
-- =====================================================

DROP DATABASE IF EXISTS `nba_stats`;
CREATE DATABASE `nba_stats`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `nba_stats`;

-- -----------------------------------------------------
-- Table: teams
-- -----------------------------------------------------
CREATE TABLE `teams` (
  `id`           INT NOT NULL AUTO_INCREMENT,
  `name`         VARCHAR(60) NOT NULL,
  `abbreviation` CHAR(3) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_teams_abbreviation` (`abbreviation`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- -----------------------------------------------------
-- Table: players (stats are per game)
-- -----------------------------------------------------
CREATE TABLE `players` (
  `id`       INT NOT NULL AUTO_INCREMENT,
  `name`     VARCHAR(100) NOT NULL,
  `team_id`  INT NOT NULL,
  `points`   DECIMAL(3,1) NOT NULL DEFAULT 0,
  `rebounds` DECIMAL(3,1) NOT NULL DEFAULT 0,
  `assists`  DECIMAL(3,1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_players_team` (`team_id`),
  CONSTRAINT `fk_players_team`
    FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- -----------------------------------------------------
-- Table: comments (fan comments about a player)
-- -----------------------------------------------------
CREATE TABLE `comments` (
  `id`         INT NOT NULL AUTO_INCREMENT,
  `player_id`  INT NOT NULL,
  `author`     VARCHAR(60) NOT NULL,
  `body`       VARCHAR(500) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_comments_player` (`player_id`),
  CONSTRAINT `fk_comments_player`
    FOREIGN KEY (`player_id`) REFERENCES `players` (`id`)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =====================================================
-- Sample data (the players from Lab 5)
-- =====================================================
INSERT INTO `teams` (`id`, `name`, `abbreviation`) VALUES
(1,  'Boston Celtics',         'BOS'),
(2,  'Cleveland Cavaliers',    'CLE'),
(3,  'Dallas Mavericks',       'DAL'),
(4,  'Denver Nuggets',         'DEN'),
(5,  'Indiana Pacers',         'IND'),
(6,  'Los Angeles Clippers',   'LAC'),
(7,  'Los Angeles Lakers',     'LAL'),
(8,  'Miami Heat',             'MIA'),
(9,  'Milwaukee Bucks',        'MIL'),
(10, 'Minnesota Timberwolves', 'MIN'),
(11, 'New York Knicks',        'NYK'),
(12, 'Oklahoma City Thunder',  'OKC'),
(13, 'Orlando Magic',          'ORL'),
(14, 'Philadelphia 76ers',     'PHI'),
(15, 'Phoenix Suns',           'PHX');

INSERT INTO `players` (`id`, `name`, `team_id`, `points`, `rebounds`, `assists`) VALUES
(1,  'Joel Embiid',             14, 33.0, 10.8, 5.7),
(2,  'Jalen Brunson',           11, 32.4,  3.3, 7.5),
(3,  'Shai Gilgeous-Alexander', 12, 30.2,  7.2, 6.4),
(4,  'Tyrese Maxey',            14, 29.8,  5.2, 6.8),
(5,  'Donovan Mitchell',         2, 29.6,  5.4, 4.7),
(6,  'Luka Doncic',              3, 28.9,  9.5, 8.1),
(7,  'Nikola Jokic',             4, 28.7, 13.4, 8.7),
(8,  'Anthony Davis',            7, 27.8, 15.6, 4.0),
(9,  'LeBron James',             7, 27.8,  6.8, 8.8),
(10, 'Anthony Edwards',         10, 27.6,  7.0, 6.5),
(11, 'Devin Booker',            15, 27.5,  3.3, 6.0),
(12, 'Paolo Banchero',          13, 27.0,  8.6, 4.0),
(13, 'Kevin Durant',            15, 26.8,  6.5, 3.3),
(14, 'Jayson Tatum',             1, 25.0,  9.7, 6.3),
(15, 'Khris Middleton',          9, 24.7,  9.2, 4.7),
(16, 'Jaylen Brown',             1, 23.9,  5.9, 3.3),
(17, 'Bam Adebayo',              8, 22.6,  9.4, 3.8),
(18, 'Kyrie Irving',             3, 22.1,  3.7, 5.1),
(19, 'Pascal Siakam',            5, 21.6,  7.5, 3.8),
(20, 'James Harden',             6, 21.2,  4.5, 8.0);

INSERT INTO `comments` (`player_id`, `author`, `body`, `created_at`) VALUES
(7,  'Fahad',    'Jokic makes every teammate better. Best passer among big men.', '2026-11-20 19:30:00'),
(9,  'Mohammad', 'Still putting up these numbers after so many seasons is amazing.', '2026-11-22 21:05:00'),
(3,  'Sara',     'SGA is so smooth getting to the rim.', '2026-11-25 18:45:00'),
(6,  'Omar',     'Luka triple-doubles never get old.', '2026-11-28 20:10:00');
