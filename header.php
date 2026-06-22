<?php
include_once('db/conn.php');
session_start();


if (!isset($_SESSION['droit_membre'])) {

	header("Location: index.php");

	exit(); // Terminer le script après la redirection
}


if ($_SESSION['count'] == 0) {
	header("Location: index.php");
	exit();
}

if (
	$_SESSION['droit_membre'] === "USER" &&
	basename($_SERVER["PHP_SELF"]) !== "accueil.php" &&
	basename($_SERVER["PHP_SELF"]) !== "fiche_employe.php" &&
	basename($_SERVER["PHP_SELF"]) !== "bulletins.php" &&
	basename($_SERVER["PHP_SELF"]) !== "conges_user.php" &&
	basename($_SERVER["PHP_SELF"]) !== "ma_division.php" &&
	basename($_SERVER["PHP_SELF"]) !== "recapitulatif.php" &&
	basename($_SERVER["PHP_SELF"]) !== "organigramme_cefpamac.php"
	 &&
	basename($_SERVER["PHP_SELF"]) !== "organigramme_daaf.php"
	 &&
	basename($_SERVER["PHP_SELF"]) !== "organigramme_dexval.php"
	 &&
	basename($_SERVER["PHP_SELF"]) !== "organigramme_dexdef.php"
	 &&
	 basename($_SERVER["PHP_SELF"]) !== "organigramme_depp.php"
	 &&
	 basename($_SERVER["PHP_SELF"]) !== "organigramme_service_rattachés.php"
	 &&
	basename($_SERVER["PHP_SELF"]) !== "chat.php"
) {
	header("Location: accueil.php");
	exit(); // Terminer le script après la redirection
} else {
	// Afficher le droit de l'utilisateur si ce n'est pas "USER"

	$droit = $_SESSION['droit_membre'];
	$id_emp_u = $_SESSION['id_membre'];
}
?>


<head>
	<!-- CSS Files -->
	<link rel="stylesheet" href="assets/css/bootstrap.min.css" />
	<link rel="stylesheet" href="assets/css/plugins.min.css" />
	<link rel="stylesheet" href="assets/css/kaiadmin.min.css" />

	<!-- CSS Just for demo purpose, don't include it in your project -->
	<link rel="stylesheet" href="assets/css/demo.css" />

	<link href="plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css" rel="stylesheet">
	<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
	<link rel="stylesheet" href="assets/css/bootstrap.min.css" />
	<link rel="stylesheet" href="assets/css/plugins.min.css" />
	<link rel="stylesheet" href="assets/css/kaiadmin.min.css" />

	<link
		rel="stylesheet"
		type="text/css"
		href="src/plugins/sweetalert2/sweetalert2.css" />

	<style>
		.calendar-wrap {
			padding-bottom: calc(10vh - 0px);
		}

		.footer-wrap2 {
			width: 100%;
			position: fixed;
			bottom: 0;

			text-align: center;
			font-weight: 500;
			background-color: #f0f0f0;
			display: flex;
			justify-content: center;
		}

		@media only screen and (min-width: 768px) {
			.footer-wrap2 {
				width: 75%;
				left: 350px;
				/* Taille pour les grands écrans */
				right: 40px;
				/* Taille pour les grands écrans */
			}
		}



		.fade2 {
			opacity: 0;
			transition: opacity 1s ease-in-out;
			color: Black;
			font-weight: bold;
			font-size: 1.2em;
		}

		.fade2.show {
			opacity: 1;
		}
		
.card-text {
    display: flex;
    align-items: center; /* Aligne verticalement le texte */
}

