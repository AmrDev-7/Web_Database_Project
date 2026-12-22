/* ==========================================================
   epl_db.sql  |  MySQL copy of EPL_DB for the WEBSITE only
   Made from the SQL Server scripts in the EPL-Database repo (01_schema + 02..07)
   plus: the 4 website tables (Game_Score, User_Card, Saved_Squad, Squad_Player).
   The SQL Server database EPL_DB stays exactly as it is.

   HOW TO USE: phpMyAdmin -> Import (without choosing a database) -> this file -> Import.
   Importing again DELETES epl_db and builds it from scratch.
   ========================================================== */
DROP DATABASE IF EXISTS epl_db;
CREATE DATABASE epl_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE epl_db;
SET NAMES utf8mb4;

/* ==========================================================
   EPL_DB  |  01_schema.sql
   Owner   : Team Lead
   Purpose : All tables, keys and constraints (Relational Schema)
   Order   : Parent tables first, then child tables
   ========================================================== */

/* ----------------------------------------------------------
   1) Stadium
   ---------------------------------------------------------- */
CREATE TABLE Stadium (
    Stadium_ID      INT            NOT NULL,
    Stadium_Name    VARCHAR(100)  NOT NULL,
    City            VARCHAR(50)   NOT NULL,
    Capacity        INT            NOT NULL,
    CONSTRAINT PK_Stadium          PRIMARY KEY (Stadium_ID),
    CONSTRAINT UQ_Stadium_Name     UNIQUE (Stadium_Name),
    CONSTRAINT CK_Stadium_Capacity CHECK (Capacity > 0)
);

/* ----------------------------------------------------------
   2) Manager
   Derived (not stored): Age, Number_Of_Teams_Managed
   ---------------------------------------------------------- */
CREATE TABLE Manager (
    Manager_ID             INT            NOT NULL,
    First_Name             VARCHAR(50)   NOT NULL,
    Last_Name              VARCHAR(50)   NOT NULL,
    Nationality            VARCHAR(50)   NOT NULL,
    Birth_Date             DATE           NOT NULL,
    Total_Matches_Managed  INT            NOT NULL DEFAULT 0,
    Total_Wins             INT            NOT NULL DEFAULT 0,
    Image_URL              VARCHAR(300)  NULL,
    CONSTRAINT PK_Manager         PRIMARY KEY (Manager_ID),
    CONSTRAINT CK_Manager_Stats   CHECK (Total_Matches_Managed >= 0 AND Total_Wins >= 0),
    CONSTRAINT CK_Manager_Wins    CHECK (Total_Wins <= Total_Matches_Managed)
);

/* ----------------------------------------------------------
   3) Team
   Has_Home (1:1)  -> Stadium_ID         FK + UNIQUE
   Manages  (1:1)  -> Current_Manager_ID FK (NULL allowed)
   Derived (not stored): Total_Titles
   ---------------------------------------------------------- */
CREATE TABLE Team (
    Team_ID             INT            NOT NULL,
    Team_Name           VARCHAR(100)  NOT NULL,
    City                VARCHAR(50)   NOT NULL,
    Founded_Year        INT            NULL,
    Club_Logo_URL       VARCHAR(300)  NULL,
    Stadium_ID          INT            NOT NULL,
    Current_Manager_ID  INT            NULL,
    CONSTRAINT PK_Team            PRIMARY KEY (Team_ID),
    CONSTRAINT UQ_Team_Name       UNIQUE (Team_Name),
    CONSTRAINT UQ_Team_Stadium    UNIQUE (Stadium_ID),
    CONSTRAINT CK_Team_Founded    CHECK (Founded_Year BETWEEN 1850 AND 2026),
    CONSTRAINT FK_Team_Stadium    FOREIGN KEY (Stadium_ID)         REFERENCES Stadium (Stadium_ID),
    CONSTRAINT FK_Team_Manager    FOREIGN KEY (Current_Manager_ID) REFERENCES Manager (Manager_ID)
);


/* ----------------------------------------------------------
   4) Users   (named Users because USER is a reserved word)
   Follows (1:M) -> Favorite_Team_ID FK
   ---------------------------------------------------------- */
CREATE TABLE Users (
    User_ID            INT            AUTO_INCREMENT NOT NULL,
    Username           VARCHAR(50)   NOT NULL,
    Email              VARCHAR(100)  NOT NULL,
    Password           VARCHAR(255)  NOT NULL,
    Role               VARCHAR(10)   NOT NULL DEFAULT 'Fan',
    Registration_Date  DATE           NOT NULL DEFAULT (CURRENT_DATE),
    Favorite_Team_ID   INT            NOT NULL,
    CONSTRAINT PK_Users           PRIMARY KEY (User_ID),
    CONSTRAINT UQ_Users_Username  UNIQUE (Username),
    CONSTRAINT UQ_Users_Email     UNIQUE (Email),
    CONSTRAINT CK_Users_Email     CHECK (Email LIKE '%_@_%._%'),
    CONSTRAINT CK_Users_Role      CHECK (Role IN ('Admin', 'Fan')),
    CONSTRAINT FK_Users_Team      FOREIGN KEY (Favorite_Team_ID) REFERENCES Team (Team_ID)
);

/* ----------------------------------------------------------
   5) Player
   Plays_For (1:M) -> Current_Team_ID FK (NULL = retired / outside our 20 teams)
   Derived (not stored): Age, Number_Of_Teams_Played_For, Total_Career_Awards
   ---------------------------------------------------------- */
CREATE TABLE Player (
    Player_ID             INT            NOT NULL,
    First_Name            VARCHAR(50)   NOT NULL,
    Last_Name             VARCHAR(50)   NOT NULL,
    Nationality           VARCHAR(50)   NOT NULL,
    Position              VARCHAR(20)   NOT NULL,
    Birth_Date            DATE           NOT NULL,
    Market_Value          DECIMAL(6,2)   NULL,          -- in million EUR, NULL for retired players
    Total_Matches_Played  INT            NOT NULL DEFAULT 0,
    Total_Career_Goals    INT            NOT NULL DEFAULT 0,
    Total_Career_Assists  INT            NOT NULL DEFAULT 0,
    Image_URL             VARCHAR(300)  NULL,
    Current_Team_ID       INT            NULL,
    Overall_Rating        INT            NULL,          -- for Build Your Squad / 1v1 (website)
    Detailed_Position     VARCHAR(3)     NULL,          -- GK, LB, CB, RB, CM, CAM, LW, ST, RW
    CONSTRAINT PK_Player              PRIMARY KEY (Player_ID),
    CONSTRAINT CK_Player_Position     CHECK (Position IN ('Goalkeeper', 'Defender', 'Midfielder', 'Forward')),
    CONSTRAINT CK_Player_Market_Value CHECK (Market_Value >= 0),
    CONSTRAINT CK_Player_Stats        CHECK (Total_Matches_Played >= 0 AND Total_Career_Goals >= 0 AND Total_Career_Assists >= 0),
    CONSTRAINT CK_Player_Rating       CHECK (Overall_Rating BETWEEN 1 AND 99),
    CONSTRAINT CK_Player_DetailedPos  CHECK (Detailed_Position IN ('GK','LB','CB','RB','CM','CAM','LW','ST','RW')),
    CONSTRAINT CK_Player_PosMatch     CHECK (
           (Position = 'Goalkeeper' AND Detailed_Position = 'GK')
        OR (Position = 'Defender'   AND Detailed_Position IN ('LB','CB','RB'))
        OR (Position = 'Midfielder' AND Detailed_Position IN ('CM','CAM'))
        OR (Position = 'Forward'    AND Detailed_Position IN ('LW','ST','RW'))
    ),
    CONSTRAINT FK_Player_Team         FOREIGN KEY (Current_Team_ID) REFERENCES Team (Team_ID)
);

/* ----------------------------------------------------------
   6) Played_For   (M:N Player - Team, full career history)
   Start_Date is part of the PK: a player can return to the same club.
   ---------------------------------------------------------- */
CREATE TABLE Played_For (
    Player_ID                 INT   NOT NULL,
    Team_ID                   INT   NOT NULL,
    Start_Date                DATE  NOT NULL,
    End_Date                  DATE  NULL,               -- NULL = still at the club
    Matches_Played_With_Team  INT   NOT NULL DEFAULT 0,
    Goals_With_Team           INT   NOT NULL DEFAULT 0,
    Assists_With_Team         INT   NOT NULL DEFAULT 0,
    CONSTRAINT PK_Played_For        PRIMARY KEY (Player_ID, Team_ID, Start_Date),
    CONSTRAINT FK_PlayedFor_Player  FOREIGN KEY (Player_ID) REFERENCES Player (Player_ID),
    CONSTRAINT FK_PlayedFor_Team    FOREIGN KEY (Team_ID)   REFERENCES Team (Team_ID),
    CONSTRAINT CK_PlayedFor_Dates   CHECK (End_Date IS NULL OR End_Date > Start_Date),
    CONSTRAINT CK_PlayedFor_Stats   CHECK (Matches_Played_With_Team >= 0 AND Goals_With_Team >= 0 AND Assists_With_Team >= 0)
);

/* ----------------------------------------------------------
   7) Managed   (M:N Manager - Team, full managing history)
   ---------------------------------------------------------- */
CREATE TABLE Managed (
    Manager_ID       INT   NOT NULL,
    Team_ID          INT   NOT NULL,
    Start_Date       DATE  NOT NULL,
    End_Date         DATE  NULL,                        -- NULL = still managing
    Matches_Managed  INT   NOT NULL DEFAULT 0,
    Wins_With_Team   INT   NOT NULL DEFAULT 0,
    CONSTRAINT PK_Managed          PRIMARY KEY (Manager_ID, Team_ID, Start_Date),
    CONSTRAINT FK_Managed_Manager  FOREIGN KEY (Manager_ID) REFERENCES Manager (Manager_ID),
    CONSTRAINT FK_Managed_Team     FOREIGN KEY (Team_ID)    REFERENCES Team (Team_ID),
    CONSTRAINT CK_Managed_Dates    CHECK (End_Date IS NULL OR End_Date > Start_Date),
    CONSTRAINT CK_Managed_Stats    CHECK (Matches_Managed >= 0 AND Wins_With_Team >= 0 AND Wins_With_Team <= Matches_Managed)
);

/* ----------------------------------------------------------
   8) Player_Award
   ---------------------------------------------------------- */
CREATE TABLE Player_Award (
    Award_ID    INT            NOT NULL,
    Award_Name  VARCHAR(100)  NOT NULL,
    Award_Type  VARCHAR(30)   NOT NULL,
    CONSTRAINT PK_Player_Award    PRIMARY KEY (Award_ID),
    CONSTRAINT UQ_Award_Name      UNIQUE (Award_Name),
    CONSTRAINT CK_Award_Type      CHECK (Award_Type IN ('Scoring', 'Overall', 'Playmaking', 'Goalkeeping', 'Young Player'))
);

