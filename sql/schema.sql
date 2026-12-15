--  === table categorie === 
CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);
-- === insertion categorie 
INSERT INTO categorie (nom) VALUES ('Men''s'), ('Women''s'), ('Kid''s');