-- FOR ANOTHER QUESTION:
-- 1. change the table name (exam_movies)
-- 2. change the ID name (movieID), keep INT AUTO_INCREMENT PRIMARY KEY
-- 3. change the other columns: VARCHAR(100) for text, INT for whole numbers
-- 4. change the INSERT to use the same table and column names

-- Set B: movies
CREATE TABLE exam_movies (
    movieID INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5)
);

INSERT INTO exam_movies (title, rating) VALUES
('Home Alone', 4),
('Inception', 5),
('Titanic', 3);

-- Gym
CREATE TABLE exam_members (
    memberID INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    months INT NOT NULL CHECK (months BETWEEN 1 AND 12)
);

INSERT INTO exam_members (name, months) VALUES
('Ram', 3),
('Sita', 12),
('Hari', 6);

-- Inventory
CREATE TABLE exam_items (
    itemID INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    quantity INT NOT NULL
);

INSERT INTO exam_items (name, quantity) VALUES
('Keyboard', 10),
('Mouse', 25),
('Monitor', 5);