/* ----------------------------------------------------------
   9) Wins_Award   (M:N Player - Player_Award)
   ---------------------------------------------------------- */
CREATE TABLE Wins_Award (
    Player_ID  INT  NOT NULL,
    Award_ID   INT  NOT NULL,
    Times_Won  INT  NOT NULL,
    CONSTRAINT PK_Wins_Award        PRIMARY KEY (Player_ID, Award_ID),
    CONSTRAINT FK_WinsAward_Player  FOREIGN KEY (Player_ID) REFERENCES Player (Player_ID),
    CONSTRAINT FK_WinsAward_Award   FOREIGN KEY (Award_ID)  REFERENCES Player_Award (Award_ID),
    CONSTRAINT CK_WinsAward_Times   CHECK (Times_Won >= 1)
);

/* ----------------------------------------------------------
   10) Wins_Award_Years   (multivalued attribute Years_Won)
   Year_Won = the year the season ended (2015/16 -> 2016)
   ---------------------------------------------------------- */
CREATE TABLE Wins_Award_Years (
    Player_ID  INT  NOT NULL,
    Award_ID   INT  NOT NULL,
    Year_Won   INT  NOT NULL,
    CONSTRAINT PK_Wins_Award_Years   PRIMARY KEY (Player_ID, Award_ID, Year_Won),
    CONSTRAINT FK_AwardYears_Wins    FOREIGN KEY (Player_ID, Award_ID)
                                     REFERENCES Wins_Award (Player_ID, Award_ID) ON DELETE CASCADE,
    CONSTRAINT CK_AwardYears_Year    CHECK (Year_Won BETWEEN 1993 AND 2026)
);

/* ----------------------------------------------------------
   11) Trophy
   ---------------------------------------------------------- */
CREATE TABLE Trophy (
    Trophy_ID    INT            NOT NULL,
    Trophy_Name  VARCHAR(100)  NOT NULL,
    Category     VARCHAR(30)   NOT NULL,
    CONSTRAINT PK_Trophy          PRIMARY KEY (Trophy_ID),
    CONSTRAINT UQ_Trophy_Name     UNIQUE (Trophy_Name),
    CONSTRAINT CK_Trophy_Category CHECK (Category IN ('League', 'Domestic Cup', 'Super Cup', 'European'))
);

/* ----------------------------------------------------------
   12) Wins_Trophy   (M:N Team - Trophy)
   ---------------------------------------------------------- */
CREATE TABLE Wins_Trophy (
    Team_ID           INT  NOT NULL,
    Trophy_ID         INT  NOT NULL,
    Number_Of_Titles  INT  NOT NULL,
    CONSTRAINT PK_Wins_Trophy        PRIMARY KEY (Team_ID, Trophy_ID),
    CONSTRAINT FK_WinsTrophy_Team    FOREIGN KEY (Team_ID)   REFERENCES Team (Team_ID),
    CONSTRAINT FK_WinsTrophy_Trophy  FOREIGN KEY (Trophy_ID) REFERENCES Trophy (Trophy_ID),
    CONSTRAINT CK_WinsTrophy_Titles  CHECK (Number_Of_Titles >= 1)
);

/* ----------------------------------------------------------
   13) Wins_Trophy_Years   (multivalued attribute Years_Won)
   ---------------------------------------------------------- */
CREATE TABLE Wins_Trophy_Years (
    Team_ID    INT  NOT NULL,
    Trophy_ID  INT  NOT NULL,
    Year_Won   INT  NOT NULL,
    CONSTRAINT PK_Wins_Trophy_Years  PRIMARY KEY (Team_ID, Trophy_ID, Year_Won),
    CONSTRAINT FK_TrophyYears_Wins   FOREIGN KEY (Team_ID, Trophy_ID)
                                     REFERENCES Wins_Trophy (Team_ID, Trophy_ID) ON DELETE CASCADE,
    CONSTRAINT CK_TrophyYears_Year   CHECK (Year_Won BETWEEN 1993 AND 2026)
);


/* ==========================================================
   WEBSITE TABLES (MySQL copy only - not in the SQL Server EPL_DB)
   IDs are AUTO_INCREMENT because the rows are created from the website.
   Deleting a user deletes his scores, cards and squads (ON DELETE CASCADE).
   ========================================================== */

-- Scores of the games. Game_Name: HL_Goals, HL_Assists, HL_Value, Guess, BuildSquad, 1v1
CREATE TABLE Game_Score (
    Score_ID   INT          NOT NULL AUTO_INCREMENT,
    User_ID    INT          NOT NULL,
    Game_Name  VARCHAR(20)  NOT NULL,
    Score      INT          NOT NULL,
    Played_At  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT PK_Game_Score      PRIMARY KEY (Score_ID),
    CONSTRAINT FK_GameScore_User  FOREIGN KEY (User_ID) REFERENCES Users (User_ID) ON DELETE CASCADE,
    CONSTRAINT CK_GameScore_Game  CHECK (Game_Name IN ('HL_Goals', 'HL_Assists', 'HL_Value', 'Guess', 'BuildSquad', '1v1')),
    CONSTRAINT CK_GameScore_Score CHECK (Score >= 0)
);

-- Make Your Card: cards saved by users (the photo is not stored)
CREATE TABLE User_Card (
    Card_ID            INT          NOT NULL AUTO_INCREMENT,
    User_ID            INT          NOT NULL,
    Card_Name          VARCHAR(15)  NOT NULL,
    Detailed_Position  VARCHAR(3)   NOT NULL,
    Rating             INT          NOT NULL,
    PAC                INT          NOT NULL,
    DRI                INT          NOT NULL,
    SHO                INT          NOT NULL,
    DEF                INT          NOT NULL,
    PAS                INT          NOT NULL,
    PHY                INT          NOT NULL,
    Created_At         DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT PK_User_Card       PRIMARY KEY (Card_ID),
    CONSTRAINT FK_UserCard_User   FOREIGN KEY (User_ID) REFERENCES Users (User_ID) ON DELETE CASCADE,
    CONSTRAINT CK_UserCard_Pos    CHECK (Detailed_Position IN ('GK', 'LB', 'CB', 'RB', 'CDM', 'CM', 'CAM', 'LW', 'RW', 'ST')),
    CONSTRAINT CK_UserCard_Stats  CHECK (Rating BETWEEN 1 AND 99 AND PAC BETWEEN 1 AND 99 AND DRI BETWEEN 1 AND 99
                                         AND SHO BETWEEN 1 AND 99 AND DEF BETWEEN 1 AND 99 AND PAS BETWEEN 1 AND 99
                                         AND PHY BETWEEN 1 AND 99)
);

-- Build Your Squad: saved squads + their 11 players
CREATE TABLE Saved_Squad (
    Squad_ID     INT          NOT NULL AUTO_INCREMENT,
    User_ID      INT          NOT NULL,
    Squad_Name   VARCHAR(30)  NOT NULL,
    Mode         VARCHAR(10)  NOT NULL,
    Difficulty   VARCHAR(10)  NOT NULL,
    Team_Rating  INT          NOT NULL,
    Created_At   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT PK_Saved_Squad        PRIMARY KEY (Squad_ID),
    CONSTRAINT FK_SavedSquad_User    FOREIGN KEY (User_ID) REFERENCES Users (User_ID) ON DELETE CASCADE,
    CONSTRAINT CK_SavedSquad_Mode    CHECK (Mode IN ('normal', 'mystery')),
    CONSTRAINT CK_SavedSquad_Diff    CHECK (Difficulty IN ('easy', 'normal', 'hard')),
    CONSTRAINT CK_SavedSquad_Rating  CHECK (Team_Rating BETWEEN 1 AND 99)
);

CREATE TABLE Squad_Player (
    Squad_ID       INT         NOT NULL,
    Player_ID      INT         NOT NULL,
    Slot_Position  VARCHAR(3)  NOT NULL,
    CONSTRAINT PK_Squad_Player         PRIMARY KEY (Squad_ID, Player_ID),
    CONSTRAINT FK_SquadPlayer_Squad    FOREIGN KEY (Squad_ID)  REFERENCES Saved_Squad (Squad_ID) ON DELETE CASCADE,
    CONSTRAINT FK_SquadPlayer_Player   FOREIGN KEY (Player_ID) REFERENCES Player (Player_ID)
);


/* ================= from 02_data_teams.sql ================= */

/* ==========================================================
   EPL_DB  |  Data File : 02_data_teams.sql
   Part    : Teams & Users
   Tables  : Stadium, Team, Users
   Rules   : IDs from IDs.md  |  text as '...'  |  dates 'YYYY-MM-DD'
             Premier League stats only  |  NULL for unknown values
   ========================================================== */


INSERT INTO Stadium (Stadium_ID, Stadium_Name, City, Capacity) VALUES
(1,  'Emirates Stadium',          'London',        60704),
(2,  'Villa Park',                'Birmingham',    42785),
(3,  'Ewood Park',                'Blackburn',     31367),
(4,  'Vitality Stadium',          'Bournemouth',   11307),
(5,  'American Express Stadium',  'Brighton',      31876),
(6,  'Stamford Bridge',           'London',        40173),
(7,  'Selhurst Park',             'London',        25486),
(8,  'Hill Dickinson Stadium',    'Liverpool',     52888),
(9,  'Craven Cottage',            'London',        29589),
(10, 'Elland Road',               'Leeds',         37792),
(11, 'King Power Stadium',        'Leicester',     32261),
(12, 'Anfield',                   'Liverpool',     61276),
(13, 'Etihad Stadium',            'Manchester',    61470),
(14, 'Old Trafford',              'Manchester',    74158),
(15, 'St James'' Park',           'Newcastle',     52405),
(16, 'City Ground',               'Nottingham',    30404),
(17, 'St Mary''s Stadium',        'Southampton',   32384),
(18, 'Tottenham Hotspur Stadium', 'London',        62850),
(19, 'London Stadium',            'London',        62500),
(20, 'Molineux Stadium',          'Wolverhampton', 31750);

