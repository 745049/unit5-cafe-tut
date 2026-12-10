-- schema.sql: the structure of the database. Running it twice is safe,
-- because it removes the old table first.
DROP TABLE IF EXISTS drinks;

CREATE TABLE drinks (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    name        TEXT    NOT NULL,
    description TEXT,
    price       REAL    NOT NULL,
    stock       INTEGER NOT NULL DEFAULT 0
);