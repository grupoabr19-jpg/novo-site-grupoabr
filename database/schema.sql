CREATE TABLE users (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  email VARCHAR(254) NOT NULL,
  name VARCHAR(120) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
  can_manage_jobs TINYINT(1) NOT NULL DEFAULT 0,
  status ENUM('pending_email', 'pending_approval', 'approved', 'rejected', 'disabled') NOT NULL DEFAULT 'pending_email',
  verification_token_hash CHAR(64) DEFAULT NULL,
  verification_expires_at DATETIME DEFAULT NULL,
  email_verified_at DATETIME DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY users_email_unique (email),
  KEY users_status_created (status, created_at),
  KEY users_verification_token (verification_token_hash)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE vacancies (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  slug VARCHAR(100) NOT NULL,
  title VARCHAR(160) NOT NULL,
  area VARCHAR(100) NOT NULL DEFAULT '',
  location VARCHAR(160) NOT NULL,
  employment_type VARCHAR(100) NOT NULL DEFAULT '',
  summary VARCHAR(1000) NOT NULL,
  requirements_json TEXT NOT NULL,
  responsibilities_json TEXT NOT NULL,
  benefits_json TEXT NOT NULL,
  status ENUM('draft', 'published', 'closed') NOT NULL DEFAULT 'draft',
  created_by BIGINT UNSIGNED NOT NULL,
  updated_by BIGINT UNSIGNED NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY vacancies_slug_unique (slug),
  KEY vacancies_status_updated (status, updated_at),
  CONSTRAINT vacancies_created_by_fk FOREIGN KEY (created_by) REFERENCES users (id),
  CONSTRAINT vacancies_updated_by_fk FOREIGN KEY (updated_by) REFERENCES users (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE applications (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  protocol VARCHAR(32) NOT NULL,
  vacancy_id BIGINT UNSIGNED DEFAULT NULL,
  vacancy_title VARCHAR(160) NOT NULL,
  name VARCHAR(120) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  email VARCHAR(254) NOT NULL DEFAULT '',
  city VARCHAR(100) NOT NULL DEFAULT '',
  original_filename VARCHAR(180) NOT NULL,
  stored_filename VARCHAR(100) NOT NULL,
  mime_type VARCHAR(100) NOT NULL,
  consented_at DATETIME NOT NULL,
  received_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY applications_protocol_unique (protocol),
  KEY applications_received (received_at),
  KEY applications_vacancy (vacancy_id),
  CONSTRAINT applications_vacancy_fk FOREIGN KEY (vacancy_id) REFERENCES vacancies (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE login_attempts (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  email_hash CHAR(64) NOT NULL,
  ip_hash CHAR(64) NOT NULL,
  attempted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY login_attempts_recent (email_hash, ip_hash, attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE rate_events (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  category ENUM('registration', 'application') NOT NULL,
  target_hash CHAR(64) NOT NULL,
  source_hash CHAR(64) NOT NULL,
  attempted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY rate_events_recent (category, target_hash, source_hash, attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