-- ===== Team: 20 rows (Current_Manager_ID filled later by 03_data_managers.sql) =====
INSERT INTO Team (Team_ID, Team_Name, City, Founded_Year, Club_Logo_URL, Stadium_ID, Current_Manager_ID) VALUES
(1,  'Arsenal',                 'London',        1886, NULL, 1,  NULL),
(2,  'Aston Villa',             'Birmingham',    1874, NULL, 2,  NULL),
(3,  'Blackburn Rovers',        'Blackburn',     1875, NULL, 3,  NULL),
(4,  'AFC Bournemouth',         'Bournemouth',   1899, NULL, 4,  NULL),
(5,  'Brighton & Hove Albion',  'Brighton',      1901, NULL, 5,  NULL),
(6,  'Chelsea',                 'London',        1905, NULL, 6,  NULL),
(7,  'Crystal Palace',          'London',        1905, NULL, 7,  NULL),
(8,  'Everton',                 'Liverpool',     1878, NULL, 8,  NULL),
(9,  'Fulham',                  'London',        1879, NULL, 9,  NULL),
(10, 'Leeds United',            'Leeds',         1919, NULL, 10, NULL),
(11, 'Leicester City',          'Leicester',     1884, NULL, 11, NULL),
(12, 'Liverpool',               'Liverpool',     1892, NULL, 12, NULL),
(13, 'Manchester City',         'Manchester',    1880, NULL, 13, NULL),
(14, 'Manchester United',       'Manchester',    1878, NULL, 14, NULL),
(15, 'Newcastle United',        'Newcastle',     1892, NULL, 15, NULL),
(16, 'Nottingham Forest',       'Nottingham',    1865, NULL, 16, NULL),
(17, 'Southampton',             'Southampton',   1885, NULL, 17, NULL),
(18, 'Tottenham Hotspur',       'London',        1882, NULL, 18, NULL),
(19, 'West Ham United',         'London',        1895, NULL, 19, NULL),
(20, 'Wolverhampton Wanderers', 'Wolverhampton', 1877, NULL, 20, NULL);

-- ===== Users: 15 rows (User_ID is IDENTITY -> never inserted) =====
-- 12 users with all columns
INSERT INTO Users (Username, Email, Password, Role, Registration_Date, Favorite_Team_ID) VALUES
('admin_main',    'admin.main@epl.com',     'Admin@2026', 'Admin', '2026-09-01', 1),
('admin_backup',  'admin.backup@epl.com',   'Admin@2026', 'Admin', '2026-09-01', 12),
('kop_forever',   'kop.forever@mail.com',   'pass1234',   'Fan',   '2026-09-15', 12),
('gunner_ahmed',  'ahmed.gunner@mail.com',  'pass1234',   'Fan',   '2026-09-20', 1),
('red_devil_99',  'reddevil99@mail.com',    'pass1234',   'Fan',   '2026-10-02', 14),
('blue_moon',     'bluemoon@mail.com',      'pass1234',   'Fan',   '2026-10-05', 13),
('blues_fan',     'bluesfan@mail.com',      'pass1234',   'Fan',   '2026-10-11', 6),
('spurs_youssef', 'youssef.spurs@mail.com', 'pass1234',   'Fan',   '2026-10-18', 18),
('toon_army',     'toonarmy@mail.com',      'pass1234',   'Fan',   '2026-10-25', 15),
('mo_salah_fan',  'mosalah.fan@mail.com',   'pass1234',   'Fan',   '2026-11-03', 12),
('leeds_mot',     'leedsmot@mail.com',      'pass1234',   'Fan',   '2026-11-10', 10),
('saka_7',        'saka7@mail.com',         'pass1234',   'Fan',   '2026-11-22', 1);

-- 3 users WITHOUT Role and Registration_Date -> DEFAULT gives 'Fan' and today's date
INSERT INTO Users (Username, Email, Password, Favorite_Team_ID) VALUES
('new_fan_1', 'newfan1@mail.com', 'pass1234', 14),
('new_fan_2', 'newfan2@mail.com', 'pass1234', 13),
('new_fan_3', 'newfan3@mail.com', 'pass1234', 9);

-- Each team with its stadium details + club age (derived attribute)
CREATE VIEW vw_Team_Info AS
SELECT
    T.Team_ID,
    T.Team_Name,
    T.City                            AS Team_City,
    T.Founded_Year,
    YEAR(CURDATE()) - T.Founded_Year  AS Club_Age,
    S.Stadium_Name,
    S.City                            AS Stadium_City,
    S.Capacity
FROM Team AS T
INNER JOIN Stadium AS S
    ON T.Stadium_ID = S.Stadium_ID;


/* ================= from 03_data_managers.sql ================= */


-- =====================================================
-- PART A: DATA
-- =====================================================

-- Table: Manager (20 rows)
INSERT INTO Manager (Manager_ID, First_Name, Last_Name, Nationality, Birth_Date, Total_Matches_Managed, Total_Wins, Image_URL)
VALUES
(1,  'Alex',      'Ferguson',    'Scottish',   '1941-12-31', 810, 528, NULL),
(2,  'Arsene',    'Wenger',      'French',     '1949-10-22', 828, 476, NULL),
(3,  'Jose',      'Mourinho',    'Portuguese', '1963-01-26', 359, 217, NULL),
(4,  'Pep',       'Guardiola',   'Spanish',    '1971-01-18', 380, 268, NULL),
(5,  'Jurgen',    'Klopp',       'German',     '1967-06-16', 317, 175, NULL),
(6,  'Carlo',     'Ancelotti',   'Italian',    '1959-06-10', 135,  72, NULL),
(7,  'Claudio',   'Ranieri',     'Italian',    '1951-10-20', 242, 114, NULL),
(8,  'Kenny',     'Dalglish',    'Scottish',   '1951-03-04', 200,  95, NULL),
(9,  'Rafael',    'Benitez',     'Spanish',    '1960-04-16', 360, 177, NULL),
(10, 'Mikel',     'Arteta',      'Spanish',    '1982-03-26', 248, 148, NULL),
(11, 'Antonio',   'Conte',       'Italian',    '1969-07-31', 131,  80, NULL),
(12, 'Mauricio',  'Pochettino',  'Argentine',  '1972-03-02', 295, 153, NULL),
(13, 'David',     'Moyes',       'Scottish',   '1963-04-25', 754, 296, NULL),
(14, 'Roberto',   'Mancini',     'Italian',    '1964-11-27', 135,  77, NULL),
(15, 'Harry',     'Redknapp',    'English',    '1947-03-02', 631, 223, NULL),
(16, 'Sam',       'Allardyce',   'English',    '1954-10-19', 550, 160, NULL),
(17, 'Unai',      'Emery',       'Spanish',    '1971-11-03', 192,  96, NULL),
(18, 'Eddie',     'Howe',        'English',    '1977-11-29', 368, 132, NULL),
(19, 'Arne',      'Slot',        'Dutch',      '1978-09-17',  76,  43, NULL),
(20, 'Ange',      'Postecoglou', 'Australian', '1965-08-27',  84,  31, NULL);

-- Table: Managed (48 rows, only our 20 clubs, Premier League only)
INSERT INTO Managed (Manager_ID, Team_ID, Start_Date, End_Date, Matches_Managed, Wins_With_Team)
VALUES
-- 1 Ferguson
(1,  14, '1986-11-06', '2013-05-19', 810, 528),
-- 2 Wenger
(2,  1,  '1996-10-01', '2018-05-13', 828, 476),
-- 3 Mourinho (Chelsea twice)
(3,  6,  '2004-06-02', '2007-09-20', 117,  83),
(3,  6,  '2013-06-03', '2015-12-17',  92,  55),
(3,  14, '2016-05-27', '2018-12-18',  93,  49),
(3,  18, '2019-11-20', '2021-04-19',  57,  30),
-- 4 Guardiola
(4,  13, '2016-07-01', '2026-06-30', 380, 268),
-- 5 Klopp
(5,  12, '2015-10-08', '2024-05-19', 317, 175),
-- 6 Ancelotti
(6,  6,  '2009-06-01', '2011-05-22',  76,  48),
(6,  8,  '2019-12-21', '2021-06-01',  59,  24),
-- 7 Ranieri
(7,  6,  '2000-09-18', '2004-05-31', 147,  73),
(7,  11, '2015-07-13', '2017-02-23',  63,  31),
(7,  9,  '2018-11-12', '2019-02-14',  14,   3),
-- 8 Dalglish
(8,  3,  '1991-10-12', '1995-06-01', 126,  68),
(8,  15, '1997-01-14', '1998-08-27',  18,   6),
(8,  12, '2011-01-08', '2012-05-16',  56,  21),
-- 9 Benitez
(9,  12, '2004-06-16', '2010-06-03', 228, 126),
(9,  6,  '2012-11-21', '2013-05-24',  27,  15),
(9,  15, '2016-03-11', '2019-06-30',  86,  27),
(9,  8,  '2021-06-30', '2022-01-16',  19,   5),
-- 10 Arteta (still there)
(10, 1,  '2019-12-22', NULL,         248, 148),
-- 11 Conte
(11, 6,  '2016-07-01', '2018-07-13',  76,  51),
(11, 18, '2021-11-02', '2023-03-26',  55,  29),
-- 12 Pochettino
(12, 17, '2013-01-18', '2014-05-25',  55,  20),
(12, 18, '2014-05-27', '2019-11-19', 202, 115),
(12, 6,  '2023-07-01', '2024-05-21',  38,  18),
-- 13 Moyes
(13, 8,  '2002-03-14', '2013-05-19', 430, 172),
(13, 14, '2013-07-01', '2014-04-22',  34,  19),
(13, 19, '2017-11-07', '2018-05-13',  26,   8),
(13, 19, '2019-12-29', '2024-05-19', 170,  65),
(13, 8,  '2025-01-11', NULL,          56,  22),
-- 14 Mancini
(14, 13, '2009-12-19', '2013-05-13', 135,  77),
-- 15 Redknapp
(15, 19, '1994-08-01', '2001-05-09', 270,  94),
(15, 17, '2004-12-07', '2005-05-15',  22,   5),
(15, 18, '2008-10-26', '2012-06-13', 144,  69),
-- 16 Allardyce
(16, 15, '2007-05-16', '2008-01-09',  20,   7),
(16, 3,  '2008-12-16', '2010-12-13',  76,  23),
(16, 19, '2011-06-01', '2015-05-24', 114,  35),
(16, 7,  '2016-12-23', '2017-05-21',  18,   8),
(16, 8,  '2017-11-30', '2018-05-13',  25,   9),
(16, 10, '2023-05-09', '2023-05-29',   4,   1),
-- 17 Emery
(17, 1,  '2018-05-23', '2019-11-29',  51,  25),
(17, 2,  '2022-11-05', NULL,         141,  71),
-- 18 Howe
(18, 4,  '2012-10-12', '2020-08-01', 190,  56),
(18, 15, '2021-11-08', '2026-06-30', 178,  76),
-- 19 Slot
(19, 12, '2024-06-01', '2026-06-30',  76,  43),
-- 20 Postecoglou
(20, 18, '2023-06-06', '2025-06-06',  76,  31),
(20, 16, '2025-09-09', '2025-10-18',   8,   0);

-- Current managers (only the ones still in charge from our 20)
UPDATE Team SET Current_Manager_ID = 10 WHERE Team_ID = 1;  -- Arsenal: Arteta
UPDATE Team SET Current_Manager_ID = 17 WHERE Team_ID = 2;  -- Aston Villa: Emery
UPDATE Team SET Current_Manager_ID = 13 WHERE Team_ID = 8;  -- Everton: Moyes


