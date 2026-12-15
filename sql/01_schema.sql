-- Creates the university database tables.

-- Drops the old tables first so this file can be run again.
DROP TABLE IF EXISTS ENROLLMENT;
DROP TABLE IF EXISTS MINOR;
DROP TABLE IF EXISTS STUDENT;
DROP TABLE IF EXISTS SECTION;
DROP TABLE IF EXISTS PREREQUISITE;
DROP TABLE IF EXISTS COURSE;
DROP TABLE IF EXISTS DEPARTMENT;
DROP TABLE IF EXISTS PROF_DEGREE;
DROP TABLE IF EXISTS PROFESSOR;

CREATE TABLE PROFESSOR (
    SSN         CHAR(9)        NOT NULL,
    PName       VARCHAR(50)    NOT NULL,
    Street      VARCHAR(60),
    City        VARCHAR(30),
    State       CHAR(2),
    Zip         CHAR(5),
    AreaCode    CHAR(3),
    PhoneNum    CHAR(7),
    Sex         CHAR(1)        CHECK (Sex IN ('M','F')),
    Title       VARCHAR(30),
    Salary      DECIMAL(10,2),
    PRIMARY KEY (SSN)
);

CREATE TABLE PROF_DEGREE (
    SSN         CHAR(9)        NOT NULL,
    Degree      VARCHAR(40)    NOT NULL,
    PRIMARY KEY (SSN, Degree),
    FOREIGN KEY (SSN) REFERENCES PROFESSOR(SSN)
        ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE DEPARTMENT (
    DeptNo      INT            NOT NULL,
    DName       VARCHAR(50)    NOT NULL,
    Phone       CHAR(10),
    Office      VARCHAR(30),
    ChairSSN    CHAR(9),
    PRIMARY KEY (DeptNo),
    UNIQUE (DName),
    FOREIGN KEY (ChairSSN) REFERENCES PROFESSOR(SSN)
        ON DELETE SET NULL ON UPDATE CASCADE
);

CREATE TABLE COURSE (
    CourseNo    INT            NOT NULL,
    CTitle      VARCHAR(60)    NOT NULL,
    Textbook    VARCHAR(100),
    Units       INT            CHECK (Units BETWEEN 1 AND 6),
    DeptNo      INT            NOT NULL,
    PRIMARY KEY (CourseNo),
    FOREIGN KEY (DeptNo) REFERENCES DEPARTMENT(DeptNo)
        ON UPDATE CASCADE
);

CREATE TABLE PREREQUISITE (
    CourseNo    INT            NOT NULL,
    PrereqNo    INT            NOT NULL,
    PRIMARY KEY (CourseNo, PrereqNo),
    FOREIGN KEY (CourseNo) REFERENCES COURSE(CourseNo)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (PrereqNo) REFERENCES COURSE(CourseNo)
        ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE SECTION (
    CourseNo    INT            NOT NULL,
    SectionNo   INT            NOT NULL,
    Classroom   VARCHAR(20),
    Seats       INT            CHECK (Seats > 0),
    MeetingDays VARCHAR(10),
    BeginTime   TIME,
    EndTime     TIME,
    ProfSSN     CHAR(9)        NOT NULL,
    PRIMARY KEY (CourseNo, SectionNo),
    FOREIGN KEY (CourseNo) REFERENCES COURSE(CourseNo)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (ProfSSN) REFERENCES PROFESSOR(SSN)
        ON UPDATE CASCADE
);

CREATE TABLE STUDENT (
    CWID        CHAR(9)        NOT NULL,
    FName       VARCHAR(30)    NOT NULL,
    LName       VARCHAR(30)    NOT NULL,
    Street      VARCHAR(60),
    City        VARCHAR(30),
    State       CHAR(2),
    Zip         CHAR(5),
    Phone       CHAR(10),
    MajorDept   INT            NOT NULL,
    PRIMARY KEY (CWID),
    FOREIGN KEY (MajorDept) REFERENCES DEPARTMENT(DeptNo)
        ON UPDATE CASCADE
);

CREATE TABLE MINOR (
    CWID        CHAR(9)        NOT NULL,
    DeptNo      INT            NOT NULL,
    PRIMARY KEY (CWID, DeptNo),
    FOREIGN KEY (CWID) REFERENCES STUDENT(CWID)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (DeptNo) REFERENCES DEPARTMENT(DeptNo)
        ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE ENROLLMENT (
    CWID        CHAR(9)        NOT NULL,
    CourseNo    INT            NOT NULL,
    SectionNo   INT            NOT NULL,
    Grade       VARCHAR(2),
    PRIMARY KEY (CWID, CourseNo, SectionNo),
    FOREIGN KEY (CWID) REFERENCES STUDENT(CWID)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (CourseNo, SectionNo) REFERENCES SECTION(CourseNo, SectionNo)
        ON DELETE CASCADE ON UPDATE CASCADE
);
