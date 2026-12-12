CREATE DATABASE IF NOT EXISTS ipt2_bagtang; USE ipt2_bagtang; DROP TABLE IF EXISTS books;
CREATE TABLE books(id INT AUTO_INCREMENT PRIMARY KEY,isbn VARCHAR(30),title VARCHAR(255),author VARCHAR(255),year INT,copies INT,available TINYINT(1),subtitle VARCHAR(255) NULL,genres VARCHAR(255),floor INT,section VARCHAR(100));
INSERT INTO books(isbn,title,author,year,copies,available,subtitle,genres,floor,section) VALUES
('978-971-0000-11','Florante at Laura','Francisco Balagtas',1838,4,1,NULL,'Poetry,Classic',2,'Filipiniana'),
('978-971-0000-12','Noli Me Tangere','Jose Rizal',1887,3,1,'The Social Cancer','Novel,Classic',1,'Filipiniana'),
('978-971-0000-13','El Filibusterismo','Jose Rizal',1891,3,0,'The Reign of Greed','Novel,Classic',1,'Filipiniana'),
('978-971-0000-14','Ibong Adarna','Anonymous',1941,2,1,NULL,'Epic,Poetry',2,'Filipiniana'),
('978-971-0000-15','The Little Prince','Antoine de Saint-Exupery',1943,5,0,NULL,'Fiction,Classic',3,'Fiction'),
('978-971-0000-16','Introduction to Computing','Peter Norton',2018,6,1,NULL,'Technology,Education',2,'Computer Science'),
('978-971-0000-17','Clean Code','Robert C. Martin',2008,2,1,'A Handbook of Agile Software Craftsmanship','Technology,Education',2,'Computer Science'),
('978-971-0000-18','The Alchemist','Paulo Coelho',1988,4,0,NULL,'Fiction,Novel',3,'Fiction');
