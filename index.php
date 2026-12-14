<?php
// Inclure la librairie SQL
include('lib/sql.lib.php');

// Récupérer le paramètre de filtre depuis l'URL si disponible.


// Votre code de gestion des données ici (pas besoin de créer aucun autre fichier)
// Utilisez les fonctions adéquates de la librairie SQL inclusepour interagir avec la base de données.



?>
<!DOCTYPE html>
<html lang="fr">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>IndéScope | Catalogue de jeux</title>
	<meta name="description" content="Découvrez les jeux indépendants du catalogue IndéScope.">
	<link rel="stylesheet" href="css/styles.css">
</head>

<body>
	<main class="page">
		<header class="entete">
			<p class="surtitre">INDÉ SCOPE <span aria-hidden="true">/</span> COLLECTION</p>
			<h1>Des mondes à découvrir.</h1>
			<p class="introduction">
				Un aperçu des jeux indépendants qui font leur chemin, studio après studio.
			</p>
		</header>

		<section class="catalogue" aria-labelledby="titre-catalogue">
			<div class="catalogue-entete">
				<div>
					<p class="etiquette">LA SÉLECTION</p>
					<h2 id="titre-catalogue">Jeux indépendants</h2>
				</div>
			</div>

			<form class="formulaire-filtre" action="index.php" method="get">
				<div class="champ-filtre">
					<label for="genre">Choisir un genre</label>
					<select id="genre" name="genre">
						<option value="" selected>Tous les genres</option>
						<option value="Action">Action</option>
						<option value="Aventure">Aventure</option>
						<option value="Course">Course</option>
						<option value="Exploration">Exploration</option>
						<option value="Puzzle">Puzzle</option>
						<option value="Réflexion">Réflexion</option>
						<option value="Stratégie">Stratégie</option>
					</select>
				</div>
				<button type="submit">Filtrer</button>
				<a class="lien-reinitialiser" href="index.php">Tout afficher</a>
			</form>
			<!-- Affichez ici un message lorsque le filtre est actif. -->

			<div class="tableau-defilant">
				<table id="tableau-jeux">
					<thead>
						<tr>
							<th scope="col">Rang</th>
							<th scope="col">Jeu</th>
							<th scope="col">Genre</th>
							<th scope="col">Téléchargements</th>
							<th scope="col">Variation annuelle</th>
							<th scope="col">Note</th>
							<th scope="col">Année</th>
						</tr>
					</thead>
					<tbody>
						<!-- Remplacez ces 2 exemples par les lignes générées à partir de la base de données. -->
						<tr>
							<td>1</td>
							<td class="jeu">
								<span class="jeu-contenu">
									<!-- Ce jeu n'a pas d'image associée dans la base de données -->
									<span class="details-jeu">
										<span class="titre-jeu">Brume sur la baie</span>
										<span class="nom-studio">Labo des marées</span>
									</span>
								</span>
							</td>
							<td>Exploration</td>
							<td>47000</td>
							<td>17,02 %</td>
							<td>8,7</td>
							<td>2025</td>
						</tr>
						
						<tr>
							<td>2</td>
							<td class="jeu">
								<span class="jeu-contenu">
									<!-- Image associée à ce jeu -->
									<img src="images/studios/pixel-nord.svg" alt="" class="logo-studio">
									<span class="details-jeu">
										<span class="titre-jeu">Archipel mécanique</span>
										<span class="nom-studio">Pixel Nord</span>
									</span>
								</span>
							</td>
							<td>Exploration</td>
							<td>92000</td>
							<td>-4,89 %</td>
							<td>8,4</td>
							<td>2023</td>
						</tr>
					</tbody>
				</table>
			</div>
		</section>
	</main>
	<footer class="pied-page"></footer>
</body>

</html>
