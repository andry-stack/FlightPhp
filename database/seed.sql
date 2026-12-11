-- Données de démonstration pour Gestion Quincaillerie
-- Auteur : Binôme Ranton1704 / andry-stack
-- Date : 07/12/2026

PRAGMA foreign_keys = ON;

-- Utilisateurs
INSERT INTO users (email, password_hash, role, nom, prenom, actif, email_verified_at) VALUES
('admin@quincaillerie.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'Dupont', 'Jean', 1, CURRENT_TIMESTAMP),
('vendeur@quincaillerie.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'Martin', 'Sophie', 1, NULL),
('manager@quincaillerie.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'manager', 'Bernard', 'Pierre', 1, CURRENT_TIMESTAMP);
-- Mot de passe par défaut : password

-- Catégories
INSERT INTO categories (nom, description) VALUES
('Outillage à main', 'Outils manuels pour bricolage et professionnel'),
('Outillage électrique', 'Outils électriques portatifs et stationnaires'),
('Quincaillerie générale', 'Vis, clous, boulons et fixations'),
('Plomberie', 'Tuyaux, robinets et accessoires plomberie'),
('Électricité', 'Câbles, prises et matériel électrique'),
('Peinture et décoration', 'Peintures, papiers peints et accessoires'),
('Jardinage', 'Outils de jardin et aménagement extérieur'),
('Sécurité', 'Équipements de protection individuelle');

-- Articles
INSERT INTO articles (reference, nom, description, categorie_id, prix_achat, prix_vente, stock, stock_min) VALUES
-- Outillage à main
('MART01', 'Marteau menuisier', 'Marteau en acier avec manche bois', 1, 12.50, 19.90, 25, 5),
('TOUR01', 'Tournevis Phillips', 'Tournevis Phillips taille 2', 1, 3.50, 6.90, 50, 10),
('SCIE01', 'Scie à main', 'Scie à denture fine pour bois', 1, 8.00, 14.50, 15, 5),
('CLE01', 'Clé à molette 10"', 'Clé à molette ajustable 25cm', 1, 15.00, 24.90, 20, 5),
('PINCE01', 'Pince multiprise', 'Pince multiprise avec bec', 1, 11.50, 18.90, 18, 5),
-- Outillage électrique
('PERC01', 'Perceuse à percussion', 'Perceuse 500W avec percussion', 2, 45.00, 79.90, 10, 3),
('MEUL01', 'Meuleuse d''angle 125mm', 'Meuleuse 1000W avec disque', 2, 55.00, 99.90, 8, 2),
('SCIEC01', 'Scie circulaire', 'Scie circulaire 1400W', 2, 85.00, 149.90, 5, 2),
-- Quincaillerie
('VIS01', 'Vis bois 4x40 (lot 100)', 'Vis à bois tête plate', 3, 3.50, 7.90, 30, 10),
('VIS02', 'Vis métal 5x20 (lot 100)', 'Vis à métal tête fraisée', 3, 4.00, 8.90, 25, 10),
('CLOU01', 'Clous 50mm (lot 200)', 'Clous tête plate', 3, 2.50, 5.90, 40, 15),
('ECROU01', 'Écrous M8 (lot 50)', 'Écrous hexagonaux M8', 3, 2.00, 4.50, 50, 15),
-- Plomberie
('TUY01', 'Tuyau PVC 40mm 2m', 'Tuyau PVC pour évacuation', 4, 3.00, 6.50, 20, 5),
('ROBI01', 'Robinet d''arrêt', 'Robinet d''arrêt 1/2"', 4, 5.50, 11.90, 15, 5),
('JOINT01', 'Joints téflon (lot 10)', 'Bande d''étanchéité téflon', 4, 1.00, 2.90, 60, 20),
-- Électricité
('CAB01', 'Câble électrique 2.5mm 10m', 'Câble rigide H07V-U', 5, 4.50, 9.90, 25, 8),
('PRISE01', 'Prise électrique 2P+T', 'Prise encastrée type E', 5, 2.50, 5.90, 40, 15),
('INT01', 'Interrupteur va-et-vient', 'Interrupteur unipolaire', 5, 3.00, 6.50, 35, 10),
-- Peinture
('PEI01', 'Peinture acrylique blanc 5L', 'Peinture intérieur mat', 6, 25.00, 45.90, 12, 3),
('ROUL01', 'Rouleau peinture', 'Rouleau anti-gouttes', 6, 4.00, 8.50, 20, 5),
-- Jardinage
('RA01', 'Râteau à feuilles', 'Râteau métallique large', 7, 8.50, 15.90, 10, 3),
('PEL01', 'Pelle jardin', 'Pelle bord biseauté', 7, 12.00, 22.90, 8, 2),
-- Sécurité
('LUN01', 'Lunettes de protection', 'Lunettes anti-projection', 8, 3.50, 7.50, 30, 10),
('GANT01', 'Gants de travail', 'Gants en cuir renforcés', 8, 6.00, 12.90, 25, 8);

-- Seuils de réapprovisionnement personnalisés; MART01 illustre une alerte de stock bas.
UPDATE articles SET stock_threshold = stock_min;
UPDATE articles SET stock_threshold = 30 WHERE reference = 'MART01';

-- Clients
INSERT INTO clients (nom, prenom, email, telephone, adresse, code_postal, ville, notes) VALUES
('Durand', 'Marie', 'marie.durand@email.com', '0612345678', '12 rue de la Paix', '75001', 'Paris', 'Client fidèle'),
('Lefebvre', 'Pierre', 'pierre.lefebvre@email.com', '0623456789', '45 avenue des Champs', '75008', 'Paris', NULL),
('Martin', 'Sophie', 'sophie.martin@email.com', '0634567890', '8 boulevard Haussmann', '75009', 'Paris', 'Professionnel du bâtiment'),
('Bernard', 'Jean', 'jean.bernard@email.com', '0645678901', '23 rue de la République', '69002', 'Lyon', NULL),
('Petit', 'Claire', 'claire.petit@email.com', '0656789012', '56 cours de la Libération', '33000', 'Bordeaux', 'Nouveau client'),
('Robert', 'Michel', 'michel.robert@email.com', '0667890123', '18 place du Capitole', '31000', 'Toulouse', NULL),
('Richard', 'Isabelle', 'isabelle.richard@email.com', '0678901234', '34 rue Sainte-Catherine', '33000', 'Bordeaux', 'Client VIP'),
('Dubois', 'François', 'francois.dubois@email.com', '0689012345', '7 rue de l''Horloge', '59000', 'Lille', NULL),
('Thomas', 'Nathalie', 'nathalie.thomas@email.com', '0690123456', '21 avenue Jean Jaurès', '69003', 'Lyon', 'Commandes fréquentes'),
('Garcia', 'Carlos', 'carlos.garcia@email.com', '0701234567', '15 rue de la Ferronnerie', '75001', 'Paris', 'Entreprise de renovation');

-- Commandes
INSERT INTO commandes (client_id, utilisateur_id, date_commande, total_ht, total_tva, total_ttc, statut, notes) VALUES
(1, 2, '2026-12-01 10:30:00', 39.80, 7.96, 47.76, 'payee', NULL),
(3, 2, '2026-12-02 14:15:00', 159.80, 31.96, 191.76, 'payee', NULL),
(5, 2, '2026-12-03 09:45:00', 24.90, 4.98, 29.88, 'en_cours', NULL),
(2, 2, '2026-12-04 16:20:00', 79.90, 15.98, 95.88, 'payee', NULL),
(7, 2, '2026-12-05 11:00:00', 149.90, 29.98, 179.88, 'en_cours', NULL),
(4, 2, '2026-12-06 15:30:00', 19.90, 3.98, 23.88, 'annulee', 'Client annule'),
(6, 2, '2026-12-07 10:00:00', 99.90, 19.98, 119.88, 'en_cours', NULL);

-- Lignes de commande
INSERT INTO lignes_commande (commande_id, article_id, quantite, prix_unitaire_ht, total_ht) VALUES
-- Commande 1 (Marie Durand)
(1, 1, 1, 19.90, 19.90),
(1, 2, 1, 6.90, 6.90),
(1, 3, 1, 14.50, 14.50),
-- Commande 2 (Sophie Martin - professionnel)
(2, 6, 1, 79.90, 79.90),
(2, 9, 2, 7.90, 15.80),
(2, 10, 2, 8.90, 17.80),
(2, 11, 3, 5.90, 17.70),
-- Commande 3 (Claire Petit)
(3, 4, 1, 24.90, 24.90),
-- Commande 4 (Pierre Lefebvre)
(4, 6, 1, 79.90, 79.90),
-- Commande 5 (Isabelle Richard)
(5, 8, 1, 149.90, 149.90),
-- Commande 6 (Jean Bernard - annulée)
(6, 1, 1, 19.90, 19.90),
-- Commande 7 (François Dubois)
(7, 7, 1, 99.90, 99.90);

-- Dépenses
INSERT INTO depenses (description, montant, date_depense, categorie, notes) VALUES
('Achat de matériel bureau', 150.00, '2026-12-01', 'Administration', 'Papier, stylos'),
('Facture électricité', 280.50, '2026-12-02', 'Loyer et charges', 'Novembre 2026'),
('Réparation porte', 120.00, '2026-12-03', 'Entretien', 'Porte du magasin'),
('Achat stock visserie', 450.00, '2026-12-04', 'Approvisionnement', 'Réapprovisionnement visserie'),
('Nettoyage vitrines', 80.00, '2026-12-05', 'Entretien', 'Mensuel');

-- Journal des actions (exemples)
INSERT INTO journal_actions (utilisateur_id, action, table_concernee, enregistrement_id, details, ip_adresse) VALUES
(1, 'CREATE', 'users', 1, 'Création compte admin', '127.0.0.1'),
(1, 'CREATE', 'categories', 1, 'Création catégorie Outillage à main', '127.0.0.1'),
(2, 'CREATE', 'commandes', 1, 'Création commande client Durand', '127.0.0.1'),
(2, 'UPDATE', 'commandes', 1, 'Modification statut commande -> payee', '127.0.0.1'),
(3, 'CREATE', 'articles', 6, 'Création article Perceuse', '127.0.0.1');
