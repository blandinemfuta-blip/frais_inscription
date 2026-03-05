-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 18 août 2025 à 17:49
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `alfred`
--

-- --------------------------------------------------------

--
-- Structure de la table `agent`
--

CREATE TABLE `agent` (
  `id_agent` int(11) NOT NULL,
  `nom_utilisateur` varchar(50) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `agent`
--

INSERT INTO `agent` (`id_agent`, `nom_utilisateur`, `mot_de_passe`) VALUES
(1, 'alfred', '827ccb0eea8a706c4c34a16891f84e7b');

-- --------------------------------------------------------

--
-- Structure de la table `classe`
--

CREATE TABLE `classe` (
  `id` int(11) NOT NULL,
  `libelle` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `classe`
--

INSERT INTO `classe` (`id`, `libelle`) VALUES
(1, '7eme'),
(2, '8eme'),
(3, '1ere'),
(4, '2eme'),
(5, '3eme'),
(6, '4eme');

-- --------------------------------------------------------

--
-- Structure de la table `eleve`
--

CREATE TABLE `eleve` (
  `code_eleve` varchar(15) NOT NULL,
  `nom` varchar(25) NOT NULL,
  `postnom` varchar(25) NOT NULL,
  `prenom` varchar(25) NOT NULL,
  `sexe` varchar(10) NOT NULL,
  `classe` varchar(10) NOT NULL,
  `option` varchar(50) NOT NULL,
  `tel` varchar(15) NOT NULL,
  `adresse` varchar(255) NOT NULL,
  `type_eleve` varchar(100) NOT NULL,
  `nom_responsable` varchar(100) DEFAULT NULL,
  `montant_reduction` int(15) DEFAULT NULL,
  `montant_net` int(15) DEFAULT NULL,
  `montant` int(15) NOT NULL,
  `annee_scol` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `eleve`
--

INSERT INTO `eleve` (`code_eleve`, `nom`, `postnom`, `prenom`, `sexe`, `classe`, `option`, `tel`, `adresse`, `type_eleve`, `nom_responsable`, `montant_reduction`, `montant_net`, `montant`, `annee_scol`) VALUES
('02', 'KELETE', 'MATULA', 'CLAUDINE', 'M', '8eme', 'Latin-Philo', '243816657357', 'kinshasa', 'Normal', NULL, 0, 200, 200, '2022-2023'),
('102', 'BADIDI', 'KAZIMALI', 'DIVIN', 'M', '7eme', 'Latin-Philo', '243817767357', 'kinshasa', 'Prise en charge', 'KAZIMALI BADIDI DIVIN', 100, 50, 200, '2022-2023'),
('2988', 'KOKO', 'KELE', 'GO', 'F', '7eme', 'Latin-Philo', '243827878698', 'KINSHASA', 'Prise en charge', 'KELELETE', 50, 0, 200, '2024-2025');

-- --------------------------------------------------------

--
-- Structure de la table `option`
--

CREATE TABLE `option` (
  `id` int(11) NOT NULL,
  `libelle` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `option`
--

INSERT INTO `option` (`id`, `libelle`) VALUES
(1, 'Bio-chimie'),
(2, 'Latin-Philo'),
(3, 'Commerciale de Gestion'),
(4, 'Coupe-Couture'),
(5, 'Primaire Prolonge'),
(6, 'Secondaire');

-- --------------------------------------------------------

--
-- Structure de la table `paiement`
--

CREATE TABLE `paiement` (
  `id` int(11) NOT NULL,
  `code_eleve` varchar(15) NOT NULL,
  `montant_a_payer` int(15) NOT NULL,
  `montant_payer` int(15) NOT NULL,
  `annee` varchar(50) NOT NULL,
  `date_paiement` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `paiement`
--

INSERT INTO `paiement` (`id`, `code_eleve`, `montant_a_payer`, `montant_payer`, `annee`, `date_paiement`) VALUES
(1, '102', 100, 50, '2022-2023', '2025-08-13 16:38:35'),
(2, '2988', 150, 80, '2024-2025', '2025-08-13 16:43:57'),
(3, '2988', 70, 70, '2024-2025', '2025-08-13 16:46:32');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `agent`
--
ALTER TABLE `agent`
  ADD PRIMARY KEY (`id_agent`);

--
-- Index pour la table `classe`
--
ALTER TABLE `classe`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `eleve`
--
ALTER TABLE `eleve`
  ADD PRIMARY KEY (`code_eleve`);

--
-- Index pour la table `option`
--
ALTER TABLE `option`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `paiement`
--
ALTER TABLE `paiement`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `agent`
--
ALTER TABLE `agent`
  MODIFY `id_agent` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `classe`
--
ALTER TABLE `classe`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `option`
--
ALTER TABLE `option`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `paiement`
--
ALTER TABLE `paiement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
