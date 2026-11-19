CREATE TABLE IF NOT EXISTS cms_users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  display_name VARCHAR(120) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  last_login_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cms_posts (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(190) NOT NULL UNIQUE,
  status ENUM('draft', 'published', 'archived') NOT NULL DEFAULT 'draft',
  title VARCHAR(255) NOT NULL,
  seo_title VARCHAR(255) NOT NULL,
  meta_description VARCHAR(320) NOT NULL,
  hero_summary TEXT NOT NULL,
  category_label VARCHAR(120) NOT NULL,
  index_summary TEXT NOT NULL,
  content_html MEDIUMTEXT NOT NULL,
  reading_minutes SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  author_name VARCHAR(120) NOT NULL DEFAULT 'Izaias Ramos',
  og_title VARCHAR(255) NOT NULL,
  og_description VARCHAR(320) NOT NULL,
  og_image VARCHAR(500) NOT NULL,
  twitter_title VARCHAR(255) NOT NULL,
  twitter_description VARCHAR(320) NOT NULL,
  twitter_image VARCHAR(500) NOT NULL,
  wa_intent_nav VARCHAR(80) NOT NULL DEFAULT 'blog',
  wa_intent_cta VARCHAR(80) NOT NULL DEFAULT 'blog',
  cta_title VARCHAR(255) NOT NULL,
  cta_body TEXT NOT NULL,
  cta_secondary_href VARCHAR(500) NOT NULL DEFAULT '../../#services',
  cta_secondary_label VARCHAR(120) NOT NULL DEFAULT 'Ver pacotes de serviços',
  lead_magnet_enabled TINYINT(1) NOT NULL DEFAULT 1,
  lead_magnet_type ENUM('checklist', 'brief') NULL,
  lead_magnet_icon VARCHAR(20) NOT NULL DEFAULT 'PDF',
  lead_magnet_title VARCHAR(255) NULL,
  lead_magnet_description TEXT NULL,
  lead_magnet_button_label VARCHAR(120) NULL,
  related_json JSON NULL,
  faq_json JSON NULL,
  noindex TINYINT(1) NOT NULL DEFAULT 0,
  published_at DATETIME NULL,
  modified_at DATETIME NULL,
  source_hash CHAR(64) NULL,
  generated_hash CHAR(64) NULL,
  created_by BIGINT UNSIGNED NULL,
  updated_by BIGINT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_cms_posts_status_date (status, published_at),
  CONSTRAINT fk_cms_posts_created_by FOREIGN KEY (created_by) REFERENCES cms_users(id) ON DELETE SET NULL,
  CONSTRAINT fk_cms_posts_updated_by FOREIGN KEY (updated_by) REFERENCES cms_users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cms_revisions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  post_id BIGINT UNSIGNED NOT NULL,
  user_id BIGINT UNSIGNED NULL,
  action VARCHAR(30) NOT NULL,
  snapshot_json JSON NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_cms_revisions_post (post_id, created_at),
  CONSTRAINT fk_cms_revisions_post FOREIGN KEY (post_id) REFERENCES cms_posts(id) ON DELETE CASCADE,
  CONSTRAINT fk_cms_revisions_user FOREIGN KEY (user_id) REFERENCES cms_users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cms_login_attempts (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(190) NOT NULL,
  ip_hash CHAR(64) NOT NULL,
  succeeded TINYINT(1) NOT NULL DEFAULT 0,
  attempted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_cms_login_lookup (email, ip_hash, attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cms_audit_log (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NULL,
  event VARCHAR(80) NOT NULL,
  post_id BIGINT UNSIGNED NULL,
  context_json JSON NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_cms_audit_date (created_at),
  CONSTRAINT fk_cms_audit_user FOREIGN KEY (user_id) REFERENCES cms_users(id) ON DELETE SET NULL,
  CONSTRAINT fk_cms_audit_post FOREIGN KEY (post_id) REFERENCES cms_posts(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
