CREATE DATABASE IF NOT EXISTS sample CHARACTER SET utf8mb4;
CREATE DATABASE IF NOT EXISTS study CHARACTER SET utf8mb4;

CREATE TABLE IF NOT EXISTS sample.sal (
    snum INT NOT NULL PRIMARY KEY,
    sname VARCHAR(10) NOT NULL,
    city VARCHAR(10) NOT NULL,
    comm DECIMAL(7, 2) NOT NULL
);

CREATE TABLE IF NOT EXISTS sample.cust (
    cnum INT NOT NULL PRIMARY KEY,
    cname VARCHAR(10) NOT NULL,
    city VARCHAR(10) NOT NULL,
    rating INT NOT NULL,
    snum INT
);

CREATE TABLE IF NOT EXISTS sample.ord (
    onum INT NOT NULL PRIMARY KEY,
    amt DECIMAL(7, 2) NOT NULL,
    odate VARCHAR(10) NOT NULL,
    cnum INT,
    snum INT
);

INSERT IGNORE INTO sample.sal (snum, sname, city, comm) VALUES
    (1001, 'Peel', 'London', 0.12),
    (1002, 'Serres', 'San Jose', 0.13),
    (1004, 'Motica', 'London', 0.11),
    (1007, 'Rifkin', 'Barcelona', 0.15),
    (1003, 'Axelrod', 'New York', 0.10);

INSERT IGNORE INTO sample.cust (cnum, cname, city, rating, snum) VALUES
    (2001, 'Hoffman', 'London', 100, 1001),
    (2002, 'Giovanni', 'Rome', 200, 1003),
    (2003, 'Liu', 'San Jose', 200, 1002),
    (2004, 'Grass', 'Berlin', 300, 1002),
    (2006, 'Clemens', 'London', 100, 1001),
    (2008, 'Cisneros', 'San Jose', 300, 1007),
    (2007, 'Pereira', 'Rome', 100, 1004);

INSERT IGNORE INTO sample.ord (onum, amt, odate, cnum, snum) VALUES
    (3001, 18.69, '03-OCT-90', 2008, 1007),
    (3003, 767.19, '03-OCT-90', 2001, 1001),
    (3002, 1900.10, '03-OCT-90', 2007, 1004),
    (3005, 5160.45, '03-OCT-90', 2003, 1002),
    (3006, 1098.16, '03-OCT-90', 2008, 1007),
    (3009, 1713.23, '04-OCT-90', 2002, 1003),
    (3007, 75.75, '04-OCT-90', 2004, 1002),
    (3008, 4723.00, '05-OCT-90', 2006, 1001),
    (3010, 1309.95, '06-OCT-90', 2004, 1002),
    (3011, 9891.88, '06-OCT-90', 2006, 1001);

CREATE TABLE IF NOT EXISTS study.sal LIKE sample.sal;
CREATE TABLE IF NOT EXISTS study.cust LIKE sample.cust;
CREATE TABLE IF NOT EXISTS study.ord LIKE sample.ord;

INSERT IGNORE INTO study.sal SELECT * FROM sample.sal;
INSERT IGNORE INTO study.cust SELECT * FROM sample.cust;
INSERT IGNORE INTO study.ord SELECT * FROM sample.ord;
