-- Base futura para MySQL 8+. Nenhum conteúdo fictício é inserido.
CREATE TABLE programs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(160) NOT NULL UNIQUE,
  title VARCHAR(200) NOT NULL,
  synopsis TEXT,
  presenter VARCHAR(200),
  image_path VARCHAR(255),
  published_at DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE schedule_slots (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  program_id BIGINT UNSIGNED NOT NULL,
  weekday TINYINT UNSIGNED NOT NULL COMMENT '1=segunda, 7=domingo',
  starts_at TIME NOT NULL,
  ends_at TIME NOT NULL,
  timezone VARCHAR(64) NOT NULL,
  content_rating VARCHAR(40),
  valid_from DATE NOT NULL,
  valid_until DATE NOT NULL,
  CONSTRAINT schedule_validity CHECK (valid_until >= valid_from),
  CONSTRAINT valid_weekday CHECK (weekday BETWEEN 1 AND 7),
  CONSTRAINT schedule_program FOREIGN KEY (program_id) REFERENCES programs(id),
  INDEX schedule_day_start (weekday, starts_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE news (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(160) NOT NULL UNIQUE,
  title VARCHAR(200) NOT NULL,
  summary TEXT,
  body MEDIUMTEXT NOT NULL,
  image_path VARCHAR(255),
  image_alt VARCHAR(255),
  published_at DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX news_publication (published_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