-- =====================================================
-- PART B: VIEW
-- =====================================================
CREATE VIEW vw_Manager_Details AS
SELECT
    m.Manager_ID,
    CONCAT(m.First_Name, ' ', m.Last_Name)         AS Full_Name,
    m.Nationality,
    m.Birth_Date,
    YEAR(CURDATE()) - YEAR(m.Birth_Date)     AS Age,
    m.Total_Matches_Managed,
    m.Total_Wins,
    COUNT(DISTINCT md.Team_ID)               AS Number_Of_Teams_Managed
FROM Manager AS m
LEFT JOIN Managed AS md ON m.Manager_ID = md.Manager_ID
GROUP BY m.Manager_ID, m.First_Name, m.Last_Name, m.Nationality,
         m.Birth_Date, m.Total_Matches_Managed, m.Total_Wins;

/* ================= from 04_data_players.sql ================= */


/* ==========================================================
   EPL_DB  |  Data File : 04_data_players.sql
   Part    : Players
   Tables  : Player
   Rules   : IDs from IDs.md | text as '...' (no N, no accents)
             Premier League stats only | NULL for unknown values
   ========================================================== */


-- ===== Part A: Data =====
-- Insert all 50 Premier League players.

INSERT INTO Player
(
    Player_ID,
    First_Name,
    Last_Name,
    Nationality,
    Position,
    Birth_Date,
    Market_Value,
    Total_Matches_Played,
    Total_Career_Goals,
    Total_Career_Assists,
    Image_URL,
    Current_Team_ID
)
VALUES
(1, 'Alan', 'Shearer', 'England', 'Forward',
 '1970-08-13', NULL, 441, 260, 64, NULL, NULL),

(2, 'Harry', 'Kane', 'England', 'Forward',
 '1993-07-28', 60.00, 320, 213, 46, NULL, NULL), -- VERIFY Market_Value

(3, 'Wayne', 'Rooney', 'England', 'Forward',
 '1985-10-24', NULL, 491, 208, 103, NULL, NULL),

(4, 'Andrew', 'Cole', 'England', 'Forward',
 '1971-10-15', NULL, 414, 187, 73, NULL, NULL),

(5, 'Sergio', 'Aguero', 'Argentina', 'Forward',
 '1988-06-02', NULL, 275, 184, 47, NULL, NULL),

(6, 'Frank', 'Lampard', 'England', 'Midfielder',
 '1978-06-20', NULL, 609, 177, 102, NULL, NULL),

(7, 'Thierry', 'Henry', 'France', 'Forward',
 '1977-08-17', NULL, 258, 175, 74, NULL, NULL),

(8, 'Robbie', 'Fowler', 'England', 'Forward',
 '1975-04-09', NULL, 379, 163, 39, NULL, NULL),

(9, 'Jermain', 'Defoe', 'England', 'Forward',
 '1982-10-07', NULL, 496, 162, 33, NULL, NULL),

(10, 'Michael', 'Owen', 'England', 'Forward',
 '1979-12-14', NULL, 326, 150, 31, NULL, NULL),

(11, 'Les', 'Ferdinand', 'England', 'Forward',
 '1966-12-08', NULL, 351, 149, 49, NULL, NULL),

(12, 'Mohamed', 'Salah', 'Egypt', 'Forward',
 '1992-06-15', 22.00, 328, 193, 94, NULL, NULL), -- VERIFY Market_Value

(13, 'Teddy', 'Sheringham', 'England', 'Forward',
 '1966-04-02', NULL, 418, 146, 76, NULL, NULL),

(14, 'Robin', 'van Persie', 'Netherlands', 'Forward',
 '1983-08-06', NULL, 280, 144, 53, NULL, NULL),

(15, 'Jamie', 'Vardy', 'England', 'Forward',
 '1987-01-11', 1.00, 342, 145, 48, NULL, NULL), -- VERIFY Market_Value

(16, 'Son', 'Heung-min', 'South Korea', 'Forward',
 '1992-07-08', 15.00, 333, 127, 71, NULL, NULL), -- VERIFY Market_Value

(17, 'Erling', 'Haaland', 'Norway', 'Forward',
 '2000-07-21', 220.00, 148, 127, 24, NULL, 13),

(18, 'Raheem', 'Sterling', 'England', 'Forward',
 '1994-12-08', 3.00, 396, 123, 65, NULL, NULL), -- VERIFY Market_Value

(19, 'Didier', 'Drogba', 'Ivory Coast', 'Forward',
 '1978-03-11', NULL, 254, 104, 55, NULL, NULL),

(20, 'Steven', 'Gerrard', 'England', 'Midfielder',
 '1980-05-30', NULL, 504, 120, 92, NULL, NULL),

(21, 'Ryan', 'Giggs', 'Wales', 'Midfielder',
 '1973-11-29', NULL, 632, 109, 162, NULL, NULL),

(22, 'Paul', 'Scholes', 'England', 'Midfielder',
 '1974-11-16', NULL, 499, 107, 55, NULL, NULL),

(23, 'Kevin', 'De Bruyne', 'Belgium', 'Midfielder',
 '1991-06-28', 8.00, 288, 72, 119, NULL, NULL), -- VERIFY Market_Value

(24, 'Cesc', 'Fabregas', 'Spain', 'Midfielder',
 '1987-05-04', NULL, 350, 50, 111, NULL, NULL),

(25, 'David', 'Beckham', 'England', 'Midfielder',
 '1975-05-02', NULL, 265, 62, 80, NULL, NULL),

(26, 'Cristiano', 'Ronaldo', 'Portugal', 'Forward',
 '1985-02-05', 10.00, 236, 103, 37, NULL, NULL),

(27, 'Dennis', 'Bergkamp', 'Netherlands', 'Forward',
 '1969-05-10', NULL, 315, 87, 94, NULL, NULL),

(28, 'Eric', 'Cantona', 'France', 'Forward',
 '1966-05-24', NULL, 156, 70, 56, NULL, NULL),

(29, 'Patrick', 'Vieira', 'France', 'Midfielder',
 '1976-06-23', NULL, 307, 31, 34, NULL, NULL),

(30, 'John', 'Terry', 'England', 'Defender',
 '1980-12-07', NULL, 492, 41, 12, NULL, NULL),

(31, 'Rio', 'Ferdinand', 'England', 'Defender',
 '1978-11-07', NULL, 504, 11, 8, NULL, NULL),

(32, 'Virgil', 'van Dijk', 'Netherlands', 'Defender',
 '1991-07-08', 15.00, 353, 31, 8, NULL, 12), -- VERIFY Market_Value

(33, 'Ashley', 'Cole', 'England', 'Defender',
 '1980-12-20', NULL, 385, 15, 31, NULL, NULL),

(34, 'Petr', 'Cech', 'Czech Republic', 'Goalkeeper',
 '1982-05-20', NULL, 443, 0, 2, NULL, NULL),

(35, 'Peter', 'Schmeichel', 'Denmark', 'Goalkeeper',
 '1963-11-18', NULL, 310, 1, 3, NULL, NULL),

(36, 'David', 'de Gea', 'Spain', 'Goalkeeper',
 '1990-11-07', 3.50, 415, 0, 0, NULL, NULL), -- VERIFY Market_Value

(37, 'Gareth', 'Bale', 'Wales', 'Forward',
 '1989-07-16', NULL, 146, 42, 20, NULL, NULL),

(38, 'Luis', 'Suarez', 'Uruguay', 'Forward',
 '1987-01-24', 1.50, 110, 69, 22, NULL, NULL), -- VERIFY Market_Value

(39, 'Fernando', 'Torres', 'Spain', 'Forward',
 '1984-03-20', NULL, 212, 85, 29, NULL, NULL),

(40, 'Bukayo', 'Saka', 'England', 'Forward',
 '2001-09-05', 110.00, 233, 63, 50, NULL, 1), -- VERIFY Market_Value

(41, 'Bruno', 'Fernandes', 'Portugal', 'Midfielder',
 '1994-09-08', 35.00, 244, 76, 76, NULL, 14),

(42, 'Riyad', 'Mahrez', 'Algeria', 'Forward',
 '1991-02-21', 5.00, 284, 82, 61, NULL, NULL), -- VERIFY Market_Value

(43, 'N''Golo', 'Kante', 'France', 'Midfielder',
 '1991-03-29', 4.00, 209, 12, 17, NULL, NULL), -- VERIFY Market_Value

(44, 'Eden', 'Hazard', 'Belgium', 'Midfielder',
 '1991-01-07', NULL, 245, 85, 54, NULL, NULL),

(45, 'Yaya', 'Toure', 'Ivory Coast', 'Midfielder',
 '1983-05-13', NULL, 230, 62, 32, NULL, NULL),

(46, 'Dimitar', 'Berbatov', 'Bulgaria', 'Forward',
 '1981-01-30', NULL, 229, 94, 40, NULL, NULL),

(47, 'Nicolas', 'Anelka', 'France', 'Forward',
 '1979-03-14', NULL, 364, 125, 48, NULL, NULL),

(48, 'Romelu', 'Lukaku', 'Belgium', 'Forward',
 '1993-05-13', 6.00, 278, 121, 35, NULL, NULL), -- VERIFY Market_Value

(49, 'Darren', 'Bent', 'England', 'Forward',
 '1984-02-06', NULL, 276, 106, 15, NULL, NULL),

(50, 'Ian', 'Wright', 'England', 'Forward',
 '1963-11-03', NULL, 213, 113, 22, NULL, NULL);

-- ===== Part A2: Update ratings, detailed positions and images =====

UPDATE Player SET Overall_Rating = 91, Detailed_Position = 'ST', Image_URL = 'images/players/shearer.png' WHERE Player_ID = 1;
UPDATE Player SET Overall_Rating = 92, Detailed_Position = 'ST', Image_URL = 'images/players/kane.png' WHERE Player_ID = 2;
UPDATE Player SET Overall_Rating = 92, Detailed_Position = 'ST', Image_URL = 'images/players/rooney.png' WHERE Player_ID = 3;
UPDATE Player SET Overall_Rating = 88, Detailed_Position = 'ST', Image_URL = 'images/players/cole.png' WHERE Player_ID = 4;
UPDATE Player SET Overall_Rating = 93, Detailed_Position = 'ST', Image_URL = 'images/players/aguero.png' WHERE Player_ID = 5;

