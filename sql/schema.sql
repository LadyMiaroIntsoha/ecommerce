CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);
INSERT INTO categorie (nom) VALUES ('Men''s'), ('Women''s'), ('Kid''s');

CREATE TABLE produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prix REAL NOT NULL,
    description TEXT,
    note INTEGER CHECK (note BETWEEN 1 AND 5),
    photo TEXT,
    categorie_id INTEGER NOT NULL REFERENCES categorie(id)
);

INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES
 ('Classic Spring',  120.00, 'Chemise légère pour le printemps.', 5, 'men-01.jpg',   1),
 ('Air Force 1 X',    90.00, 'Baskets montantes.',                4, 'men-02.jpg',   1),
 ('Love Nana ''20',   75.50, 'Veste coupe droite.',               3, 'men-03.jpg',   1),
 ('New Green Jacket', 60.00, 'Veste verte.',                      4, 'women-01.jpg', 2),
 ('Robe d''été',      45.00, 'Robe fluide.',                      5, 'women-02.jpg', 2),
 ('Sac à main',       80.00, 'Sac en cuir.',                      3, 'women-03.jpg', 2),
 ('Tee-shirt enfant', 20.00, 'Coton doux.',                       4, 'kid-01.jpg',   3),
 ('Short enfant',     25.00, 'Short de sport.',                   3, 'kid-02.jpg',   3),
 ('Pull enfant',      35.00, 'Pull chaud.',                       5, 'kid-03.jpg',   3);