.separator {
    flex-grow: 1; /* Prend tout l'espace disponible */
    border-bottom: 1px dotted black; /* Ligne de points */
    margin: 0 10px; /* Espacement autour de la ligne */
}

	</style>
	<style>
		<?php
		if (
			basename($_SERVER["PHP_SELF"]) !== "calendar.php" &&
			basename($_SERVER["PHP_SELF"]) !== "evennement.php"
		) {
		?>table {
			width: 100%;
			max-width: 800px;
			border-collapse: collapse;
			margin: 10px auto;
			font-family: sans-serif;
			border: 1px solid #e0e0e0;
			/* Bordure gris clair */
		}

		th {
			background-color: #f2f2f2;
			padding: 10px;
			text-align: left;
			font-weight: bold;
			border-bottom: 1px #000000;
			border: 1px solid #e0e0e0;
			/* Bordure gris clair */
		}

		td {
			padding: 5px;
			border-bottom: 1px solid black;
			border: 1px solid #e0e0e0;
			/* Bordure gris clair */
		}

		<?php
		}
		?>tr:hover {
			background-color: #f5f5f5;
		}

		td:last-child {
			text-align: right;
		}

		.dropdown-menu {
			position: absolute;
			right: 0;
			background-color: #fff;
			border: 1px solid #ddd;
			box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
			display: none;
		}

		.dropdown-menu li {
			list-style: none;
			padding: 5px 3px;
		}

		.dropdown-menu li:hover {
			background-color: #f5f5f5;
		}

		.dropdown-menu input[type="checkbox"] {
			margin-right: 5px;
		}

		.hidden-column {
			display: none;
		}

		.hidden-column2 {
			display: none;
		}

		.hidden-cell {
			display: none;
		}

		.hidden {
			display: none;
		}

		.sticky-header {
			position: sticky;
			top: 0;
			background-color: white;
			/* Assurez-vous que l'arrière-plan est opaque */
			z-index: 10;
			/* Pour s'assurer qu'il reste au-dessus des autres éléments */
		}

		.form-control.error {
			background-color: #FFC0A4;

		}

		.yellowl {
			background-color: yellow;
			/* ou */
			border-color: #FFFF00;
		}

		.dropdown-menu2 {
			display: none;
			/* Masqué par défaut */
			position: absolute;
			/* ou fixed si vous voulez qu'il reste fixe par rapport à la fenêtre */
			right: 0;
			/* Positionné à droite */
			overflow-y: auto;
			max-height: 300px;
			min-width: 300px;
			background-color: white;
			/* Ajout d'un fond blanc pour une meilleure visibilité */
			border: 1px solid #ccc;
			/* Ajout d'une bordure pour une meilleure visibilité */
			box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1);
			/* Ajout d'une ombre pour une meilleure visibilité */
			z-index: 10;
			/* Pour s'assurer qu'il est au-dessus des autres éléments */
		}

		.dropdown-menu2 li {
			list-style: none;
			padding: 5px 3px;
			text-align: left;
		}

		.dropdown-menu2 li:hover {
			background-color: #f5f5f5;
		}

		.dropdown-menu2 input[type="checkbox"] {
			margin-right: 5px;
		}


		/* Styles pour le titre du tableau */
		caption {
			font-size: 1.2em;
			/* Taille de la police plus grande */
			font-weight: bold;
			/* Texte en gras */
			margin-bottom: 5px;
			/* Marge inférieure */
		}

		.section {
			display: none;
			/* Masquer toutes les sections par défaut */
		}

		.section.active {
			display: block;
			/* Afficher la section active */
		}

		.cache_date {
			display: none;
			/* Masquer toutes les sections par défaut */
		}

		.cache_date.active {
			display: block;
			/* Afficher la section active */
		}

		.profile-picture {
			width: 50px;
			height: 50px;
			border-radius: 50%;
			overflow: hidden;
		}

		.profile-picture img {
			width: 100%;
			height: 100%;
			object-fit: cover;
		}

		.table-bordered4 {
			width: 100%;
			border-collapse: collapse;
		}

		.table-bordered4 th,
		.table-bordered4 td {
			border: 1px solid #ddd;
			padding: 3px;
			text-align: left;
			transition: background-color 0.3s;
			/* Appliquer la transition aux deux types de cellules */
		}

		.table-bordered4 th,
		.table-bordered4 td:hover {
			background-color: #f1f1f1;
			/* Appliquer l'effet de survol aux deux types de cellules */
		}

		.table-bordered5 {
			width: 100%;
			border-collapse: collapse;
		}

		.table-bordered5 th,
		.table-bordered5 td {
			border: 1px solid #ddd;
			padding: 10px;
			text-align: left;
			transition: background-color 0.3s;
			/* Appliquer la transition aux deux types de cellules */
		}

		.table-bordered5th,
		.table-bordered4 td:hover {
			background-color: #f1f1f1;
			/* Appliquer l'effet de survol aux deux types de cellules */
		}

		.activer {
			background-color: #e7f3fe;
			font-weight: bold;
		}

		.table-bordered4 i {
			color: #007bff;
		}

		.header-left {
			display: flex;
			align-items: center;
			/* Aligner verticalement les éléments */
		}

		.header-search {
			display: flex;
			/* Aligner verticalement les éléments */
			align-items: center;
			/* Aligner verticalement les éléments */
		}

		.custom-header {
			background-color: green;
			/* Remplacez 'blue' par la couleur de votre choix */
			color: white;
			/* Changez la couleur du texte si nécessaire */
		}

		.section {
			display: none;
			/* Masquer toutes les sections par défaut */
		}

		.section.active {
			display: block;
			/* Afficher la section active */
		}

		.hidden-cell {
			display: none;
		}

		.table-bordered6 {
			width: 100%;
			border-collapse: collapse;
		}

		.table-bordered6 th,
		.table-bordered6 td {
			border: 1px solid #ddd;
			padding: 2px;
			text-align: left;
			transition: background-color 0.3s;
			/* Appliquer la transition aux deux types de cellules */
		}

		.table-bordered6 th {
			font-size: 10pt;
			/* Modifiez la taille de la police de l'en-tête ici */
			font-weight: bold;
			/* Mise en gras pour une meilleure visibilité, si souhaité */
		}

		.table-bordered6 td:hover,
		.table-bordered6 th:hover {
			background-color: #f1f1f1;
			/* Appliquer l'effet de survol aux deux types de cellules */
		}
	</style>
	<!DOCTYPE html>
	<html>

	<head>
		<!-- Basic Page Info -->
		<meta charset="utf-8" />
		<title>CARO PARC AUTO</title>

		<!-- Site favicon -->
		<link
			rel="apple-touch-icon"
			sizes="180x180"
			href="vendors/images/apple-touch-icon.png" />
		<link
			rel="icon"
			type="image/png"
			sizes="32x32"
			href="vendors/images/caro parc auto.png" />
		<link
			rel="icon"
			type="image/png"
			sizes="16x16"
			href="vendors/images/caro parc auto.png" />

		<!-- Mobile Specific Metas -->
		<meta
			name="viewport"
			content="width=device-width, initial-scale=1, maximum-scale=1" />

		<!-- Google Font -->

		<!-- CSS -->
		<link rel="stylesheet" type="text/css" href="vendors/styles/core.css" />
		<link
			rel="stylesheet"
			type="text/css"
			href="vendors/styles/icon-font.min.css" />
		<link
			rel="stylesheet"
			type="text/css"
			href="src/plugins/datatables/css/dataTables.bootstrap4.min.css" />
		<link
			rel="stylesheet"
			type="text/css"
			href="src/plugins/datatables/css/responsive.bootstrap4.min.css" />
		<link rel="stylesheet" type="text/css" href="vendors/styles/style.css" />
		<link
			rel="stylesheet"
			type="text/css"
			href="src/plugins/cropperjs/dist/cropper.css" />

		<!-- Global site tag (gtag.js) - Google Analytics -->

		<!-- End Google Tag Manager -->
	</head>
	<?php

	$result2 = mysqli_query($bri_mysqli, "SELECT * FROM recrutement ");

	$result = mysqli_query($bri_mysqli, "SELECT * FROM employer ");
	// Supposons que vous ayez déjà récupéré l'ID de l'utilisateur connecté à partir de votre système d'authentification
	$userId = $_SESSION['id_membre'];
	// Requête pour récupérer les informations de l'utilisateur connecté
	$requete = mysqli_query($bri_mysqli, "SELECT * FROM membre WHERE id_membre = '$userId'");
	$user = mysqli_fetch_assoc($requete);

	$user2 = mysqli_query($bri_mysqli, "SELECT  * FROM demarrage where mois_o <>'' ");
	$ses = mysqli_fetch_assoc($user2);
	if ($ses) {
		$annee_d = $ses['annee_d'];
		$moi_d = $ses['mois_o'];
		if ($moi_d == 1) {
			$mois_d = 'janvier';
		} elseif ($moi_d == 2) {
			$mois_d = 'Février';
		} elseif ($moi_d == 3) {
			$mois_d = 'Mars';
		} elseif ($moi_d == 4) {
			$mois_d = 'Avril';
		} elseif ($moi_d == 5) {
			$mois_d = 'Mai';
		} elseif ($moi_d == 6) {
			$mois_d = 'Juin';
		} elseif ($moi_d == 7) {
			$mois_d = 'Juillet';
		} elseif ($moi_d == 8) {
			$mois_d = 'Août';
		} elseif ($moi_d == 9) {
			$mois_d = 'Septembre';
		} elseif ($moi_d == 10) {
			$mois_d = 'Octobre';
		} elseif ($moi_d == 11) {
			$mois_d = 'Novembre';
		} elseif ($moi_d == 12) {
			$mois_d = 'Decembre';
		}
	} else {
		$mois_d = 'Aucun';
		$annee_d = 'a';
		$moi_d = 'Aucun';
	}
	$date = date("d-m-Y");

	?>