UPDATE Player SET Overall_Rating = 91, Detailed_Position = 'CM', Image_URL = 'images/players/lampard.png' WHERE Player_ID = 6;
UPDATE Player SET Overall_Rating = 94, Detailed_Position = 'LW', Image_URL = 'images/players/henry.png' WHERE Player_ID = 7;
UPDATE Player SET Overall_Rating = 88, Detailed_Position = 'ST', Image_URL = 'images/players/fowler.png' WHERE Player_ID = 8;
UPDATE Player SET Overall_Rating = 87, Detailed_Position = 'ST', Image_URL = 'images/players/defoe.png' WHERE Player_ID = 9;
UPDATE Player SET Overall_Rating = 89, Detailed_Position = 'ST', Image_URL = 'images/players/owen.png' WHERE Player_ID = 10;

UPDATE Player SET Overall_Rating = 87, Detailed_Position = 'ST', Image_URL = 'images/players/ferdinand.png' WHERE Player_ID = 11;
UPDATE Player SET Overall_Rating = 94, Detailed_Position = 'RW', Image_URL = 'images/players/salah.png', Current_Team_ID = 12 WHERE Player_ID = 12;
UPDATE Player SET Overall_Rating = 87, Detailed_Position = 'ST', Image_URL = 'images/players/sheringham.png' WHERE Player_ID = 13;
UPDATE Player SET Overall_Rating = 91, Detailed_Position = 'ST', Image_URL = 'images/players/vanpersie.png' WHERE Player_ID = 14;
UPDATE Player SET Overall_Rating = 88, Detailed_Position = 'ST', Image_URL = 'images/players/vardy.png' WHERE Player_ID = 15;

UPDATE Player SET Overall_Rating = 90, Detailed_Position = 'LW', Image_URL = 'images/players/heung-min.png' WHERE Player_ID = 16;
UPDATE Player SET Overall_Rating = 95, Detailed_Position = 'ST', Image_URL = 'images/players/haaland.png' WHERE Player_ID = 17;
UPDATE Player SET Overall_Rating = 89, Detailed_Position = 'LW', Image_URL = 'images/players/sterling.png' WHERE Player_ID = 18;
UPDATE Player SET Overall_Rating = 90, Detailed_Position = 'ST', Image_URL = 'images/players/drogba.png' WHERE Player_ID = 19;
UPDATE Player SET Overall_Rating = 92, Detailed_Position = 'CM', Image_URL = 'images/players/gerrard.png' WHERE Player_ID = 20;

UPDATE Player SET Overall_Rating = 91, Detailed_Position = 'CM', Image_URL = 'images/players/giggs.png' WHERE Player_ID = 21;
UPDATE Player SET Overall_Rating = 91, Detailed_Position = 'CM', Image_URL = 'images/players/scholes.png' WHERE Player_ID = 22;
UPDATE Player SET Overall_Rating = 94, Detailed_Position = 'CAM', Image_URL = 'images/players/debruyne.png' WHERE Player_ID = 23;
UPDATE Player SET Overall_Rating = 90, Detailed_Position = 'CAM', Image_URL = 'images/players/fabregas.png' WHERE Player_ID = 24;
UPDATE Player SET Overall_Rating = 90, Detailed_Position = 'CAM', Image_URL = 'images/players/beckham.png' WHERE Player_ID = 25;

UPDATE Player SET Overall_Rating = 95, Detailed_Position = 'RW', Image_URL = 'images/players/ronaldo.png' WHERE Player_ID = 26;
UPDATE Player SET Overall_Rating = 93, Detailed_Position = 'ST', Image_URL = 'images/players/bergkamp.png' WHERE Player_ID = 27;
UPDATE Player SET Overall_Rating = 91, Detailed_Position = 'ST', Image_URL = 'images/players/cantona.png' WHERE Player_ID = 28;
UPDATE Player SET Overall_Rating = 90, Detailed_Position = 'CM', Image_URL = 'images/players/vieira.png' WHERE Player_ID = 29;
UPDATE Player SET Overall_Rating = 91, Detailed_Position = 'CB', Image_URL = 'images/players/terry.png' WHERE Player_ID = 30;

UPDATE Player SET Overall_Rating = 90, Detailed_Position = 'CB', Image_URL = 'images/players/ferdinand.png' WHERE Player_ID = 31;
UPDATE Player SET Overall_Rating = 92, Detailed_Position = 'CB', Image_URL = 'images/players/vandijk.png' WHERE Player_ID = 32;
UPDATE Player SET Overall_Rating = 90, Detailed_Position = 'LB', Image_URL = 'images/players/cole.png' WHERE Player_ID = 33;
UPDATE Player SET Overall_Rating = 91, Detailed_Position = 'GK', Image_URL = 'images/players/cech.png' WHERE Player_ID = 34;
UPDATE Player SET Overall_Rating = 92, Detailed_Position = 'GK', Image_URL = 'images/players/schmeichel.png' WHERE Player_ID = 35;

UPDATE Player SET Overall_Rating = 88, Detailed_Position = 'GK', Image_URL = 'images/players/degea.png' WHERE Player_ID = 36;
UPDATE Player SET Overall_Rating = 88, Detailed_Position = 'LW', Image_URL = 'images/players/bale.png' WHERE Player_ID = 37;
UPDATE Player SET Overall_Rating = 93, Detailed_Position = 'ST', Image_URL = 'images/players/suarez.png' WHERE Player_ID = 38;
UPDATE Player SET Overall_Rating = 90, Detailed_Position = 'ST', Image_URL = 'images/players/torres.png' WHERE Player_ID = 39;
UPDATE Player SET Overall_Rating = 90, Detailed_Position = 'RW', Image_URL = 'images/players/saka.png' WHERE Player_ID = 40;

UPDATE Player SET Overall_Rating = 90, Detailed_Position = 'CAM', Image_URL = 'images/players/fernandes.png' WHERE Player_ID = 41;
UPDATE Player SET Overall_Rating = 89, Detailed_Position = 'RW', Image_URL = 'images/players/mahrez.png' WHERE Player_ID = 42;
UPDATE Player SET Overall_Rating = 90, Detailed_Position = 'CM', Image_URL = 'images/players/kante.png' WHERE Player_ID = 43;
UPDATE Player SET Overall_Rating = 92, Detailed_Position = 'CAM', Image_URL = 'images/players/hazard.png' WHERE Player_ID = 44;
UPDATE Player SET Overall_Rating = 91, Detailed_Position = 'CM', Image_URL = 'images/players/toure.png' WHERE Player_ID = 45;

UPDATE Player SET Overall_Rating = 88, Detailed_Position = 'ST', Image_URL = 'images/players/berbatov.png' WHERE Player_ID = 46;
UPDATE Player SET Overall_Rating = 88, Detailed_Position = 'ST', Image_URL = 'images/players/anelka.png' WHERE Player_ID = 47;
UPDATE Player SET Overall_Rating = 88, Detailed_Position = 'ST', Image_URL = 'images/players/lukaku.png' WHERE Player_ID = 48;
UPDATE Player SET Overall_Rating = 85, Detailed_Position = 'ST', Image_URL = 'images/players/bent.png' WHERE Player_ID = 49;
UPDATE Player SET Overall_Rating = 91, Detailed_Position = 'ST', Image_URL = 'images/players/wright.png' WHERE Player_ID = 50;


-- ===== Part A3: Insert 10 Additional Players =====

INSERT INTO Player
(
    Player_ID,
    First_Name,
    Last_Name,
    Nationality,
    Position,
    Birth_Date,
    Market_Value,
    Total_Matches_Played,
    Total_Career_Goals,
    Total_Career_Assists,
    Image_URL,
    Current_Team_ID,
    Overall_Rating,
    Detailed_Position
)
VALUES
(51, 'Alisson', 'Becker', 'Brazil', 'Goalkeeper',
 '1992-10-02', 15.00, 250, 1, 3,
 'images/players/becker.png', 12, 92, 'GK'), -- VERIFY

(52, 'Andrew', 'Robertson', 'Scotland', 'Defender',
 '1994-03-11', 7.00, 260, 11, 65,
 'images/players/robertson.png', 12, 88, 'LB'), -- VERIFY

(53, 'Patrice', 'Evra', 'France', 'Defender',
 '1981-05-15', NULL, 278, 7, 25,
 'images/players/evra.png', NULL, 87, 'LB'), -- VERIFY

(54, 'Leighton', 'Baines', 'England', 'Defender',
 '1984-12-11', NULL, 348, 32, 53,
 'images/players/baines.png', NULL, 85, 'LB'), -- VERIFY

(55, 'Vincent', 'Kompany', 'Belgium', 'Defender',
 '1986-04-10', NULL, 265, 18, 7,
 'images/players/kompany.png', NULL, 92, 'CB'), -- VERIFY

(56, 'Nemanja', 'Vidic', 'Serbia', 'Defender',
 '1981-10-21', NULL, 211, 15, 5,
 'images/players/vidic.png', NULL, 92, 'CB'), -- VERIFY

(57, 'Trent', 'Alexander-Arnold', 'England', 'Defender',
 '1998-10-07', 60.00, 254, 18, 64,
 'images/players/alexander-arnold.png', NULL, 90, 'RB'), -- VERIFY

(58, 'Gary', 'Neville', 'England', 'Defender',
 '1975-02-18', NULL, 400, 5, 32,
 'images/players/neville.png', NULL, 88, 'RB'), -- VERIFY

(59, 'Kyle', 'Walker', 'England', 'Defender',
 '1990-05-28', 1.50, 426, 8, 36,
 'images/players/walker.png', NULL, 87, 'RB'), -- VERIFY

(60, 'Pablo', 'Zabaleta', 'Argentina', 'Defender',
 '1985-01-16', NULL, 314, 10, 25,
 'images/players/zabaleta.png', NULL, 86, 'RB'); -- VERIFY


-- ===== Part B: View =====
-- Display player details, rating, detailed position, age and current team.

CREATE VIEW vw_Player_Details AS
SELECT
    P.Player_ID,
    P.First_Name,
    P.Last_Name,
    P.Nationality,
    P.Position,
    P.Detailed_Position,
    P.Overall_Rating,
    P.Birth_Date,
    YEAR(CURDATE()) - YEAR(P.Birth_Date) AS Age,
    P.Market_Value,
    P.Total_Matches_Played,
    P.Total_Career_Goals,
    P.Total_Career_Assists,
    P.Image_URL,
    P.Current_Team_ID,
    T.Team_Name AS Current_Team_Name
FROM Player AS P
LEFT JOIN Team AS T
    ON P.Current_Team_ID = T.Team_ID;


/* ================= from 05_data_played_for.sql ================= */

/* ==========================================================
   EPL_DB  |  Data File : 05_data_played_for.sql
   Part    : Player Career
   Tables  : Played_For
   Rules   : IDs from IDs.md  |  text as '...' (no N, no accents)  |  dates 'YYYY-MM-DD'
             Premier League stats only  |  NULL for unknown values
   Notes   : - Only spells at our 20 clubs are stored, so the sum of a player's rows
               can be less than Player.Total_Career_* (other clubs are not in the DB).
             - End_Date = NULL means the player is still at that club
               (must match Player.Current_Team_ID).
             - A player who returned to the same club has 2 rows with different Start_Date.
             - Rows marked VERIFY: numbers to double-check on Wikipedia / premierleague.com.
   ========================================================== */

