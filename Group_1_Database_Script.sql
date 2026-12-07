DROP DATABASE IF EXISTS ProjectJournal;
CREATE DATABASE ProjectJournal;
USE ProjectJournal;


-- TABLE 1: USERS
-- Stores registered users and administrators


CREATE TABLE Users (
    user_id INT AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user',

	is_active BOOLEAN NOT NULL DEFAULT TRUE,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT pk_users
        PRIMARY KEY (user_id),

    CONSTRAINT uq_users_username
        UNIQUE (username),

    CONSTRAINT uq_users_email
        UNIQUE (email),

    CONSTRAINT chk_users_role
        CHECK (role IN ('user', 'admin'))
);


-- TABLE 2: PROJECTS
-- Stores projects and their original owners

CREATE TABLE Projects (
    project_id INT AUTO_INCREMENT,
    owner_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    project_type VARCHAR(50) NOT NULL,

    start_date DATE NOT NULL,
    end_date DATE,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT pk_projects
        PRIMARY KEY (project_id),

    CONSTRAINT fk_projects_owner
        FOREIGN KEY (owner_id)
        REFERENCES Users(user_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    CONSTRAINT chk_projects_type
        CHECK (project_type IN ('Course Project', 'Hackathon', 'Internship', 'Personal Project', 'Research', 'Other')),

	CONSTRAINT uq_project_owner_title
        UNIQUE (owner_id, title),
        
    CONSTRAINT chk_projects_dates
        CHECK (end_date IS NULL OR end_date >= start_date)
);

-- TABLE 3: PROJECT MEMBERS
-- Connects users to projects

CREATE TABLE ProjectMembers (
    project_id INT NOT NULL,
    user_id INT NOT NULL,
    member_role VARCHAR(20) NOT NULL DEFAULT 'Editor',
    joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT pk_project_members
        PRIMARY KEY (project_id, user_id),

    CONSTRAINT fk_members_project
        FOREIGN KEY (project_id)
        REFERENCES Projects(project_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_members_user
        FOREIGN KEY (user_id)
        REFERENCES Users(user_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT chk_member_role
        CHECK (member_role IN ('Owner', 'Editor', 'Viewer'))
);


-- TABLE 4: JOURNALS
-- Stores journal entries for each project

CREATE TABLE Journals (
    journal_id INT AUTO_INCREMENT,
    project_id INT NOT NULL,
    author_id INT NOT NULL,

    title VARCHAR(150) NOT NULL,
    entry_type VARCHAR(50) NOT NULL,
    content TEXT NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT pk_journals
        PRIMARY KEY (journal_id),

    CONSTRAINT fk_journals_project
        FOREIGN KEY (project_id)
        REFERENCES Projects(project_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_journals_author
        FOREIGN KEY (author_id)
        REFERENCES Users(user_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    CONSTRAINT chk_journals_type
        CHECK (entry_type IN ('Progress', 'Decision', 'Challenge', 'Solution', 'Reflection', 'Meeting Notes', 'Other'))
);

-- TABLE 5: FILES
-- Stores project file metadata

CREATE TABLE Files (
    file_id INT AUTO_INCREMENT,
    project_id INT NOT NULL,
    created_by INT NOT NULL,

    file_name VARCHAR(255) NOT NULL,
    file_type VARCHAR(50) NOT NULL,
    file_description TEXT,

    storage_path VARCHAR(500) NOT NULL,
    file_size BIGINT NOT NULL DEFAULT 0,

    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT pk_files
        PRIMARY KEY (file_id),

    CONSTRAINT fk_files_project
        FOREIGN KEY (project_id)
        REFERENCES Projects(project_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_files_creator
        FOREIGN KEY (created_by)
        REFERENCES Users(user_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    CONSTRAINT chk_files_size
        CHECK (file_size >= 0),

    CONSTRAINT chk_files_type
        CHECK (file_type IN ('Document', 'Image', 'Code', 'Diagram', 'Presentation', 'Other'))
);

-- TABLE 6: AUDIT LOG
-- Used by admins

CREATE TABLE AuditLog (
    audit_id INT AUTO_INCREMENT,
    user_id INT NULL,
    action_type VARCHAR(20) NOT NULL,
    description TEXT,
    action_timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT pk_audit_log
        PRIMARY KEY (audit_id),

    CONSTRAINT fk_audit_user
        FOREIGN KEY (user_id)
        REFERENCES Users(user_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE,

    CONSTRAINT chk_audit_action
        CHECK (action_type IN ('INSERT', 'UPDATE', 'DELETE'))
);

-- ADDITIONAL INDEXES

-- Get projects owned by a user
CREATE INDEX idx_projects_owner
ON Projects(owner_id);

-- Get journal entries by project and date
CREATE INDEX idx_journals_project_date
ON Journals(project_id, created_at);

-- Get journal entries written by a user
CREATE INDEX idx_journals_author
ON Journals(author_id);

-- Get files uploaded by a user
CREATE INDEX idx_files_creator
ON Files(created_by);

-- Get projects that belong to a user
CREATE INDEX idx_members_user
ON ProjectMembers(user_id);

-- VIEWS

-- View 1: See all users and their details (admin)

CREATE VIEW vw_admin_users AS
SELECT
    user_id,
    username,
    email,
    role,
    is_active,
    created_at
FROM Users;


-- View 2: See all projects and their details (admin)

CREATE VIEW vw_admin_projects AS
SELECT
    p.project_id,
    p.title,
    p.project_type,
    p.start_date,
    p.end_date,
    p.created_at,
    u.username AS owner_username,
    COUNT(DISTINCT pm.user_id) AS member_count,
    COUNT(DISTINCT j.journal_id) AS journal_count,
    COUNT(DISTINCT f.file_id) AS file_count

FROM Projects p

JOIN Users u
	ON p.owner_id = u.user_id

LEFT JOIN ProjectMembers pm
    ON p.project_id = pm.project_id

LEFT JOIN Journals j
    ON p.project_id = j.project_id

LEFT JOIN Files f
    ON p.project_id = f.project_id

GROUP BY
    p.project_id,
    p.title,
    p.project_type,
    p.start_date,
    p.end_date,
    p.created_at,
    u.username;


-- TRIGGERS

DELIMITER //

-- Trigger 1: Automatically add project owner as member

CREATE TRIGGER trg_project_owner_member
AFTER INSERT ON Projects
FOR EACH ROW
BEGIN
    INSERT INTO ProjectMembers (project_id, user_id, member_role)
    VALUES (NEW.project_id, NEW.owner_id, 'Owner');
END //


-- Trigger 2: Validate journal authors

CREATE TRIGGER trg_validate_journal_author
BEFORE INSERT ON Journals
FOR EACH ROW
BEGIN

    IF NOT EXISTS (
        SELECT 1
        FROM ProjectMembers
        WHERE project_id = NEW.project_id
        AND user_id = NEW.author_id
    ) THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT =
            'Journal author must be a project member';

    END IF;

END //

DELIMITER ;

-- STORED PROCEDURES


DELIMITER //

-- Procedure 1: Admin views all users

CREATE PROCEDURE sp_admin_get_users(
    IN p_admin_id INT
)
BEGIN

    IF NOT EXISTS (
        SELECT 1
        FROM Users
        WHERE user_id = p_admin_id
        AND role = 'admin' AND is_active = TRUE
    ) THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Administrator access required';
    END IF;
    SELECT *
    FROM vw_admin_users
    ORDER BY created_at DESC;

END //


-- Procedure 2: Admin deletes a project

CREATE PROCEDURE sp_admin_delete_project(
    IN p_admin_id INT,
    IN p_project_id INT
)
BEGIN
    IF NOT EXISTS (
        SELECT 1
        FROM Users
        WHERE user_id = p_admin_id
        AND role = 'admin' AND is_active = TRUE
    ) THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Administrator access required';

    END IF;

    DELETE FROM Projects
    WHERE project_id = p_project_id;

    SELECT ROW_COUNT() AS affected_rows;

END //


-- Procedure 3: Cursor based user project report

CREATE PROCEDURE sp_admin_user_project_report(
    IN p_admin_id INT
)
BEGIN

    DECLARE finished INT DEFAULT FALSE;
    DECLARE v_user_id INT;
    DECLARE v_username VARCHAR(50);
    DECLARE v_project_count INT;

    DECLARE user_cursor CURSOR FOR
        SELECT user_id, username
        FROM Users;

    DECLARE CONTINUE HANDLER FOR NOT FOUND
        SET finished = TRUE;

    IF NOT EXISTS (
        SELECT 1
        FROM Users
        WHERE user_id = p_admin_id
        AND role = 'admin' AND is_active = TRUE
    ) THEN

        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Administrator access required';

    END IF;

    DROP TEMPORARY TABLE IF EXISTS tmp_user_report;

    CREATE TEMPORARY TABLE tmp_user_report (
        user_id INT,
        username VARCHAR(50),
        total_projects INT
    );

    OPEN user_cursor;

    user_loop: LOOP

        FETCH user_cursor
        INTO v_user_id, v_username;

        IF finished THEN
            LEAVE user_loop;
        END IF;

        SELECT COUNT(*)
        INTO v_project_count
        FROM Projects
        WHERE owner_id = v_user_id;

        INSERT INTO tmp_user_report
        VALUES (v_user_id, v_username, v_project_count);
    END LOOP;

    CLOSE user_cursor;

    SELECT *
    FROM tmp_user_report
    ORDER BY total_projects DESC;

    DROP TEMPORARY TABLE tmp_user_report;

END //

DELIMITER ;


-- STORED FUNCTION

-- (Get number of projects for a user)

DELIMITER //

CREATE FUNCTION fn_user_project_count(
    p_user_id INT
)
RETURNS INT
READS SQL DATA
BEGIN

    DECLARE project_count INT;

    SELECT COUNT(*)
    INTO project_count
    FROM Projects
    WHERE owner_id = p_user_id;

    RETURN project_count;

END //

DELIMITER ;

