-- PostgreSQL Schema for Product Manager
-- Run this if you prefer to set up the DB manually instead of using migrations

CREATE EXTENSION IF NOT EXISTS "pgcrypto";

CREATE TABLE IF NOT EXISTS products (
    id          UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    name        VARCHAR(255) NOT NULL,
    description TEXT         NOT NULL,
    price       NUMERIC(10,2) NOT NULL CHECK (price > 0),
    created_at  TIMESTAMP WITH TIME ZONE DEFAULT NOW(),
    updated_at  TIMESTAMP WITH TIME ZONE DEFAULT NOW()
);

CREATE INDEX idx_products_name        ON products (name);
CREATE INDEX idx_products_price       ON products (price);
CREATE INDEX idx_products_created_at  ON products (created_at DESC);

-- Optional: full-text search index
CREATE INDEX idx_products_fts ON products
    USING gin(to_tsvector('english', name || ' ' || description));
