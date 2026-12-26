-- Week 3 Workshop: Raja's College Student Learning Resource Platform
-- Database: np02cs4s260020
-- This file records the CREATE, INSERT, JOIN, VIEW, GROUP BY and CTE queries.
-- Run these statements in order in the project database.

-- 1. CREATE TABLE statements

CREATE TABLE CourseLevels (
    LevelID INT AUTO_INCREMENT PRIMARY KEY,
    LevelName VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE Courses (
    CourseID INT AUTO_INCREMENT PRIMARY KEY,
    CourseName VARCHAR(150) NOT NULL,
    Description TEXT,
    TotalYears INT NOT NULL,
    DurationWeeks INT NOT NULL,
    LevelID INT NOT NULL,
    FOREIGN KEY (LevelID) REFERENCES CourseLevels(LevelID)
) ENGINE=InnoDB;

CREATE TABLE Resources (
    ResourceID INT AUTO_INCREMENT PRIMARY KEY,
    ResourceTitle VARCHAR(150) NOT NULL,
    Description TEXT,
    ResourceURL VARCHAR(500),
    ResourceType VARCHAR(50),
    CourseID INT NOT NULL,
    FOREIGN KEY (CourseID) REFERENCES Courses(CourseID)
) ENGINE=InnoDB;

CREATE TABLE Announcements (
    AnnouncementID INT AUTO_INCREMENT PRIMARY KEY,
    Title VARCHAR(150) NOT NULL,
    AnnouncementDescription TEXT,
    AnnouncementDate DATE
) ENGINE=InnoDB;


-- 2. INSERT sample data

INSERT INTO CourseLevels (LevelName)
VALUES
('Beginner'),
('Intermediate');

INSERT INTO Courses
(CourseName, Description, TotalYears, DurationWeeks, LevelID)
VALUES
('Bachelor of Computer Application',
 'Learn programming, web development, database management and computer skills.',
 3, 12, 1),
('Bachelor of Business Studies',
 'Develop knowledge about business, accounting, finance and management.',
 4, 12, 1),
('Information Technology',
 'Explore modern technology, networking, computer systems and software.',
 2, 24, 2);

INSERT INTO Resources
(ResourceTitle, Description, ResourceURL, ResourceType, CourseID)
VALUES
('HTML Study Materials',
 'Learn the basics of HTML and webpage structure.',
 'https://developer.mozilla.org/en-US/docs/Web/HTML',
 'Tutorial', 1),
('CSS Study Materials',
 'Learn how to design and style websites.',
 'https://developer.mozilla.org/en-US/docs/Web/CSS',
 'Tutorial', 1),
('Programming Resources',
 'Explore programming concepts and Python tutorials.',
 'https://www.python.org/about/gettingstarted/',
 'Tutorial', 3);

INSERT INTO Announcements
(Title, AnnouncementDescription, AnnouncementDate)
VALUES
('Admission Open',
 'Admission is now open for the new academic session.',
 '2026-12-01'),
('Upcoming Examination',
 'Students are requested to prepare for their examinations.',
 '2026-12-05'),
('College Events',
 'Annual sports week will be organized next month.',
 '2026-12-10');


-- 3. INNER JOIN query

SELECT
    Courses.CourseName,
    Resources.ResourceTitle,
    Resources.ResourceType
FROM Courses
INNER JOIN Resources
    ON Courses.CourseID = Resources.CourseID;


-- 4. LEFT JOIN query

SELECT
    Courses.CourseName,
    Resources.ResourceTitle,
    Resources.ResourceType
FROM Courses
LEFT JOIN Resources
    ON Courses.CourseID = Resources.CourseID;


-- 5. CREATE VIEW

CREATE VIEW CourseResourceView AS
SELECT
    Courses.CourseName,
    Resources.ResourceTitle,
    Resources.ResourceType
FROM Courses
INNER JOIN Resources
    ON Courses.CourseID = Resources.CourseID;


-- 6. SELECT from the VIEW

SELECT * FROM CourseResourceView;


-- 7. Aggregation and GROUP BY

SELECT
    Courses.CourseName,
    COUNT(Resources.ResourceID) AS TotalResources
FROM Courses
LEFT JOIN Resources
    ON Courses.CourseID = Resources.CourseID
GROUP BY
    Courses.CourseID,
    Courses.CourseName;


-- 8. Common Table Expression (CTE)

WITH ResourceCounts AS (
    SELECT
        CourseID,
        COUNT(*) AS TotalResources
    FROM Resources
    GROUP BY CourseID
)
SELECT
    Courses.CourseName,
    COALESCE(ResourceCounts.TotalResources, 0) AS TotalResources
FROM Courses
LEFT JOIN ResourceCounts
    ON Courses.CourseID = ResourceCounts.CourseID;
