<!DOCTYPE html>
<html>

<head>
  <link href="plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
  <link rel="stylesheet" href="assets/css/plugins.min.css" />
  <link rel="stylesheet" href="assets/css/kaiadmin.min.css" />
  <style>
    table {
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

    tr:hover {
      background-color: #f5f5f5;
    }

    td:last-child {
      text-align: right;
    }
  </style>

  <?php include_once 'header.php'; ?>

  <div class="mobile-menu-overlay"></div>

  <div class="main-container">

    <div class="pd-ltr-20 xs-pd-20-10">
      <div class="min-height-200px">
        <div class="page-header">

          <div class="row">
            <div class="col-md-12 col-sm-12">
              <div class="title">
                <h4>Liste des engins</h4>
              </div>
              <nav aria-label="breadcrumb" role="navigation">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item">
                    <a href="accueil.php">Accueil</a>
                  </li>
                  <li class="breadcrumb-item">
                    <a>Gestion des engins</a>
                  </li>
                  <li class="breadcrumb-item active" aria-current="page">
                    Liste des engins
                  </li>
                </ol>

              </nav>

            </div>

          </div>
        </div>

        <div class="col-xl-12 col-lg-8 col-md-8 col-sm-12 mb-30">
          <div class="card-box height-100-p overflow-hidden">
            <div class="profile-tab height-100-p">
              <div class="tab height-100-p">

                <ul class="nav nav-tabs customtab" role="tablist">

                  <li class="nav-item">
                    <a class="nav-link active" data-toggle="tab" href="#affecte" role="tab">Les Engins</a>
                  </li>
                  <?php
                  if ($_SESSION['droit_membre'] === 'DAAF' || $_SESSION['droit_membre'] === 'SDRH' || $_SESSION['droit_membre'] === 'SDS'|| $_SESSION['droit_membre'] == 'DEXVAL') {
                  ?>
                    <li class="nav-item">
                      <a class="nav-link" data-toggle="tab" href="#non_affecte" role="tab">Définir Responsable
                        <?php
                        $queryc = mysqli_query($bri_mysqli, "SELECT COUNT(*) AS nombre_c FROM employer WHERE rang =''  or primes<>'oui'");
                        $row = mysqli_fetch_assoc($queryc);
                        $nombre_c = $row['nombre_c'];
                        if ($nombre_c > 0) {
                        ?>
                          <span style="font-size:14px;text-align:center;color:red"><strong><?php echo $nombre_c  ?></strong></span>
                        <?php }   ?>
                      </a>
                    </li>

                  <?php  } ?>

                  <?php
                  if ($_SESSION['droit_membre'] === 'DAAF' || $_SESSION['droit_membre'] === 'SDRH' || $_SESSION['droit_membre'] === 'SDS'|| $_SESSION['droit_membre'] == 'DEXVAL') {
                  ?>
                    <div class="ml-auto align-items-center "> <!-- Ceci pousse le bouton à droite -->
                      <div class="form-group">
                        <a href="#" class="btn btn-primary btn-sm scroll-click" rel="content-y" data-toggle="modal" data-target="#postulerModal" role="button">
                          <i class="fi-plus text-white-100"></i> Nouveau
                        </a>
                      </div>
                    </div>
                  <?php  } ?>
                </ul>



                <div class="tab-content">
                  <!-- Timeline Tab start -->
                  <div class="tab-pane fade show active" id="affecte" role="tabpanel">
                    <div class="pd-20">
                      <div class="profile-timeline">
                        <div class="timeline-month">
                          <h5 class="text-blue h5 mb-20">Liste des engins du CENEEMA</h5>
                        </div>
                        <div class="card-head-row text-right">
                          <div class="card-tools">
                            <div class="dropdown">
                              <button
                                class="btn btn-icon btn-clean me-0"
                                type="button"
                                id="download-print"
                                data-bs-toggle="dropdown"
                                aria-haspopup="true"
                                aria-expanded="false">
                                <i class="fa fa-print"></i>
                              </button>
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
                              <button
                                class="btn btn-icon btn-clean me-0"
                                type="button"
                                id="excel"
                                data-bs-toggle="dropdown"
                                aria-haspopup="true"
                                aria-expanded="false">
                                <i class="fa fa-file-excel-o"></i>
                              </button>
                              <button
                                id="showDropdown"
                                class="btn btn-icon btn-clean me-0"
                                type="button"

                                aria-haspopup="true"
                                aria-expanded="false">
                                <i class=" dw dw-filter2"></i>

                              </button>
                              <ul id="filter1" class="dropdown-menu2"></ul>
                              <span id="container2"></span>

                            </div>
                          </div>
                        </div>
                        <div class="table-responsive ">
             <table
                            id="multi-filter-select2"
                            class=" w-100">
                            <thead>
                              <tr>
                                <th id="type_engin">type engin</th>
                                <th id="marque">Marque </th>
                                <th id="modele">modèle</th>
                                <th id="sn">Chassis</th>
                                <th id="code_engin">Code engin</th>
                                <th id="capacite_reser">Capacité reservoir</th>
                                <th id="puissance">Puissance</th>
                                <th id="poids">Poids</th>
                                <th id="cylindree">Cylindrée</th>
                                <th id="etat_engin">etat engin</th>
                                <th id="nb_place" class="hidden-column">nb place</th>
                                <th id="aff_engin" class="hidden-column">affectation</th>
                                <th id="date_aff_engin" class="hidden-column">date aff.</th>
                                <th id="annee_ser" class="hidden-column">annee service</th>
                                <th id="responsable" class="hidden-column">Responsable</th>
                                <th id="date_aff_resp" class="hidden-column">date aff. resp.</th>
                                <th id="a_resp" class="hidden-column">Aide conducteur</th>
                                <th id="date_aff_a_resp" class="hidden-column">date aff. aide C.</th>
                                <th id="imma">Immatriculation</th>
                                <th id="source_energie" class="hidden-column">src. Energie</th>
                                <th id="cat_assur" class="hidden-column">Cat. Assur.</th>
                                <th id="debut_assur" class="hidden-column">debut assur.</th>
                                <th id="fin_assur" class="hidden-column">fin assur.</th>
                                <th id="debut_tech" class="hidden-column">debut v-tech.</th>
                                <th id="fin_tech" class="hidden-column">fin v-tech.</th>
                                <th id="val_grise" class="hidden-column">Val. Carte grise</th>
                                <th id="km" class="hidden-column">km/h. de fonct.</th>
                                <th id="date_km" class="hidden-column">date de km</th>
                                <th id="date_vidange" class="hidden-column">date vidange</th>
                                <th id="d_vidange" class="hidden-column">debut vidge</th>
                                <th id="f_vidange" class="hidden-column">fin vidge</th>
                                <th id="type_cab" class="hidden-column">type carb.</th>
                                <th id="niv_cab" class="hidden-column">niv. Carb</th>
                                <th id="action">Action</th>


                              </tr>
                            </thead>
                            <tfoot>
                              <tr>

                                  <th id="type_engin"></th>
                                <th id="marque"></th>
                                <th id="modele"></th>
                                <th id="sn"></th>
                                <th id="code_engin"></th>
                                <th id="capacite_reser"></th>
                                <th id="puissance"></th>
                                <th id="poids"></th>
                                <th id="cylindree"></th>
                                <th id="etat_engin"></th>
                                <th id="nb_place" class="hidden-column"></th>
                                <th id="aff_engin" class="hidden-column"></th>
                                <th id="date_aff_engin" class="hidden-column"></th>
                                <th id="annee_ser" class="hidden-column"></th>
                                <th id="responsable" class="hidden-column"></th>
                                <th id="date_aff_resp" class="hidden-column"></th>
                                <th id="a_resp" class="hidden-column"></th>
                                <th id="date_aff_a_resp" class="hidden-column"></th>
                                <th id="imma"></th>
                                <th id="source_energie" class="hidden-column"></th>
                                <th id="cat_assur" class="hidden-column"></th>
                                <th id="debut_assur" class="hidden-column"></th>
                                <th id="fin_assur" class="hidden-column"></th>
                                <th id="debut_tech" class="hidden-column"></th>
                                <th id="fin_tech" class="hidden-column"></th>
                                <th id="val_grise" class="hidden-column"></th>
                                <th id="km" class="hidden-column"></th>
                                <th id="date_km" class="hidden-column"></th>
                                <th id="date_vidange" class="hidden-column"></th>
                                <th id="d_vidange" class="hidden-column"></th>
                                <th id="f_vidange" class="hidden-column"></th>
                                <th id="type_cab" class="hidden-column"></th>
                                <th id="niv_cab" class="hidden-column"></th>
                                <th id="action"></th>
                              </tr>
                            </tfoot>
                            <tbody>
                              <?php
                              $result_emp = mysqli_query($bri_mysqli, "SELECT * FROM engin  ");
                              while ($post = mysqli_fetch_object($result_emp)) { ?>
                                <tr>
                                  <td><?php echo $post->type_engin; ?></td>
                                  <td><?php echo $post->marque; ?></td>
                                  <td><?php echo $post->modele; ?></td>
                                  <td><?php echo $post->sn; ?></td>
                                  <td><?php echo $post->code_engin; ?></td>
                                  <td><?php echo $post->capacite_reser; ?></td>
                                  <td><?php echo $post->puissance; ?></td>
                                  <td><?php echo $post->poids; ?></td>
                                  <td><?php echo $post->cylindree; ?></td>
                                  <td><?php echo $post->etat_engin; ?></td>
                                  <td class="hidden-column"><?php echo $post->nb_place; ?></td>
                                  <td class="hidden-column"><?php echo $post->aff_engin; ?></td>
                                  <td class="hidden-column"><?php echo $post->date_aff_engin; ?></td>
                                  <td class="hidden-column"><?php echo $post->annee_ser; ?></td>
                                  <td class="hidden-column"><?php echo $post->responsable; ?></td>
                                  <td class="hidden-column"><?php echo $post->date_aff_resp; ?></td>
                                  <td class="hidden-column"><?php echo $post->a_resp; ?></td>
                                  <td class="hidden-column"><?php echo $post->date_aff_a_resp; ?></td>
                                  <td><?php echo $post->imma; ?></td>
                                  <td class="hidden-column"><?php echo $post->source_energie; ?></td>
                                  <td class="hidden-column"><?php echo $post->cat_assur; ?></td>
                                  <td class="hidden-column"><?php echo $post->debut_assur; ?></td>
                                  <td class="hidden-column"><?php echo $post->fin_assur; ?></td>
                                  <td class="hidden-column"><?php echo $post->debut_tech; ?></td>
                                  <td class="hidden-column"><?php echo $post->fin_tech; ?></td>
                                  <td class="hidden-column"><?php echo $post->val_grise; ?></td>
                                  <td class="hidden-column"><?php echo $post->km; ?></td>
                                  <td class="hidden-column"><?php echo $post->date_km; ?></td>
                                  <td class="hidden-column"><?php echo $post->date_vidange; ?></td>
                                  <td class="hidden-column"><?php echo $post->d_vidange; ?></td>
                                  <td class="hidden-column"><?php echo $post->f_vidange; ?></td>
                                  <td class="hidden-column"><?php echo $post->type_cab; ?></td>
                                  <td class="hidden-column"><?php echo $post->niv_caburant; ?></td>
                                  <td style="justify-content: center; text-align: center; ">
                                    <button onclick="voir_donnee('<?php echo $post->id_emp; ?>');" type="button" style="float: none; background: none; border: none; padding: 0; "><i class="fa fa-eye" aria-hidden="true"></i></button>
                                    <?php
                                    if ($_SESSION['droit_membre'] === 'DAAF' || $_SESSION['droit_membre'] === 'SDRH' || $_SESSION['droit_membre'] === 'SDS'|| $_SESSION['droit_membre'] == 'DEXVAL') {
                                    ?>
                                      <button onclick="delete_demande('<?php echo $post->id_emp; ?>','<?php echo $post->noms; ?>','<?php echo $post->prenoms; ?>');" type="button" style="float: none; background: none; border: none; padding: 0; margin: 2px;" data-toggle="modal" data-target="#supprime_demande"><i class=" fa fa-trash-o" aria-hidden="true"></i></button>
                                    <?php  } ?>
                                  </td>
                                </tr>
                              <?php } ?>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- Timeline Tab end -->

                  <!-- Settings Tab start -->
                  <div class="tab-pane fade" id="non_affecte" role="tabpanel">

                    <div class="pd-20">
                      <div class="profile-timeline">
                        <div class="timeline-month">
                          <h5 class="text-blue h5 mb-20"> Liste des employés du CENEEMA sans prime ou type </h5>
                        </div>
                        <div class="card-head-row text-right">
                          <div class="card-tools">
                            <div class="dropdown">
                              <button
                                class="btn btn-icon btn-clean me-0"
                                type="button"
                                id="download-print_2"
                                data-bs-toggle="dropdown"
                                aria-haspopup="true"
                                aria-expanded="false">
                                <i class="fa fa-print"></i>
                              </button>
                              <button
                                class="btn btn-icon btn-clean me-0"
                                type="button"
                                id="download-pdf_2"

                                aria-haspopup="true"
                                aria-expanded="false"
                                onclick="download_pdf()">
                                <i class=" fa fa-file-pdf-o"></i>
                              </button>
                              <button
                                class="btn btn-icon btn-clean me-0"
                                type="button"
                                id="excel_2"
                                data-bs-toggle="dropdown"
                                aria-haspopup="true"
                                aria-expanded="false">
                                <i class="fa fa-file-excel-o"></i>
                              </button>

                            </div>
                          </div>
                        </div>
                        <div class="table-responsive ">
                          <table id="multi-filter-select" class="w-100">
                            <thead>
                              <tr>
                                <th id="photo">Photo </th>
                                <th id="nom">Noms et Prénoms</th>
                                <th id="matricule">Mat.</th>
                                <th id="poste_accord">Fonction</th>
                                <th id="cat">CAT</th>
                                <th id="ech">ECH</th>
                                <th id="direction">Direction</th>

                                <th id="date_val">Recruté le:</th>
                                <th id="dat_nais" class="hidden-column">Date Naissance</th>
                                <th id="lieu_nais" class="hidden-column">Lieu Naissance</th>
                                <th id="sexe">sexe.</th>
                                <th id="n_cni" class="hidden-column">N° CNI</th>
                                <th id="region" class="hidden-column">region</th>
                                <th id="departement_resi" class="hidden-column">Departement</th>
                                <th id="arrond" class="hidden-column">village</th>
                                <th id="tel_emp" class="hidden-column">teléphone</th>
                                <th id="primes">Primes</th>
                                <th id="mail_emp" class="hidden-column">Mail</th>
                                <th id="diplome" class="hidden-column">diplome</th>
                                <th id="specialite" class="hidden-column">spcialité</th>
                                <th id="banque" class="hidden-column">Banque</th>
                                <th id="rib" class="hidden-column">RIB</th>
                                <th id="action">Action</th>


                              </tr>
                            </thead>
                            <tfoot>
                              <tr>

                                <th id="photo"></th>
                                <th id="nom"></th>
                                <th id="matricule"></th>
                                <th id="poste_accord"></th>
                                <th id="cat"></th>
                                <th id="ech"></th>
                                <th id="direction"></th>

                                <th id="date_val"></th>
                                <th id="dat_nais" class="hidden-column"></th>
                                <th id="lieu_nais" class="hidden-column"></th>
                                <th id="sexe"></th>
                                <th id="n_cni" class="hidden-column"></th>
                                <th id="region" class="hidden-column"></th>
                                <th id="departement_resi" class="hidden-column"></th>
                                <th id="arrond" class="hidden-column"></th>
                                <th id="tel_emp" class="hidden-column"></th>
                                <th id="primes"></th>
                                <th id="mail_emp" class="hidden-column"></th>
                                <th id="diplome" class="hidden-column"></th>
                                <th id="specialite" class="hidden-column"></th>
                                <th id="banque" class="hidden-column"></th>
                                <th id="rib" class="hidden-column"></th>
                                <th id="action"></th>


                              </tr>
                            </tfoot>
                            <tbody>
                              <?php
                              $result_rang = mysqli_query($bri_mysqli, "SELECT * FROM employer WHERE  primes ='' or rang = '' ");
                              while ($post = mysqli_fetch_object($result_rang)) { ?>
                                <tr class="hidden2">

                                  <td onclick="modifiePhoto('<?php echo $post->id_emp; ?>','<?php echo htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $post->noms)) . ' ' . htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $post->prenoms)); ?>');"><img src='<?php echo $post->photo; ?>' alt='pas de photo' class='profile-picture'></td>
                                  <td><?php echo $post->noms . ' ' . $post->prenoms; ?></td>
                                  <td><?php echo $post->matricule; ?>
                                  <td><?php echo $post->poste_accord; ?></td>

                                  <td><?php echo $post->cat; ?></td>
                                  <td><?php echo $post->ech; ?></td>
                                  <td><?php echo $post->direction; ?></td>
                                  <td><?php echo $post->date_val; ?></td>
                                  <td class="hidden-column"><?php echo $post->dat_nais; ?></td>
                                  <td class="hidden-column"><?php echo $post->lieu_nais; ?></td>

                                  <td><?php echo $post->sexe; ?></td>
                                  <td class="hidden-column"><?php echo $post->n_cni; ?></td>
                                  <td class="hidden-column"><?php echo $post->region; ?></td>
                                  <td class="hidden-column"><?php echo $post->departement_resi; ?></td>
                                  <td class="hidden-column"><?php echo $post->arrond; ?></td>
                                  <td class="hidden-column"><?php echo $post->tel_emp; ?></td>
                                  <td><?php echo $post->primes; ?></td>
                                  <td class="hidden-column"><?php echo $post->mail_emp; ?></td>
                                  <td class="hidden-column"><?php echo $post->diplome; ?></td>
                                  <td class="hidden-column"><?php echo $post->specialite; ?></td>
                                  <td class="hidden-column"><?php echo $post->banque; ?></td>
                                  <td class="hidden-column"><?php echo $post->guichet . ' ' . $post->num_compte . ' ' . $post->cle_compte; ?></td>

                                  <td style="white-space: nowrap; width: 1%;">
                                    <div class="tabledit-toolbar btn-toolbar" style="text-align: center;">
                                      <div class="btn-group btn-group-sm" style="margin: 5px;">
                                        <!-- <button type="button" class="tabledit-edit-button btn btn-primary waves-effect waves-light" style="float: none;margin: 1px;"><span class="icofont icofont-ui-edit"></span></button> -->
                                        <?php
                                        switch ($post->rang) {
                                          case '':
                                            echo '<button onclick="complete_donnee(\'' . $post->id_emp . '\',\'' . htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $post->noms)) . '\',\'' . htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $post->prenoms))  . '\');" type="button" style="float: none; background: none; border: none; padding: 0; margin: 5px;" data-toggle="modal" data-target="#modif"><i class="fa fa-plus-square-o" aria-hidden="true"></i></button>';
                                            break;
                                        }
                                        ?>

                                        <?php
                                        switch ($post->primes) {
                                          case '':
                                            // Vérifiez si le rang n'est pas vide
                                            if ($post->rang != "") {
                                              echo '<button onclick="complete_prime(\'' . $post->id_emp . '\',\'' . htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $post->noms)) . '\',\'' . htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $post->prenoms))  . '\');" type="button" style="float: none; background: none; border: none; padding: 0; margin: 5px;" data-toggle="modal" data-target="#primes_modal"><i class="bi bi-currency-dollar"></i></i></button> ';
                                            } else {
                                              // Ici, vous pouvez gérer le cas où $post->rang est vide si nécessaire
                                            }
                                            break;
                                        }
                                        ?>
                                        <button onclick="delete_demande_prime('<?php echo $post->id_emp; ?>','<?php echo htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $post->noms)); ?>','<?php echo  htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $post->prenoms)); ?>');" type="button" style="float: none; background: none; border: none; padding: 0; margin: 5px;" data-toggle="modal" data-target="#supprime_demande"><i class="fa fa-user-times" aria-hidden="true"></i></button>
                                      </div>
                                    </div>
                                  </td>
                                </tr>
                              <?php } ?>

                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- Settings Tab end -->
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
                      <label for="lieu_naiss" class="visually-show">Ajouter un titre au document à télécharger :</label>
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




        <div
          class="modal fade"
          id="validation"
          tabindex="-1"
          role="dialog"
          aria-hidden="true">
          <div
            class="modal-dialog modal-dialog-centered"
            role="document">
            <div class="modal-content">
              <div class="modal-body text-center font-18">
                <h4 class="padding-top-30 mb-30 weight-500">
                  Vous êtes sur le point de modifier l'utilisateur M./Mlle/Mme : <span id="nom_modal" style="color: blue;"></span>
                  <br>Êtes-vous sûr de vouloir continuer ?
                </h4>
                <input type="hidden" id="id_membre">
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
                      onclick="delete_user()">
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
          id="modif"
          tabindex="-1"
          role="dialog"
          aria-labelledby="myLargeModalLabel"
          aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header custom-header">
                <h5 class="modal-title" id="myLargeModalLabel" style="color: white;">
                  Modification des données de M./Mlle/Mme : <span id="nom_comp"></span>
                </h5>
                <button
                  type="button"
                  class="close"
                  data-dismiss="modal"
                  aria-hidden="true">
                  <img src="assets/img/supprime.png" style="width: 25px; height: 25px;">
                </button>
              </div>
              <div class="modal-body">
                <input type="hidden" id="id_comp">
                <div class="row">
                  <div class="col-md-1 col-md-offset-1">
                  </div>
                  <div class="col-md-6 ">
                    <div class="form-group">
                      <label class="control-label">Type de peronnel */ </label>
                      <select name="type_per" id="type_per" required="true" class="form-control">
                        <option value="">----</option>
                        <optgroup label="i-Agent d'exécution/Agent de Maîtrise/ Cadre">
                          <option value="PA">Personel non nommmé</option>
                        </optgroup>
                        <optgroup label="ii-Chef de Bureau et Assimilé">
                          <option value="BU">Chef de Bureau/Chef d’Unité de Pool</option>
                          <option value="BU">Animateur Pédagogique/Magasinier</option>
                        </optgroup>
                        <optgroup label="iii-Chef de service Adjoint">
                          <option value="IEA">Chef du Protocole et des Affaires Réservées/Chef d’Unité d’Antenne</option>
                          <option value="IEA">Ingénieur D'Etudes Assistant</option>
                        </optgroup>
                        <optgroup label="iv-Chef de service et Assimilé">
                          <option value="CEA">Chef de service/Chefs de Section/Chef de pool/Inspecteur pédagogique</option>
                          <option value="CEA">Ingénieur D'Etudes/Chargé d'Etudes Assistant </option>
                        </optgroup>
                        <optgroup label="v- Sous Directeur et Assimilé">
                          <option value="SD">Sous Directeur/Attachés/Chefs de Cellule/Cadre du Président du Conseil d’Administration/Chef d’Antennes</option>
                          <option value="SD">Adjoint aux Chef d’Antenne Spécialisée/Chef de Laboratoire/Chef de Centre Adjoint</option>
                        </optgroup>
                        <optgroup label="vi-  Directeur-Adjoint et Assimilé">
                          <option value="DA">Directeur-Adjoint/Chef d’Antennes Spécialisée/Chef de Centre de Formation Professionnelle </option>
                        </optgroup>
                        <optgroup label="vii-  Directeur Assimilé">
                          <option value="DG">Directeur Général</option>
                          <option value="DIR">Conseillers Techniques</option>
                          <option value="DIR">Directeur/Chefs de Divisions</option>
                        </optgroup>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-5 ">
                    <div class="form-group">
                      <label class="control-label">Affiliation */</label>
                      <select name="syndicat" id="syndicat" required="true" class="form-control">
                        <option value="">----</option>
                        <option value="oui">Personnel Syndiqué</option>
                        <option value="non">Non affilié</option>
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
                  <button type="button" class="btn btn-primary" onclick="save_type()">
                    Validez
                  </button>
                </div>


              </div>
            </div>
          </div>
        </div>





        <div
          class="modal fade"
          id="success_modal"
          tabindex="-1"
          role="dialog"
          aria-labelledby="exampleModalCenterTitle"
          aria-hidden="true">
          <div
            class="modal-dialog modal-dialog-centered"
            role="document">
            <div class="modal-content">
              <div class="modal-body text-center font-18">
                <h3 class="mb-20">Reussie!</h3>
                <div class="mb-30 text-center">
                  <img src="vendors/images/success.png" />
                </div>
                Les données de l'utisateur ont été mises à jours avec succès!
              </div>
              <div class="modal-footer justify-content-center">
                <button
                  type="button"
                  class="btn btn-primary"
                  data-dismiss="modal"
                  onclick="done()">
                  Done
                </button>
              </div>
            </div>
          </div>
        </div>
        <div class="modal fade" id="postulerModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header custom-header">
                <h5 class="modal-title h4" id="exampleModalLgLabel" style="color: white;">Ajout d'un nouveau engin</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close"><img src="assets/img/supprime.png" class="image" style="width: 35px; height: 35px;">
                </button>
              </div>
              <div class="tab">
                <ul class="nav nav-tabs customtab" role="tablist">
                  <li class="nav-item">
                    <a
                      class="nav-link active"
                      id="v-pills-inforamtion-tab"
                      data-toggle="tab"
                      href="#home2"
                      role="tab"
                      aria-selected="true">Informations de base</a>
                  </li>
                  <li class="nav-item">
                    <a
                      id="v-pills-recru-tab"
                      class="nav-link"
                      data-toggle="tab"
                      href="#d_recru"
                      role="tab"
                      aria-selected="false">information dynamique</a>
                  </li>
                  <li class="nav-item">
                    <a
                      id="v-pills-profile-tab"
                      class="nav-link"
                      data-toggle="tab"
                      href="#profile2"
                      role="tab"
                      aria-selected="false">Données Actuelles</a>
                  </li>
                </ul>
                <div class="tab-content">
                  <div
                    class="tab-pane fade show active"
                    id="home2"
                    role="tabpanel">
                    <div class="pd-20">
                      <div class="row">
                        <div class="col-md-3 col-md-offset-1">
                          <div class="form-group">
                            <label class="control-label">Marque*/</label>
                            <select class="form-control" id="marq" name="marq">
                              <option value="">........</option>
                              <?php
                              include_once('db/conn.php');
                              $resul_direction = mysqli_query($bri_mysqli, "SELECT * FROM marque_engin");
                              while ($row = mysqli_fetch_assoc($resul_direction)) {
                                echo "<option value='" . $row["sigle"] . "'>" . $row["nom_marque"] . "</option>";
                              }
                              ?>

                            </select>
                          </div>
                        </div>
                        <div class="col-md-3">
                          <div class="form-group">
                            <label class="control-label">type* /</label>
                            <select class="form-control" id="type_engin" name="type_engin">
                              <option value="">........</option>
                              <?php
                              include_once('db/conn.php');
                              $resul_direction = mysqli_query($bri_mysqli, "SELECT * FROM nom_engin ");
                              while ($row = mysqli_fetch_assoc($resul_direction)) {
                                echo "<option value='" . $row["sigle"] . "'>" . $row["nom_engin"] . "</option>";
                              }
                              ?>

                            </select>
                          </div>
                        </div>
                        <div class="col-md-3">
                          <div class="form-group">
                            <label for="sn" class="visually-show">N° Chassis*/</label>
                            <input type="texte" class="form-control" required="true" name="sn" id="sn">
                          </div>
                        </div>
                        <div class="col-md-3">
                          <div class="form-group">
                            <label for="lieu_naiss" class="visually-show">Modèle*/</label>
                            <input type="text" class="form-control" required="true" name="mod" id="mod">
                          </div>
                        </div>

                      </div>
                      <div class="row">
                        <div class="col-md-4 col-md-offset-1">
                          <div class="form-group">
                            <label class="control-label">Année mise en service/</label>
                            <input type="number" class="form-control" required="true" name="annee_ser" id="annee_ser">
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-group">
                            <label class="control-label">Source Energie */</label>
                            <input type="text" class="form-control" required="true" name="source_ener" id="source_ener">
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-group">
                            <label class="control-label">cat. Assurance </label>
                            <input type="text" class="form-control" required="true" name="cat_assur" id="cat_assur">
                          </div>
                        </div>
                      </div>

                      <div class="row">

                        <div class="col-md-3 col-md-offset-1">
                          <div class="form-group">
                            <label class="control-label">Puissance admin.(CV) */</label>
                            <input type="number" class="form-control" required="true" name="puiss_ad" id="puiss_ad">
                          </div>
                        </div>
                        <div class="col-md-3">
                          <div class="form-group">
                            <label class="control-label">Poids Total(Kg) </label>
                            <input type="number" class="form-control" required="true" name="poids_engin" id="poids_engin">
                          </div>
                        </div>
                        <div class="col-md-3">
                          <div class="form-group">
                            <label class="control-label">Cylindrée(L) /</label>
                            <input type="number" class="form-control" required="true" name="cylin" id="cylin">
                          </div>
                        </div>
                        <div class="col-md-3">
                          <div class="form-group">
                            <label class="control-label">Nb. Place */</label>
                            <input type="number" class="form-control" required="true" name="nb_place" id="nb_place">
                          </div>
                        </div>
                      </div>
                      <div class="row">

                        <div class="col-md-3 ">
                          <div class="form-group">
                            <label class="control-label">Capacité res.(L) */</label>
                            <input type="number" class="form-control" required="true" name="c_reser" id="c_reser">
                          </div>
                        </div>
                        <div class="col-md-3">
                          <div class="form-group">
                            <label for="lieu_naiss" class="visually-show">Immatriculation/</label>
                            <input type="text" class="form-control" required="true" name="im" id="im">
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="form-group">
                      <br>
                      <?php
                      echo   "   (*) Champ non obligatoire"
                      ?>

                      <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-dismiss="modal">Annuler</button>
                        <button type="button" id="suivant1" class="btn btn-primary mb-2">suivant</button>
                      </div>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="d_recru" role="tabpanel">
                    <div class="pd-20">
                      <div class="row">
                        <div class="col-md-3 col-md-offset-1">
                          <div class="form-group">
                            <label class="control-label">Code parc */ </label>
                            <input class="form-control" style="text-transform: uppercase" type="text" required="true" name="n_parc" id="n_parc" />
                          </div>
                        </div>
                        <div class="col-md-3">
                          <div class="form-group">
                            <label class="control-label">Val. carte grise/ </label>
                            <input type="date" class="form-control" required="true" name="val_grise" id="val_grise">
                          </div>
                        </div>
                        <div class="col-md-3 ">
                          <div class="form-group">
                            <label class="control-label">debut assurance /</label>
                            <input type="date" class="form-control" required="true" name="debut_ass" id="debut_ass">
                          </div>
                        </div>
                        <div class="col-md-3 ">
                          <div class="form-group">
                            <label class="control-label">Fin assurrance/</label>
                            <input type="date" class="form-control" required="true" name="fin_ass" id="fin_ass">
                          </div>
                        </div>
                      </div>

                      <div class="row">

                        <div class="col-md-3">
                          <div class="form-group">
                            <label class="control-label">debut V. tech./</label>
                            <input type="date" class="form-control" required="true" name="d_tech" id="d_tech">
                          </div>
                        </div>
                        <div class="col-md-3  " id="hide_date_f">
                          <div class="form-group">

                            <label class="control-label">fin V. tech./</label>
                            <input type="date" class="form-control" required="true" name="f_tech" id="f_tech">
                          </div>
                        </div>
                        <div class="col-md-3  ">
                          <div class="form-group">
                            <label class="control-label">date vidange /</label>
                            <input type="date" class="form-control" required="true" name="d_vidange" id="d_vidange">
                          </div>
                        </div>
                        <div class="col-md-3 " id="hide_date_f">
                          <div class="form-group">
                            <label class="control-label">km.(h) à la vidange </label>
                            <input type="number" class="form-control" required="true" name="debut_vidange" id="debut_vidange">
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-md-3 col-md-offset-1" id="hide_date_f">
                          <div class="form-group">
                            <label class="control-label">km.(h) fin vidange </label>
                            <input type="number" class="form-control" required="true" name="f_vidange" id="f_vidange">
                          </div>
                        </div>

                      </div>
                      <div class="modal-footer">
                        <button type="button" id="precedent0" class="btn btn-primary mb-2">Précedent</button>
                        <button type="button" id="suivant2" class="btn btn-primary mb-2">suivant</button>

                      </div>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="profile2" role="tabpanel">
                    <div class="pd-20">
                      <div class="row">
                        <div class="col-md-3 ">
                          <div class="form-group">
                            <label class="control-label">Responsable /</label>
                            <input type="text" class="form-control" required="true" name="resp" id="resp">
                            <ul id="suggestions_resp" style="list-style-type:none; padding:0;"></ul>
                          </div>
                        </div>
                        <div class="col-md-3 ">
                          <div class="form-group">
                            <label class="control-label">date aff resp /</label>
                            <input type="date" class="form-control" required="true" name="date_aff_resp" id="date_aff_resp">
                          </div>
                        </div>
                        <div class="col-md-3 ">
                          <div class="form-group">
                            <label class="control-label">Aide chauffeur /</label>
                            <input type="text" class="form-control" required="true" name="a_resp" id="a_resp">
                            <ul id="suggestions_a_resp" style="list-style-type:none; padding:0;"></ul>
                          </div>
                        </div>
                        <div class="col-md-3 ">
                          <div class="form-group">
                            <label class="control-label">date aff aide-chauffeur /</label>
                            <input type="date" class="form-control" required="true" name="date_aff_a_resp" id="date_aff_a_resp">
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-md-3 ">
                          <div class="form-group">
                            <label class="control-label">Affectation / </label>

                            <select class="form-control" id="aff_engin" name="aff_engin">
                              <option value="">........</option>
                              <optgroup label="i-Antenne de Mécanisation Agricole">
                                <?php
                                include_once('db/conn.php');
                                $resul_direction = mysqli_query($bri_mysqli, "SELECT * FROM antenne ");
                                while ($row = mysqli_fetch_assoc($resul_direction)) {
                                  echo "<option value='" . $row["sigle_cel"] . "'>" . $row["nom_antenne"] . "</option>";
                                }
                                ?>
                              </optgroup>
                              <optgroup label="ii-Pools de Mécanisation Agricole">
                                <?php
                                include_once('db/conn.php');
                                $resul_direction = mysqli_query($bri_mysqli, "SELECT * FROM pools ");
                                while ($row = mysqli_fetch_assoc($resul_direction)) {
                                  echo "<option value='" . $row["sigle_service"] . "'>" . $row["nom_pool"] . "</option>";
                                }
                                ?>
                              </optgroup>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-3 ">
                          <div class="form-group">
                            <label class="control-label">date aff engin /</label>
                            <input type="date" class="form-control" required="true" name="date_aff_engin" id="date_aff_engin">
                          </div>
                        </div>
                        <div class="col-md-3 ">
                          <div class="form-group">
                            <label class="control-label">type cab*/</label>
                            <select class="form-control" id="type_cab" name="type_cab">
                              <option value="">........</option>
                              <option value="gasoil">Gasoil (diesel)</option>
                              <option value="super">Essence</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-3 ">
                          <div class="form-group">
                            <label class="control-label">niv cab /</label>
                            <input type="text" class="form-control" required="true" name="niv_cab" id="niv_cab">
                          </div>
                        </div>


                      </div>
                      <div class="row">
                        <div class="col-md-3 ">
                          <div class="form-group">
                            <label class="control-label">date niv cab /</label>
                            <input type="date" class="form-control" required="true" name="d_niv_cab" id="d_niv_cab">
                          </div>
                        </div>
                        <div class="col-md-3 ">
                          <div class="form-group">
                            <label class="control-label">Etat de l'engin */</label>
                            <select class="form-control" id="etat_engin" name="etat_engin">
                              <option value="">........</option>
                              <option value="1">Fonctionnel</option>
                              <option value="2">En panne</option>
                              <option value="3">En Maintenance</option>
                              <option value="4">Non Réparé</option>
                              <option value="5">Hors d'usage</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-3 ">
                          <div class="form-group">
                            <label class="control-label">km. actuel */</label>
                            <input type="number" class="form-control" required="true" name="km" id="km">
                          </div>
                        </div>
                        <div class="col-md-3 ">
                          <div class="form-group">
                            <label class="control-label">date km. actuel */</label>
                            <input type="date" class="form-control" required="true" name="date_km" id="date_km">
                          </div>
                        </div>
                      </div>

                    </div>


                    <div class="form-group">
                      <br>
                      <?php
                      echo   "   (*) Champ obligatoire"
                      ?>

                      <br>
                      <div class="modal-footer">

                        <button type="button" id="precedent1" class="btn btn-primary mb-2">Précedent</button>
                        <button type="button" id="enregistrer2" onclick="ajouter()" class="btn btn-success mb-2">Ajouter</button>

                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <?php include_once 'footer.php'; ?>
        <!-- welcome modal start -->

        <style>
          @media print {
            .hidden2 {
              display: none !important;
              /* Assurez-vous que les éléments masqués ne s'affichent pas à l'impression */
            }
          }

          .form-group2 {
            text-align: left;
            /* Aligne le texte à gauche */
          }

          .custom-control {
            margin-bottom: 10px;
            margin-top: 10px;
          }

          .profile-picture {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            box-shadow: 0px 0px 5px rgba(0, 0, 0, 0.3);
            /* Ajout de l'ombre avec box-shadow */
            overflow: hidden;
          }

          .profile-picture img {
            width: 100%;
            height: 100%;
            object-fit: cover;
          }
        </style>
        <!-- Datatables -->
        <script src="assets/js/plugin/datatables/datatables.min.js"></script>
        <!-- welcome modal end -->
        <script src="src/plugins/sweetalert2/sweetalert2.all.js"></script>
        <script src="assets/js/core/jquery-3.7.1.min.js"></script>
        <script src="assets/js/core/popper.min.js"></script>
        <script src="assets/js/core/bootstrap.min.js"></script>
        <!-- js -->
        <script src="vendors/scripts/core.js"></script>
        <script src="vendors/scripts/script.min.js"></script>
        <script src="vendors/scripts/process.js"></script>
        <script src="vendors/scripts/layout-settings.js"></script>
        <script src="src/plugins/cropperjs/dist/cropper.js"></script>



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
          window.addEventListener("DOMContentLoaded", function() {
            var image = document.getElementById("image");
            var cropBoxData;
            var canvasData;
            var cropper;

            $("#modal")
              .on("shown.bs.modal", function() {
                cropper = new Cropper(image, {
                  autoCropArea: 0.5,
                  dragMode: "move",
                  aspectRatio: 3 / 3,
                  restore: false,
                  guides: false,
                  center: false,
                  highlight: false,
                  cropBoxMovable: false,
                  cropBoxResizable: false,
                  toggleDragModeOnDblclick: false,
                  ready: function() {
                    cropper.setCropBoxData(cropBoxData).setCanvasData(canvasData);
                  },
                });
              })
              .on("hidden.bs.modal", function() {
                cropBoxData = cropper.getCropBoxData();
                canvasData = cropper.getCanvasData();
                cropper.destroy();
              });
          });
        </script>
        <!-- Google Tag Manager (noscript) -->
        <noscript><iframe
            src="https://www.googletagmanager.com/ns.html?id=GTM-NXZMQSS"
            height="0"
            width="0"
            style="display: none; visibility: hidden"></iframe></noscript>
        <!-- End Google Tag Manager (noscript) -->
        <script>
          $(document).ready(function() {
            $('#a_resp').on('keyup', function() {
              let query = $(this).val();
              if (query.length > 0) {
                $.ajax({
                  url: 'db/search.php', // le fichier PHP qui traite la recherche
                  method: 'POST',
                  data: {
                    a_resp: query
                  },
                  success: function(data) {
                    $('#suggestions_a_resp').html(data);
                  }
                });
              } else {
                $('#suggestions_a_resp').empty();
              }
            });
            // Écoutez le clic sur un élément de la liste de suggestions
            $(document).on('click', '#suggestions_a_resp li', function() {
              $('#a_resp').val($(this).text());

              // Supposons que vos éléments <li> contiennent un attribut data-id avec l'ID
              let empId = $(this).data('id'); // Récupérez l'ID de l'élément
              $('#id_emp').val(empId); // Placez l'ID dans le champ id_emp

              $('#suggestions_a_resp').empty();
            });
          });
          $(document).ready(function() {
            $('#resp').on('keyup', function() {
              let query = $(this).val();
              if (query.length > 0) {
                $.ajax({
                  url: 'db/search.php', // le fichier PHP qui traite la recherche
                  method: 'POST',
                  data: {
                    resp: query
                  },
                  success: function(data) {
                    $('#suggestions_resp').html(data);
                  }
                });
              } else {
                $('#suggestions_resp').empty();
              }
            });

            // Écoutez le clic sur un élément de la liste de suggestions
            $(document).on('click', '#suggestions_resp li', function() {
              $('#resp').val($(this).text());

              // Supposons que vos éléments <li> contiennent un attribut data-id avec l'ID
              let empId = $(this).data('id'); // Récupérez l'ID de l'élément
              $('#id_emp').val(empId); // Placez l'ID dans le champ id_emp

              $('#suggestions_resp').empty();
            });
          });
          $(document).ready(function() {
            $('#option').on('keyup', function() {
              let query = $(this).val();
              if (query.length > 0) {
                $.ajax({
                  url: 'db/search.php', // le fichier PHP qui traite la recherche
                  method: 'POST',
                  data: {
                    search: query
                  },
                  success: function(data) {
                    $('#suggestions').html(data);
                  }
                });
              } else {
                $('#suggestions').empty();
              }
            });

            // Écoutez le clic sur un élément de la liste de suggestions
            $(document).on('click', 'li', function() {
              $('#option').val($(this).text());

              // Supposons que vos éléments <li> contiennent un attribut data-id avec l'ID
              let empId = $(this).data('id'); // Récupérez l'ID de l'élément
              $('#id_emp').val(empId); // Placez l'ID dans le champ id_emp

              $('#suggestions').empty();
            });
          });



          function enregistrer() {
            var id_membre = document.getElementById("id_emp").value;
            var droit_membre = document.getElementById("droit_membre").value;
            var input = document.getElementById("file-input");

            // Vérification si un fichier est sélectionné
            if (input.files.length === 0) {
              alert("Veuillez sélectionner une image.");
              return; // Arrêt de la fonction si aucun fichier n'est sélectionné
            }

            var file = input.files[0];
            var formData = new FormData();
            formData.append('image', file);
            formData.append('id_membre', id_membre);
            formData.append('droit_membre', droit_membre);

            var xhr = new XMLHttpRequest();
            xhr.open('POST', 'db/insertmembre.php', true); // Envoyer les données au fichier PHP
            xhr.onload = function() {
              if (xhr.status === 200) {
                if (xhr.responseText === "sucess") {
                  alert(xhr.responseText);
                  window.location.href = 'utilisateurs.php';
                } else {
                  alert(xhr.responseText);
                }
              }
            };

            xhr.send(formData);
          }

          function delete_user() {
            const id_membre = $('#id_emp').val();
            var data = {
              id_membre: id_membre
            };
            $.ajax({
              url: 'db/deleteuser.php',
              method: 'POST',
              data: data,
              success: function(response) {
                if (response.success) {
                  alert('Utilisateur  supprimé avec Succès !');
                  window.location.href = 'utilisateurs.php';
                } else if (response.false) {
                  alert('Aucun utilisateur trouvé !');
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

          function info(id_membre, nom_membre) {
            $('#nom_modal').text(nom_membre);
            $('#id_emp').val(id_membre);

          }

          function modif(id_membre, nom_membre, droit_membre, tel_user, mail) {
            $('#nom_modif').text(nom_membre);
            $('#id_modif').val(id_membre);
            $("#telephone").val(tel_user);
            $("#email2").val(mail);
          }

          function complete_donnee(id_membre, nom, prenom) {
            noms = nom + ' ' + prenom;
            $('#nom_comp').text(noms);
            $('#id_comp').val(id_membre);
          }

          function complete_prime(id_membre, nom, prenom) {
            noms = nom + ' ' + prenom;
            $('#nom_prime').text(noms);
            $('#id_prime').val(id_membre);
            $.ajax({
              url: 'db/verif.php',
              type: 'GET',
              data: {
                id_membre: id_membre
              },
              success: function(response) {
                console.log(response);
                $('#target-location').empty(); // Correction ici : ajout du $ pour jQuery

                const checkboxDiv = document.createElement('div');
                checkboxDiv.className = 'custom-control custom-checkbox mb-5';

                // Créer l'élément input checkbox
                const checkboxInput = document.createElement('input');
                checkboxInput.type = 'checkbox';
                checkboxInput.className = 'custom-control-input';
                checkboxInput.id = 'p6';
                if (response === '1') {
                  checkboxInput.checked = 1;
                } else {
                  checkboxInput.checked = 0;
                }

                checkboxInput.disabled = true;

                const checkboxLabel = document.createElement('label');
                checkboxLabel.className = 'custom-control-label';
                checkboxLabel.setAttribute('for', 'p6');
                checkboxLabel.innerText = 'Indemnité de non Logement';

                checkboxDiv.appendChild(checkboxInput);
                checkboxDiv.appendChild(checkboxLabel);

                const targetLocation = document.getElementById('target-location');
                targetLocation.appendChild(checkboxDiv);
              },
              error: function(xhr, status, error) {
                console.error('Erreur: ', error);
              }
            });


          }

          function save() {
            const id_modif = $('#id_modif').val();
            var tel = document.getElementById("telephone").value;
            var email = document.getElementById("email2").value;
            var droit = document.getElementById("droit_membre2").value;
            if (droit === "") {
              alert('Veuillez selectionner un d\'accès pour le personnel.');
              return;
            }


            // Vérification du format du téléphone camerounais
            var telRegex = /^(?:\+237|0)[6-7]\d{8}$/; // Format: +237XXXXXXXXXX ou 0XXXXXXXXXX
            if (!telRegex.test(tel)) {
              alert('Le numéro de téléphone doit respecter le format camerounais +237XXXXXXXXXX.');
              return;
            }


            var data = {
              id_membre: id_modif, // Assurez-vous que c'est bien id_modif
              tel: tel,
              email: email,
              droit: droit
            };

            $.ajax({
              url: 'db/updateuser.php',
              method: 'POST',
              data: data,
              success: function(response) {
                if (response.success) {
                  $('#success_modal').modal('show');
                  document.addEventListener('click', function() {
                    // Redirigez vers utilisateur.php
                    window.location.href = 'utilisateurs.php';
                  });
                } else if (response.false) {
                  alert('Aucun utilisateur trouvé !');
                } else {
                  // Sinon, affichez un message d'erreur
                  alert('Une erreur s\'est produite lors de l\'envoi des données.');
                }
              },
              error: function() {
                alert('Une erreur s\'est produite lors de la requête AJAX.');
              }
            });
          }

          function done() {
            window.location.href = 'utilisateurs.php';
          }
          $(document).ready(function() {
            $("#basic-datatables").DataTable({});

            $("#multi-filter-select,#multi-filter-select2").DataTable({
              pageLength: 5,
              initComplete: function() {
                var api = this.api(); // Référence à l'API DataTable

                // Définir les indices des colonnes à filtrer
                var columnIndicesToFilter = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20]; // Notez que l'index est basé sur zéro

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

          document.getElementById('showDropdown').addEventListener('click', function() {
            var dropdownMenu = document.getElementById("filter1");
            var table = document.getElementById("multi-filter-select2");
            var tableHeaders = table.querySelectorAll("thead th");

            if (dropdownMenu.style.display === "block") {
              dropdownMenu.style.display = "none";
              return;
            }
            const container = document.getElementById('container2');
            dropdownMenu.innerHTML = "";

            tableHeaders.forEach(function(header, index) {
              if (header.id !== 'action' && header.id !== 'nom') {
                var li = document.createElement("li");
                var checkbox = document.createElement("input");
                checkbox.type = "checkbox";
                checkbox.id = header.textContent.replace(/\s+/g, '');
                var isHidden = header.classList.contains('hidden-column');
                checkbox.checked = !isHidden;
                const dat = document.getElementById(header.id);

                checkbox.addEventListener('change', function() {


                  var columnIndex = index;
                  let allRows = [];
                  if ($.fn.DataTable.isDataTable(table)) { // Vérifie si DataTables est initialisé
                    allRows = $(table).DataTable().rows().nodes().toArray();
                  } else {
                    // Si DataTables n'est pas utilisé, sélectionner toutes les lignes
                    allRows = table.querySelectorAll("tbody tr, tfoot tr");
                  }


                  allRows.forEach(row => {
                    const cell = row.cells[columnIndex];
                    if (cell) {
                      if (checkbox.checked) {
                        cell.style.display = '';
                        cell.classList.remove('hidden-column');
                      } else {
                        cell.style.display = 'none';
                        cell.classList.add('hidden-column');
                      }
                    }
                  });

                  // Mettre à jour la classe hidden-column de l'en-tête
                  if (checkbox.checked) {
                    header.classList.remove('hidden-column');
                  } else {
                    header.classList.add('hidden-column');
                  }

                  // Mettre à jour les cellules du pied de tableau qui sont initialement hidden-column
                  const footerRows = table.querySelectorAll("tfoot tr");
                  footerRows.forEach(row => {
                    const cell = row.cells[columnIndex];
                    if (cell) {
                      if (checkbox.checked) {
                        cell.style.display = '';
                        cell.classList.remove('hidden-column');
                      } else {
                        cell.style.display = 'none';
                        cell.classList.add('hidden-column');
                      }
                    }
                  });

                });

                var label = document.createElement("label");
                label.htmlFor = checkbox.id;
                label.textContent = header.textContent;

                li.appendChild(checkbox);
                li.appendChild(label);
                dropdownMenu.appendChild(li);
              }
            });

            dropdownMenu.style.display = "block";
            dropdownMenu.style.overflowY = "auto";
            dropdownMenu.style.maxHeight = "300px";
            dropdownMenu.style.maxWidth = "300px";
          });



          function showDropdown3() {
            var dropdownMenu = document.getElementById("filter");
            var table = document.getElementById("multi-filter-select");
            var tableHeaders = table.querySelectorAll("thead th");
            var cell = document.querySelectorAll('td.hidden-cell'); // Sélectionner une cellule de la colonne cachée

            // Vérifier si le menu est déjà affiché
            if (dropdownMenu.style.display === "block") {
              dropdownMenu.style.display = "none";
              return;
            }
            // Effacer les éléments du menu précédent
            dropdownMenu.innerHTML = "";
            // Créer les éléments du menu
            tableHeaders.forEach(function(header, index) {
              if (header.id !== 'action' && header.id !== 'nom') {
                var li = document.createElement("li");
                var checkbox = document.createElement("input");
                checkbox.type = "checkbox";
                checkbox.id = header.textContent.replace(/\s+/g, ''); // Enlever les espaces pour l'ID
                // Vérifier si la colonne a la classe 'hidden-column'
                var isHidden = header.classList.contains('hidden-column');
                checkbox.checked = !isHidden; // Décocher si la colonne est masquée
                // Ajouter un événement pour gérer le changement d'état de la case à cocher
                checkbox.addEventListener('change', function() {
                  var columnIndex = index; // Récupérer l'index de la colonne
                  for (var row of table.rows) {
                    if (checkbox.checked) {
                      row.cells[columnIndex].style.display = ''; // Afficher la cellule
                    } else {
                      row.cells[columnIndex].style.display = 'none'; // Masquer la cellule

                    }
                  }
                  // Si la colonne était cachée et que l'utilisateur coche, on l'affiche
                  if (isHidden && checkbox.checked) {
                    header.classList.remove('hidden-column'); // Retirer la classe hidden-column
                    // Parcourir les lignes pour retirer la classe hidden-cell des cellules de cette colonne
                    for (var row of table.rows) {
                      if (row.cells[columnIndex].classList.contains('hidden-column')) {
                        row.cells[columnIndex].classList.remove('hidden-column'); // Retirer la classe hidden-cell
                      }
                    }
                  }
                });

                var label = document.createElement("label");
                label.htmlFor = checkbox.id;
                label.textContent = header.textContent;

                li.appendChild(checkbox);
                li.appendChild(label);
                dropdownMenu.appendChild(li);
              }
            });

            // Afficher le menu
            dropdownMenu.style.display = "block";
            dropdownMenu.style.position = "absolute"

            dropdownMenu.style.overflowY = "auto";
            dropdownMenu.style.maxHeight = "300px";
          }

          function voir_donnee(id_emp) {
            window.location.href = 'fiche_employe.php?id_emp=' + id_emp + '&nb=' + 0;

          }

          function type() {
            var type_per_sel = this.value; // Récupérer la valeur sélectionnée
            $("#numeros").empty(); // Effacer les options existantes
            $("#fonction").empty(); // Effacer les options existantes
            var id = document.getElementById("id_comp").value;

            if (type_per_sel == 'BU' || type_per_sel == 'SP' || type_per_sel == 'SER' || type_per_sel == 'SD' || type_per_sel == 'DIR' || type_per_sel == 'DA') {
              var xhr1 = new XMLHttpRequest();
              xhr1.open('POST', 'db/get_cellules.php', true);
              xhr1.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
              xhr1.onload = function() {
                if (xhr1.status === 200) {
                  document.getElementById("hide_fonction").classList.remove("section");
                  document.getElementById("hide_numeros").classList.add("section");
                  document.getElementById('numeros').innerHTML = xhr1.responseText;
                } else {
                  console.error('Une erreur s\'est produite lors de la récupération du type de personnel');
                }
              };
              xhr1.send('type_per_sel=' + type_per_sel + '&id=' + id);
            }
            if (type_per_sel == 'AP' || type_per_sel == 'IEA' || type_per_sel == 'CEA') {
              var xhr1 = new XMLHttpRequest();
              xhr1.open('POST', 'db/get_cellules.php', true);
              xhr1.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
              xhr1.onload = function() {
                if (xhr1.status === 200) {
                  document.getElementById("hide_fonction").classList.add("section");
                  document.getElementById("hide_numeros").classList.remove("section");
                  document.getElementById('numeros').innerHTML = xhr1.responseText;
                } else {
                  console.error('Une erreur s\'est produite lors de la récupération du type de personnel');
                }
              };
              xhr1.send('type_per_sel=' + type_per_sel + '&id=' + id);
            }
            if (type_per_sel == 'CT') {
              var xhr1 = new XMLHttpRequest();
              xhr1.open('POST', 'db/get_cellules.php', true);
              xhr1.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
              xhr1.onload = function() {
                if (xhr1.status === 200) {
                  document.getElementById("hide_fonction").classList.add("section");
                  document.getElementById("hide_numeros").classList.remove("section");
                  document.getElementById('numeros').innerHTML = xhr1.responseText;
                } else {
                  console.error('Une erreur s\'est produite lors de la récupération du type de personnel');
                }
              };
              xhr1.send('type_per_sel=' + type_per_sel + '&id=' + id);
            }
            if (type_per_sel == 'PA' || type_per_sel == 'DG') {
              var xhr2 = new XMLHttpRequest();
              xhr2.open('POST', 'db/get_cellules.php', true);
              xhr2.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
              xhr2.onload = function() {
                if (xhr2.status === 200) {
                  document.getElementById("hide_fonction").classList.add("section");
                  document.getElementById("hide_numeros").classList.add("section");
                } else {
                  console.error('Une erreur s\'est produite lors de la récupération du type de personnel');
                }
              };
              xhr2.send('type_per_sel=' + type_per_sel + '&id=' + id);
            }
          }

          function save_prime() {
            var id_membre = document.getElementById("id_prime").value;
            var data = {
              id_membre: id_membre
            };
            $('input[type="checkbox"]').each(function() {
              data[$(this).attr('id')] = $(this).is(':checked') ? 1 : 0;
            });

            swal({
              title: 'Êtes-vous sûr de la selection ?',
              text: "Bien vouloir vous en assurrer !",
              type: 'warning',
              showCancelButton: true,
              confirmButtonText: 'Oui !',
              cancelButtonText: 'Non !',
              confirmButtonClass: 'btn btn-success margin-5',
              cancelButtonClass: 'btn btn-danger margin-5',
              buttonsStyling: false
            }).then((result) => {
              if (result.value) {
                $.ajax({
                  url: 'db/save_prime.php', // Remplacez par l'URL de votre script de traitement
                  method: 'POST',
                  data: data,
                  success: function(response) {
                    console.log(response); // Affiche la réponse du serveur
                    if (response === "success") {
                      success2();
                      document.addEventListener('click', function() {
                        window.location.href = 'employes.php'

                      });
                    }
                  },
                  error: function() {
                    console.error('Erreur lors de l\'envoi des données.');
                  }
                });
              }
            });
          }

          function save_type() {
            var id_comp = document.getElementById("id_comp").value;
            var type = document.getElementById("type_per").value;
            var syndicat = document.getElementById("syndicat").value;
            if (syndicat === "") {
              alert("Bien vouloir choisir une affilaition");
              return;
            }
            var data = {
              id_comp: id_comp,
              type: type
            };


            swal({
              title: 'Êtes-vous sûr de la selection ?',
              text: "Bien vouloir vous en assurrer !",
              type: 'warning',
              showCancelButton: true,
              confirmButtonText: 'Oui !',
              cancelButtonText: 'Non !',
              confirmButtonClass: 'btn btn-success margin-5',
              cancelButtonClass: 'btn btn-danger margin-5',
              buttonsStyling: false
            }).then((result) => {
              if (result.value) {
                $.ajax({
                  url: 'db/save_prime.php', // Remplacez par l'URL de votre script de traitement
                  method: 'POST',
                  data: data,
                  success: function(response) {
                    console.log(response);
                    if (response === "success") {
                      success2();
                      document.addEventListener('click', function() {
                        window.location.href = 'employes.php'

                      });
                    }

                  },
                  error: function() {
                    console.error('Erreur lors de l\'envoi des données.');
                  }
                });
              }
            });
          }

          function success2() {
            swal({
              title: 'Ajout Reuissie!',
              text: '',
              type: 'success',
              showCancelButton: false,
              confirmButtonClass: 'btn btn-success',
            })
          };

          function success(nom) {
            swal({
              title: 'Reussie!',
              text: nom,
              type: 'success',
              showCancelButton: false,
              confirmButtonClass: 'btn btn-success',

            })
          };

          function success3(nom) {
            swal({
              title: 'Reussie!',
              text: 'Photo de M./Mlle/Mme :' + nom + ' mis à jour avec succès',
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


          $("#download-pdf").click(function() {
             var titre = document.getElementById("titre_doc").value;
            var colonnesVisibles = [];
            var footerValues = {};
            var columnIndicesToFilter = [1, 2];

            $("#multi-filter-select2 thead th:not(.hidden-column) ").each(function(index) {
              var header = this;

              if (header.id !== 'action' && header.id !== 'photo' ) {
                colonnesVisibles.push($(this).attr('id'));
              }
            });

            $("#multi-filter-select2 tfoot th:not(.hidden-column) select").each(function() {
              var selectedValue = $(this).val();
              var columnID = $(this).closest('th').attr('id');
              footerValues[columnID] = selectedValue;
            });

            var searchValue = $('input[type="search"]').val();
            var url = 'db/tableauPdf.php?searchValue=' + encodeURIComponent(searchValue); // Encodage sécurisé

            $.ajax({
              type: 'POST',
              url: url,
              data: {
                colonnes: colonnesVisibles,
                titre:titre,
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
          $("#download-pdf_2").click(function() {
            var colonnesVisibles = [];
            var footerValues = {};
            var columnIndicesToFilter = [1, 2];

            $("#multi-filter-select thead th:not(.hidden-column)").each(function(index) {
              var header = this;

              if (header.id !== 'action' && header.id !== 'photo' && !columnIndicesToFilter.includes(index)) {
                colonnesVisibles.push($(this).attr('id'));
              }
            });

            $("#multi-filter-select tfoot th:not(.hidden-column) select").each(function() {
              var selectedValue = $(this).val();
              var columnID = $(this).closest('th').attr('id');
              footerValues[columnID] = selectedValue;
            });

            var searchValue = $('input[type="search"]').val();
            var url = 'db/tableauPrimes.php?searchValue=' + encodeURIComponent(searchValue); // Encodage sécurisé

            $.ajax({
              type: 'POST',
              url: url,
              data: {
                colonnes: colonnesVisibles,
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
          });

          $("#download-print").click(function() {
            var titre = document.getElementById("titre").value;
            var colonnesVisibles = [];
            var footerValues = {};
            var columnIndicesToFilter = [1, 2];

            $("#multi-filter-select2 thead th:not(.hidden-column)").each(function(index) {
              var header = this;

              if (header.id !== 'action' && header.id !== 'photo' && !columnIndicesToFilter.includes(index)) {
                colonnesVisibles.push($(this).attr('id'));
              }
            });

            $("#multi-filter-select2 tfoot th:not(.hidden-column) select").each(function() {
              var selectedValue = $(this).val();
              var columnID = $(this).closest('th').attr('id');
              footerValues[columnID] = selectedValue;
            });

            var searchValue = $('input[type="search"]').val();
            var url = 'db/tableauPdf.php?searchValue=' + encodeURIComponent(searchValue); // Encodage sécurisé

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
                link.target = '_blank'; // Ouvrir dans un nouvel onglet
                var newWindow = window.open(link.href);
                setTimeout(function() {
                  newWindow.print();
                }, 1000); // Vous pouvez ajuster ce délai si nécessaire

                // Optionnel : libérer l'URL de l'objet après utilisation
                setTimeout(function() {
                  window.URL.revokeObjectURL(link.href);
                }, 100); // Temps d'attente avant de libérer l'URL
              },
              error: function(xhr) { // Changement de 'blob' à 'xhr' pour la gestion des erreurs
                console.log(xhr);
              }
            });
          });
          $("#download-print_2").click(function() {
            var colonnesVisibles = [];
            var footerValues = {};
            var columnIndicesToFilter = [1, 2];

            $("#multi-filter-select thead th:not(.hidden-column)").each(function(index) {
              var header = this;

              if (header.id !== 'action' && header.id !== 'photo' && !columnIndicesToFilter.includes(index)) {
                colonnesVisibles.push($(this).attr('id'));
              }
            });

            $("#multi-filter-select tfoot th:not(.hidden-column) select").each(function() {
              var selectedValue = $(this).val();
              var columnID = $(this).closest('th').attr('id');
              footerValues[columnID] = selectedValue;
            });

            var searchValue = $('input[type="search"]').val();
            var url = 'db/tableauPrimes.php?searchValue=' + encodeURIComponent(searchValue); // Encodage sécurisé

            $.ajax({
              type: 'POST',
              url: url,
              data: {
                colonnes: colonnesVisibles,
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
                link.target = '_blank'; // Ouvrir dans un nouvel onglet

                // Ouvrir le document et imprimer automatiquement
                var newWindow = window.open(link.href);

                // Utiliser un délai pour s'assurer que le PDF est chargé avant d'appeler la méthode d'impression
                setTimeout(function() {
                  newWindow.print();
                }, 1000); // Vous pouvez ajuster ce délai si nécessaire

                // Optionnel : libérer l'URL de l'objet après utilisation
                setTimeout(function() {
                  window.URL.revokeObjectURL(link.href);
                }, 100); // Temps d'attente avant de libérer l'URL
              },
              error: function(xhr) { // Changement de 'blob' à 'xhr' pour la gestion des erreurs
                console.log(xhr);
              }
            });
          });
          $("#excel").click(function() {
            var colonnesVisibles = [];
            var footerValues = {};
            var searchValues = {};
            var columnIndicesToFilter = [1, 2];

            $("#multi-filter-select2 thead th:not(.hidden-column)").each(function(index) {
              var header = this;

              if (header.id !== 'action' && header.id !== 'photo' && !columnIndicesToFilter.includes(index)) {
                colonnesVisibles.push($(this).attr('id'));
              }
            });
            $("#multi-filter-select2 tfoot th:not(.hidden-column) select").each(function() {
              var selectedValue = $(this).val();
              var columnID = $(this).closest('th').attr('id');
              footerValues[columnID] = selectedValue;
            });

            var table = $('#multi-filter-select2').DataTable();
            var searchValue = $('input[type="search"]').val();
            var url = 'PHPSpreadsheet/excel.php?searchValue=' + encodeURIComponent(searchValue);
            $.ajax({
              type: 'POST',
              url: url,
              data: {
                colonnes: colonnesVisibles,
                footerSelections: footerValues,

              },

              success: function(response) {
                // Supprimer le mot "success" du début de la réponse
                var jsonResponse = response.replace(/^success/, '').trim();

                // Analyser la réponse JSON
                var data = JSON.parse(jsonResponse);

                // Créer un élément <a> et définir son attribut href
                var link = document.createElement("a");
                link.href = data.nom; // Assurez-vous que 'data.nom' contient une URL valide
                link.download = ''; // Optionnel : spécifie que le lien est pour télécharger un fichier

                // Ajouter le lien au document
                document.body.appendChild(link);

                // Simuler un clic sur le lien
                link.click();

                // Retirer le lien du document
                document.body.removeChild(link);
              },
              error: function() {
                // Gérer l'erreur ici si nécessaire
              }
            });
          });
          $("#excel_2").click(function() {
            var colonnesVisibles = [];
            var footerValues = {};
            var searchValues = {};
            var columnIndicesToFilter = [1, 2];

            $("#multi-filter-select thead th:not(.hidden-column)").each(function(index) {
              var header = this;

              if (header.id !== 'action' && header.id !== 'photo' && !columnIndicesToFilter.includes(index)) {
                colonnesVisibles.push($(this).attr('id'));
              }
            });
            $("#multi-filter-select tfoot th:not(.hidden-column) select").each(function() {
              var selectedValue = $(this).val();
              var columnID = $(this).closest('th').attr('id');
              footerValues[columnID] = selectedValue;
            });

            var table = $('#multi-filter-select').DataTable();
            var searchValue = $('input[type="search"]').val();
            var url = 'PHPSpreadsheet/excel.php?searchValue=' + encodeURIComponent(searchValue) + '&primes=' + 2; // Encodage 
            $.ajax({
              type: 'POST',
              url: url,
              data: {
                colonnes: colonnesVisibles,
                footerSelections: footerValues,

              },

              success: function(response) {

              },
              error: function() {
                // Gérer l'erreur ici si nécessaire
              }
            });
          });




          $("#download-excel2").click(function() {
            $('<table>').append($(table.table().header()).clone()).append($(".multi-filter-select2").DataTable().$('tr').clone()).table2excel({
              exclude: ".noExl",
              sheetName: 'Less Attendance Report',
              filename: "Less-Attendance-Report-" + new Date().toISOString().replace(/[\-\:\.]/g, ""),
              fileext: ".xls",
              exclude_img: true,
              exclude_links: true,
              exclude_inputs: true,
              preserveColors: false
            });
          });
          $("#excel2").click(function() {
            var table = $('#multi-filter-select2').DataTable(); // Remplacez '#example' par l'ID de votre table

            table.on('search.dt', function(e, settings) {
              console.log('Valeur de recherche :', settings.oPreviousSearch.sSearch);
            });

          });
          $("#excel3").click(function() {
            var table = $('#multi-filter-select2').DataTable();
            var searchValue = $('input[type="search"]').val(); //Sélectionne l'input de recherche
            console.log('Valeur de recherche :', searchValue);

          });
          document.getElementById("suivant1").addEventListener("click", function() {

            document.getElementById('v-pills-recru-tab').click();

          });
          document.getElementById("precedent1").addEventListener("click", function() {

            document.getElementById('v-pills-recru-tab').click();

          });
          document.getElementById("precedent0").addEventListener("click", function() {

            document.getElementById('v-pills-inforamtion-tab').click();

          });
          document.getElementById("suivant2").addEventListener("click", function() {

            document.getElementById('v-pills-profile-tab').click();

          });


          function capitalizeFirstLetterOfEachWord(str) {
            return str.split(' ').map(word => {
              return word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
            }).join(' ');
          }

          function ajouter() {


            var marq = document.getElementById("marq").value;
            var type_engin = document.getElementById("type_engin").value;
            var sn = document.getElementById("sn").value;
            var im = document.getElementById("im").value;
            var annee_ser = document.getElementById("annee_ser").value;
            var source_ener = document.getElementById("source_ener").value;
            var cat_assur = document.getElementById("cat_assur").value;
            var puiss_ad = document.getElementById("puiss_ad").value;
            var poids_engin = document.getElementById("poids_engin").value;
            var cylin = document.getElementById("cylin").value;
            var n_parc = document.getElementById("n_parc").value;
            var val_grise = document.getElementById("val_grise").value;
            var debut_vidange = document.getElementById("debut_vidange").value;
            var aff_engin = document.getElementById("aff_engin").value;
            var resp = document.getElementById("resp").value;
            var a_resp = document.getElementById("a_resp").value;
            var debut_ass = document.getElementById("debut_ass").value;
            var fin_ass = document.getElementById("fin_ass").value;
            var d_tech = document.getElementById("d_tech").value;
            var f_tech = document.getElementById("f_tech").value;
            var d_vidange = document.getElementById("d_vidange").value;
            var f_vidange = document.getElementById("f_vidange").value;
            var niv_cab = document.getElementById("niv_cab").value;
            var c_reser = document.getElementById("c_reser").value;
            var date_aff_engin = document.getElementById("date_aff_engin").value;
            var date_aff_resp = document.getElementById("date_aff_resp").value;
            var date_aff_a_resp = document.getElementById("date_aff_a_resp").value;
            var d_niv_cab = document.getElementById("d_niv_cab").value;
            var type_cab = document.getElementById("type_cab").value;
            var c_reser = document.getElementById("c_reser").value;
            var mod = document.getElementById("mod").value;
            var nb_place = document.getElementById("nb_place").value;
            var etat_engin = document.getElementById("etat_engin").value;
            var km = document.getElementById("km").value;
            var date_km = document.getElementById("date_km").value;
            var text_ajout = 'un engin de marque' + ' ' + marq + ' ' + 'et de modèle' + ' ' + mod + ' a été enregistré avec succes';
            if (marq == "") {
              alert("Veuillez saisir la marque de l'engin ");
              return;
            }

            if (type_engin == "") {
              alert("Veuillez choisir le type d'engin  ");
              return;
            }
            if (sn == "") {
              alert("Veuillez saisir le numéros de châssis de l'engin");
              return;
            }
            if (mod == "") {
              alert("Veuillez saisir un modèle de l'engin ");
              return;
            }
            if (source_ener == "") {
              alert("Veuillez saisir la source d'energie de l'engin ");
              return;
            }
            if (puiss_ad == "") {
              alert("Veuillez saisir la puissance Administrative de l'engin ");
              return;
            }
            if (nb_place == "") {
              alert("Veuillez saisir le nombre de place assise de l'engin ");
              return;
            }
            if (c_reser == "") {
              alert("Veuillez saisir la capacité du reservoir de l'engin ");
              return;
            }
            if (n_parc == "") {
              alert("Veuillez saisir le numéros parc de l'engin ");
              return;
            }
            if (type_cab == "") {
              alert("Veuillez selectionner le type de carburant ");
              return;
            }
            if (etat_engin == "") {
              alert("Veuillez selectionner l'etat de l'engin ");
              return;
            }
            if (km == "") {
              alert("Veuillez entrer le kilometrage actuel de l'engin ");
              return;
            }
            if (date_km == "") {
              alert("Veuillez entrer la date de prise du kilometrage de l'engin ");
              return;
            }


            var data = {
              marq: marq,
              type_engin: type_engin,
              sn: sn,
              im: im,
              annee_ser: annee_ser,
              source_ener: source_ener,
              cat_assur: cat_assur,
              puiss_ad: puiss_ad,
              nb_place: nb_place,
              poids_engin: poids_engin,
              cylin: cylin,
              n_parc: n_parc,
              val_grise: val_grise,
              debut_vidange: debut_vidange,
              aff_engin: aff_engin,
              resp: resp,
              a_resp: a_resp,
              debut_ass: debut_ass,
              fin_ass: fin_ass,
              d_tech: d_tech,
              f_tech: f_tech,
              d_vidange: d_vidange,
              f_vidange: f_vidange,
              niv_cab: niv_cab,
              c_reser: c_reser,
              date_aff_engin: date_aff_engin,
              date_aff_resp: date_aff_resp,
              date_aff_a_resp: date_aff_a_resp,
              d_niv_cab: d_niv_cab,
              type_cab: type_cab,
              c_reser: c_reser,
              mod: mod,
              etat_engin: etat_engin,
              km: km,
              date_km: date_km
            };



            $.ajax({
              url: 'db/valider_ajout.php',
              method: 'POST',
              data: data,
              success: function(response) {
                // Vérifiez si la réponse du serveur est valide
                if (response === "success") {
                  // Affichez un message de succès
                  success(text_ajout);
                  // Rechargez la page actuelle
                  document.addEventListener('click', function() {
                    window.location.href = 'engins.php'
                  });

                } else if (response === "déjà") {
                  alert('le code saisi pour cet l\'engin existe déjà.');
                } else {
                  // Affichez un message d'erreur si la requête a échoué
                  alert('Erreur lors de l\'ajout de l\'engin.');
                }
              },
              error: function() {
                alert('Erreur lors de la récupération des données.');
              }
            });
          }

          function fillDepartements(region) {
            var selectDepartements = $("#departement_resi1");
            selectDepartements.empty(); // Effacer les options existantes
            selectDepartements.append("<option value=''>Veuillez selectionné un département</option>");
            if (regionsData.hasOwnProperty(region)) {
              var departements = regionsData[region];
              for (var departement in departements) {
                selectDepartements.append("<option value='" + departement + "'>" + departement + "</option>");
              }
            }
          }

          // Fonction pour remplir la liste des arrondissements
          function fillArrondissements(departement) {
            var selectArrondissements = $("#arrond1");
            selectArrondissements.empty(); // Effacer les options existantes
            selectArrondissements.append("<option value=''>Veuillez selectionné un arrondissement</option>");
            var region = $("#region_resi1").val();
            if (regionsData.hasOwnProperty(region) && regionsData[region].hasOwnProperty(departement)) {
              var arrondissements = regionsData[region][departement];
              for (var arrondissement in arrondissements) {
                selectArrondissements.append("<option value='" + arrondissements[arrondissement] + "'>" + arrondissements[arrondissement] + "</option>");
              }
            }
          }

          // Gestion des changements de sélection pour les régions
          $(document).ready(function() {
            $("#region_resi1").change(function() {
              var region = $(this).val();
              fillDepartements(region);
              fillArrondissements(""); // Réinitialiser les arrondissements
            });

            // Gestion des changements de sélection pour les départements
            $("#departement_resi1").change(function() {
              var departement = $(this).val();
              fillArrondissements(departement);
            });
          });

          function changeFunc2() {
            var type_recru = document.getElementById("type_recru").value;
            console.log(type_recru);
            if (type_recru == 'CDI' || type_recru == 'DTC') {
              document.getElementById("hide_date_f").classList.add("section");

            } else if (type_recru == 'CEE') {

              document.getElementById("hide_date_f").classList.remove("section");

            }
          }


          function modifiePhoto(id_membre) {

            var input = document.createElement('input');
            input.type = 'file';
            input.accept = "image/png, image/jpeg, image/jpg";
            input.style.display = 'none'; // Assurez-vous qu'il est masqué

            // Sélection de la photo
            input.onchange = function(e) {
              var file = e.target.files[0];
              var formData = new FormData();
              formData.append('image', file);
              formData.append('id_membre', id_membre);

              // Envoi du chemin par Ajax
              var xhr = new XMLHttpRequest();
              xhr.open('POST', 'update_employee_data.php?id_membre=' + id_membre, true);
              xhr.onload = function() {
                if (xhr.status === 200) {
                  if (JSON.parse(xhr.responseText).success) {
                    success2();
                    document.addEventListener('click', function() {
                      window.location.href = 'employes.php'

                    });

                  } else if (JSON.parse(xhr.responseText).echec) {
                    alert(JSON.parse(xhr.responseText).message); // Affiche tous les messages d'erreur séparés par une nouvelle ligne
                  } else {
                    // Gérer les autres réponses
                    alert(xhr.responseText);
                  }
                } else {
                  // Gérer les erreurs
                  console.error('Une erreur s\'est produite lors de l\'envoi de la photo');
                }
              };
              xhr.send(formData);
            };

            input.click();
          }

          function showDropdown2() {
            var dropdownMenu = document.getElementById("filter2");
            var table = document.getElementById("multi-filter-select2");
            var tableHeaders = table.querySelectorAll("thead th");
            var cell = document.querySelectorAll('td.hidden-cell');

            if (dropdownMenu.style.display === "block") {
              dropdownMenu.style.display = "none";
              return;
            }

            dropdownMenu.style.display = "block";
            dropdownMenu.style.maxHeight = "300px";
            dropdownMenu.style.minHeight = "200px";
            dropdownMenu.style.maxWidth = "150px";


            dropdownMenu.innerHTML = `
<div class="row">
    <div class="col-md-12">
        <div class="form-group2">
            <div class="custom-control custom-radio">
                <input type="radio" class="custom-control-input" id="customRadio1" name="customRadio" />
                <label class="custom-control-label" for="customRadio1">Moins</label>
            </div>
            <div class="custom-control custom-radio">
                <input type="radio" class="custom-control-input" id="customRadio2" name="customRadio" />
                <label class="custom-control-label" for="customRadio2">Plus</label>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-10">
        <div class="form-group">
            <input type="text" class="form-control" required="true" name="filtre_age" id="filtre_age">
        </div>
    </div>
</div>
     <button type="button"  onclick="filterTable()" class="btn btn-primary mb-2">Ajouter</button>
    `;
          }

          $(document).ready(function() {
            $('#poste_p').on('keyup', function() {
              let query = $(this).val();
              if (query.length > 0) {
                $.ajax({
                  url: 'db/search.php', // le fichier PHP qui traite la recherche
                  method: 'POST',
                  data: {
                    poste_c: query
                  },
                  success: function(data) {
                    $('#suggestions2').html(data);
                  }
                });
              } else {
                $('#suggestions2').empty();
              }
            });
            $(document).on('click', '#suggestions2 li', function() {
              $('#poste_p').val($(this).text());
              let empId = $(this).data('id');
              $('#id_emp').val(empId); // Placez l'ID dans le champ id_emp

              $('#suggestions2').empty();
            });
          });
          var allRows = []; // Tableau pour stocker toutes les lignes

          // Fonction pour initialiser le tableau et stocker toutes les lignes
          function initializeTable() {
            var table = document.getElementById("multi-filter-select2");
            var rows = table.querySelectorAll('tr');

            // Stocker toutes les lignes dans allRows
            rows.forEach(function(row) {
              allRows.push(row);
            });
          }

          function filterTable() {
            var ageInput = document.getElementById("filtre_age").value;
            var radio1 = document.getElementById("customRadio1").checked;
            var radio2 = document.getElementById("customRadio2").checked;
            var table = document.getElementById("multi-filter-select2");
            var rows = table.querySelectorAll('tr'); // Récupérer toutes les lignes

            if (isNaN(ageInput) || ageInput === "") {
              alert("Veuillez saisir un âge valide.");
              return;
            }

            if (!radio1 && !radio2) {
              alert("Veuillez cochez un bouton");
              return;
            }

            var age = parseInt(ageInput);

            // Réinitialiser l'affichage du tableau
            allRows.forEach(function(row, i) {
              var cells = row.querySelectorAll('td');

              if (cells.length > 8) {
                var dateNaissance = new Date(cells[8].innerText);
                var currentDate = new Date();
                var currentAge = currentDate.getFullYear() - dateNaissance.getFullYear();
                var monthDiff = currentDate.getMonth() - dateNaissance.getMonth();

                if (monthDiff < 0 || (monthDiff === 0 && currentDate.getDate() < dateNaissance.getDate())) {
                  currentAge--;
                }

                // Vérification des radio buttons
                var radio1 = document.getElementById("customRadio1").checked; // Moins de
                var radio2 = document.getElementById("customRadio2").checked; // Plus

                // Afficher ou cacher la ligne selon le filtrage
                if ((radio1 && currentAge < age) || (radio2 && currentAge >= age)) {
                  row.classList.remove('hidden');
                } else {
                  row.classList.add('hidden');
                }
              }
            });
          }


          // Initialiser le tableau lorsque la page est chargée
          document.addEventListener("DOMContentLoaded", function() {
            initializeTable();

            // Ajouter des gestionnaires d'événements pour le changement d'input et de
            document.querySelectorAll('input[name="customRadio"]').forEach(function(radio) {
              radio.addEventListener("change", filterTable);
            });
          });

          function delete_demande_prime(id, nom, prenom) {

            swal({
              title: 'Êtes-vous sûr de vouloir cet enregistrement ?',
              text: "Suppression de " + nom + " " + prenom,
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
                  url: 'db/delete_for.php',
                  method: 'POST',
                  data: {
                    id_del_p: id
                  },
                  success: function(response) {
                    if (response.success) {
                      success(response.message);
                      document.addEventListener('click', function() {
                        window.location.href = 'employes.php';
                      });
                    } else if (response.false) {
                      alert(response.message);
                    } else if (response.echec) {
                      alert(response.message);
                    }
                  },
                  error: function() {
                    console.error('Erreur lors de la suppression.');
                  }
                });
              }
            });
          }
        </script>
        </body>

</html>