-- ===================== Part A: Data =====================
-- Players 1-50 (110 rows)
INSERT INTO Played_For (Player_ID, Team_ID, Start_Date, End_Date,
                        Matches_Played_With_Team, Goals_With_Team, Assists_With_Team) VALUES
(1, 3, '1992-07-27', '1996-07-30', 138, 112, 30),   -- Shearer - Blackburn | VERIFY assists split
(1, 15, '1996-07-30', '2006-05-31', 303, 148, 34),  -- Shearer - Newcastle
(2, 18, '2009-07-01', '2023-08-12', 317, 213, 46),  -- Kane - Tottenham
(3, 8, '2002-07-01', '2004-08-31', 67, 15, 6),      -- Rooney - Everton (1st spell) | VERIFY assists
(3, 14, '2004-08-31', '2017-07-09', 393, 183, 93),  -- Rooney - Man Utd
(3, 8, '2017-07-09', '2018-06-28', 31, 10, 4),      -- Rooney - Everton (2nd spell)
(4, 15, '1993-03-12', '1995-01-10', 58, 43, 12),    -- Cole - Newcastle | VERIFY assists split
(4, 14, '1995-01-10', '2001-12-29', 195, 93, 41),   -- Cole - Man Utd
(4, 3, '2001-12-29', '2004-07-01', 83, 27, 10),     -- Cole - Blackburn
(4, 9, '2004-07-01', '2005-07-01', 31, 12, 5),      -- Cole - Fulham
(4, 13, '2005-07-01', '2006-08-31', 22, 9, 2),      -- Cole - Man City
(5, 13, '2011-07-28', '2021-06-30', 275, 184, 47),  -- Aguero - Man City
(6, 19, '1994-07-01', '2001-06-14', 148, 24, 9),    -- Lampard - West Ham | VERIFY assists split
(6, 6, '2001-06-14', '2014-06-30', 429, 147, 88),   -- Lampard - Chelsea
(6, 13, '2014-08-01', '2015-06-30', 32, 6, 5),      -- Lampard - Man City
(7, 1, '1999-08-03', '2007-06-25', 254, 174, 74),   -- Henry - Arsenal (1st spell)
(7, 1, '2012-01-06', '2012-02-17', 4, 1, 0),        -- Henry - Arsenal (loan return)
(8, 12, '1992-07-01', '2001-11-27', 236, 121, 30),  -- Fowler - Liverpool (1st spell) | VERIFY
(8, 10, '2001-11-27', '2003-01-30', 30, 14, 3),     -- Fowler - Leeds
(8, 13, '2003-01-30', '2006-01-27', 80, 21, 5),     -- Fowler - Man City
(8, 12, '2006-01-27', '2007-06-30', 30, 7, 1),      -- Fowler - Liverpool (2nd spell)
(8, 3, '2008-10-01', '2008-12-31', 3, 0, 0),        -- Fowler - Blackburn
(9, 19, '1999-10-15', '2004-02-07', 62, 18, 5),     -- Defoe - West Ham | VERIFY all Defoe rows
(9, 18, '2004-02-07', '2008-01-31', 139, 43, 12),   -- Defoe - Tottenham (1st spell)
(9, 18, '2009-01-09', '2014-02-28', 137, 48, 9),    -- Defoe - Tottenham (2nd spell)
(9, 4, '2017-07-01', '2019-06-30', 30, 4, 1),       -- Defoe - Bournemouth
(10, 12, '1996-12-18', '2004-08-14', 216, 118, 24), -- Owen - Liverpool | VERIFY assists
(10, 15, '2005-08-31', '2009-07-02', 71, 26, 4),    -- Owen - Newcastle
(10, 14, '2009-07-03', '2012-06-30', 31, 5, 2),     -- Owen - Man Utd
(11, 15, '1995-06-07', '1997-08-05', 68, 41, 10),   -- Ferdinand - Newcastle | VERIFY all Ferdinand rows
(11, 18, '1997-08-05', '2003-01-31', 118, 33, 13),  -- Ferdinand - Tottenham
(11, 19, '2003-01-31', '2003-06-30', 14, 2, 1),     -- Ferdinand - West Ham
(11, 11, '2003-07-01', '2004-06-30', 29, 12, 3),    -- Ferdinand - Leicester
(12, 6, '2014-01-26', '2016-08-03', 13, 2, 1),      -- Salah - Chelsea
(12, 12, '2017-06-22', NULL, 315, 191, 93),         -- Salah - Liverpool (current) | VERIFY + Player.Current_Team_ID must be 12
(13, 16, '1991-07-01', '1992-08-28', 3, 1, 0),      -- Sheringham - Nottingham Forest | VERIFY all Sheringham rows
(13, 18, '1992-08-28', '1997-06-27', 166, 75, 30),  -- Sheringham - Tottenham (1st spell)
(13, 14, '1997-06-27', '2001-05-25', 104, 31, 20),  -- Sheringham - Man Utd
(13, 18, '2001-05-25', '2003-06-30', 70, 22, 13),   -- Sheringham - Tottenham (2nd spell)
(13, 19, '2004-07-01', '2007-06-30', 33, 8, 3),     -- Sheringham - West Ham
(14, 1, '2004-05-17', '2012-08-17', 194, 96, 40),   -- van Persie - Arsenal | VERIFY assists split
(14, 14, '2012-08-17', '2015-07-14', 86, 48, 13),   -- van Persie - Man Utd
(15, 11, '2012-05-18', '2025-06-30', 342, 145, 48), -- Vardy - Leicester
(16, 18, '2015-08-28', '2025-08-06', 333, 127, 71), -- Son - Tottenham
(17, 13, '2022-06-13', NULL, 148, 127, 24),         -- Haaland - Man City (current)
(18, 12, '2010-02-27', '2015-07-14', 95, 18, 15),   -- Sterling - Liverpool | VERIFY assists split
(18, 13, '2015-07-14', '2022-07-13', 225, 91, 43),  -- Sterling - Man City
(18, 6, '2022-07-13', '2024-08-30', 59, 14, 6),     -- Sterling - Chelsea
(18, 1, '2024-08-30', '2025-06-30', 17, 0, 1),      -- Sterling - Arsenal (loan)
(19, 6, '2004-07-20', '2012-06-30', 226, 100, 50),  -- Drogba - Chelsea (1st spell)
(19, 6, '2014-07-25', '2015-06-30', 28, 4, 5),      -- Drogba - Chelsea (2nd spell)
(20, 12, '1997-11-05', '2015-07-01', 504, 120, 92), -- Gerrard - Liverpool
(21, 14, '1990-12-01', '2014-06-30', 632, 109, 162),-- Giggs - Man Utd
(22, 14, '1993-07-29', '2011-05-31', 466, 102, 52), -- Scholes - Man Utd (1st spell)
(22, 14, '2012-01-08', '2013-06-30', 33, 5, 3),     -- Scholes - Man Utd (2nd spell)
(23, 6, '2012-01-31', '2014-01-18', 3, 0, 1),       -- De Bruyne - Chelsea
(23, 13, '2015-08-30', '2025-06-30', 285, 72, 118), -- De Bruyne - Man City
(24, 1, '2003-07-01', '2011-08-15', 212, 35, 70),   -- Fabregas - Arsenal | VERIFY assists split
(24, 6, '2014-06-12', '2019-01-11', 138, 15, 41),   -- Fabregas - Chelsea
(25, 14, '1992-01-23', '2003-07-01', 265, 62, 80),  -- Beckham - Man Utd
(26, 14, '2003-08-12', '2009-07-01', 196, 84, 32),  -- Ronaldo - Man Utd (1st spell)
(26, 14, '2021-08-31', '2022-11-22', 40, 19, 5),    -- Ronaldo - Man Utd (2nd spell)
(27, 1, '1995-06-20', '2006-06-30', 315, 87, 94),   -- Bergkamp - Arsenal
(28, 10, '1992-02-06', '1992-11-26', 13, 6, 6),     -- Cantona - Leeds
(28, 14, '1992-11-26', '1997-05-18', 143, 64, 50),  -- Cantona - Man Utd
(29, 1, '1996-08-14', '2005-07-14', 279, 29, 32),   -- Vieira - Arsenal
(29, 13, '2010-01-08', '2011-07-04', 28, 2, 2),     -- Vieira - Man City
(30, 6, '1998-07-01', '2017-06-30', 492, 41, 12),   -- Terry - Chelsea
(31, 19, '1995-07-01', '2000-11-26', 127, 2, 3),    -- Rio Ferdinand - West Ham
(31, 10, '2000-11-26', '2002-07-22', 54, 2, 1),     -- Rio Ferdinand - Leeds
(31, 14, '2002-07-22', '2014-06-30', 312, 7, 4),    -- Rio Ferdinand - Man Utd
(32, 17, '2015-09-01', '2018-01-01', 67, 4, 2),     -- van Dijk - Southampton
(32, 12, '2018-01-01', NULL, 286, 27, 6),           -- van Dijk - Liverpool (current)
(33, 1, '1999-07-01', '2006-08-31', 156, 8, 15),    -- Ashley Cole - Arsenal
(33, 6, '2006-08-31', '2014-06-30', 229, 7, 16),    -- Ashley Cole - Chelsea
(34, 6, '2004-07-01', '2015-06-29', 333, 0, 1),     -- Cech - Chelsea
(34, 1, '2015-06-29', '2019-06-30', 110, 0, 1),     -- Cech - Arsenal
(35, 14, '1991-08-06', '1999-06-30', 252, 0, 2),    -- Schmeichel - Man Utd
(35, 2, '2001-07-01', '2002-06-30', 29, 1, 1),      -- Schmeichel - Aston Villa
(35, 13, '2002-07-01', '2003-06-30', 29, 0, 0),     -- Schmeichel - Man City
(36, 14, '2011-07-01', '2023-06-30', 415, 0, 0),    -- de Gea - Man Utd
(37, 18, '2007-07-01', '2013-09-01', 146, 42, 20),  -- Bale - Tottenham
(37, 18, '2020-09-19', '2021-06-30', 20, 11, 2),    -- Bale - Tottenham (loan) | not counted in Player totals
(38, 12, '2011-01-31', '2014-07-11', 110, 69, 22),  -- Suarez - Liverpool
(39, 12, '2007-07-04', '2011-01-31', 102, 65, 17),  -- Torres - Liverpool | VERIFY assists split
(39, 6, '2011-01-31', '2015-01-01', 110, 20, 12),   -- Torres - Chelsea
(40, 1, '2018-07-01', NULL, 233, 63, 50),           -- Saka - Arsenal (current)
(41, 14, '2020-01-30', NULL, 244, 76, 76),          -- Bruno Fernandes - Man Utd (current)
(42, 11, '2014-01-11', '2018-07-10', 139, 39, 32),  -- Mahrez - Leicester
(42, 13, '2018-07-10', '2023-07-24', 145, 43, 29),  -- Mahrez - Man City
(43, 11, '2015-08-03', '2016-07-16', 37, 1, 3),     -- Kante - Leicester
(43, 6, '2016-07-16', '2023-06-30', 172, 11, 14),   -- Kante - Chelsea
(44, 6, '2012-06-04', '2019-06-07', 245, 85, 54),   -- Hazard - Chelsea
(45, 13, '2010-07-02', '2018-06-30', 230, 62, 32),  -- Yaya Toure - Man City
(46, 18, '2006-07-01', '2008-09-01', 70, 27, 15),   -- Berbatov - Tottenham | VERIFY assists split
(46, 14, '2008-09-01', '2012-08-31', 108, 48, 17),  -- Berbatov - Man Utd
(46, 9, '2012-08-31', '2014-01-31', 51, 19, 8),     -- Berbatov - Fulham
(47, 1, '1997-02-01', '1999-08-02', 65, 23, 9),     -- Anelka - Arsenal | VERIFY assists split
(47, 12, '2001-12-24', '2002-06-30', 20, 4, 3),     -- Anelka - Liverpool (loan)
(47, 13, '2002-07-01', '2005-01-31', 89, 37, 10),   -- Anelka - Man City
(47, 6, '2008-01-11', '2012-01-31', 125, 38, 20),   -- Anelka - Chelsea
(48, 6, '2011-08-18', '2013-09-02', 10, 0, 1),      -- Lukaku - Chelsea (1st spell) | VERIFY assists split
(48, 8, '2013-09-02', '2017-07-10', 141, 68, 21),   -- Lukaku - Everton (loan then permanent)
(48, 14, '2017-07-10', '2019-08-08', 66, 28, 9),    -- Lukaku - Man Utd
(48, 6, '2021-08-12', '2022-06-30', 26, 8, 0),      -- Lukaku - Chelsea (2nd spell)
(49, 18, '2007-06-29', '2009-08-12', 60, 18, 3),    -- Darren Bent - Tottenham | VERIFY all Bent rows
(49, 2, '2011-01-18', '2015-06-30', 61, 21, 3),     -- Darren Bent - Aston Villa
(49, 9, '2013-08-01', '2014-06-30', 24, 3, 0),      -- Darren Bent - Fulham (loan)
(50, 1, '1991-09-24', '1998-07-15', 191, 104, 20),  -- Ian Wright - Arsenal
(50, 19, '1998-07-15', '1999-06-30', 22, 9, 2);     -- Ian Wright - West Ham

