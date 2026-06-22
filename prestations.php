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
                <h4>Demandes de prestation</h4>
              </div>
              <nav aria-label="breadcrumb" role="navigation">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item">
                    <a href="accueil.php">Accueil</a>
                  </li>
                  <li class="breadcrumb-item active" aria-current="page">
                    Demandes de prestation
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
                    <a class="nav-link active" data-toggle="tab" href="#affecte" role="tab">Non traités</a>
                  </li>
                  <?php
                  if ($_SESSION['droit_membre'] === 'DAAF' || $_SESSION['droit_membre'] === 'SDRH' || $_SESSION['droit_membre'] === 'SDS' || $_SESSION['droit_membre'] === 'DEXVAL') {
                  ?>
                    <li class="nav-item">
                      <a class="nav-link" data-toggle="tab" href="#non_affecte" role="tab">En cours de traitements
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
                    <li class="nav-item">
                      <a class="nav-link " data-toggle="tab" href="#demande_traite" role="tab">traités</a>
                    </li>
                  <?php  } ?>

                  <?php
                  if ($_SESSION['droit_membre'] === 'DAAF' || $_SESSION['droit_membre'] === 'SDRH' || $_SESSION['droit_membre'] === 'SDS'|| $_SESSION['droit_membre'] === 'DEXVAL') {
                  ?>
                    <div class="ml-auto align-items-center "> <!-- Ceci pousse le bouton à droite -->
                      <div class="form-group">
                        <a href="#" class="btn btn-primary btn-sm scroll-click" rel="content-y" data-toggle="modal" data-target="#postulerModal" role="button">
                          <i class="fi-plus text-white-100"></i> Nouvelle demande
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
                          <h5 class="text-blue h5 mb-20">Liste des demandes</h5>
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
                                <th id="nom_client">Nom du client </th>
                                <th id="fonc_client">fonction client</th>
                                <th id="ent_client">entreprise</th>
                                <th id="tel_client">téléphone</th>
                                <th class="hidden-column" id="rccm_client">RCCM</th>
                                <th class="hidden-column" id="niu_client">NIU</th>
                                <th id="email_client" class="hidden-column">Email</th>
                                <th id="region_client" class="hidden-column">Region client</th>
                                <th id="dep_client" class="hidden-column">Département client</th>
                                <th id="arrond_client" class="hidden-column">arrondissement client</th>
                                <th id="quartier_client" class="hidden-column">quartier client</th>
                                <th id="obj_presta">Objet prestation</th>
                                <th id="date_depot_presta" class="hidden-column">date de depôt</th>
                                <th id="presta_1">Prestations</th>
                                <th id="region_presta">Region de Prestation</th>
                                <th id="dep_presta">dep. prestation</th>
                                <th id="arrond_presta">Arrond. Prestation</th>
                                <th id="quartier_presta">quartier. Prestation</th>
                                <th id="struct">service</th>
                                <th id="sup_presta">superficie</th>
                                <th id="inst_dg">Instruction DG</th>
                                <th id="date_trans" class="hidden-column">date trans.</th>
                                <th id="distance_presta" class="hidden-column">distance</th>
                                <th id="action">Action</th>
                              </tr>
                            </thead>
                            <tfoot>
                              <tr>

                                <th id="nom_client"> </th>
                                <th id="fonc_client"></th>
                                <th id="ent_client"></th>
                                <th id="tel_client"></th>
                                <th class="hidden-column" id="rccm_client"></th>
                                <th class="hidden-column" id="niu_client"></th>
                                <th id="email_client" class="hidden-column"></th>
                                <th id="region_client" class="hidden-column"></th>
                                <th id="dep_client" class="hidden-column"></th>
                                <th id="arrond_client" class="hidden-column"></th>
                                <th id="quartier_client" class="hidden-column"></th>
                                <th id="obj_presta"></th>
                                <th id="date_depot_presta" class="hidden-column"></th>
                                <th id="presta_1"></th>
                                <th id="region_presta"></th>
                                <th id="dep_presta"></th>
                                <th id="arrond_presta"></th>
                                <th id="quartier_presta"></th>
                                <th id="struct"></th>
                                <th id="sup_presta"></th>
                                <th id="inst_dg"></th>
                                <th id="date_trans" class="hidden-column"></th>
                                <th id="distance_presta" class="hidden-column"></th>
                                <th id="action"></th>
                              </tr>
                            </tfoot>
                            <tbody>
                              <?php
                              // Supposons que $post contienne les prestations
                                      $prestations = [];
                                      $idprestations = [];
                              $result_emp = mysqli_query($bri_mysqli, "SELECT * FROM demande_presta ");
                              while ($post = mysqli_fetch_object($result_emp)) { 
                                
                                ?>
                              
                                <tr>
                                  <td><?php echo $post->civ . ' ' . $post->nom_client . ' ' . $post->prenom_client; ?></td>
                                  <td><?php echo $post->fonc_client; ?></td>
                                  <td><?php echo $post->ent_client; ?></td>
                                  <td><?php echo $post->tel_client; ?></td>
                                  <td class="hidden-column"><?php echo $post->rccm_client; ?></td>
                                  <td class="hidden-column"><?php echo $post->niu_client; ?></td>
                                  <td class="hidden-column"><?php echo $post->email_client; ?></td>
                                  <td class="hidden-column"><?php echo $post->region_client; ?></td>
                                  <td class="hidden-column"><?php echo $post->dep_client; ?></td>
                                  <td class="hidden-column"><?php echo $post->arrond_client; ?></td>
                                  <td class="hidden-column"><?php echo $post->quartier_client; ?></td>
                                  <td><?php echo $post->obj_presta; ?></td>
                                  <td class="hidden-column"><?php echo $post->date_depot_presta; ?></td>
                                  <td><?php
                                    
                          
                                      if ($post->presta_1 != '') {
                                        $prestations[] = $post->presta_1;
                                   
                                      }
                                      if ($post->presta_2 != '' ) {
                                        $prestations[] = $post->presta_2;
                                      
                                      }
                                      if ($post->presta_3 != '' ) {
                                        $prestations[] = $post->presta_3;
                                      }
                                      if ($post->presta_4 != '' ) {
                                        $prestations[] = $post->presta_4;
                                      }
                                      // Ensuite, vous pouvez afficher toutes les prestations séparées par '; '
                                      if (!empty($prestations)) {
                                        echo implode('; ', $prestations);
                                      }
                                      ?></td>
                                  <td><?php echo $post->region_presta; ?></td>
                                  <td><?php echo $post->dep_presta; ?></td>
                                  <td><?php echo $post->arrond_presta; ?></td>
                                  <td><?php echo $post->quartier_presta; ?></td>
                                  <td><?php echo $post->struct; ?></td>
                                  <td><?php echo $post->sup_presta; ?></td>
                                  <td><?php echo $post->inst_dg; ?></td>
                                  <td class="hidden-column"><?php echo $post->date_trans; ?></td>
                                  <td class="hidden-column"><?php echo $post->distance_presta; ?></td>
                                  <td style="justify-content: center; text-align: center; ">
                                    <button onclick="voir_donnee('<?php echo $post->id_demande_presta; ?>');" type="button" style="float: none; background: none; border: none; padding: 0; "><i class="fa fa-eye" aria-hidden="true"></i></button>
                                    <?php
                                    if ($_SESSION['droit_membre'] === 'DAAF' || $_SESSION['droit_membre'] === 'SDRH' || $_SESSION['droit_membre'] === 'SDS'|| $_SESSION['droit_membre'] === 'DEXVAL') {
                                    ?>
                                      <button onclick="delete_demande('<?php echo $post->id_demande_presta; ?>','<?php echo htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $post->obj_presta)); ?>');" type="button" style="float: none; background: none; border: none; padding: 0; margin: 2px;"><i class=" fa fa-trash-o" aria-hidden="true"></i></button>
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
                  <div class="col-md-8">
                    <div class="form-group">
                      <label for="lieu_naiss" class="visually-show">Ajouter un titre au document à télécharger :</label>
                      <input type="text" class="form-control" required="true" name="civilite" id="civilite">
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
                <h5 class="modal-title h4" id="exampleModalLgLabel" style="color: white;">Ajout d'une nouvelle demande de prestation</h5>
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
                      aria-selected="true"> Coordonnées clients</a>
                  </li>
                  <li class="nav-item">
                    <a
                      id="v-pills-recru-tab"
                      class="nav-link"
                      data-toggle="tab"
                      href="#d_recru"
                      role="tab"
                      aria-selected="false">informations sur la prestation</a>
                  </li>
                  <li class="nav-item">
                    <a
                      id="v-pills-profile-tab"
                      class="nav-link"
                      data-toggle="tab"
                      href="#profile2"
                      role="tab"
                      aria-selected="false">Structure de Rattachement</a>
                  </li>
                </ul>
                <div class="tab-content">
                  <div
                    class="tab-pane fade show active"
                    id="home2"
                    role="tabpanel">
                    <div class="pd-20">
                      <div class="row">
                        <div class="col-md-4 col-md-offset-1">
                          <div class="form-group">
                            <label class="control-label">Civilités /</i></label>
                            <select class="form-control" id="civ_c" name="civ_c">
                              <option value="">........</option>
                              <?php
                              include_once('db/conn.php');
                              $resul_direction = mysqli_query($bri_mysqli, "SELECT * FROM civilite");
                              while ($row = mysqli_fetch_assoc($resul_direction)) {
                                echo "<option value='" . $row["sigle"] . "'>" . $row["titre"] . "</option>";
                              }
                              ?>

                            </select>

                          </div>
                        </div>

                        <div class="col-md-4">
                          <div class="form-group">
                            <label for="sn" class="visually-show">Nom du Client/</label>
                            <input type="texte" class="form-control" required="true" name="nom_client" id="nom_c">
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-group">
                            <label for="lieu_naiss" class="visually-show">prénom du Client /</label>
                            <input type="text" class="form-control" required="true" name="prenom_client" id="prenom_c">
                          </div>
                        </div>

                      </div>
                      <div class="row">
                        <div class="col-md-4 col-md-offset-1">
                          <div class="form-group">
                            <label class="control-label">fonction du client/</label>
                            <input type="text" class="form-control" required="true" name="fonc_client" id="fonc_c">
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-group">
                            <label class="control-label">Entreprise /</label>
                            <input type="text" class="form-control" required="true" name="ent_cleint" id="ent_c">
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-group">
                            <label class="control-label">Téléphone */</label>
                            <input type="text" class="form-control" required="true" name="tel_c" id="tel_c">
                          </div>
                        </div>
                      </div>

                      <div class="row">

                        <div class="col-md-4 col-md-offset-1">
                          <div class="form-group">
                            <label class="control-label">RCCM /</label>
                            <input type="text" class="form-control" required="true" name="rccm_client" id="rccm_c">
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-group">
                            <label class="control-label">NIU </label>
                            <input type="text" class="form-control" required="true" name="niu_client" id="niu_c">
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-group">
                            <label class="control-label">Email /</label>
                            <input type="text" class="form-control" required="true" name="email_client" id="email_c">
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-md-12" style="text-align:center">
                          <br>
                          <?php
                          echo   " Localisation du client"
                          ?>
                        </div>
                      </div>
                      <div class="modal-footer"></div>
                      <div class="row">
                        <div class="col-md-3">
                          <div class="form-group">
                            <label class="control-label">Région / </label>
                            <select name="region_c" required id="region_c" class="form-control">
                              <option value="">----</option>

                              <?php
                              foreach ($region as $key => $value) {
                                echo '<option value="' . $value . '">' . $value . '</option>';
                              }
                              ?>

                            </select>
                          </div>
                        </div>
                        <div class="col-md-3">
                          <div class="form-group">
                            <label class="control-label">Département / </label>
                            <select name="dep_p" required id="dep_c" class="form-control">
                              <option value="">Veuillez selectionné une region</option>

                            </select>
                          </div>
                        </div>
                        <div class="col-md-3">
                          <div class="form-group">
                            <label class="control-label">Arrodissement / </label>
                            <select name="arrond_c" id="arrond_c" class="form-control">
                              <option value="">Veuillez selectionné un département</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-3">
                          <div class="form-group">
                            <label class="control-label">Quartier/ </label>
                            <input type="text" class="form-control" required="true" id="quartier_c">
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
                        <div class="col-md-8 col-md-offset-1">
                          <div class="form-group">
                            <label class="control-label">Objet de la demande de prestation */ </label>
                            <textarea class="form-control" type="text" required="true" id="obj_p"></textarea>
                          </div>
                        </div>
                        <div class="col-md-4 ">
                          <div class="form-group">
                            <label class="control-label">date de dépôt */</label>
                            <input type="date" class="form-control" required="true" id="date_depot_p">
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-md-3">
                          <div class="form-group">
                            <label class="control-label">Prestation 1/</label>
                            <select class="form-control" id="presta1">
                              <option value="">........</option>
                              <?php
                              include_once('db/conn.php');
                              $resul_type1 = mysqli_query($bri_mysqli, "SELECT * FROM prestations where type_presta='PTMA' ");
                              $resul_type2 = mysqli_query($bri_mysqli, "SELECT * FROM prestations where type_presta='PGR'");
                              $resul_type3 = mysqli_query($bri_mysqli, "SELECT * FROM prestations where type_presta='PM'");
                              $resul_type4 = mysqli_query($bri_mysqli, "SELECT * FROM prestations where type_presta='PI'");
                              $resul_type5 = mysqli_query($bri_mysqli, "SELECT * FROM prestations where type_presta='SCM'");
                              if ($resul_type1) {
                                echo '<optgroup label="i-Prestation de travaux agricoles Mécanisé">';
                                while ($row = mysqli_fetch_assoc($resul_type1)) {
                                  echo "<option value='" . $row["id_prestation"] . "'>" . $row["nom_presta"] . "</option>";
                                }
                                echo "</optgroup>";
                              }
                              if ($resul_type2) {
                                echo '<optgroup label="ii-Prestation de Genie Rural">';
                                while ($row2 = mysqli_fetch_assoc($resul_type2)) {
                                  echo "<option value='" . $row2["id_prestation"] . "'>" . $row2["nom_presta"] . "</option>";
                                }
                                echo "</optgroup>";
                              }
                              if ($resul_type3) {
                                echo '<optgroup label="iii-Prestation de Maintenance">';
                                while ($row3 = mysqli_fetch_assoc($resul_type3)) {
                                  echo "<option value='" . $row3["id_prestation"] . "'>" . $row3["nom_presta"] . "</option>";
                                }
                                echo "</optgroup>";
                              }
                              if ($resul_type4) {
                                echo '<optgroup label="iv-Prestation Intellectuelle">';
                                while ($row4 = mysqli_fetch_assoc($resul_type4)) {
                                  echo "<option value='" . $row4["id_prestation"] . "'>" . $row4["nom_presta"] . "</option>";
                                }
                                echo "</optgroup>";
                              }
                              if ($resul_type5) {
                                echo '<optgroup label="v-Service de Construction Mécanique">';
                                while ($row5 = mysqli_fetch_assoc($resul_type5)) {
                                  echo "<option value='" . $row5["id_prestation"] . "'>" . $row5["nom_presta"] . "</option>";
                                }
                                echo "</optgroup>";
                              }
                              ?>
                            </select>

                          </div>
                        </div>
                        <div class="col-md-3  " id="hide_date_f">
                          <div class="form-group">

                            <label class="control-label">Prestation 2/</label>
                            <select class="form-control" id="presta2">
                              <option value="">........</option>
                              <?php
                              include_once('db/conn.php');
                              $resul_type1 = mysqli_query($bri_mysqli, "SELECT * FROM prestations where type_presta='PTMA' ");
                              $resul_type2 = mysqli_query($bri_mysqli, "SELECT * FROM prestations where type_presta='PGR'");
                              $resul_type3 = mysqli_query($bri_mysqli, "SELECT * FROM prestations where type_presta='PM'");
                              $resul_type4 = mysqli_query($bri_mysqli, "SELECT * FROM prestations where type_presta='PI'");
                              $resul_type5 = mysqli_query($bri_mysqli, "SELECT * FROM prestations where type_presta='SCM'");
                              if ($resul_type1) {
                                echo '<optgroup label="i-Prestation de travaux agricoles Mécanisé">';
                                while ($row = mysqli_fetch_assoc($resul_type1)) {
                                  echo "<option value='" . $row["id_prestation"] . "'>" . $row["nom_presta"] . "</option>";
                                }
                                echo "</optgroup>";
                              }
                              if ($resul_type2) {
                                echo '<optgroup label="ii-Prestation de Genie Rural">';
                                while ($row2 = mysqli_fetch_assoc($resul_type2)) {
                                  echo "<option value='" . $row2["id_prestation"] . "'>" . $row2["nom_presta"] . "</option>";
                                }
                                echo "</optgroup>";
                              }
                              if ($resul_type3) {
                                echo '<optgroup label="iii-Prestation de Maintenance">';
                                while ($row3 = mysqli_fetch_assoc($resul_type3)) {
                                  echo "<option value='" . $row3["id_prestation"] . "'>" . $row3["nom_presta"] . "</option>";
                                }
                                echo "</optgroup>";
                              }
                              if ($resul_type4) {
                                echo '<optgroup label="iv-Prestation Intellectuelle">';
                                while ($row4 = mysqli_fetch_assoc($resul_type4)) {
                                  echo "<option value='" . $row4["id_prestation"] . "'>" . $row4["nom_presta"] . "</option>";
                                }
                                echo "</optgroup>";
                              }
                              if ($resul_type5) {
                                echo '<optgroup label="v-Service de Construction Mécanique">';
                                while ($row5 = mysqli_fetch_assoc($resul_type5)) {
                                  echo "<option value='" . $row5["id_prestation"] . "'>" . $row5["nom_presta"] . "</option>";
                                }
                                echo "</optgroup>";
                              }
                              ?>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-3  ">
                          <div class="form-group">
                            <label class="control-label">Prestation 3/</label>
                            <select class="form-control" id="presta3">
                              <option value="">........</option>
                              <?php
                              include_once('db/conn.php');
                              $resul_type1 = mysqli_query($bri_mysqli, "SELECT * FROM prestations where type_presta='PTMA' ");
                              $resul_type2 = mysqli_query($bri_mysqli, "SELECT * FROM prestations where type_presta='PGR'");
                              $resul_type3 = mysqli_query($bri_mysqli, "SELECT * FROM prestations where type_presta='PM'");
                              $resul_type4 = mysqli_query($bri_mysqli, "SELECT * FROM prestations where type_presta='PI'");
                              $resul_type5 = mysqli_query($bri_mysqli, "SELECT * FROM prestations where type_presta='SCM'");
                              if ($resul_type1) {
                                echo '<optgroup label="i-Prestation de travaux agricoles Mécanisé">';
                                while ($row = mysqli_fetch_assoc($resul_type1)) {
                                  echo "<option value='" . $row["id_prestation"] . "'>" . $row["nom_presta"] . "</option>";
                                }
                                echo "</optgroup>";
                              }
                              if ($resul_type2) {
                                echo '<optgroup label="ii-Prestation de Genie Rural">';
                                while ($row2 = mysqli_fetch_assoc($resul_type2)) {
                                  echo "<option value='" . $row2["id_prestation"] . "'>" . $row2["nom_presta"] . "</option>";
                                }
                                echo "</optgroup>";
                              }
                              if ($resul_type3) {
                                echo '<optgroup label="iii-Prestation de Maintenance">';
                                while ($row3 = mysqli_fetch_assoc($resul_type3)) {
                                  echo "<option value='" . $row3["id_prestation"] . "'>" . $row3["nom_presta"] . "</option>";
                                }
                                echo "</optgroup>";
                              }
                              if ($resul_type4) {
                                echo '<optgroup label="iv-Prestation Intellectuelle">';
                                while ($row4 = mysqli_fetch_assoc($resul_type4)) {
                                  echo "<option value='" . $row4["id_prestation"] . "'>" . $row4["nom_presta"] . "</option>";
                                }
                                echo "</optgroup>";
                              }
                              if ($resul_type5) {
                                echo '<optgroup label="v-Service de Construction Mécanique">';
                                while ($row5 = mysqli_fetch_assoc($resul_type5)) {
                                  echo "<option value='" . $row5["id_prestation"] . "'>" . $row5["nom_presta"] . "</option>";
                                }
                                echo "</optgroup>";
                              }
                              ?>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-3 " id="hide_date_f">
                          <div class="form-group">
                            <label class="control-label">Prestation 4</label>
                            <select class="form-control" id="presta4">
                              <option value="">........</option>
                              <?php
                              include_once('db/conn.php');
                              $resul_type1 = mysqli_query($bri_mysqli, "SELECT * FROM prestations where type_presta='PTMA' ");
                              $resul_type2 = mysqli_query($bri_mysqli, "SELECT * FROM prestations where type_presta='PGR'");
                              $resul_type3 = mysqli_query($bri_mysqli, "SELECT * FROM prestations where type_presta='PM'");
                              $resul_type4 = mysqli_query($bri_mysqli, "SELECT * FROM prestations where type_presta='PI'");
                              $resul_type5 = mysqli_query($bri_mysqli, "SELECT * FROM prestations where type_presta='SCM'");
                              if ($resul_type1) {
                                echo '<optgroup label="i-Prestation de travaux agricoles Mécanisé">';
                                while ($row = mysqli_fetch_assoc($resul_type1)) {
                                  echo "<option value='" . $row["type_presta"] . "'>" . $row["nom_presta"] . "</option>";
                                }
                                echo "</optgroup>";
                              }
                              if ($resul_type2) {
                                echo '<optgroup label="ii-Prestation de Genie Rural">';
                                while ($row2 = mysqli_fetch_assoc($resul_type2)) {
                                  echo "<option value='" . $row2["id_prestation"] . "'>" . $row2["nom_presta"] . "</option>";
                                }
                                echo "</optgroup>";
                              }
                              if ($resul_type3) {
                                echo '<optgroup label="iii-Prestation de Maintenance">';
                                while ($row3 = mysqli_fetch_assoc($resul_type3)) {
                                  echo "<option value='" . $row3["id_prestation"] . "'>" . $row3["nom_presta"] . "</option>";
                                }
                                echo "</optgroup>";
                              }
                              if ($resul_type4) {
                                echo '<optgroup label="iv-Prestation Intellectuelle">';
                                while ($row4 = mysqli_fetch_assoc($resul_type4)) {
                                  echo "<option value='" . $row4["id_prestation"] . "'>" . $row4["nom_presta"] . "</option>";
                                }
                                echo "</optgroup>";
                              }
                              if ($resul_type5) {
                                echo '<optgroup label="v-Service de Construction Mécanique">';
                                while ($row5 = mysqli_fetch_assoc($resul_type5)) {
                                  echo "<option value='" . $row5["id_prestation"] . "'>" . $row5["nom_presta"] . "</option>";
                                }
                                echo "</optgroup>";
                              }
                              ?>
                            </select>
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-md-12" style="text-align:center">
                          <br>
                          <?php
                          echo   " Localisation du lieu de la Prospection"
                          ?>
                        </div>
                      </div>
                      <div class="modal-footer"></div>
                      <div class="row">
                        <div class="col-md-4">
                          <div class="form-group">
                            <label class="control-label">Région */ </label>
                            <select name="region_p" required id="region_p" class="form-control">
                              <option value="">----</option>

                              <?php
                              foreach ($region as $key => $value) {
                                echo '<option value="' . $value . '">' . $value . '</option>';
                              }
                              ?>

                            </select>
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-group">
                            <label class="control-label">Département */ </label>
                            <select required id="dep_p" class="form-control">
                              <option value="">Veuillez selectionné une region</option>

                            </select>
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-group">
                            <label class="control-label">Arrodissement */ </label>
                            <select name="arrond_p" id="arrond_p" class="form-control">
                              <option value="">Veuillez selectionné un département</option>
                            </select>
                          </div>
                        </div>
                      </div>
                      <div class="row">

                        <div class="col-md-4 col-md-offset-1">
                          <div class="form-group">
                            <label class="control-label">Quartier(village) */</label>
                            <input type="text" class="form-control" required="true" id="quartier_p">
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-group">
                            <label class="control-label">Supercie(m²)/</label>
                            <input type="number" class="form-control" required="true" id="sup_p">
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
                        <div class="col-md-4 ">
                          <div class="form-group">
                            <label class="control-label">Direction/Service /</label>
                            <select class="form-control" id="struct_r">
                              <option value="">........</option>
                              <optgroup label="i-Services Centraux">
                                <?php
                                include_once('db/conn.php');
                                $resul_direction = mysqli_query($bri_mysqli, "SELECT * FROM direction where sigle_div='DEXVAL' ");
                                while ($row = mysqli_fetch_assoc($resul_direction)) {
                                  echo "<option value='" . $row["sigle_div"] . "'>" . $row["direction"] . "</option>";
                                }
                                ?>
                                <?php
                                include_once('db/conn.php');
                                $resul_direction = mysqli_query($bri_mysqli, "SELECT * FROM cellule where sigle_div='DEXVAL' ");
                                while ($row = mysqli_fetch_assoc($resul_direction)) {
                                  echo "<option value='" . $row["sigle_cel"] . "'>" . $row["nom_cel"] . "</option>";
                                }
                                ?>
                              </optgroup>
                              <optgroup label="ii-Antennes">
                                <?php
                                include_once('db/conn.php');
                                $resul_direction = mysqli_query($bri_mysqli, "SELECT * FROM antenne ");
                                while ($row = mysqli_fetch_assoc($resul_direction)) {
                                  echo "<option value='" . $row["nom_antenne"] . "'>" . $row["nom_antenne"] . "</option>";
                                }
                                ?>
                              </optgroup>
                              <optgroup label="iii-Pools">
                                <?php
                                include_once('db/conn.php');
                                $resul_direction = mysqli_query($bri_mysqli, "SELECT * FROM pools ");
                                while ($row = mysqli_fetch_assoc($resul_direction)) {
                                  echo "<option value='" . $row["nom_pool"] . "'>" . $row["nom_pool"] . "</option>";
                                }
                                ?>
                              </optgroup>
                            </select>
                          </div>
                        </div>

                        <div class="col-md-4 ">
                          <div class="form-group">
                            <label class="control-label">Instructions DG /</label>
                            <textarea class="form-control" type="text" required="true" id="instruc"></textarea>
                          </div>
                        </div>
                        <div class="col-md-4 ">
                          <div class="form-group">
                            <label class="control-label">date de transmission /</label>
                            <input type="date" class="form-control" required="true" id="date_trans_p">
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-md-6">
                          <div class="form-group">
                            <label class="control-label">Distance (lieu prrestation-rattachement) Km/</label>
                            <input type="number" class="form-control" required="true" id="distance_p">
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
                        <button type="button" id="enregistrer2" onclick="ajouter_demande_presta()" class="btn btn-success mb-2">Ajouter</button>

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
            window.location.href = 'traitement_de_la_demande.php?id_demande=' + id_emp + '&nb=' + 0;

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

              if (header.id !== 'action' && header.id !== 'photo') {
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

          function ajouter_demande_presta() {


            var civ = document.getElementById("civ_c").value;
            var nom_client = document.getElementById("nom_c").value;
            var prenom_client = document.getElementById("prenom_c").value;
            var fonc_client = document.getElementById("fonc_c").value;
            var ent_client = document.getElementById("ent_c").value;
            var tel_client = document.getElementById("tel_c").value;
            var rccm_client = document.getElementById("rccm_c").value;
            var niu_client = document.getElementById("niu_c").value;
            var email_client = document.getElementById("email_c").value;
            var region_client = document.getElementById("region_c").value;
            var dep_client = document.getElementById("dep_c").value;
            var arrond_client = document.getElementById("arrond_c").value;
            var quartier_client = document.getElementById("quartier_c").value;
            var obj_presta = document.getElementById("obj_p").value;
            var date_depot_presta = document.getElementById("date_depot_p").value;
            var presta1 = document.getElementById("presta1").value;
            var presta2 = document.getElementById("presta2").value;
            var presta3 = document.getElementById("presta3").value;
            var presta4 = document.getElementById("presta4").value;
            var region_presta = document.getElementById("region_p").value;
            var arrond_presta = document.getElementById("arrond_p").value;
            var dep_presta = document.getElementById("dep_p").value;
            var quartier_presta = document.getElementById("quartier_p").value;
            var struct = document.getElementById("struct_r").value;
            var sup_presta = document.getElementById("sup_p").value;
            var inst_dg = document.getElementById("instruc").value;
            var date_trans = document.getElementById("date_trans_p").value;
            var disstance_presta = document.getElementById("distance_p").value;

            var text_ajout = 'une nouvelle demande de prestation a été enregistée avec succès';
            if (nom_client == "" && prenom_client == "" && fonc_client == "" && ent_client == "") {
              alert("Veuillez saisir soit le Nom du client, soit la fonction du client, soit l'entreprise du client ");
              return;
            }
            var telRegex = /^(?:\+237|0)[6-7]\d{8}$/; // Format: +237XXXXXXXXXX ou 0XXXXXXXXXX
            if (!telRegex.test(tel_client)) {
              alert("Le numéro de téléphone saisi est invalide. Veuillez entrer un numéro commençant par '+237' ou '0', suivi d'un chiffre 6 ou 7, et de 8 chiffres.");
              return;
            }
            if (obj_presta == "") {
              alert("Veuillez saisir l'objet de la prestation  ");
              return;
            }
            if (date_depot_presta == "") {
              alert("Veuillez saisir la date de dépot de la demande de prestation");
              return;
            }
            if (presta1 == "" && presta2 == "" && presta3 == "" && presta4 == "") {
              alert("Veuillez choisir au moins une prestation à effectuer");
              return;
            }
            if (region_presta == "") {
              alert("Veuillez selectionner la region de la prestation ");
              return;
            }
            if (dep_presta == "") {
              alert("Veuillez selectionner le departemment de la prestation  ");
              return;
            }
            if (arrond_presta == "") {
              alert("Veuillez selectionner l'arrondissement de la prestation  ");
              return;
            }
            if (quartier_presta == "") {
              alert("Veuillez selectionner le quatier de la prestation  ");
              return;
            }
            if (struct == "") {
              alert("Veuillez selectionner la structure à laquelle est rattachée la prestation ");
              return;
            }
            if (inst_dg == "") {
              alert("Veuillez saisir les instruction du Directeur Général relatives à la prestation");
              return;
            }
            if (date_trans == "") {
              alert("Veuillez saisir la date de transmission ");
              return;
            }


            var data = {
              civ: civ,
              nom_client: nom_client,
              prenom_client: prenom_client,
              fonc_client: fonc_client,
              ent_client: ent_client,
              tel_client: tel_client,
              rccm_client: rccm_client,
              niu_client: niu_client,
              email_client: email_client,
              region_client: region_client,
              dep_client: dep_client,
              arrond_client: arrond_client,
              quartier_client: quartier_client,
              obj_presta: obj_presta,
              date_depot_presta: date_depot_presta,
              presta1: presta1,
              presta2: presta2,
              presta3: presta3,
              presta4: presta4,
              region_presta: region_presta,
              arrond_presta: arrond_presta,
              dep_presta: dep_presta,
              quartier_presta: quartier_presta,
              struct: struct,
              sup_presta: sup_presta,
              inst_dg: inst_dg,
              date_trans: date_trans,
              disstance_presta: disstance_presta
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
                    window.location.href = 'prestations.php'
                  });

                } else if (response === "déjà") {
                  alert('la demande saisie exite déjà');
                } else {
                  // Affichez un message d'erreur si la requête a échoué
                  alert('Erreur lors de l\'ajout de la demande');
                }
              },
              error: function() {
                alert('Erreur lors de la récupération des données.');
              }
            });
          }

          function fillDepartements_p(region) {
            var selectDepartements = $("#dep_p");
            selectDepartements.empty(); // Effacer les options existantes
            selectDepartements.append("<option value=''>Veuillez selectionné un département</option>");
            if (regionsData.hasOwnProperty(region)) {
              var departements = regionsData[region];
              for (var departement in departements) {
                selectDepartements.append("<option value='" + departement + "'>" + departement + "</option>");
              }
            }
          }

          function fillDepartements_c(region) {
            var selectDepartements = $("#dep_c");
            selectDepartements.empty(); // Effacer les options existantes
            selectDepartements.append("<option value=''>Veuillez selectionné un département</option>");
            if (regionsData.hasOwnProperty(region)) {
              var departements = regionsData[region];
              for (var departement in departements) {
                selectDepartements.append("<option value='" + departement + "'>" + departement + "</option>");
              }
            }
          }

          function fillArrondissements_c(departement) {
            var selectArrondissements = $("#arrond_c");
            selectArrondissements.empty(); // Effacer les options existantes
            selectArrondissements.append("<option value=''>Veuillez selectionné un arrondissement</option>");
            var region = $("#region_c").val();
            if (regionsData.hasOwnProperty(region) && regionsData[region].hasOwnProperty(departement)) {
              var arrondissements = regionsData[region][departement];
              for (var arrondissement in arrondissements) {
                selectArrondissements.append("<option value='" + arrondissements[arrondissement] + "'>" + arrondissements[arrondissement] + "</option>");
              }
            }
          }

          // Fonction pour remplir la liste des arrondissements
          function fillArrondissements_p(departement) {
            var selectArrondissements = $("#arrond_p");
            selectArrondissements.empty(); // Effacer les options existantes
            selectArrondissements.append("<option value=''>Veuillez selectionné un arrondissement</option>");
            var region = $("#region_p").val();
            if (regionsData.hasOwnProperty(region) && regionsData[region].hasOwnProperty(departement)) {
              var arrondissements = regionsData[region][departement];
              for (var arrondissement in arrondissements) {
                selectArrondissements.append("<option value='" + arrondissements[arrondissement] + "'>" + arrondissements[arrondissement] + "</option>");
              }
            }
          }

          // Gestion des changements de sélection pour les régions
          $(document).ready(function() {
            $("#region_p").change(function() {
              var region = $(this).val();
              fillDepartements_p(region);
              fillArrondissements_p(""); // Réinitialiser les arrondissements
            });
            // Gestion des changements de sélection pour les départements
            $("#dep_p").change(function() {
              var departement = $(this).val();
              fillArrondissements_p(departement);
            });
          });
          $(document).ready(function() {
            $("#region_c").change(function() {
              var region = $(this).val();
              fillDepartements_c(region);
              fillArrondissements_c(""); // Réinitialiser les arrondissements
            });
            // Gestion des changements de sélection pour les départements
            $("#dep_c").change(function() {
              var departement = $(this).val();
              fillArrondissements_c(departement);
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

          function delete_demande(id, obj_p) {

            swal({
              title: 'Êtes-vous sûr de vouloir cet enregistrement ?',
              text: "Suppression l'enregistrement d'objet :" + obj_p,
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
                  url: 'db/deleteData.php',
                  method: 'POST',
                  data: {
                    id_del_p: id
                  },
                  success: function(response) {
                    if (response.success) {
                      success(response.message);
                      document.addEventListener('click', function() {
                        window.location.href = 'prestations.php';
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