<body>
	<div class="pre-loader">
		<div class="pre-loader-box">
			<div class="loader-logo">
				<img src="vendors/images/caro parc auto.png" width="150" height="100" alt="" />
			</div>
			<div class="loader-progress" id="progress_div">
				<div class="bar" id="bar1"></div>
			</div>
			<div class="percent" id="percent1">0%</div>
			<div class="loading-text">chargement...</div>
		</div>
	</div>
	<nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
		<ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
			<div class="header d-flex align-items-centerr">

				<div class="header-left ">

					<div class="menu-icon bi bi-list"></div>
					<div class="col-sm-3 col-md-5 d-flex align-items-center">
						<?php
						if (
							$_SESSION['droit_membre'] === "USER" &&
							basename($_SERVER["PHP_SELF"]) !== "accueil.php"

						) {
						?>
							<label class="col-form-label">Exercice</label>
							<select class="custom-select " id="annee_select">
								<?php
								include_once('db/conn.php');
								$resul_an = mysqli_query($bri_mysqli, "SELECT annee FROM exercice ");
								while ($row = mysqli_fetch_assoc($resul_an)) {
									echo "<option value='" . $row["annee"] . "'>" . $row["annee"] . "</option>";
								}
								?>
							</select>
						<?php } ?>
						<?php
						if (
							$_SESSION['droit_membre'] !== "USER"

						) {
						?>
							<label class="col-form-label">Exercice</label>
							<select class="custom-select " id="annee_select">
								<?php
								include_once('db/conn.php');
								$resul_an = mysqli_query($bri_mysqli, "SELECT annee FROM exercice ");
								while ($row = mysqli_fetch_assoc($resul_an)) {
									echo "<option value='" . $row["annee"] . "'>" . $row["annee"] . "</option>";
								}
								?>
							</select>
						<?php } ?>
					</div>
					<div id="animated-text" class="fade2">CENEEMA</div>



				</div>
				<div class="header-right d-flex align-items-centerr">


					<?php
					if ($_SESSION['droit_membre'] !== "USER") {
					?>
						<div class="user-notification ">
							<div class="dropdown">
								<a
									class="dropdown-toggle no-arrow"
									href="#"
									role="button"
									data-toggle="dropdown"
									id="notifDropdown"
									data-id-membre="<?php echo $id_membre; ?>">
									<?php



									$id_membre = $_SESSION['id_membre'];
									$nbre_notif = mysqli_query($bri_mysqli, "SELECT COUNT(*) AS nbre_notif FROM notifications WHERE etat = '0' and id_membre= '$id_membre' ");
									$row = mysqli_fetch_assoc($nbre_notif);
									$nbre_notif = $row['nbre_notif'];

									$result_notif = mysqli_query($bri_mysqli, "SELECT * FROM notifications WHERE etat = '0' and id_membre= '$id_membre' GROUP BY num_notif desc");
									$row_count = mysqli_num_rows($result_notif);
									$result_notif_lu = mysqli_query($bri_mysqli, "SELECT * FROM notifications WHERE etat = '1' and id_membre= '$id_membre' GROUP BY num_notif desc");
									?>


									<i class="dw dw-notification"></i>
									<?php if ($nbre_notif > 0) : ?>
										<span class="notification" id="notif"><span id="nb_notif"></span></span>
									<?php endif; ?>



								</a>
								<div class="dropdown-menu dropdown-menu-right">
									<div class="notification-list mx-h-350 customscroll">
										<ul>
											<li>
												<div class="dropdown-title">
													<?php if ($nbre_notif > 0) { ?>
														Vous avez <?php echo $nbre_notif; ?> nouvelles notifications
													<?php  } else {  ?>
														Vous n'avez pas de nouvelles notifications
													<?php  } ?>
												</div>
											</li>

											<?php while ($post = mysqli_fetch_object($result_notif)) {  ?>
												<li>
													<a href="#">
														<img src="<?php echo $post->photo; ?>" alt="" />
														<span class="block"><?php echo $post->messages; ?> par M./Mme <?php echo "<strong>" . $post->nom_membre . "</strong>"; ?></span>
														<br>
														<?php
														$jour = 0;
														$mois = 0;
														$anne = 0;
														$seconde = 0;

														$jour = date('d') - $post->jour;
														$mois = date('m') - $post->mois;
														$annee = date('Y') - $post->annee;
														$seconde = strtotime(date('H:i:s')) - strtotime($post->heure);


														$periode =  $mois * 2629744 + $jour * 86400 +  $seconde;

														if ($periode < 60) {
														?><span class="time">il y a <?php echo $periode; ?> secondes</span><?php
																														} elseif ($periode >= 60 && $periode < 3600) {
																															$minutes = floor($periode / 60);
																															?><span class="time">il y a <?php echo $minutes; ?> minutes</span><?php
																																															} elseif ($periode >= 3600 && $periode < 86400) {
																																																$heures = floor($periode / 3600);
																																																?><span class="time">il y a <?php echo $heures; ?> heures</span><?php
																																																															} elseif ($periode >= 86400 && $periode < 604800) {
																																																																$jours = floor($periode / 86400);
																																																																?><span class="time">il y a <?php echo $jours; ?> jours</span><?php
																																																																															} elseif ($periode >= 604800 && $periode < 2629743) {
																																																																																$semaines = floor($periode / 604800);
																																																																																?><span class="time">il y a <?php echo $semaines; ?> semaines</span><?php
																																																																																																} else {
																																																																																																	$mois = floor($periode / 2629743);
																																																																																																	?><span class="time">il y a <?php echo $mois; ?> mois</span><?php
																																																																																																															}
																																																																																																																?>
													</a>
												</li>
											<?php  } ?>
											<?php if ($nbre_notif > 0) { ?>
												<div class="dropdown-title">Notifications lues</div>
											<?php  } ?>
											<?php while ($post = mysqli_fetch_object($result_notif_lu)) {  ?>
												<li>
													<a href="#">
														<img src="<?php echo $post->photo; ?>" alt="" />
														<span class="block"><?php echo $post->messages; ?> par M./Mme <?php echo "<strong>" . $post->nom_membre . "</strong>"; ?></span>
														<br>
														<?php
														$jour = 0;
														$mois = 0;
														$anne = 0;
														$seconde = 0;

														$jour = date('d') - $post->jour;
														$mois = date('m') - $post->mois;
														$annee = date('Y') - $post->annee;
														$seconde = strtotime(date('H:i:s')) - strtotime($post->heure);


														$periode =  $mois * 2629744 + $jour * 86400 +  $seconde;

														if ($periode < 60) {
														?><span class="time">il y a <?php echo $periode; ?> secondes</span><?php
																														} elseif ($periode >= 60 && $periode < 3600) {
																															$minutes = floor($periode / 60);
																															?><span class="time">il y a <?php echo $minutes; ?> minutes</span><?php
																																															} elseif ($periode >= 3600 && $periode < 86400) {
																																																$heures = floor($periode / 3600);
																																																?><span class="time">il y a <?php echo $heures; ?> heures</span><?php
																																																															} elseif ($periode >= 86400 && $periode < 604800) {
																																																																$jours = floor($periode / 86400);
																																																																?><span class="time">il y a <?php echo $jours; ?> jours</span><?php
																																																																															} elseif ($periode >= 604800 && $periode < 2629743) {
																																																																																$semaines = floor($periode / 604800);
																																																																																?><span class="time">il y a <?php echo $semaines; ?> semaines</span><?php
																																																																																																} else {
																																																																																																	$mois = floor($periode / 2629743);
																																																																																																	?><span class="time">il y a <?php echo $mois; ?> mois</span><?php
																																																																																																															}
																																																																																																																?>
													</a>
												</li>
											<?php  } ?>
										</ul>
									</div>
								</div>
							</div>
						</div>
					<?php
					}
					?>
					<div class="user-info-dropdown">
						<div class="dropdown">
							<a
								class="dropdown-toggle"
								href="#"
								role="button"
								data-toggle="dropdown">
								<?php
								$requete = mysqli_query($bri_mysqli, "SELECT * FROM membre WHERE id_membre = '$userId'");
								$user = mysqli_fetch_assoc($requete);
								if ($user) {
									$nomMembre = $user['nom_membre'];
									$photoProfil = $user['photo'];
									$droit = $user['droit_membre'];
								?>
									<span class="user-icon">
										<img src="<?php echo $photoProfil; ?>" alt="" />
									</span>
									<span class="user-name"><?php echo $nomMembre; ?></span>
								<?php } else { ?>
									<span class="user-icon">
										<img src="vendors/images/avatar.png" alt="" />
									</span>
									<span class="user-name">Avatar</span>
								<?php } ?>

							</a>
							<div
								class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
								<a class="dropdown-item" href="profile.html"><i class="dw dw-user1"></i> Profile</a>

								<a class="dropdown-item" href="index.php"><i class="dw dw-logout"></i> Log Out</a>
							</div>
						</div>
					</div>
					<div class="github-link">
						<img src="vendors/images/ceneema.png" alt="" />

					</div>
		</ul>
	</nav>
	</div>
	</div>

	<div class="right-sidebar">
		<div class="sidebar-title">
			<h3 class="weight-600 font-16 text-blue">
				Layout Settings
				<span class="btn-block font-weight-400 font-12">User Interface Settings</span>
			</h3>
			<div class="close-sidebar" data-toggle="right-sidebar-close">
				<i class="icon-copy ion-close-round"></i>
			</div>
		</div>
		<div class="right-sidebar-body customscroll">
			<div class="right-sidebar-body-content">
				<h4 class="weight-600 font-18 pb-10">Header Background</h4>
				<div class="sidebar-btn-group pb-30 mb-10">
					<a
						href="javascript:void(0);"
						class="btn btn-outline-primary header-white active">White</a>
					<a
						href="javascript:void(0);"
						class="btn btn-outline-primary header-dark">Dark</a>
				</div>

				<h4 class="weight-600 font-18 pb-10">Sidebar Background</h4>
				<div class="sidebar-btn-group pb-30 mb-10">
					<a
						href="javascript:void(0);"
						class="btn btn-outline-primary sidebar-light">White</a>
					<a
						href="javascript:void(0);"
						class="btn btn-outline-primary sidebar-dark active">Dark</a>
				</div>

				<h4 class="weight-600 font-18 pb-10">Menu Dropdown Icon</h4>
				<div class="sidebar-radio-group pb-10 mb-10">
					<div class="custom-control custom-radio custom-control-inline">
						<input
							type="radio"
							id="sidebaricon-1"
							name="menu-dropdown-icon"
							class="custom-control-input"
							value="icon-style-1"
							checked="" />
						<label class="custom-control-label" for="sidebaricon-1"><i class="fa fa-angle-down"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input
							type="radio"
							id="sidebaricon-2"
							name="menu-dropdown-icon"
							class="custom-control-input"
							value="icon-style-2" />
						<label class="custom-control-label" for="sidebaricon-2"><i class="ion-plus-round"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input
							type="radio"
							id="sidebaricon-3"
							name="menu-dropdown-icon"
							class="custom-control-input"
							value="icon-style-3" />
						<label class="custom-control-label" for="sidebaricon-3"><i class="fa fa-angle-double-right"></i></label>
					</div>
				</div>

				<h4 class="weight-600 font-18 pb-10">Menu List Icon</h4>
				<div class="sidebar-radio-group pb-30 mb-10">
					<div class="custom-control custom-radio custom-control-inline">
						<input
							type="radio"
							id="sidebariconlist-1"
							name="menu-list-icon"
							class="custom-control-input"
							value="icon-list-style-1"
							checked="" />
						<label class="custom-control-label" for="sidebariconlist-1"><i class="ion-minus-round"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input
							type="radio"
							id="sidebariconlist-2"
							name="menu-list-icon"
							class="custom-control-input"
							value="icon-list-style-2" />
						<label class="custom-control-label" for="sidebariconlist-2"><i class="fa fa-circle-o" aria-hidden="true"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input
							type="radio"
							id="sidebariconlist-3"
							name="menu-list-icon"
							class="custom-control-input"
							value="icon-list-style-3" />
						<label class="custom-control-label" for="sidebariconlist-3"><i class="dw dw-check"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input
							type="radio"
							id="sidebariconlist-4"
							name="menu-list-icon"
							class="custom-control-input"
							value="icon-list-style-4"
							checked="" />
						<label class="custom-control-label" for="sidebariconlist-4"><i class="icon-copy dw dw-next-2"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input
							type="radio"
							id="sidebariconlist-5"
							name="menu-list-icon"
							class="custom-control-input"
							value="icon-list-style-5" />
						<label class="custom-control-label" for="sidebariconlist-5"><i class="dw dw-fast-forward-1"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input
							type="radio"
							id="sidebariconlist-6"
							name="menu-list-icon"
							class="custom-control-input"
							value="icon-list-style-6" />
						<label class="custom-control-label" for="sidebariconlist-6"><i class="dw dw-next"></i></label>
					</div>
				</div>

				<div class="reset-options pt-30 text-center">
					<button class="btn btn-danger" id="reset-settings">
						Reset Settings
					</button>
				</div>
			</div>
		</div>
	</div>

	<div class="left-side-bar">
		<div class="brand-logo">
			<a href="accueil.php">
				<img src="vendors/images/parc auto 2.png" width="180" height="60" alt="" class="dark-logo" />
				<img
					src="vendors/images/caro-logo.webp"
					alt=""
					class="light-logo" />
			</a>
			<div class="close-sidebar" data-toggle="left-sidebar-close">
				<i class="ion-close-round"></i>
			</div>
		</div>
		<div class="menu-block customscroll">
			<div class="sidebar-menu">
				<ul id="accordion-menu">

					<?php
					if ($_SESSION['droit_membre'] !== "USER") {
					?>

						<a href="accueil.php" class="dropdown-toggle no-arrow">
							<a href="javascript:;" class="dropdown-toggle">
								<span class="micon bi bi-house"></span><span class="mtext">Accueil</span>
							</a>

						</li>

						<li>
							<a href="donnees.php" class="dropdown-toggle no-arrow">
								<span class="micon  ti-server"></span><span class="mtext">Données</span>
							</a>
						</li>
						<li>
							<a href="prestations.php" class="dropdown-toggle no-arrow">
								<span class="micon  dw dw-edit-file"></span><span class="mtext">demande de prestations</span>
							</a>
						</li>
						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle">
								<span class="micon fa fa-users"></span>
								<span class="mtext">Equipements du parc</span>
							</a>
							<ul class="submenu">
								<li><a href="utilisateurs.php">Les Utilisateurs</a></li>
								<li><a href="engins.php">Liste d'engins</a></li>
								<li><a href="stagiaire.php">Les outilis Agricoles</a></li>
							</ul>
						</li>
						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle">
								<span class="micon bi bi-calendar4-week"></span>
								<span class="mtext">Agenda</span>
							</a>
							<ul class="submenu">
								<li><a href="calendar.php">Planning</a></li>
								<li><a href="evennement.php">Evenements</a></li>
							</ul>
						</li>

						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle">
								<span class="micon fa fa-exclamation-triangle"> </span>
								<span class="mtext">Gestion du Parc</span>
							</a>
							<ul class="submenu">
								<li><a href="conges.php?nb=0">Maintenance</a></li>
								<li><a href="presences.php">Logistique</a></li>
							</ul>
						</li>
						<li>

				
						<li>
							<a href="profil.php" class="dropdown-toggle no-arrow">
								<span class="micon fa fa-user-circle"></span><span class="mtext">Profils Utilisateurs</span>
							</a>
						</li>
					<?php
					}
					?>
					<?php
					if ($_SESSION['droit_membre'] === "USER") {
					?>
						<li>
							<a href="accueil.php" class="dropdown-toggle no-arrow">
								<span class="micon bi bi-house"></span><span class="mtext">Accueil</span>
							</a>
						</li>
						<li>
							<a href="fiche_employe.php?id_emp=<?php echo $_SESSION['id_membre']; ?>&nb=<?php echo 0; ?>" class="dropdown-toggle no-arrow">
								<span class="micon fa fa-database"></span>
								<span class="mtext">Mes Données</span>
							</a>
						</li>
						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle">
								<span class="micon fa fa-folder-open"></span><span class="mtext">Gestion de Ma Paie</span>
							</a>
							<ul class="submenu">
								<li><a href="bulletins.php?id_emp=<?php echo $_SESSION['id_membre']; ?>&nb=<?php echo 0; ?>">Mes Bulletins de Paie</a></li>
								<li><a href="recapitulatif.php?id_emp=<?php echo $_SESSION['id_membre']; ?>&nb=<?php echo 0; ?>">Mon Recapitulatif Annuel</a></li>

							</ul>
						</li>
						<li>
							<a href="conges_user.php?id_emp=<?php echo $_SESSION['id_membre']; ?>&nb=<?php echo 0; ?>" class="dropdown-toggle no-arrow">
								<span class="micon bi bi-calendar-week"></span>
								<span class="mtext">Mes Congés</span>
							</a>
						</li>
						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle">
								<span class="micon fa fa-sitemap"></span><span class="mtext">Ma Direction/Division</span>
							</a>
							<ul class="submenu">
								<?php
								$result_or = mysqli_query($bri_mysqli, "SELECT * FROM employer where id_emp ='" . $_SESSION['id_membre']. "'  ");
								$posts = mysqli_fetch_assoc($result_or);
								 if ($posts['direction'] === 'CAB'){
									
								?>
								<li><a href="organigramme_cab_dg.php?id_emp=<?php echo $_SESSION['id_membre']; ?>&nb=<?php echo 0; ?>">Organigramme</a></li>
								<?php
								  }
								?>
								<?php
								 if ($posts['direction'] === 'DAAF'){
								?>
								<li><a href="organigramme_daaf.php?id_emp=<?php echo $_SESSION['id_membre']; ?>&nb=<?php echo 0; ?>">Organigramme</a></li>
								<?php
								  }
								?>
									<?php
								 if ($posts['direction'] === 'DEXVAL'){
								?>
								<li><a href="organigramme_dexval.php?id_emp=<?php echo $_SESSION['id_membre']; ?>&nb=<?php echo 0; ?>">Organigramme</a></li>
								<?php
								  }
								?>
									<?php
								 if ($posts['direction'] === 'CEFPAMAC'){
								?>
								<li><a href="organigramme_cefpamac.php?id_emp=<?php echo $_SESSION['id_membre']; ?>&nb=<?php echo 0; ?>">Organigramme</a></li>
								<?php
								  }
								?>
								<li><a href="ma_division.php?id_emp=<?php echo $_SESSION['id_membre']; ?>&nb=<?php echo 0; ?>">Nos Missions</a></li>

							</ul>
						</li>

					<?php
					}
					?>
					<div class="dropdown-divider"></div>
					<li>
						<a href="chat.php" class="dropdown-toggle no-arrow">
							<span class="micon bi bi-chat-right-dots"></span><span class="mtext">Chat</span>


						</a>
					</li>
				</ul>
			</div>
		</div>
	</div>

	<?php
	$departement = array(
		"HAUTE-SANAGA",
		"LEKIE",
		"MBAM ET INOUBOU",
		"MBAM ET KIM",
		"MEFOU ET AFAMBA",
		"MEFOU ET AKONO",
		"MFOUNDI",
		"NYONG ET KELLE",
		"NYONG ET MFOUMOU",
		"NYONG ET SO’O"
	);
	?>
	<?php
	$region = array(
		"ADAMAOUA",
		"NORD-OUEST",
		"SUD",
		"EST",
		"LITTORAL",
		"CENTRE",
		"NORD",
		"EXTREME-NORD",
		"SUD-OUEST",
		"OUEST"
	);
	?>
	<?php
	// Données de test (remplacez par vos données réelles)
	$regions = [
		"ADAMAOUA" => [
			"DJEREM" => ["NGAOUNDAL", "TIBATI"],
			"MAYO-BANYO" => ["BANKIM", "BANYO", "MAYO-DARLE"],
			"MBERE" => ["DIR", "DJOHONG", "NGAOUI", "MEIGANGA"],
			"VINA" => ["BELEL", "MBE", "NGAOUNDERE I", "NGAOUNDERE II", "NGAOUNDERE III", "MARTAP", "NGAN-HA", "NYAMBAKA"],
			"FARO-ET-DEO" => ["GALIM TIGNERE", "MAYO BALEO", "KONTCHA", "TIGNERE"]
		],
		"CENTRE" => [
			"HAUTE-SANAGA" => ["BIBEY", "YEZOUM", "MBANDJOCK", "MINTA", "NANGA-EBOKO", "NKOTENG", "NSEM"],
			"LEKIE" => ["BATSCHENGA", "EBEBDA", "ELIG-MFOMO", "EVODOULA", "LOBO", "MONATELE", "OBALA", "OKOLA", "SA’A"],
			"MBAM ET INOUBOU" => ["BAFIA", "BOKITO", "DEUK", "KIIKI", "KON-YAMBETTA", "MAKENENE", "NDIKINIMEKI", "NITOUKOU", "OMBESSA"],
			"MBAM ET KIM" => ["MBANGASSINA", "NGAMBE-TIKAR", "NGORO", "NTUI", "YOKO"],
			" MEFOU ET AFAMBA" => ["AFANLOUM", "ASSAMBA", "AWAE", "EZENDOUAN", "ESSE", "MFOU", "NKOLAFAMBA", "SOA"],
			"MEFOU ET AKONO" => ["AKONO", "BIKOK", "MBANKOMO", "NGOUMOU"],
			"MFOUNDI" => ["YAOUNDE I-Nlongkak", "YAOUNDE II-Tsinga", "YAOUNDE III-Efoulan", "YAOUNDE IV-Kodengui", "YAOUNDE V-Nkolmesseng", "YAOUNDE VI-Biyem-Assi", "YAOUNDE VII-Nkolbisson"],
			"NYONG ET KELLE" => ["BIYOUHA", "BONDJOCK", "BOT-MAKAK", "DIBANG", "ESEKA", "MAKAK", "MATOMB", "MESSONDO", "NGUIBASSAL", "NGOG MAPUBI"],
			"NYONG ET MFOUMOU" => ["AKOEMAN", "AKONOLINGA", "AYOS", "ENDOM", "MENGANG", "NYAKOKOMBO"],
			"NYONG ET SO’O" => ["DZENG", "MBALMAYO", "MENGUEME", "NGOMEDZAP", "NKOLMETET"]
		],
		"EST" => [
			"BOUMBA ET NGOKO" => ["GARI GOMBO", "MOLOUNDOU", "SALAPOUMBE", "YOKADOUMA"],
			"HAUT NYONG" => ["ABONG-MBANG", "BEBEND", "DIMAKO", "DJA", "DOUMAINTANG", "DOUME", "LOMIE", "MBOANZ", "MBOMA", "MESSAMENA", "MESSOK", "NGOYLA", "NGUELEMENDOUKA", "SOMALOMO"],
			"KADEY" => ["BATOURI", "BOMBE", "KETTE", "MBANG", "MBOTORO", "NDEM-NAM", "NDELELE"],
			"LOM ET DJEREM" => ["BELABO", "BERTOUA I", "BERTOUA II", "BETARE-OYA", "DIANG", "GAROUA-BOULAI", "MANDJOU", "NGOURA"]

		],
		"EXTREME-NORD" => [
			"DIAMARE" => ["BOGO", "GAZAWA", "MAROUA I", "MAROUA II", "MAROUA III", "MERI", "DARGALA", "NDOUKOULA", "PETTE"],
			"LOGONE ET CHARI" => ["BLANGOUA", "DARAK", "FOTOKOL", "GOULFEY", "HILE-ALIFA", "KOUSSERI", "LOGONE BIRNI", "ZINA", "MAKARI", "WAZA"],
			"MAYO DANAY" => ["DATCHEKA", "GOBO", "GUERE", "KAI-KAI", "KALFOU", "KARHAY", "MAGA", "TCHATIBALI", "VELE", "WINA", "YAGOUA"],
			"MAYO KANI" => ["GUIDIGUIS", "KAELE", "MINDIF", "MOULVOUDAYE", "PORHI", "TAIBONG"],
			"MAYO SAVA" => ["KOLOFATA", "MORA", "TOKOMBERE"],
			"MAYO TSANAGA" => ["BOURRHA", "HINA", "KOZA", "MAYO MOSKOTA", "MOGODE", "MOKOLO", "SOULEDE ROUA"]
		],
		"LITTORAL" => [
			"MOUNGO" => ["BARÉ-BAKEM", "DIBOMBARI", "ABO FIKO", "LOUM", "MANJO", "MBANGA", "MOMBO", "MELONG", "NJOMBÉ-PENJA", "NKONGSAMBA I", "NKONGSAMBA II", "NKONGSAMBA III", "NLONAKO"],
			"NKAM" => ["NKONDJOCK", "NORD MAKOMBÉ", "YABASSI", "YINGUI"],
			"SANAGA MARITIME" => ["DIZANGUE", "ÉDÉA I", "ÉDÉA II", "MOUANKO", "NDOM", "NYANON", "NGAMBÉ", "MASSOK-SONGLOULOU", "POUMA", "DIBAMBA", "NGWEI"],
			"WOURI" => ["DOUALA I", "DOUALA II", "DOUALA III", "DOUALA IV", "DOUALA V", "DOUALA VI"]
		],
		"NORD" => [
			"BENOUE" => ["BIBEMI", "DEMBO", "LAGDO", "GAROUA I", "GAROUA II", "GAROUA III", "BASCHEO", "DEMSA", "TOUROUA", "PITOA", "TCHEBOA", "MAYO HOURNA"],
			"FARO" => ["BEKA", "POLI"],
			"MAYO LOUTI" => ["FIGUIL", "GUIDER", "MAYO OULO"],
			"MAYO REY" => ["REY-BOUBA", "TCHOLLIRE", "MADINGRING", "TOUBORO"]
		],
		"NORD-OUEST" => [
			"BOYO" => ["BELO", "BUM", "FUNDONG", "NJINIKOM"],
			"BUI" => ["JAKIRI", "KUMBO", "MBVEN", "NKUM", "NONI", "OKU"],
			"DONGA MANTUNG" => ["AKO", "MISAJE", "NDU", "NKAMBE", "NWA"],
			"MENCHUM" => ["FUNGOM", "FURU-AWA", "MENCHUM VALLEY", "WUM"],
			"MEZAM" => ["BAFUT", "BALI", "BAMENDA 1", "BAMENDA 2", "BAMENDA 3", "SANTA", "TUBAH"],
			"MOMO" => ["BATIBO", "MBENGWI", "NGIE", "NJIKWA", "WIDIKUM-MENKA"],
			"NGO KETUNJIA" => ["BABESSI", "BALIKUMBAT", "NDOP"]
		],
		"OUEST" => [
			"BAMBOUTOS" => ["BABADJOU", "BATCHAM", "GALIM", "MBOUDA"],
			"HAUT-NKAM" => ["BAFANG", "BAKOU", "BANA", "BANDJA", "KEKEM", "BANWA", "BANKA"],
			"HAUTS-PLATEAUX" => ["BAHAM", "BAMENDJOU", "BATIE", "BANGOU"],
			"KOUNG-KHI" => ["BAYANGAM", "POUMOUGNE", "DJEBEM"],
			"MENOUA" => ["DSCHANG", "FOKOUE", "NKONG-NI", "PENKA-MICHEL", "SANCHOU", "FONGO TONGO"],
			"MIFI" => ["BAFOUSSAM I", "BAFOUSSAM II", "BAFOUSSAM III"],
			"NDE" => ["BANGANGTE", "BASSAMBA", "BAZOU", "TONGA"],
			"NOUN" => ["BANGOURAIN", "FOUMBAN", "FOUMBOT", "KOUOPTAMO", "KOUTABA", "MAGBA", "MALENTOUEN", "MASSANGAN", "NJIMOM"]
		],
		"SUD" => [
			"DJA ET LOBO" => ["BENGBIS", "DJOUM", "MEYOMESSALA", "MINTOM", "OVENG", "SANGMELIMA", "ZOÉTÉLÉ", "MEYOMESSI"],
			"MVILA" => ["BIWONG-BANE", "BIWONG-BULU", "ÉBOLOWA I", "ÉBOLOWA II", "ÉFOULAN", "MENGONG", "MVANGAN", "NGOULEMAKONG"],
			"OCEAN" => ["AKOM II", "NIETE", "BIPINDI", "CAMPO", "KRIBI I", "KRIBI II", "LOKOUNDJÉ", "LOLODORF", "MVENGUE"],
			"VALLEE DU NTEM" => ["AMBAM", "MA’AN", "OLAMZE", "KYE OSSI"]
		],
		"SUD-OUEST" => [
			"FAKO" => ["BUEA", "WEST COAST", "LIMBE I", "LIMBE II", "LIMBE III", "MUYAKA", "TIKO"],
			"KUPE ET MANENGUBA" => ["BANGEM", "NGUTI", "TOMBEL"],
			"LEBIALEM" => ["ALOU", "FONTEM", "WABANE"],
			"MANYU" => ["AKWAYA", "EYUMODJOCK", "MANFE CENTRAL", "UPPER BANYANG"],
			"MEME" => ["KUMBA I", "KUMBA II", "KUMBA III", "KONYE", "MBONGE"],
			"NDIAN" => ["BAMUSSO", "EKONDO-TITI", "DIKOMBA BALUE", "IDABATO", "ISANGELE", "KOMBO ABEDIMO", "KOMBO ITINDI", "MUNDEMBA", "TOKO"]
		]
	];

	// Envoyer les données des régions vers le front-end
	echo "<script>";
	echo "var regionsData = " . json_encode($regions) . ";";
	echo "</script>";

	?>
	<script>
		<?php
		if ($_SESSION['droit_membre'] !== "USER") {
		?>

			$(document).ready(function() {

				const id_notif = <?php echo $id_membre; ?>;

				$.ajax({
					url: 'db/search.php',
					method: 'POST',
					data: {
						id_notif: id_notif
					},
					success: function(response) {
						var data = JSON.parse(response);

						var $nombre_1 = data.nb;
						$('#nb_notif').text($nombre_1);
					}
				});
			});
			$(document).on('click', '#notifDropdown', function() {
				const id_consult = <?php echo $id_membre; ?>;

				$.ajax({
					url: 'db/search.php',
					method: 'POST',
					data: {
						id_consult: id_consult
					},
					success: function(response) {
						var $nombre_1 = "";
						$('#nb_notif').text($nombre_1);
						document.getElementById("notif").classList.remove("notification");
					}
				});
			});

		<?php
		}
		?>

		const texts = ["CENEEMA", "CARO PARC AUTO"];
		let currentIndex = 0;

		function changeText() {
			const animatedText = document.getElementById("animated-text");

			// Appliquer un effet de fondu
			animatedText.style.opacity = 0;

			setTimeout(() => {
				currentIndex = (currentIndex + 1) % texts.length; // Change l'index
				animatedText.textContent = texts[currentIndex]; // Met à jour le texte
				animatedText.style.opacity = 1; // Rendre le texte visible à nouveau
			}, 500); // Temps pour l'effet de fondu
		}

		setInterval(changeText, 2000);
	</script>