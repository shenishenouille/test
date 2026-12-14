<?php
// Manipulation des données MySQL avec PDO

/*
  Constantes utiles.
*/
/**********************************
ATTENTION : en production, les constantes suivantes doivent être déplacées à un 
fichier externe, à un emplacement sécurisé et hors de la portée du serveur Web !
***********************************/
const BD_HOTE = "db";
const BD_UTIL = "root";
const BD_MDP = "root";
const BD_NOM = "catalogue_jeux";

/**
 * Ouvre une connexion PDO et configure l'encodage de caractères.
 * 
 * @param string $hote : adresse IP ou nom de domaine du serveur MySQL.
 * @param string $util : nom d'utilisateur du serveur MySQL.
 * @param string $mdp : mot de passe associé avec cet utilisateur.
 * @param string $bd : nom de la base de données.
 * 
 * @return PDO : objet de connexion PDO 
 */
function connexion($hote=BD_HOTE, $util=BD_UTIL, $mdp=BD_MDP, $bd=BD_NOM) {
  $dsn = "mysql:host=$hote;dbname=$bd;charset=utf8mb4";
  $cnx = new PDO($dsn, $util, $mdp, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_SILENT,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
  ]);
  return $cnx;
}

/**
 * Soumet une requête SQL, avec ou sans paramètres.
 * 
 * @param PDO $cnx : l'objet de connexion obtenu par la fonction connexion().
 * @param string $req : une chaîne contenant une commande SQL, éventuellement 
 *                      avec des marqueurs « ? » pour les valeurs variables.
 * @param array $params : tableau des valeurs à substituer aux marqueurs 
 *                        (tableau vide par défaut).
 * 
 * @return PDOStatement|false : un objet PDOStatement contenant le résultat 
 *                                 d'une requête SQL ou false si la requête a échoué.
 */
function soumettreRequete($cnx, $req, $params=[]) {
  $stmt = $cnx->prepare($req);
  if ($stmt === false) {
    return false;
  }
  return $stmt->execute($params) ? $stmt : false;
}

/**
 * Effectue une commande SELECT sur la BD.
 * 
 * @param PDO $cnx : l'objet de connexion obtenu par la fonction connexion().
 * @param string $req : une chaîne contenant une commande SQL, éventuellement 
 *                      avec des marqueurs « ? » pour les valeurs variables.
 * @param array $params : tableau des valeurs à substituer aux marqueurs 
 *                        (tableau vide par défaut).
 * 
 * @return array : tableau numérique contenant les enregistrements demandés ; 
 *                 chaque enregistrement est un tableau associatif (mode de 
 *                 résultat configuré une fois pour toutes dans connexion()).
 */
function lire($cnx, $req, $params=[]) {
  $res = soumettreRequete($cnx, $req, $params);
  if ($res === false) {
    return [];
  }
  return $res->fetchAll();
}

/**
 * Soumet une requête de type INSERT et retourne l'identifiant 
 * de l'enregistrement inséré. 
 * @param PDO $cnx : Référence à la connexion PDO.
 * @param string $requete : Requête SQL INSERT, éventuellement avec des 
 *                          marqueurs « ? » pour les valeurs variables.
 * @param array $params : tableau des valeurs à substituer aux marqueurs 
 *                        (tableau vide par défaut).
 * 
 * @return int : Identifiant de l'enregistrement inséré.
 */
function creer($cnx, $requete, $params=[]) {
  soumettreRequete($cnx, $requete, $params);
  return $cnx->lastInsertId();
}

/**
 * Soumet une requête de type UPDATE et retourne le nombre d'enregistrements
 * affectés. 
 * @param PDO $cnx : Référence à la connexion PDO.
 * @param string $requete : Requête SQL UPDATE, éventuellement avec des 
 *                          marqueurs « ? » pour les valeurs variables.
 * @param array $params : tableau des valeurs à substituer aux marqueurs 
 *                        (tableau vide par défaut).
 * 
 * @return int : Nombre d'enregistrements modifiés (0 ou plus) ou -1 si erreur.
 */
function modifier($cnx, $requete, $params=[]) {
  $res = soumettreRequete($cnx, $requete, $params);
  return $res === false ? -1 : $res->rowCount();
}

/**
 * Soumet une requête de type DELETE et retourne le nombre d'enregistrements
 * supprimés. 
 * @param PDO $cnx : Référence à la connexion PDO.
 * @param string $requete : Requête SQL DELETE, éventuellement avec des 
 *                          marqueurs « ? » pour les valeurs variables.
 * @param array $params : tableau des valeurs à substituer aux marqueurs 
 *                        (tableau vide par défaut).
 * 
 * @return int : Nombre d'enregistrements supprimés (0 ou plus) ou -1 si erreur.
 */
function supprimer($cnx, $requete, $params=[]) {
  return modifier($cnx, $requete, $params);
}