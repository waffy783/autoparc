<!DOCTYPE html>
<html>

<head>
	<link href="plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css" rel="stylesheet">
	<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
	<link rel="stylesheet" href="assets/css/bootstrap.min.css" />
	<link rel="stylesheet" href="assets/css/plugins.min.css" />
	<link rel="stylesheet" href="assets/css/kaiadmin.min.css" />
	<style>
		th {
			background-color: #800080;
			/* Violet */
			padding: 10px;
			text-align: left;
			font-weight: bold;
			color: white;
			/* Texte blanc */
			border-bottom: 1px #000000;
			/* Bordure noire */
		}
	</style>

	<?php include_once 'header.php'; ?>

	<div class="mobile-menu-overlay"></div>

	<div class="main-container">
		<div class="pd-ltr-20 xs-pd-20-10">
			<div class="min-height-200px">
				<div class="page-header">
					<div class="row">
						<div class="col-md-6 col-sm-12">
							<div class="title">
								<h4>Gestions des données</h4>
							</div>
							<nav aria-label="breadcrumb" role="navigation">
								<ol class="breadcrumb">
									<li class="breadcrumb-item">
										<a href="index.html">Accueil</a>
									</li>
									<li class="breadcrumb-item active" aria-current="page">
										Gestions des données
									</li>
								</ol>
							</nav>
						</div>
						<div class="col-md-6 col-sm-12 text-right">

						</div>
					</div>
				</div>
				<div class="row pb-10">
					<div class="col-md-4  mb-20">
						<div class="card-box height-100-p pd-20">
							<div class="d-flex flex-wrap justify-content-between align-items-center pb-0 pb-md-3">
								<h5 class="h5 text-blue">Civilités :</h5>
								<i class="ion-plus-round btn btn-primary btn-sm scroll-click" rel="content-y" data-toggle="modal" data-target="#civilite_modal"></i>
							</div>
							<div class="form-group row" style="max-height: 400px; overflow-y: auto;">
								<table
									id="datatables"
									class=" w-100">
									<thead>
										<tr>
											<th style="color: black;">Civilité </th>
											<th style="color: black;">Sigle</th>
											<th style="color: black;">Action</th>
										</tr>
									</thead>

									<tbody>
										<?php
										$result_emp = mysqli_query($bri_mysqli, "SELECT * FROM civilite  ");
										while ($post = mysqli_fetch_object($result_emp)) { ?>
											<tr>
												<td><?php echo $post->titre; ?></td>
												<td><?php echo $post->sigle; ?></td>

												<td style="justify-content: center; text-align: center; ">
													<?php
													if ($_SESSION['droit_membre'] === 'DAAF' || $_SESSION['droit_membre'] === 'SDRH' || $_SESSION['droit_membre'] === 'SDS' || $_SESSION['droit_membre'] == 'DEXVAL') {
													?>
														<button onclick="del_civilite('<?php echo $post->id_civilite; ?>');" type="button" style="float: none; background: none; border: none; padding: 0; margin: 2px;" data-toggle="modal" data-target="#supprime_civilite"><i class=" fa fa-trash-o" aria-hidden="true"></i></button>
													<?php  } ?>

												</td>
											</tr>
										<?php } ?>

									</tbody>
								</table>
							</div>
						</div>
					</div>
					<div class="col-md-8 mb-20">
						<div class="card-box height-100-p pd-20 overflow-y ">
							<div class="d-flex flex-wrap justify-content-between align-items-center pb-0 pb-md-3">
								<h5 class="h5 text-blue">Prestations :</h5>
								<i class="ion-plus-round btn btn-primary btn-sm scroll-click" rel="content-y" data-toggle="modal" data-target="#prestation_modal"></i>
							</div>
							<div class="card-head-row text-right">
								<div class="card-tools">
									<div class="dropdown">
										<button
											class="btn btn-icon btn-clean me-0"
											type="button"
											id="avant-download-pdf"
											data-toggle="modal"
											data-target="#titre_modal"
											aria-haspopup="true"
											aria-expanded="false">
											<i class=" fa fa-file-pdf-o"></i>
										</button>
									</div>
								</div>
							</div>
							<div class="form-group row" style="max-height: 400px; overflow-y: auto;">
								<table
									id="multi-filter-select"
									class=" w-100">
									<thead>
										<tr>
											<th id="nom_presta" style="color: black;">Prestation </th>
											<th id="type_presta" style="color: black;">Type</th>
											<th id="action"  style="color: black;">Action</th>
										</tr>
									</thead>
									<tfoot>
										<tr>
												<th id="nom_presta" style="color: black;"></th>
											<th id="type_presta" style="color: black;"></th>
											<th id="action"  style="color: black;"></th>
										</tr>
									</tfoot>

									<tbody>
										<?php
										$result_emp = mysqli_query($bri_mysqli, "SELECT p.*, t.* FROM prestations p INNER JOIN type_prestation t ON p.type_presta = t.code_type_presta ");
										while ($post = mysqli_fetch_object($result_emp)) { ?>
											<tr>
												<td><?php echo $post->nom_presta; ?></td>
												<td><?php echo $post->nom_type_presta; ?></td>

												<td style="justify-content: center; text-align: center; ">
													<?php
													if ($_SESSION['droit_membre'] === 'DAAF' || $_SESSION['droit_membre'] === 'SDRH' || $_SESSION['droit_membre'] === 'SDS'|| $_SESSION['droit_membre'] == 'DEXVAL') {
													?>
														<button onclick="del_civilite('<?php echo $post->id_civilite; ?>');" type="button" style="float: none; background: none; border: none; padding: 0; margin: 2px;" data-toggle="modal" data-target="#supprime_civilite"><i class=" fa fa-trash-o" aria-hidden="true"></i></button>
													<?php  } ?>

												</td>
											</tr>
										<?php } ?>

									</tbody>
								</table>
							</div>
						</div>
					</div>
					<div class="row pb-10">
						<div class="col-md-12  mb-20">
							<div class="card-box height-100-p pd-20">
								<div class="d-flex flex-wrap justify-content-between align-items-center pb-0 pb-md-3">
									<h5 class="h5 text-blue">Lancez un Nouveau mois:</h5>
								</div>
								<div class="form-group row">
									<?php
									include_once('db/conn.php');
									$get_an = mysqli_query($bri_mysqli, "SELECT * FROM exercice WHERE annee_o <> '' AND etat <> 'clos'");
									$row_count0 = mysqli_num_rows($get_an);

									if ($row_count0 > 0) {
										$row = mysqli_fetch_assoc($get_an);
										$ann_d = $row['annee_o'];
									?>

										<?php
										include_once('db/conn.php');
										$get_mois = mysqli_query($bri_mysqli, "SELECT * FROM demarrage WHERE  mois_o <> '' and annee_d ='$ann_d' ORDER BY id_demarrage DESC LIMIT 1");
										$get_mois2 = mysqli_query($bri_mysqli, "SELECT * FROM demarrage WHERE  mois_o = '' and  mois_f <> '' and annee_d ='$ann_d' ORDER BY id_demarrage DESC LIMIT 1");
										$get_mois3 = mysqli_query($bri_mysqli, "SELECT * FROM demarrage ");
										$row_count = mysqli_num_rows($get_mois);
										$row_count2 = mysqli_num_rows($get_mois2);
										$row_count3 = mysqli_num_rows($get_mois3);
										if ($row_count > 0) {
										?>
											<label class="col-sm-3 col-form-label text-right">Nouveau mois</label>
											<div class="col-sm-3">
												<select class="form-control" name="mois" id="mois" required>
													<option value="">Veuillez Cloturer le mois en cours</option>


												</select>
											</div>
										<?php
										} elseif ($row_count2 > 0) {


										?>
											<label class="col-sm-3 col-form-label text-right">Nouveau mois</label>
											<div class="col-sm-3">
												<select class="form-control" name="mois" id="mois" required>
													<option value="">Selectionnez un mois</option>
													<?php
													while ($ses = mysqli_fetch_assoc($get_mois2)) {
														if ($ses['mois_f'] <> '' && $ses['mois_f'] < 12) {
															$moi = $ses['mois_f'] + 1;
															if ($moi == 1) {
																$mois = 'janvier';
															} elseif ($moi == 2) {
																$mois = 'Février';
															} elseif ($moi == 3) {
																$mois = 'Mars';
															} elseif ($moi == 4) {
																$mois = 'Avril';
															} elseif ($moi == 5) {
																$mois = 'Mai';
															} elseif ($moi == 6) {
																$mois = 'Juin';
															} elseif ($moi == 7) {
																$mois = 'Juillet';
															} elseif ($moi == 8) {
																$mois = 'Août';
															} elseif ($moi == 9) {
																$mois = 'Septembre';
															} elseif ($moi == 10) {
																$mois = 'Octobre';
															} elseif ($moi == 11) {
																$mois = 'Novembre';
															} elseif ($moi == 12) {
																$mois = 'Decembre';
															}
														}
													?>
														<option value="<?php echo $moi; ?>"><?php echo $mois; ?></option>
													<?php
													}
													?>

												</select>
											</div>
											<label class="col-sm-3 col-form-label text-right">Nombre de jour de Travail</label>
											<div class="col-sm-3">
												<input type="number" class="form-control" required="true" name="nb_jour" id="nb_jour">
											</div>
										<?php
										} else {
											$moi = 1;
											$mois = 'janvier';

										?>
											<label class="col-sm-3 col-form-label text-right">Nombre de jour de Travail</label>
											<div class="col-sm-3"></div>
											<select class="form-control" name="mois" id="mois" required>
												<option value="">Selectionnez un mois</option>
												<option value="<?php echo $moi; ?>"><?php echo $mois; ?></option>
											</select>
								</div>
								<label class="col-sm-3 col-form-label text-right">Nombre de jour de Travail</label>
								<div class="col-sm-3">
									<input type="number" class="form-control" required="true" name="nb_jour" id="nb_jour">
								</div>
							<?php
										}
							?>

						<?php
									} else {
						?>
							<label class="col-sm-3 col-form-label text-right"></label>
							<label class="col-sm-3 col-form-label text-right">Aucune Année en cours.</label>
						<?php
									}
						?>
							</div>
							<?php
							if ($row_count0 > 0) {
								if ($row_count == 0) {
							?>
									<div class="btn-group btn-group-sm pd-20" style="float: right;">
										<button class="btn btn-primary btn-sm" type="button" id="waffy" onclick="valider('<?php echo $_SESSION['id_membre']; ?>','<?php echo $_SESSION['droit_membre']; ?>','<?php echo $row['annee_o']; ?>')"> Démmarrez le mois</button>
									</div>
							<?php
								}
							}
							?>

						</div>
					</div>
				</div>


				<div class="row pb-10 ">
					<div class="col-md-12 mb-20">
						<div class="card-box height-100-p pd-20">
							<div
								class="d-flex flex-wrap justify-content-between align-items-center pb-0 pb-md-3">
								<div class="h5 mb-md-0  text-blue">Mois déjà cloturé de l'année :<span style="margin-right: 8px;"></span><span id="annee_sat"></span></div>
								<div class="form-group mb-md-0">
									<i class="fa fa-print"></i>
								</div>
							</div>
							<div class="table-responsive">
								<table class="table table-bordered" id="tableauContainer"></table>
							</div>
						</div>
					</div>
				</div>
				<div
					class="modal fade bs-example-modal-lg"
					id="civilite_modal"
					tabindex="-1"
					role="dialog"
					aria-labelledby="myLargeModalLabel"
					aria-hidden="true">
					<div class="modal-dialog modal-lg modal-dialog-centered">
						<div class="modal-content">
							<div class="modal-header custom-header">
								<button
									type="button"
									class="close"
									data-dismiss="modal"
									aria-hidden="true">
									<img src="assets/img/supprime.png" style="width: 25px; height: 25px;">
								</button>
							</div>
							<div class="modal-body">

								<div class="row">
									<div class="col-md-6">
										<div class="form-group">
											<label for="civilite" class="visually-show">Civilité/titre :*/</label>
											<input type="text" class="form-control" required="true" name="civilite" id="civilite" placeholder="Exemple :Monsieur, Madame, Mademoiselle">
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label for="sigle" class="visually-show">Sigle :*/</label>
											<input type="text" class="form-control" required="true" name="sigle_civilite" id="sigle_civilite" placeholder="Exemple :M., Mme, Mlle">

										</div>
									</div>
								</div>
								<div class="modal-footer">
									<button
										type="button"
										class="btn btn-secondary"
										data-dismiss="modal">
										Fermer
									</button>
									<button type="button" class="btn btn-primary" onclick="civilite()">
										Validez
									</button>
								</div>

							</div>
						</div>
					</div>
				</div>
				<div
					class="modal fade bs-example-modal-lg"
					id="prestation_modal"
					tabindex="-1"
					role="dialog"
					aria-labelledby="myLargeModalLabel"
					aria-hidden="true">
					<div class="modal-dialog modal-lg modal-dialog-centered">
						<div class="modal-content">
							<div class="modal-header custom-header">
								<button
									type="button"
									class="close"
									data-dismiss="modal"
									aria-hidden="true">
									<img src="assets/img/supprime.png" style="width: 25px; height: 25px;">
								</button>
							</div>
							<div class="modal-body">

								<div class="row">
									<div class="col-md-6">
										<div class="form-group">
											<label for="nom_presta" class="visually-show">Nom de la prestation:*/</label>
											<input type="text" class="form-control" required="true" name="nom_presta" id="nom_presta">
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label for="sigle" class="visually-show">type de prestatation:*/</label>
											<select class="form-control" id="type_presta" name="type_presta">
												<option value="">........</option>
												<?php
												include_once('db/conn.php');
												$resul_direction = mysqli_query($bri_mysqli, "SELECT * FROM type_prestation ");
												while ($row = mysqli_fetch_assoc($resul_direction)) {
													echo "<option value='" . $row["code_type_presta"] . "'>" . $row["nom_type_presta"] . "</option>";
												}
												?>

											</select>

										</div>
									</div>
								</div>
								<div class="modal-footer">
									<button
										type="button"
										class="btn btn-secondary"
										data-dismiss="modal">
										Fermer
									</button>
									<button type="button" class="btn btn-primary" onclick="prestation()">
										Validez
									</button>
								</div>

							</div>
						</div>
					</div>
				</div>
				<div
					class="modal fade"
					id="supprime_civilite"
					tabindex="-1"
					role="dialog"
					aria-hidden="true">
					<div
						class="modal-dialog modal-dialog-centered"
						role="document">
						<div class="modal-content">
							<div class="modal-body text-center font-18">
								<h4 class="padding-top-30 mb-30 weight-500">
									Vous êtes sur le point de supprimer une donnée</span>
									<br>Êtes-vous sûr de vouloir continuer ?
								</h4>
								<input type="hidden" id="id_civilite">
								<div
									class="padding-bottom-30 row"
									style="max-width: 170px; margin: 0 auto">
									<div class="col-6">
										<button
											type="button"
											class="btn btn-secondary border-radius-100 btn-block confirmation-btn"
											data-dismiss="modal">
											<i class="fa fa-times"></i>
										</button>
										NO
									</div>
									<div class="col-6">
										<button
											type="button"
											class="btn btn-primary border-radius-100 btn-block confirmation-btn"
											data-dismiss="modal"
											onclick="delete_civilite()">
											<i class="fa fa-check"></i>
										</button>
										YES
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div
					class="modal fade bs-example-modal-lg"
					id="titre_modal"
					tabindex="-1"
					role="dialog"
					aria-labelledby="myLargeModalLabel"
					aria-hidden="true">
					<div class="modal-dialog modal-lg modal-dialog-centered">
						<div class="modal-content">
							<div class="modal-header custom-header">
								<h5 class="modal-title h4" id="exampleModalLgLabel" style="color: white;">Ajout d'un titre au document à télécharger :</h5>
								<button
									type="button"
									class="close"
									data-dismiss="modal"
									aria-hidden="true">
									<img src="assets/img/supprime.png" style="width: 25px; height: 25px;">
								</button>
							</div>
							<div class="modal-body">

								<div class="row">
									<div class="col-md-8">
										<div class="form-group">
											<label for="lieu_naiss" class="visually-show">Titre du document à télécharger :</label>
											<input type="text" class="form-control" required="true" name="titre_doc" id="titre_doc">
										</div>
									</div>
								</div>
								<div class="modal-footer">
									<button
										type="button"
										class="btn btn-secondary"
										data-dismiss="modal" id="ferme-download-pdf">
										Fermer
									</button>
									<button type="button" class="btn btn-primary" id="download-pdf">
										Validez
									</button>
								</div>

							</div>
						</div>
					</div>
				</div>
				<?php include_once 'footer.php'; ?>

				<!-- Datatables -->
				<script src="assets/js/plugin/datatables/datatables.min.js"></script>

				<!-- welcome modal end -->
				<script src="src/plugins/sweetalert2/sweetalert2.all.js"></script>
				<!-- js -->
				<script src="vendors/scripts/core.js"></script>
				<script src="vendors/scripts/script.min.js"></script>
				<script src="vendors/scripts/process.js"></script>
				<script src="vendors/scripts/layout-settings.js"></script>

				<!-- js -->

				<script src="src/plugins/datatables/js/jquery.dataTables.min.js"></script>
				<script src="src/plugins/datatables/js/dataTables.bootstrap4.min.js"></script>
				<script src="src/plugins/datatables/js/dataTables.responsive.min.js"></script>
				<script src="src/plugins/datatables/js/responsive.bootstrap4.min.js"></script>
				<!-- buttons for Export datatable -->
				<script src="src/plugins/datatables/js/dataTables.buttons.min.js"></script>
				<script src="src/plugins/datatables/js/buttons.bootstrap4.min.js"></script>
				<script src="src/plugins/datatables/js/buttons.print.min.js"></script>
				<script src="src/plugins/datatables/js/buttons.html5.min.js"></script>
				<script src="src/plugins/datatables/js/buttons.flash.min.js"></script>
				<script src="src/plugins/datatables/js/pdfmake.min.js"></script>
				<script src="src/plugins/datatables/js/vfs_fonts.js"></script>
				<!-- Datatable Setting js -->
				<script src="vendors/scripts/datatable-setting.js"></script>

				<script>
					// Lorsque l'année est modifiée, exécuter la requête dynamique
					$(document).ready(function() {
						// Obtenir la première valeur du sélect
						var annee_d = $("#annee_select").val();

						$.ajax({
							url: 'db/get_count.php', // Remplacez par le chemin du fichier de traitement
							type: 'POST',
							data: {
								annee_d: annee_d
							},
							success: function(response) {
								// Afficher le résultat dans l'élément souhaité
								var data = JSON.parse(response);
								var n = 1;
								var tableHtml = "";
								tableHtml +=

									"<thead ><tr><th >N°</th><th>Mois Clos</th><th>Date de demarrage</th><th>Demarré Par:</th><th>Date de Clôture</th><th>Clôturé Par:</th></tr></thead><tbody>";
								console.log(data[2]['mois_f']);
								for (var i = 1; i < data.length; i++) {
									const planning = data[i];
									if (planning['mois_f'] == 1) {
										mois = 'janvier';
									} else if (planning['mois_f'] == 2) {
										mois = 'Février';
									} else if (planning['mois_f'] == 3) {
										mois = 'Mars';
									} else if (planning['mois_f'] == 4) {
										mois = 'Avril';
									} else if (planning['mois_f'] == 5) {
										mois = 'Mai';
									} else if (planning['mois_f'] == 6) {
										mois = 'Juin';
									} else if (planning['mois_f'] == 7) {
										mois = 'Juillet';
									} else if (planning['mois_f'] == 8) {
										mois = 'Août';
									} else if (planning['mois_f'] == 9) {
										mois = 'Septembre';
									} else if (planning['mois_f'] == 10) {
										mois = 'Octobre';
									} else if (planning['mois_f'] == 11) {
										mois = 'Novembre';
									} else if (planning['mois_f'] == 12) {
										mois = 'Decembre';
									}
									tableHtml += "<tr>";

									tableHtml += "<td>" + n + "</td>";
									tableHtml += "<td>" + mois + "</td>";
									tableHtml += "<td>" + planning['d_date'] + "</td>";
									tableHtml += "<td>" + planning['user_demmarrage'] + "</td>";
									tableHtml += "<td>" + planning['c_date'] + "</td>";
									tableHtml += "<td>" + planning['user_cloture'] + "</td>";
									tableHtml += '</tr>'
									n = n + 1;

								}
								tableHtml += "</tbody>";

								$("#tableauContainer").html(tableHtml);





							}
						});
						$("#annee_select").change(function() {
							var annee_d = $(this).val();

							$.ajax({
								url: 'db/get_count.php', // Remplacez par le chemin du fichier de traitement
								type: 'POST',
								data: {
									annee_d: annee_d
								},
								success: function(response) {
									// Afficher le résultat dans l'élément souhaité
									var data = JSON.parse(response);
									var n = 1;
									var tableHtml = "";
									tableHtml +=

										"<thead ><tr><th >N°</th><th>Mois Clos</th><th>Date de demarrage</th><th>Demarré Par:</th><th>Date de Clôture</th><th>Clôturé Par:</th></tr></thead><tbody>";
									console.log(data[2]['mois_f']);
									for (var i = 1; i < data.length; i++) {
										const planning = data[i];
										if (planning['mois_f'] == 1) {
											mois = 'janvier';
										} else if (planning['mois_f'] == 2) {
											mois = 'Février';
										} else if (planning['mois_f'] == 3) {
											mois = 'Mars';
										} else if (planning['mois_f'] == 4) {
											mois = 'Avril';
										} else if (planning['mois_f'] == 5) {
											mois = 'Mai';
										} else if (planning['mois_f'] == 6) {
											mois = 'Juin';
										} else if (planning['mois_f'] == 7) {
											mois = 'Juillet';
										} else if (planning['mois_f'] == 8) {
											mois = 'Août';
										} else if (planning['mois_f'] == 9) {
											mois = 'Septembre';
										} else if (planning['mois_f'] == 10) {
											mois = 'Octobre';
										} else if (planning['mois_f'] == 11) {
											mois = 'Novembre';
										} else if (planning['mois_f'] == 12) {
											mois = 'Decembre';
										}
										tableHtml += "<tr>";

										tableHtml += "<td>" + n + "</td>";
										tableHtml += "<td>" + mois + "</td>";
										tableHtml += "<td>" + planning['d_date'] + "</td>";
										tableHtml += "<td>" + planning['user_demmarrage'] + "</td>";
										tableHtml += "<td>" + planning['c_date'] + "</td>";
										tableHtml += "<td>" + planning['user_cloture'] + "</td>";
										tableHtml += '</tr>'
										n = n + 1;

									}
									tableHtml += "</tbody>";

									$("#tableauContainer").html(tableHtml);
								}
							});
						});
					});

					function valider(membre, droit, annee_mois) {
						var mois = $("#mois").val();
						var nb_jour = document.getElementById("nb_jour").value;
						if (mois == "") {
							alert("Bien vouloir selectionner un mois!");
							return;
						}
						if (nb_jour != 20 && nb_jour != 24 && nb_jour != 25 && nb_jour != 28 && nb_jour != 30) {
							alert("Bien vouloir saisir un nombre de jour valide!");
							return;
						}
						if (mois == 1) {
							new_mois = 'janvier';
						} else if (mois == 2) {
							new_mois = 'Février';
						} else if (mois == 3) {
							new_mois = 'Mars';
						} else if (mois == 4) {
							new_mois = 'Avril';
						} else if (mois == 5) {
							new_mois = 'Mai';
						} else if (mois == 6) {
							new_mois = 'Juin';
						} else if (mois == 7) {
							new_mois = 'Juillet';
						} else if (mois == 8) {
							new_mois = 'Août';
						} else if (mois == 9) {
							new_mois = 'Septembre';
						} else if (mois == 10) {
							new_mois = 'Octobre';
						} else if (mois == 11) {
							new_mois = 'Novembre';
						} else if (mois == 12) {
							new_mois = 'Decembre';
						}
						swal({
							title: 'Demarrage d\'un nouveau Mois:',
							text: "Demarrage de " + new_mois + " avec pour nombre de jour " + nb_jour,
							type: 'warning',
							showCancelButton: true,
							confirmButtonText: 'Oui !',
							cancelButtonText: 'Non !',
							confirmButtonClass: 'btn btn-success margin-5',
							cancelButtonClass: 'btn btn-danger margin-5',
							buttonsStyling: false
						}).then((result) => {
							if (result.value) { // Vérifie si l'utilisateur a cliqué sur "Oui"
								$.ajax({
									url: "db/nouveau_mois.php",
									method: 'POST',
									data: {
										membre: membre,
										droit: droit,
										mois: mois,
										annee_mois: annee_mois,
										nb_jour: nb_jour
									},
									success: function(response) {
										if (response.success) {
											success(response.message);
											document.addEventListener('click', function() {
												window.location.href = 'demarrage.php';
											});
										} else if (response.false) {
											alert(response.message);
										} else if (response.echec) {
											alert(response.message);
										}
									},
									error: function() {
										console.error('Erreur lors du demarrage.');
									}
								});
							}
						});

					}

					function valider_annee(membre, droit) {
						var annee_d2 = $("#annee_d").val();
						// Vérifier si la valeur a quatre chiffres et est ≥ 2019
						if (/^\d{4}$/.test(annee_d2) && parseInt(annee_d2) >= 2019) {

							$.ajax({

								type: "POST",
								url: "db/nouveau_mois.php",
								data: {
									membre: membre,
									droit: droit,
									annee_d2: annee_d2
								},
								success: function(response) {
									success2();
									document.addEventListener('click', function() {
										window.location.href = 'demarrage.php';
									});

								},
								error: function() {

									alert("Erreur lors de la clôture : ");
								}
							});
						} else {
							alert("L'année n'est pas valide. Elle doit avoir quatre chiffres et être ≥ 2019.");
						}

					}

					function success2() {
						swal({
							title: 'Demarrage Reuissie!',
							text: '',
							type: 'success',
							showCancelButton: false,
							confirmButtonClass: 'btn btn-success',
						})
					};

					function success(message) {
						swal({
							title: 'Reussie!',
							text: message,
							type: 'success',
							showCancelButton: false,
							confirmButtonClass: 'btn btn-success',

						})
					};

					function alert(message) {
						swal({
							type: 'error',
							title: 'Oops...',
							text: message,
						})
					}

					function prestation() {
						var nom_presta = document.getElementById("nom_presta").value
						var type_presta = document.getElementById("type_presta").value
						var message = "Données ajoutées avec success!"
						if (nom_presta == "") {
							alert("Veuillez saisir un nom de prestation ");
							return;
						}
						if (type_presta == "") {
							alert("veuillez selectionner un type pour la prestation saisie");
							return;
						}
						$.ajax({
							url: 'db/valider_ajout.php',
							method: 'POST',
							data: {
								nom_presta: nom_presta,
								type_presta: type_presta
							},
							success: function(response) {
								// Vérifiez si la réponse du serveur est valide
								if (response === "success") {
									// Affichez un message de succès
									success(message);
									// Rechargez la page actuelle
									document.addEventListener('click', function() {
										window.location.href = 'donnees.php'
									});

								} else if (response === "déjà") {
									alert('La prestation saisi existe déjà.');
								} else {
									// Affichez un message d'erreur si la requête a échoué
									alert('Erreur lors de l\'ajout des données.');
								}
							},
							error: function() {
								alert('Erreur lors de la récupération des données.');
							}
						});
					}

					function civilite() {
						var titre = document.getElementById("civilite").value
						var sigle = document.getElementById("sigle_civilite").value
						var message = "Données ajoutées avec success!"
						if (titre == "") {
							alert("Veuillez entrer un titre  ");
							return;
						}
						if (sigle == "") {
							alert("veuillez entrez une abbréviation pour le titre saisi");
							return;
						}
						$.ajax({
							url: 'db/valider_ajout.php',
							method: 'POST',
							data: {
								titre: titre,
								sigle: sigle
							},
							success: function(response) {
								// Vérifiez si la réponse du serveur est valide
								if (response === "success") {
									// Affichez un message de succès
									success(message);
									// Rechargez la page actuelle
									document.addEventListener('click', function() {
										window.location.href = 'donnees.php'
									});

								} else if (response === "déjà") {
									alert('l\'abbreviation saisi  existe déjà.');
								} else {
									// Affichez un message d'erreur si la requête a échoué
									alert('Erreur lors de l\'ajout des données.');
								}
							},
							error: function() {
								alert('Erreur lors de la récupération des données.');
							}
						});
					}

					function del_civilite(id_civilite) {
						$('#id_civilite').val(id_civilite);
					}

					function delete_civilite() {
						const id_civilite = $('#id_civilite').val();
						var data = {
							id_civilite: id_civilite
						};
						$.ajax({
							url: 'db/deleteData.php',
							method: 'POST',
							data: data,
							success: function(response) {
								if (response.success) {
									success();
									window.location.href = 'donnees.php';
								} else if (response.false) {
									alert('Aucun élement trouvé !');
								} else {
									// Sinon, affichez un message d'erreur
									alert('Une erreur s\'est produite lors de l\'envoi des données.');
								}
							},
							error: function(error) {
								// Gérez l'erreur ici
								console.log(error);
								// Affichez un message d'erreur au besoin
								alert('Une erreur s\'est produite lors de l\'envoi des données.');
							}
						});
					}
					$(document).ready(function() {
						$("#basic-datatables").DataTable({});

						$("#multi-filter-select,#multi-filter-select2").DataTable({
							pageLength: 5,
							initComplete: function() {
								var api = this.api(); // Référence à l'API DataTable

								// Définir les indices des colonnes à filtrer
								var columnIndicesToFilter = [0,1]; // Notez que l'index est basé sur zéro

								// Boucle à travers les colonnes spécifiées pour le filtrage
								columnIndicesToFilter.forEach(function(index) {
									var column = api.column(index);
									var select = $('<select class="form-select"><option value=""></option></select>')
										.appendTo($(column.footer()).empty())
										.on("change", function() {
											var val = $.fn.dataTable.util.escapeRegex($(this).val());
											// Écoute l'événement de recherche

											column
												.search(val ? "^" + val + "$" : "", true, false)
												.draw();
										});
									column
										.data()
										.unique()
										.sort()
										.each(function(d, j) {
											select.append('<option value="' + d + '">' + d + "</option>");
										});
								});
							},
						});


						// Add Row
						$("#add-row").DataTable({
							pageLength: 5,
						});

						var action =
							'<td> <div class="form-button-action"> <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-primary btn-lg" data-original-title="Edit Task"> <i class="fa fa-edit"></i> </button> <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-danger" data-original-title="Remove"> <i class="fa fa-times"></i> </button> </div> </td>';

						$("#addRowButton").click(function() {
							$("#add-row")
								.dataTable()
								.fnAddData([
									$("#addName").val(),
									$("#addPosition").val(),
									$("#addOffice").val(),
									action,
								]);
							$("#addRowModal").modal("hide");
						});
					});
					$("#download-pdf").click(function() {
						var titre = document.getElementById("titre_doc").value;
						var colonnesVisibles = [];
						var footerValues = {};
						var columnIndicesToFilter = [];

						$("#multi-filter-select thead th:not(.hidden-column) ").each(function(index) {
							var header = this;

							if (header.id !== 'action' && header.id !== 'photo') {
								colonnesVisibles.push($(this).attr('id'));
							}
						});

						$("#multi-filter-select tfoot th:not(.hidden-column) select").each(function() {
							var selectedValue = $(this).val();
							var columnID = $(this).closest('th').attr('id');
							footerValues[columnID] = selectedValue;
						});

						var searchValue = $('input[type="search"]').val();
						var url = 'db/downloadDonneesPrestations.php?searchValue=' + encodeURIComponent(searchValue); // Encodage sécurisé

						$.ajax({
							type: 'POST',
							url: url,
							data: {
								colonnes: colonnesVisibles,
								titre: titre,
								footerSelections: footerValues
							},
							xhrFields: {
								responseType: 'blob'
							},
							success: function(response) {
								console.log(response);
								var blob = new Blob([response], {
									type: 'application/pdf'
								}); // Spécifiez le type MIME
								var link = document.createElement('a');
								link.href = window.URL.createObjectURL(blob);
								link.target = '_blank'; // Pour ouvrir dans un nouvel onglet
								link.click();

								// Optionnel : libérer l'URL de l'objet après utilisation
								setTimeout(function() {
									window.URL.revokeObjectURL(link.href);
								}, 100); // Temps d'attente avant de libérer l'URL
							},
							error: function(xhr) { // Changement de 'blob' à 'xhr' pour la gestion des erreurs
								console.log(xhr);
							}
						});
						document.getElementById("titre_doc").value = "";
						document.getElementById('ferme-download-pdf').click();
					});
				</script>
				</body>

</html>