-- Script de création de la base de données PostgreSQL pour Capaci

-- Table des joueurs
CREATE TABLE IF NOT EXISTS JoueurCapaci (
    id_joueur SERIAL PRIMARY KEY,
    pseudo VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL
);

-- Table des parties
CREATE TABLE IF NOT EXISTS PartieCapaci (
    id_partie SERIAL PRIMARY KEY,
    createur_id INTEGER NOT NULL REFERENCES JoueurCapaci(id_joueur) ON DELETE CASCADE,
    adversaire_id INTEGER REFERENCES JoueurCapaci(id_joueur) ON DELETE SET NULL,
    etat_partie VARCHAR(20) NOT NULL DEFAULT 'ATTENTE' CHECK (etat_partie IN ('ATTENTE', 'EN_COURS', 'TERMINEE')),
    json_data TEXT,
    code_join VARCHAR(6) UNIQUE,
    gagnant_id INTEGER REFERENCES JoueurCapaci(id_joueur) ON DELETE SET NULL
);

-- Exemples d'insertion optionnels pour tester
-- INSERT INTO JoueurCapaci (pseudo) VALUES ('Alice'), ('Bob');
