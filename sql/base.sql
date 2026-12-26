CREATE DATABASE IF NOT EXISTS footmanager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE footmanager;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 role ENUM('admin','user') NOT NULL DEFAULT 'user',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE teams (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 city VARCHAR(100) NOT NULL,
 coach VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE players (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 age INT NOT NULL,
 position VARCHAR(50) NOT NULL,
 number INT NOT NULL,
 team_id INT NOT NULL,
 CONSTRAINT fk_players_team FOREIGN KEY (team_id) REFERENCES teams(id)
 ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE matches (
 id INT AUTO_INCREMENT PRIMARY KEY,
 home_team_id INT NOT NULL,
 away_team_id INT NOT NULL,
 match_date DATE NOT NULL,
 home_score INT NOT NULL DEFAULT 0,
 away_score INT NOT NULL DEFAULT 0,
 CONSTRAINT fk_match_home FOREIGN KEY (home_team_id) REFERENCES teams(id),
 CONSTRAINT fk_match_away FOREIGN KEY (away_team_id) REFERENCES teams(id)
) ENGINE=InnoDB;

INSERT INTO teams (name, city, coach) VALUES
('Raja Club Athletic','Casablanca','Coach A'),
('Wydad Athletic Club','Casablanca','Coach B'),
('FAR Rabat','Rabat','Coach C');

INSERT INTO players (name,age,position,number,team_id) VALUES
('Player One',22,'Goalkeeper',1,1),
('Player Two',24,'Defender',2,1),
('Player Three',21,'Defender',3,1),
('Player Four',23,'Midfielder',8,1),
('Player Five',25,'Forward',9,1),
('Player Six',22,'Goalkeeper',1,2),
('Player Seven',24,'Defender',4,2),
('Player Eight',23,'Midfielder',10,2),
('Player Nine',21,'Forward',11,3),
('Player Ten',26,'Midfielder',6,3);

INSERT INTO matches (home_team_id,away_team_id,match_date,home_score,away_score) VALUES
(1,2,'2026-12-20',2,1),
(2,3,'2026-12-21',1,1),
(1,3,'2026-12-22',3,0);
