USE floradesk;

INSERT INTO categorie (id, nom)
VALUES
    (1, 'Intérieur'),
    (2, 'Extérieur'),
    (3, 'Aromatique'),
    (4, 'Médicinale'),
    (5, 'Aquatique');




INSERT INTO plante
(id, nom, prix_vente, stock, seuil_alerte, categorie_id)
VALUES
    (1, 'Basilic', 25, 10, 3, 3),
    (2, 'Menthe', 15, 20, 5, 3),
    (3, 'Aloe Vera', 50, 0, 3, 4),
    (4, 'Rose', 35, 5, 5, 2),
    (5, 'Lavande', 40, 0, 4, 3),
    (6, 'Cactus', 45, 15, 3, 1),
    (7, 'Orchidée', 120, 8, 2, 1),
    (8, 'Ficus', 90, 12, 3, 1),
    (9, 'Jasmin', 60, 7, 2, 2),
    (10, 'Romarin', 20, 2, 5, 3),
    (11, 'Thym', 18, 30, 5, 3),
    (12, 'Sauge', 30, 4, 4, 4),
    (13, 'Olivier', 150, 10, 2, 2),
    (14, 'Monstera', 110, 6, 2, 1),
    (15, 'Camomille', 22, 18, 3, 4);



INSERT INTO fournisseur (id, nom, ville, telephone)
VALUES
    (1, 'Green Maroc', 'Agadir', '0611111111'),
    (2, 'Nature Plus', 'Marrakech', '0622222222'),
    (3, 'Flora Market', 'Casablanca', '0633333333'),
    (4, 'Jardin Bio', 'Rabat', '0644444444');



INSERT INTO client (id, nom, ville, telephone, email)
VALUES
    (1, 'Ahmed', 'Agadir', '0651111111', 'ahmed@example.com'),
    (2, 'Sara', 'Rabat', '0652222222', 'sara@example.com'),
    (3, 'Omar', 'Agadir', '0653333333', 'omar@example.com'),
    (4, 'Youssef', 'Casablanca', '0654444444', 'youssef@example.com'),
    (5, 'Amine', 'Marrakech', '0655555555', 'amine@example.com'),
    (6, 'Salma', 'Rabat', '0656666666', 'salma@example.com'),
    (7, 'Ali', 'Agadir', '0657777777', 'ali@example.com'),
    (8, 'Nadia', 'Casablanca', '0658888888', 'nadia@example.com');



INSERT INTO commande (id, date_commande, statut, client_id)
VALUES
    (1, '2026-12-01', 'livrée', 1),
    (2, '2026-12-02', 'livrée', 2),
    (3, '2026-12-03', 'en attente', 3),
    (4, '2026-12-04', 'livrée', 1),
    (5, '2026-12-05', 'annulée', 4),
    (6, '2026-12-06', 'livrée', 5),
    (7, '2026-12-07', 'en attente', 2),
    (8, '2026-12-08', 'livrée', 6),
    (9, '2026-12-09', 'livrée', 3),
    (10, '2026-12-10', 'en attente', 1);



INSERT INTO fournisseur_plante
(fournisseur_id, plante_id, prix_achat)
VALUES
    (1, 1, 10),
    (1, 2, 7),
    (1, 3, 25),
    (1, 4, 20),
    (1, 5, 18),
    (2, 1, 12),
    (2, 2, 6),
    (2, 6, 25),
    (2, 7, 80),
    (2, 8, 50),
    (3, 3, 20),
    (3, 9, 30),
    (3, 10, 8),
    (3, 11, 7),
    (3, 12, 15),
    (4, 4, 18),
    (4, 13, 90),
    (4, 14, 65),
    (4, 15, 10),
    (4, 5, 22);



INSERT INTO commande_plante
(commande_id, plante_id, quantite, prix_unitaire)
VALUES
    (1, 1, 5, 25),
    (1, 2, 3, 15),
    (2, 3, 2, 50),
    (2, 4, 4, 35),
    (3, 5, 2, 40),
    (3, 6, 3, 45),
    (4, 1, 10, 25),
    (4, 7, 1, 120),
    (5, 8, 2, 90),
    (6, 2, 8, 15),
    (6, 9, 3, 60),
    (7, 10, 5, 20),
    (8, 11, 6, 18),
    (8, 12, 4, 30),
    (9, 13, 2, 150),
    (9, 1, 4, 25),
    (10, 2, 5, 15),
    (10, 14, 1, 110);