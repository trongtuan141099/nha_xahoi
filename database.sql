-- SQLite 3.24+; PHP initializes the schema and sample data in one transaction.
CREATE TABLE provinces (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    parent_id INTEGER REFERENCES provinces(id) ON DELETE RESTRICT,
    name TEXT NOT NULL,
    slug TEXT NOT NULL UNIQUE,
    meta_title TEXT,
    meta_description TEXT
);
CREATE INDEX ix_provinces_parent ON provinces(parent_id);

CREATE TABLE projects (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    province_id INTEGER NOT NULL REFERENCES provinces(id) ON DELETE RESTRICT,
    name TEXT NOT NULL,
    slug TEXT NOT NULL UNIQUE,
    locality TEXT NOT NULL,
    address TEXT,
    developer TEXT,
    status TEXT NOT NULL DEFAULT 'unconfirmed' CHECK (
        status IN ('unconfirmed','upcoming','accepting','closed','under_construction','completed')
    ),
    price_per_m2_min_vnd INTEGER CHECK (price_per_m2_min_vnd >= 0),
    price_per_m2_max_vnd INTEGER CHECK (price_per_m2_max_vnd >= 0),
    calculator_price_vnd INTEGER CHECK (calculator_price_vnd >= 0),
    unit_count INTEGER CHECK (unit_count >= 0),
    application_start TEXT,
    application_end TEXT,
    cover_image_path TEXT,
    cover_image_alt TEXT,
    excerpt TEXT NOT NULL,
    body_html TEXT NOT NULL,
    source_url TEXT,
    source_checked_on TEXT,
    meta_title TEXT,
    meta_description TEXT,
    is_featured INTEGER NOT NULL DEFAULT 0 CHECK (is_featured IN (0,1)),
    published_at TEXT,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CHECK (application_start IS NULL OR application_end IS NULL OR application_start <= application_end),
    CHECK (price_per_m2_max_vnd IS NULL OR
        (price_per_m2_min_vnd IS NOT NULL AND price_per_m2_max_vnd >= price_per_m2_min_vnd))
);
CREATE INDEX ix_projects_province_publication ON projects(province_id, published_at, id);
CREATE INDEX ix_projects_publication ON projects(published_at, id);
CREATE INDEX ix_projects_featured_publication ON projects(is_featured, published_at, id);

CREATE TABLE posts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    slug TEXT NOT NULL UNIQUE,
    excerpt TEXT NOT NULL,
    body_html TEXT NOT NULL,
    cover_image_path TEXT,
    cover_image_alt TEXT,
    meta_title TEXT,
    meta_description TEXT,
    published_at TEXT,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX ix_posts_publication ON posts(published_at, id);

CREATE TABLE ads_settings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    placement TEXT NOT NULL UNIQUE CHECK (placement IN ('header','in_article','sidebar')),
    label TEXT NOT NULL,
    snippet TEXT,
    is_enabled INTEGER NOT NULL DEFAULT 0 CHECK (is_enabled IN (0,1)),
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE traffic_logs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    viewed_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    view_date TEXT NOT NULL,
    path TEXT NOT NULL,
    visitor_hash TEXT CHECK (length(visitor_hash) = 64),
    is_bot INTEGER NOT NULL DEFAULT 0 CHECK (is_bot IN (0,1))
);
CREATE INDEX ix_traffic_date_bot_visitor ON traffic_logs(view_date, is_bot, visitor_hash);
CREATE INDEX ix_traffic_viewed_at ON traffic_logs(viewed_at);

CREATE TABLE admins (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT NOT NULL COLLATE NOCASE UNIQUE,
    display_name TEXT NOT NULL,
    password_hash TEXT NOT NULL,
    is_active INTEGER NOT NULL DEFAULT 1 CHECK (is_active IN (0,1)),
    must_change_password INTEGER NOT NULL DEFAULT 0 CHECK (must_change_password IN (0,1)),
    last_login_at TEXT,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE admin_login_limits (
    client_hash TEXT NOT NULL CHECK (length(client_hash) = 64),
    window_start INTEGER NOT NULL,
    attempts INTEGER NOT NULL DEFAULT 0 CHECK (attempts BETWEEN 0 AND 65535),
    PRIMARY KEY (client_hash, window_start)
);
CREATE INDEX ix_login_limits_age ON admin_login_limits(window_start);

CREATE TABLE app_settings (
    name TEXT PRIMARY KEY,
    value TEXT NOT NULL
);
INSERT INTO app_settings (name, value) VALUES ('auth_key', lower(hex(randomblob(32))));