-- Players 51-60 (14 rows)
-- !! Keep this block commented until players 51-60 exist in 04_data_players.sql,
-- !! otherwise FK_PlayedFor_Player stops run_all.sql.
 INSERT INTO Played_For (Player_ID, Team_ID, Start_Date, End_Date,
                         Matches_Played_With_Team, Goals_With_Team, Assists_With_Team) VALUES
 (51, 12, '2018-07-19', NULL, 250, 1, 3),            -- Alisson - Liverpool (current) | VERIFY
 (52, 12, '2017-07-21', NULL, 260, 11, 65),          -- Robertson - Liverpool (current) | VERIFY
 (53, 14, '2006-01-10', '2014-07-21', 273, 7, 25),   -- Evra - Man Utd | VERIFY
 (53, 19, '2018-02-07', '2018-06-30', 5, 0, 0),      -- Evra - West Ham
 (54, 8, '2007-08-07', '2020-06-30', 348, 32, 53),   -- Baines - Everton | VERIFY
 (55, 13, '2008-08-22', '2019-06-30', 265, 18, 7),   -- Kompany - Man City | VERIFY
 (56, 14, '2006-01-05', '2014-06-30', 211, 15, 5),   -- Vidic - Man Utd | VERIFY
 (57, 12, '2016-07-01', '2025-06-01', 254, 18, 64),  -- Alexander-Arnold - Liverpool | VERIFY
 (58, 14, '1992-07-01', '2011-02-02', 400, 5, 32),   -- Gary Neville - Man Utd | VERIFY
 (59, 18, '2009-07-22', '2017-07-14', 183, 4, 20),   -- Walker - Tottenham | VERIFY all Walker rows
 (59, 2, '2011-01-31', '2011-06-30', 15, 1, 2),      -- Walker - Aston Villa (loan)
 (59, 13, '2017-07-14', '2025-01-24', 228, 3, 14),   -- Walker - Man City
 (60, 13, '2008-08-31', '2017-07-01', 229, 9, 21),   -- Zabaleta - Man City | VERIFY
 (60, 19, '2017-07-01', '2020-06-30', 85, 1, 4);     -- Zabaleta - West Ham

-- ===================== Part B: View =====================
-- Number_Of_Teams_Played_For (derived attribute of Player) = how many of our clubs
-- the player played for, plus his goals for those clubs.
-- LEFT JOIN keeps players with no rows in Played_For (they get 0 teams).
CREATE VIEW vw_Player_Teams_Count AS
SELECT
    P.Player_ID,
    P.First_Name,
    P.Last_Name,
    COUNT(DISTINCT PF.Team_ID) AS Number_Of_Teams_Played_For,
    SUM(PF.Goals_With_Team)    AS Goals_For_Our_Clubs
FROM Player AS P
LEFT JOIN Played_For AS PF
    ON P.Player_ID = PF.Player_ID
GROUP BY P.Player_ID, P.First_Name, P.Last_Name;


/* ================= from 06_data_awards.sql ================= */


-- ============================================================
-- PART A: INSERT STATEMENTS
-- ============================================================

-- 1) Player_Award (10 fixed awards, IDs from IDs.md)
INSERT INTO Player_Award (Award_ID, Award_Name, Award_Type) VALUES
(1, 'Golden Boot', 'Scoring'),
(2, 'Player of the Season', 'Overall'),
(3, 'Playmaker of the Season', 'Playmaking'),
(4, 'Golden Glove', 'Goalkeeping'),
(5, 'Young Player of the Season', 'Young Player'),
(6, 'Goal of the Season', 'Scoring'),
(7, 'PFA Players'' Player of the Year', 'Overall'),
(8, 'PFA Young Player of the Year', 'Young Player'),
(9, 'FWA Footballer of the Year', 'Overall'),
(10, 'Save of the Season', 'Goalkeeping');

-- 2) Wins_Award (35+ rows for our 50 players ONLY)
-- Award_ID: 1=Golden Boot, 2=POTS, 3=Playmaker, 4=Golden Glove, 5=YPOTS, 6=GOTS
INSERT INTO Wins_Award (Player_ID, Award_ID, Times_Won) VALUES
-- Golden Boot (Award_ID = 1)
(1, 1, 3),   -- Alan Shearer: 1995, 1996, 1997
(2, 1, 3),   -- Harry Kane: 2016, 2017, 2021
(4, 1, 1),   -- Andy Cole: 1994
(5, 1, 1),   -- Sergio Aguero: 2015
(7, 1, 4),   -- Thierry Henry: 2002, 2004, 2005, 2006
(10, 1, 2),  -- Michael Owen: 1998, 1999
(12, 1, 3),  -- Mohamed Salah: 2018, 2019, 2022 -- VERIFY 2025
(13, 1, 1),  -- Teddy Sheringham: 1993
(14, 1, 2),  -- Robin van Persie: 2012, 2013
(15, 1, 1),  -- Jamie Vardy: 2020
(16, 1, 1),  -- Son Heung-min: 2022
(17, 1, 2),  -- Erling Haaland: 2023, 2024
(19, 1, 2),  -- Didier Drogba: 2007, 2010
(26, 1, 1),  -- Cristiano Ronaldo: 2008
(38, 1, 1),  -- Luis Suarez: 2014
(46, 1, 1),  -- Dimitar Berbatov: 2011
(47, 1, 1),  -- Nicolas Anelka: 2009

-- Player of the Season (Award_ID = 2)
(1, 2, 1),   -- Alan Shearer: 1995
(3, 2, 1),   -- Wayne Rooney: 2010
(6, 2, 1),   -- Frank Lampard: 2005
(7, 2, 2),   -- Thierry Henry: 2004, 2006
(12, 2, 1),  -- Mohamed Salah: 2018 -- VERIFY 2025
(15, 2, 1),  -- Jamie Vardy: 2016
(17, 2, 1),  -- Erling Haaland: 2023
(23, 2, 2),  -- Kevin De Bruyne: 2020, 2022
(26, 2, 2),  -- Cristiano Ronaldo: 2007, 2008
(29, 2, 1),  -- Patrick Vieira: 2001
(32, 2, 1),  -- Virgil van Dijk: 2019
(35, 2, 1),  -- Peter Schmeichel: 1996
(37, 2, 1),  -- Gareth Bale: 2013
(38, 2, 1),  -- Luis Suarez: 2014
(43, 2, 1),  -- N'Golo Kante: 2017
(44, 2, 1),  -- Eden Hazard: 2015

-- Playmaker of the Season (Award_ID = 3)
(2, 3, 1),   -- Harry Kane: 2021
(12, 3, 1),  -- Mohamed Salah: 2022
(23, 3, 3),  -- Kevin De Bruyne: 2018, 2020, 2023
(44, 3, 1),  -- Eden Hazard: 2019

-- Golden Glove (Award_ID = 4)
(34, 4, 4),  -- Petr Cech: 2005, 2010, 2014, 2016
(36, 4, 2),  -- David de Gea: 2018, 2023

-- Young Player of the Season (Award_ID = 5)
(17, 5, 1),  -- Erling Haaland: 2023

-- Goal of the Season (Award_ID = 6)
(12, 6, 1),  -- Mohamed Salah: 2022
(16, 6, 1),  -- Son Heung-min: 2020
(44, 6, 1);  -- Eden Hazard: 2017 -- VERIFY

-- 3) Wins_Award_Years (exact count MUST match Times_Won in Wins_Award)
INSERT INTO Wins_Award_Years (Player_ID, Award_ID, Year_Won) VALUES
-- Golden Boot
(1, 1, 1995), (1, 1, 1996), (1, 1, 1997),
(2, 1, 2016), (2, 1, 2017), (2, 1, 2021),
(4, 1, 1994),
(5, 1, 2015),
(7, 1, 2002), (7, 1, 2004), (7, 1, 2005), (7, 1, 2006),
(10, 1, 1998), (10, 1, 1999),
(12, 1, 2018), (12, 1, 2019), (12, 1, 2022),
(13, 1, 1993),
(14, 1, 2012), (14, 1, 2013),
(15, 1, 2020),
(16, 1, 2022),
(17, 1, 2023), (17, 1, 2024),
(19, 1, 2007), (19, 1, 2010),
(26, 1, 2008),
(38, 1, 2014),
(46, 1, 2011),
(47, 1, 2009),

