
CREATE DATABASE IF NOT EXISTS ProjectJournal;

USE ProjectJournal;


-- TABLE 1: USERS
-- Stores registered users and administrators


CREATE TABLE Users (
    user_id INT AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user',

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

