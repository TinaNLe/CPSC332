-- Sample data for the university database.

INSERT INTO PROFESSOR VALUES
('111223333','Alice Nguyen','120 Elm St','Fullerton','CA','92831','714','5550101','F','Professor',125000.00),
('222334444','Robert Kim','45 Oak Ave','Anaheim','CA','92805','714','5550202','M','Associate Professor',105000.00),
('333445555','Maria Lopez','9 Pine Rd','Irvine','CA','92612','949','5550303','F','Assistant Professor',92000.00);

INSERT INTO PROF_DEGREE VALUES
('111223333','BS Computer Science'),
('111223333','MS Computer Science'),
('111223333','PhD Computer Science'),
('222334444','BS Computer Engineering'),
('222334444','PhD Computer Science'),
('333445555','BS Mathematics'),
('333445555','PhD Applied Mathematics');

INSERT INTO DEPARTMENT VALUES
(1,'Computer Science','6572783700','CS-522','111223333'),
(2,'Mathematics','6572783631','MH-154','333445555');

INSERT INTO COURSE VALUES
(120,'Introduction to Programming','Starting Out with C++',3,1),
(131,'Data Structures','Data Structures and Algorithm Analysis in C++',3,1),
(332,'File Structures and Database Systems','Fundamentals of Database Systems',3,1),
(150,'Calculus I','Calculus: Early Transcendentals',4,2);

INSERT INTO PREREQUISITE VALUES
(131,120),
(332,131),
(332,150);

INSERT INTO SECTION VALUES
(120,1,'CS-102',40,'MW','08:00:00','09:15:00','111223333'),
(120,2,'CS-104',40,'TTh','10:00:00','11:15:00','222334444'),
(131,1,'CS-110',35,'MW','13:00:00','14:15:00','222334444'),
(332,1,'CS-300',30,'TTh','16:00:00','17:15:00','111223333'),
(332,2,'CS-300',30,'F','09:00:00','11:45:00','111223333'),
(150,1,'MH-480',45,'MWF','11:00:00','11:50:00','333445555');

INSERT INTO STUDENT VALUES
('885000001','Marcus','Allen','12 Maple St','Fullerton','CA','92831','7145551001',1),
('885000002','Olivia','Brooks','88 Birch Ln','Garden Grove','CA','92840','7145551002',1),
('885000003','Kevin','Tran','301 Cedar Dr','Westminster','CA','92683','7145551003',1),
('885000004','Sofia','Martinez','77 Willow Way','Anaheim','CA','92801','7145551004',2),
('885000005','Daniel','Park','5 Spruce Ct','Buena Park','CA','90620','7145551005',1),
('885000006','Emily','Chen','64 Aspen Pl','Irvine','CA','92618','9495551006',2),
('885000007','Jacob','Rivera','19 Palm Ave','Orange','CA','92866','7145551007',1),
('885000008','Hannah','Smith','230 Olive St','Brea','CA','92821','7145551008',2);

INSERT INTO MINOR VALUES
('885000001',2),
('885000003',2),
('885000004',1),
('885000006',1);

INSERT INTO ENROLLMENT VALUES
('885000001',120,1,'A'),
('885000002',120,1,'A'),
('885000003',120,1,'B+'),
('885000005',120,1,'B+'),
('885000007',120,1,'C'),
('885000004',120,2,'A-'),
('885000006',120,2,'B'),
('885000008',120,2,'A'),
('885000001',131,1,'A-'),
('885000002',131,1,'B'),
('885000003',131,1,'A-'),
('885000005',131,1,'C+'),
('885000001',332,1,'A'),
('885000002',332,1,'B+'),
('885000003',332,1,'A'),
('885000007',332,2,'B-'),
('885000004',150,1,'A'),
('885000006',150,1,'B+'),
('885000008',150,1,'A-'),
('885000001',150,1,'B');
