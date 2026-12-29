USE velo_nador;

SET NAMES utf8mb4;

CREATE TABLE accessoires(
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50),
    prix_jour INT,
    stock INT
);
INSERT INTO accessoires (nom, prix_jour, stock) VALUES ('Casque', 1000, 10),('Antivol', 500, 8),('Siège enfant', 2000, 0);

SELECT * FROM accessoires