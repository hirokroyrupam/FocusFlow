CREATE DATABASE IF NOT EXISTS focusflow
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE focusflow;


CREATE TABLE IF NOT EXISTS users (
    id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name            VARCHAR(100) NOT NULL,
    email           VARCHAR(150) NOT NULL,
    password_hash   VARCHAR(255) NOT NULL,                 
    failed_attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,   
    locked_until    DATETIME NULL,
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;


CREATE TABLE IF NOT EXISTS courses (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id     INT UNSIGNED NOT NULL,
    name        VARCHAR(100) NOT NULL,
    code        VARCHAR(20) NULL,
    semester    VARCHAR(50) NULL,
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_courses_user (user_id),
    CONSTRAINT fk_courses_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB;


CREATE TABLE IF NOT EXISTS tasks (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id       INT UNSIGNED NOT NULL,
    course_id     INT UNSIGNED NOT NULL,
    title         VARCHAR(150) NOT NULL,
    description   TEXT NULL,
    type          ENUM('assignment','exam','other') NOT NULL DEFAULT 'assignment',
    priority      ENUM('low','medium','high') NOT NULL DEFAULT 'medium',
    deadline      DATETIME NOT NULL,
    is_completed  TINYINT(1) NOT NULL DEFAULT 0,
    created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_tasks_user_status (user_id, is_completed, deadline),
    KEY idx_tasks_course (course_id),
    CONSTRAINT fk_tasks_user   FOREIGN KEY (user_id)   REFERENCES users (id)   ON DELETE CASCADE,
    CONSTRAINT fk_tasks_course FOREIGN KEY (course_id) REFERENCES courses (id) ON DELETE CASCADE
) ENGINE=InnoDB;


CREATE TABLE IF NOT EXISTS study_sessions (
    id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id         INT UNSIGNED NOT NULL,
    course_id       INT UNSIGNED NOT NULL,
    topic           VARCHAR(150) NOT NULL,
    start_time      DATETIME NOT NULL,
    end_time        DATETIME NOT NULL,
    status          ENUM('planned','completed') NOT NULL DEFAULT 'planned',
    actual_minutes  SMALLINT UNSIGNED NULL,                
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_sessions_user_time (user_id, start_time, end_time),
    KEY idx_sessions_course (course_id),
    CONSTRAINT fk_sessions_user   FOREIGN KEY (user_id)   REFERENCES users (id)   ON DELETE CASCADE,
    CONSTRAINT fk_sessions_course FOREIGN KEY (course_id) REFERENCES courses (id) ON DELETE CASCADE,
    CONSTRAINT chk_session_times  CHECK (end_time > start_time)
) ENGINE=InnoDB;


CREATE TABLE IF NOT EXISTS notes (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id       INT UNSIGNED NOT NULL,
    course_id     INT UNSIGNED NOT NULL,
    title         VARCHAR(150) NOT NULL,
    content       TEXT NOT NULL,
    resource_url  VARCHAR(500) NULL,
    attachment_path VARCHAR(500) NULL,
    attachment_name VARCHAR(255) NULL,
    attachment_mime VARCHAR(150) NULL,
    attachment_size BIGINT UNSIGNED NULL,
    created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_notes_user (user_id),
    KEY idx_notes_course (course_id),
    CONSTRAINT fk_notes_user   FOREIGN KEY (user_id)   REFERENCES users (id)   ON DELETE CASCADE,
    CONSTRAINT fk_notes_course FOREIGN KEY (course_id) REFERENCES courses (id) ON DELETE CASCADE
) ENGINE=InnoDB;


CREATE TABLE IF NOT EXISTS study_goals (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id       INT UNSIGNED NOT NULL,
    title         VARCHAR(120) NOT NULL,
    target_hours  DECIMAL(6,2) NOT NULL,
    period_start  DATE NOT NULL,
    period_end    DATE NOT NULL,
    is_achieved   TINYINT(1) NOT NULL DEFAULT 0,           
    created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_goals_user (user_id, period_end),
    CONSTRAINT fk_goals_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT chk_goal_period CHECK (period_end >= period_start)
) ENGINE=InnoDB;