-- Player of the Season
(1, 2, 1995),
(3, 2, 2010),
(6, 2, 2005),
(7, 2, 2004), (7, 2, 2006),
(12, 2, 2018),
(15, 2, 2016),
(17, 2, 2023),
(23, 2, 2020), (23, 2, 2022),
(26, 2, 2007), (26, 2, 2008),
(29, 2, 2001),
(32, 2, 2019),
(35, 2, 1996),
(37, 2, 2013),
(38, 2, 2014),
(43, 2, 2017),
(44, 2, 2015),

-- Playmaker of the Season
(2, 3, 2021),
(12, 3, 2022),
(23, 3, 2018), (23, 3, 2020), (23, 3, 2023),
(44, 3, 2019),

-- Golden Glove
(34, 4, 2005), (34, 4, 2010), (34, 4, 2014), (34, 4, 2016),
(36, 4, 2018), (36, 4, 2023),

-- Young Player of the Season
(17, 5, 2023),

-- Goal of the Season
(12, 6, 2022),
(16, 6, 2020),
(44, 6, 2017);

-- ============================================================
-- PART B: VIEW
-- ============================================================

CREATE VIEW vw_Player_Total_Awards AS
SELECT
    p.Player_ID,
    p.First_Name,
    p.Last_Name,
    SUM(w.Times_Won) AS Total_Career_Awards
FROM Player p
INNER JOIN Wins_Award w ON p.Player_ID = w.Player_ID
GROUP BY p.Player_ID, p.First_Name, p.Last_Name;

/* ================= from 07_data_trophies.sql ================= */

/* ==========================================================
   EPL_DB  |  Data File : 07_data_trophies.sql
   Member  : 6 (Club Trophies)
   Part    : Club Trophies
   Tables  : Trophy, Wins_Trophy, Wins_Trophy_Years
   Rules   : IDs from IDs.md  |  text as '...' (no N, no accents)  |  dates 'YYYY-MM-DD'
             Premier League stats only  |  NULL for unknown values
   Scope   : Premier League + all UEFA trophies (English winners) from 1993;
             FA Cup, EFL Cup, Community Shield, EFL Championship from 2015.
             Only our 20 clubs. Number_Of_Titles = number of rows in Wins_Trophy_Years.
   Sources : Wikipedia / premierleague.com / uefa.com / thefa.com (checked Dec 2026)
   ========================================================== */

-- ===================== Part A: Data =====================
-- Trophy: fixed 10 rows (grading needs 10+ rows in every table)
INSERT INTO Trophy (Trophy_ID, Trophy_Name, Category) VALUES
(1, 'Premier League', 'League'),
(2, 'FA Cup', 'Domestic Cup'),
(3, 'EFL Cup', 'Domestic Cup'),
(4, 'Community Shield', 'Super Cup'),
(5, 'UEFA Champions League', 'European'),
(6, 'UEFA Europa League', 'European'),
(7, 'UEFA Super Cup', 'Super Cup'),
(8, 'UEFA Conference League', 'European'),
(9, 'UEFA Cup Winners'' Cup', 'European'),
(10, 'EFL Championship', 'League');

-- Wins_Trophy (Team_ID, Trophy_ID, Number_Of_Titles): 48 rows
-- Number_Of_Titles = number of years in Wins_Trophy_Years for the same (Team_ID, Trophy_ID)
INSERT INTO Wins_Trophy (Team_ID, Trophy_ID, Number_Of_Titles) VALUES
(1, 1, 4),
(3, 1, 1),
(6, 1, 5),
(11, 1, 1),
(12, 1, 2),
(13, 1, 8),
(14, 1, 13),
(1, 2, 3),
(6, 2, 1),
(7, 2, 1),
(11, 2, 1),
(12, 2, 1),
(13, 2, 3),
(14, 2, 2),
(6, 3, 1),
(12, 3, 2),
(13, 3, 6),
(14, 3, 2),
(15, 3, 1),
(1, 4, 5),
(7, 4, 1),
(11, 4, 1),
(12, 4, 1),
(13, 4, 3),
(14, 4, 1),
(6, 5, 2),
(12, 5, 2),
(13, 5, 1),
(14, 5, 2),
(2, 6, 1),
(6, 6, 2),
(12, 6, 1),
(14, 6, 1),
(18, 6, 1),
(6, 7, 2),
(12, 7, 3),
(13, 7, 1),
(6, 8, 1),
(7, 8, 1),
(19, 8, 1),
(1, 9, 1),
(6, 9, 1),
(4, 10, 1),
(9, 10, 1),
(10, 10, 2),
(11, 10, 1),
(15, 10, 1),
(20, 10, 1);

-- Wins_Trophy_Years (Team_ID, Trophy_ID, Year_Won): 101 rows
-- Year_Won = year the season ended (2015/16 -> 2016)
INSERT INTO Wins_Trophy_Years (Team_ID, Trophy_ID, Year_Won) VALUES
-- Premier League 1993-2026 (Year_Won = year the season ended)
(1, 1, 1998),
(1, 1, 2002),
(1, 1, 2004),
(1, 1, 2026),
(3, 1, 1995),
(6, 1, 2005),
(6, 1, 2006),
(6, 1, 2010),
(6, 1, 2015),
(6, 1, 2017),
(11, 1, 2016),
(12, 1, 2020),
(12, 1, 2025),
(13, 1, 2012),
(13, 1, 2014),
(13, 1, 2018),
(13, 1, 2019),
(13, 1, 2021),
(13, 1, 2022),
(13, 1, 2023),
(13, 1, 2024),
(14, 1, 1993),
(14, 1, 1994),
(14, 1, 1996),
(14, 1, 1997),
(14, 1, 1999),
(14, 1, 2000),
(14, 1, 2001),
(14, 1, 2003),
(14, 1, 2007),
(14, 1, 2008),
(14, 1, 2009),
(14, 1, 2011),
(14, 1, 2013);

INSERT INTO Wins_Trophy_Years (Team_ID, Trophy_ID, Year_Won) VALUES
-- FA Cup 2015-2026 (year the final was played)
(1, 2, 2015),
(1, 2, 2017),
(1, 2, 2020),
(6, 2, 2018),
(7, 2, 2025),
(11, 2, 2021),
(12, 2, 2022),
(13, 2, 2019),
(13, 2, 2023),
(13, 2, 2026),
(14, 2, 2016),
(14, 2, 2024);

INSERT INTO Wins_Trophy_Years (Team_ID, Trophy_ID, Year_Won) VALUES
-- EFL Cup 2015-2026 (year the final was played)
(6, 3, 2015),
(12, 3, 2022),
(12, 3, 2024),
(13, 3, 2016),
(13, 3, 2018),
(13, 3, 2019),
(13, 3, 2020),
(13, 3, 2021),
(13, 3, 2026),
(14, 3, 2017),
(14, 3, 2023),
(15, 3, 2025);

INSERT INTO Wins_Trophy_Years (Team_ID, Trophy_ID, Year_Won) VALUES
-- Community Shield 2015-2026 (calendar year the match was played, as on Wikipedia)
(1, 4, 2015),
(1, 4, 2017),
(1, 4, 2020),
(1, 4, 2023),
(1, 4, 2026),
(7, 4, 2025),
(11, 4, 2021),
(12, 4, 2022),
(13, 4, 2018),
(13, 4, 2019),
(13, 4, 2024),
(14, 4, 2016);

INSERT INTO Wins_Trophy_Years (Team_ID, Trophy_ID, Year_Won) VALUES
-- UEFA Champions League, English winners from 1993 (year the season ended)
(6, 5, 2012),
(6, 5, 2021),
(12, 5, 2005),
(12, 5, 2019),
(13, 5, 2023),
(14, 5, 1999),
(14, 5, 2008);

INSERT INTO Wins_Trophy_Years (Team_ID, Trophy_ID, Year_Won) VALUES
-- UEFA Europa League (UEFA Cup before 2009), English winners from 1993
(2, 6, 2026),
(6, 6, 2013),
(6, 6, 2019),
(12, 6, 2001),
(14, 6, 2017),
(18, 6, 2025);

INSERT INTO Wins_Trophy_Years (Team_ID, Trophy_ID, Year_Won) VALUES
-- UEFA Super Cup, English winners from 1993 (calendar year of the match)
(6, 7, 1998),
(6, 7, 2021),
(12, 7, 2001),
(12, 7, 2005),
(12, 7, 2019),
(13, 7, 2023);

INSERT INTO Wins_Trophy_Years (Team_ID, Trophy_ID, Year_Won) VALUES
-- UEFA Conference League (since 2021/22)
(6, 8, 2025),
(7, 8, 2026),
(19, 8, 2023);

INSERT INTO Wins_Trophy_Years (Team_ID, Trophy_ID, Year_Won) VALUES
-- UEFA Cup Winners' Cup (last played 1999)
(1, 9, 1994),
(6, 9, 1998);

INSERT INTO Wins_Trophy_Years (Team_ID, Trophy_ID, Year_Won) VALUES
-- EFL Championship 2015-2026 (only our 20 clubs)
(4, 10, 2015),
(9, 10, 2022),
(10, 10, 2020),
(10, 10, 2025),
(11, 10, 2024),
(15, 10, 2017),
(20, 10, 2018);

-- ===================== Part B: View =====================
-- Total_Titles (derived attribute of Team) = sum of Number_Of_Titles over all trophies.
-- LEFT JOIN keeps clubs with no trophies (they get 0 through ISNULL).
CREATE VIEW vw_Team_Total_Titles AS
SELECT
    T.Team_ID,
    T.Team_Name,
    IFNULL(SUM(WT.Number_Of_Titles), 0) AS Total_Titles
FROM Team AS T
LEFT JOIN Wins_Trophy AS WT
    ON T.Team_ID = WT.Team_ID
GROUP BY T.Team_ID, T.Team_Name;


/* Sample scores so the Home leaderboard is not empty (User_ID 1..15 = the 15 users above) */
INSERT INTO Game_Score (User_ID, Game_Name, Score) VALUES
(3, 'HL_Goals', 7), (4, 'HL_Goals', 4), (5, 'HL_Assists', 5), (6, 'HL_Value', 3),
(3, 'Guess', 4), (7, 'Guess', 5), (8, 'Guess', 2),
(4, '1v1', 7), (9, '1v1', 6), (10, 'BuildSquad', 84), (3, 'BuildSquad', 81), (11, 'HL_Assists', 9);
