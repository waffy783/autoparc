<!DOCTYPE html>
<html>

<link rel="stylesheet" href="assets/css/bootstrap.min.css" />
<link rel="stylesheet" href="assets/css/plugins.min.css" />
<link rel="stylesheet" href="assets/css/kaiadmin.min.css" />
<link rel="stylesheet" type="text/css" href="assets/css/bootstrap/css/bootstrap.min.css">



<?php include_once 'header.php';
?>

<div class="mobile-menu-overlay"></div>

<div class="main-container">
  <div class="xs-pd-20-10 pd-ltr-20">
    <div class="title pb-20">
      <h2 class="h3 mb-0">Tableau de Bord</h2>
    </div>
    <?php
    if ($_SESSION['droit_membre'] !== 'USER') {
    ?>
          <div class="row pb-10">
        <div class="col-xl-2 col-lg-2 col-md-6 mb-20">
          <div class="card-box height-100-p widget-style3">
            <div class="d-flex flex-wrap">
              <div class="widget-data">

                <div class="weight-700 font-24 text-dark" id="t_eff" onclick="perso(1)"></div>
                <div class="font-14 text-secondary weight-500">
                  Effectif Total
                </div>
              </div>

              <div class="widget-icon">
                <div class="icon" data-color="#00eccf">
                  <i class="icon-copy fa fa-users" aria-hidden="true"> </i>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-xl-2 col-lg-2 col-md-6 mb-20">
          <div class="card-box height-100-p widget-style3">
            <div class="d-flex flex-wrap">
              <div class="widget-data">
                <div class="weight-700 font-24 text-dark" id="h_eff" onclick="perso(2)"></div>
                <div class="font-14 text-secondary weight-500">
                  Effectif Homme
                </div>
              </div>
              <div class="widget-icon">
                <div class="icon" data-color="#ff5b5b">
                  <i class=" fa fa-male" aria-hidden="true"> </i>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-xl-2 col-lg-2 col-md-6 mb-20">
          <div class="card-box height-100-p widget-style3">
            <div class="d-flex flex-wrap">
              <div class="widget-data">
                <div class="weight-700 font-24 text-dark" id="f_eff" onclick="perso(3)"> </div>
                <div class="font-14 text-secondary weight-500">
                  Total Femme
                </div>
              </div>
              <div class="widget-icon">
                <div class="icon" data-color="#ff5b5b">
                  <i class=" fa fa-female" aria-hidden="true"> </i>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-xl-2 col-lg-2 col-md-6 mb-20">
          <div class="card-box height-100-p widget-style3">
            <div class="d-flex flex-wrap">
              <div class="widget-data">
                <div class="weight-700 font-24 text-dark" id="t_cadre" onclick="perso(4)"></div>
                <div class="font-14 text-secondary weight-500">
                  Total Cadre (10-12)
                </div>
              </div>
              <div class="widget-icon">
                <div class="icon" data-color="#ff5b5b">
                  <i class="fi-torso-business"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-xl-2 col-lg-2 col-md-6 mb-20">
          <div class="card-box height-100-p widget-style3">
            <div class="d-flex flex-wrap">
              <div class="widget-data">
                <div class="weight-700 font-24 text-dark" id="t_agent" onclick="perso(5)"></div>
                <div class="font-14 text-secondary weight-500">
                  Agent Maitrise (9-7)
                </div>
              </div>
              <div class="widget-icon">
                <div class="icon">
                  <i class=" fi-torsos"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-xl-2 col-lg-2 col-md-6 mb-20">
          <div class="card-box height-100-p widget-style3">
            <div class="d-flex flex-wrap">
              <div class="widget-data">
                <div class="weight-700 font-24 text-dark" id="t_agent_m" onclick="perso(6)"></div>
                <div class="font-14 text-secondary weight-500">
                  Agt d'execution (1-6)
                </div>
              </div>
              <div class="widget-icon">
                <div class="icon" data-color="#09cc06">
                  <i class="fi-torsos-all-female"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="row clearfix">
        <div class="col-lg-3 col-md-6 col-sm-12 mb-30">
          <div class="card card-box">
            <img
              class="card-img-top"
              src="vendors/images/tract.jpg"
              alt="Card image cap" />
            <div class="card-body">
              <h5 class="card-title weight-500">Tracteurs</h5>
              <p class="card-text">
                Tracteur 90 CV
                <span class="separator"></span>
                250 unités
              </p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12 mb-30">
          <div class="card card-box">
            <img
              class="card-img-top"
              src="vendors/images/tract.jpg"
              alt="Card image cap" />
            <div class="card-body">
              <h5 class="card-title weight-500">Niveleuse</h5>
              <p class="card-text">
                Niveleuse
                <span class="separator"></span>
                250 unités
              </p>
            </div>
          </div>
        </div>
             <div class="col-lg-3 col-md-6 col-sm-12 mb-30">
          <div class="card card-box">
            <img
              class="card-img-top"
              src="vendors/images/tract.jpg"
              alt="Card image cap" />
            <div class="card-body">
              <h5 class="card-title weight-500">Tracteurs</h5>
              <p class="card-text">
                Tracteur 90 CV
                <span class="separator"></span>
                250 unités
              </p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12 mb-30">
          <div class="card card-box">
            <img
              class="card-img-top"
              src="vendors/images/tract.jpg"
              alt="Card image cap" />
            <div class="card-body">
              <h5 class="card-title weight-500">Niveleuse</h5>
              <p class="card-text">
                Niveleuse
                <span class="separator"></span>
                250 unités
              </p>
            </div>
          </div>
        </div>
      </div>
            <div class="row clearfix">
        <div class="col-lg-3 col-md-6 col-sm-12 mb-30">
          <div class="card card-box">
            <img
              class="card-img-top"
              src="vendors/images/tract.jpg"
              alt="Card image cap" />
            <div class="card-body">
              <h5 class="card-title weight-500">Tracteurs</h5>
              <p class="card-text">
                Tracteur 90 CV
                <span class="separator"></span>
                250 unités
              </p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12 mb-30">
          <div class="card card-box">
            <img
              class="card-img-top"
              src="vendors/images/tract.jpg"
              alt="Card image cap" />
            <div class="card-body">
              <h5 class="card-title weight-500">Niveleuse</h5>
              <p class="card-text">
                Niveleuse
                <span class="separator"></span>
                250 unités
              </p>
            </div>
          </div>
        </div>
             <div class="col-lg-3 col-md-6 col-sm-12 mb-30">
          <div class="card card-box">
            <img
              class="card-img-top"
              src="vendors/images/tract.jpg"
              alt="Card image cap" />
            <div class="card-body">
              <h5 class="card-title weight-500">Tracteurs</h5>
              <p class="card-text">
                Tracteur 90 CV
                <span class="separator"></span>
                250 unités
              </p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12 mb-30">
          <div class="card card-box">
            <img
              class="card-img-top"
              src="vendors/images/tract.jpg"
              alt="Card image cap" />
            <div class="card-body">
              <h5 class="card-title weight-500">Niveleuse</h5>
              <p class="card-text">
                Niveleuse
                <span class="separator"></span>
                250 unités
              </p>
            </div>
          </div>
        </div>
      </div>
            <div class="row clearfix">
        <div class="col-lg-3 col-md-6 col-sm-12 mb-30">
          <div class="card card-box">
            <img
              class="card-img-top"
              src="vendors/images/tract.jpg"
              alt="Card image cap" />
            <div class="card-body">
              <h5 class="card-title weight-500">Tracteurs</h5>
              <p class="card-text">
                Tracteur 90 CV
                <span class="separator"></span>
                250 unités
              </p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12 mb-30">
          <div class="card card-box">
            <img
              class="card-img-top"
              src="vendors/images/tract.jpg"
              alt="Card image cap" />
            <div class="card-body">
              <h5 class="card-title weight-500">Niveleuse</h5>
              <p class="card-text">
                Niveleuse
                <span class="separator"></span>
                250 unités
              </p>
            </div>
          </div>
        </div>
             <div class="col-lg-3 col-md-6 col-sm-12 mb-30">
          <div class="card card-box">
            <img
              class="card-img-top"
              src="vendors/images/tract.jpg"
              alt="Card image cap" />
            <div class="card-body">
              <h5 class="card-title weight-500">Tracteurs</h5>
              <p class="card-text">
                Tracteur 90 CV
                <span class="separator"></span>
                250 unités
              </p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12 mb-30">
          <div class="card card-box">
            <img
              class="card-img-top"
              src="vendors/images/tract.jpg"
              alt="Card image cap" />
            <div class="card-body">
              <h5 class="card-title weight-500">Niveleuse</h5>
              <p class="card-text">
                Niveleuse
                <span class="separator"></span>
                250 unités
              </p>
            </div>
          </div>
        </div>
      </div>

      <?php
      if ($_SESSION['droit_membre'] === 'DAAF' || $_SESSION['droit_membre'] === 'DG'|| $_SESSION['droit_membre'] == 'DEXVAL') {
      ?>
        <div class="row pb-10">
          <div class="col-md-8 mb-20">
            <div class="card-box height-100-p pd-20">
              <div
                class="d-flex flex-wrap justify-content-between align-items-center pb-0 pb-md-3">
                <div class="h5 mb-md-0">Statistiques de Recrutement de l'année :<span style="margin-right: 8px;"></span><span id="annee_sat"></span></div>
                <div class="form-group mb-md-0">
                  <i class="fa fa-print"></i>
                </div>
              </div>
              <div class="chart-container " style="height: 375px;">
                <canvas id="myChart3" width="520" height="200"></canvas>
              </div>
            </div>
          </div>
          <div class="col-md-4 ">
            <div class="card-box height-100-p pd-20">
              <div class="h6 mb-md-0"> Plan de recrutement: </div>


              <div class="row">
                <div class="col-md-5 col-md-offset-1">
                  <div class="form-group">
                    <label class="control-label">Debut* </label>
                    <select class="custom-select " id="annee_debut">
                      <?php
                      include_once('../db/conn.php');
                      $resul_an = mysqli_query($bri_mysqli, "SELECT DISTINCT debut FROM plan_recru ORDER BY debut ASC");
                      while ($row = mysqli_fetch_assoc($resul_an)) {
                        echo "<option value='" . explode("-", $row['debut'])[0] . "'>" . explode("-", $row['debut'])[0] . "</option>";
                      }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-md-5">
                  <div class="form-group">
                    <label class="control-label">Fin*/ </label>
                    <select class="custom-select" id="annee_fin">
                      <?php
                      include_once('../db/conn.php');
                      $resul_an = mysqli_query($bri_mysqli, "SELECT DISTINCT fin FROM plan_recru ORDER BY fin ASC");
                      while ($row = mysqli_fetch_assoc($resul_an)) {
                        echo "<option value='" . explode("-", $row['fin'])[0] . "'>" . explode("-", $row['fin'])[0] . "</option>";
                      }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-md-2">
                  <div class="form-group">
                    <i class="fa fa-print"></i>
                  </div>
                </div>
              </div>

              <div class="chart-container " style="height: 375px">
                <div class="card-list py-4">
                  <div class="item-list">
                    <div class="info-user ms-3">
                      <div class="card-title">Cadre (10-12)</div>
                      <div class="progress progress-sm">
                        <div id="cadres" class="progress-bar" role="progressbar"></div>
                      </div>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                      <p class="text-muted mb-0"><span id="pour_cadre"></span>%</p>
                    </div>
                  </div>

                  <div class="item-list">
                    <div class="info-user ms-3">
                      <div class="card-title">Agent de Maîtrise (9-7)</div>
                      <div class="progress progress-sm">
                        <div id="maitrise" class="progress-bar" role="progressbar"></div>
                      </div>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                      <p class="text-muted mb-0"><span id="pour_maitrise"></span>%</p>
                    </div>
                  </div>

                  <div class="item-list">
                    <div class="info-user ms-3">
                      <div class="card-title">Agent d'éxécution (6-1)</div>
                      <div class="progress progress-sm">
                        <div id="execution" class="progress-bar" role="progressbar"></div>
                      </div>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                      <p class="text-muted mb-0"><span id="pour_execution"></span>%</p>
                    </div>
                  </div>

                  <div class="item-list">
                    <div class="info-user ms-3">
                      <div class="username">Cadre (10-12)</div>
                    </div>
                    <div class="username"><span id="cadre"></span>/<span id="p_cadre"></span></div>
                  </div>

                  <div class="item-list">
                    <div class="info-user ms-3">
                      <div class="username">Agent de Maîtrise (9-7)</div>
                    </div>
                    <div class="username"><span id="agent_m"></span>/<span id="p_agent_m"></span></div>
                  </div>

                  <div class="item-list">
                    <div class="info-user ms-3">
                      <div class="username">Agent d'éxécution (6-1)</div>
                    </div>
                    <div class="username"><span id="agent_e"></span>/<span id="p_agent_e"></span></div>
                  </div>
                </div>
              </div>



            </div>
          </div>
        </div>
        <div class="row pb-10">
          <div class="col-md-8 mb-20">
            <div class="card-box height-100-p pd-20">
              <div
                class="d-flex flex-wrap justify-content-between align-items-center pb-0 pb-md-3">
                <div class="h5 mb-md-0">Masse salariale par Catégorie de l'année:<span style="margin-right: 8px;"></span><span id="annee_sat3"></span></div>
                <div class="form-group mb-md-0">
                  <i class="fa fa-print"></i>
                </div>
              </div>
              <div class="chart-container " style="height: 375px;">
                <canvas id="multipleBarChart" width="520" height="200"></canvas>
              </div>
            </div>
          </div>
          <div class="col-md-4 mb-20">
            <div class="card-box height-100-p pd-20">
              <div
                class="d-flex flex-wrap justify-content-between align-items-center ">
                <div class="h5 mb-md-0"> Personnel Au CENEEMA:<span style="margin-right: 8px;"></span><span id="annee_sat6"></div>
                <div class="form-group mb-md-0">
                  <i class="fa fa-print"></i>
                </div>
              </div>
              <div class="chart-container ">
                <div class="table-responsive">
                  <table class="table table-bordered6 table-head-bg-success">
                    <thead>
                      <tr>
                        <th style=" width: 50%;">Cat.</th>
                        <th style=" width: 50%;">EFF</th>

                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>Cadre (10 - 12)</td>
                        <td><span id="cadre2"></span></td>

                      </tr>
                      <tr>
                        <td>Agent de Maitrise (7 - 9)</td>
                        <td><span id="agent_m_2"></span></td>
                      </tr>
                      <tr>
                        <td>Agent d'Exécution (1- 6)</td>
                        <td><span id="agent_e_2"></span></td>
                      </tr>
                      <tr>
                        <td>Effectif total</td>
                        <td><span id="total_nbre"></span></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>



            </div>
          </div>
        </div>


        <div class="row pb-10">
          <div class="col-md-8 mb-20">
            <div class="card-box height-100-p pd-20">
              <div
                class="d-flex flex-wrap justify-content-between align-items-center pb-0 pb-md-3">
                <div class="h5 mb-md-0">Masse salariale par sous programme:<span style="margin-right: 8px;"></span><span id="annee_sat8"></span></div>
                <div class="form-group mb-md-0">
                  <i class="fa fa-print"></i>
                </div>
              </div>
              <div class="chart-container " style="height: 375px;">
                <canvas id="multipleBarChart4" width="520" height="200"></canvas>
              </div>
            </div>
          </div>
          <div class="col-md-4 mb-20">
            <div class="card-box height-100-p pd-20">
              <div
                class="d-flex flex-wrap justify-content-between align-items-center ">
                <div class="h5 mb-md-0"> Personnel Au CENEEMA:<span style="margin-right: 8px;"></span><span id="annee_sat7"></div>
                <div class="form-group mb-md-0">
                  <i class="fa fa-print"></i>
                </div>
              </div>
              <div class="chart-container ">
                <div class="table-responsive">
                  <table class="table table-bordered6 table-head-bg-success">
                    <thead>
                      <tr>
                        <th style=" font-size:10px;width: 50%;">Sous prog.</th>
                        <th style="font-size:10px;width: 50%;">Eff.</th>
                        <th style="font-size:10px;width: 50%;">cadre.</th>
                        <th style="font-size:10px;width: 50%;">Agent (9-7).</th>
                        <th style="font-size:10px;width: 50%;">Agent(6-1)</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>101</td>
                        <td></td>
                        <td style="font-size:12px">
                          <span style="color:red;" id="prog1_1"></span><br>
                        </td>
                        <td style="font-size:12px">
                          <span style="color:red;" id="prog1_2"></span><br>
                        </td>
                        <td style="font-size:12px">
                          <span style="color:red;" id="prog1_3"></span><br>
                        </td>
                      </tr>
                      <tr>
                        <td>102</td>
                        <td></td>
                        <td style="font-size:12px">
                          <span style="color:red;" id="prog2_1"></span><br>
                        </td>
                        <td style="font-size:12px">
                          <span style="color:red;" id="prog2_2"></span><br>
                        </td>
                        <td style="font-size:12px">
                          <span style="color:red;" id="prog2_3"></span><br>
                        </td>
                      </tr>
                      <tr>
                        <td>103</td>
                        <td></td>
                        <td style="font-size:12px">
                          <span style="color:red;" id="prog3_1"></span><br>
                        </td>
                        <td style="font-size:12px">
                          <span style="color:red;" id="prog3_2"></span><br>
                        </td>
                        <td style="font-size:12px">
                          <span style="color:red;" id="total_prog3"></span><br>
                        </td>
                      </tr>


                    </tbody>
                  </table>
                </div>
              </div>



            </div>
          </div>
        </div>


        <div class="row pb-10">
          <div class="col-md-8 mb-20">
            <div class="card-box height-100-p pd-20">
              <div
                class="d-flex flex-wrap justify-content-between align-items-center pb-0 pb-md-3">
                <div class="h5 mb-md-0">Masse salariale par Direction de l'année:<span style="margin-right: 8px;"></span><span id="annee_sat9"></span></div>
                <div class="form-group mb-md-0">
                  <i class="fa fa-print"></i>
                </div>
              </div>
              <div class="chart-container " style="height: 375px;">
                <canvas id="multipleBarChart2" width="520" height="200"></canvas>
              </div>
            </div>
          </div>
          <div class="col-md-4 mb-20">
            <div class="card-box height-100-p pd-20">
              <div
                class="d-flex flex-wrap justify-content-between align-items-center ">
                <div class="h5 mb-md-0"> Personnel Au CENEEMA:<span style="margin-right: 8px;"></span><span id="annee_sat4"></div>
                <div class="form-group mb-md-0">
                  <i class="fa fa-print"></i>
                </div>
              </div>
              <div class="chart-container ">
                <div class="table-responsive">
                  <table class="table table-bordered6 table-head-bg-success">
                    <thead>
                      <tr>
                        <th style=" width: 50%;">stucture.</th>
                        <th style="width: 50%;">EFF</th>
                        <th style="font-size:10px;width: 50%;">cadre.</th>
                        <th style="font-size:10px;width: 50%;">Agent (9-7).</th>
                        <th style="font-size:10px;width: 50%;">Agent(6-1)</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>CAB,R et PCA</td>
                        <td></td>
                        <td><span style="color:red;" id="nb_cab_1"></span></td>
                        <td><span style="color:red;" id="nb_cab_2"></span></td>
                        <td><span style="color:red;" id="nb_cab_3"></span></td>
                      </tr>
                      <tr>
                        <td>DEXVAL</td>
                        <td></td>
                        <td><span style="color:red;" id="nb_deval_1"></span></td>
                        <td><span style="color:red;" id="nb_deval_2"></span></td>
                        <td><span style="color:red;" id="nb_deval_3"></span></td>
                      </tr>
                      <tr>
                        <td>DEXDEF</td>
                        <td></td>
                        <td><span style="color:red;" id="nb_cab_dexdef_1"></span></td>
                        <td><span style="color:red;" id="nb_cab_dexdef_2"></span></td>
                        <td><span style="color:red;" id="nb_cab_dexdef_3"></span></td>
                      </tr>
                      <tr>
                        <td>DAAF</td>
                        <td></td>
                        <td><span style="color:red;" id="nb_cab_daaf_1"></span></td>
                        <td><span style="color:red;" id="nb_cab_daaf_2"></span></td>
                        <td><span style="color:red;" id="nb_cab_daaf_3"></span></td>
                      </tr>
                      <tr>
                        <td>DEPP</td>
                        <td></td>
                        <td><span style="color:red;" id="nb_cab_depp_1"></span></td>
                        <td><span style="color:red;" id="nb_cab_depp_2"></span></td>
                        <td><span style="color:red;" id="nb_cab_depp_3"></span></td>

                      </tr>
                      <tr>
                        <td>SD</td>
                        <td></td>
                        <td><span style="color:red;" id="nb_cab_sd_1"></span></td>
                        <td><span style="color:red;" id="nb_cab_sd_2"></span></td>
                        <td><span style="color:red;" id="nb_cab_sd_3"></span></td>
                      </tr>

                    </tbody>
                  </table>
                </div>
              </div>



            </div>
          </div>
        </div>







        <div class="row pb-20">
          <div class="col-md-7 mb-20">
            <div class="card-box pb-20">
              <div
                class="d-flex flex-wrap justify-content-between align-items-center ">
                <div class="h3 pd-20 mb-20">Pyramide des âges :</span><span id="annee_py"></span></div>
                <div class="form-group mb-md-0">
                  <i id="downloadPyramide" class="bi bi-file-earmark-arrow-down-fill"></i>
                </div>
              </div>
              <div class="chart-container " style="min-height: 375px">

                <div id="chartDiv" style="max-width: 800px;height: 600px;margin: 0px auto;"></div>
              </div>
            </div>
          </div>
          <div class="col-md-5 mb-20">
            <div class="card-box pb-20">
              <div
                class="d-flex flex-wrap justify-content-between align-items-center ">
                <div class="h3 pd-20 mb-20">Effectif en :</span><span id="annee_py2"></span></div>
                <div class="form-group mb-md-0">
                  <i id="id_secto" class="bi bi-file-earmark-arrow-down-fill"></i>
                </div>
              </div>
              <div class="chart-container " style="height: 600px;">
                <div id="chart_eff" width="320" height="200"></div>

              </div>

            </div>
          </div>
        </div>



      <?php  } ?>
    <?php  } ?>

    <?php
    if ($_SESSION['droit_membre'] === 'USER') {
    ?>

      <div class="row pb-10">
        <div class="col-xl-2 col-lg-2 col-md-6 mb-20">
          <div class="card-box height-100-p widget-style3">
            <div class="d-flex flex-wrap">
              <div class="widget-data">
                <a href="fiche_employe.php?id_emp=<?php echo $_SESSION['id_membre']; ?>&nb=<?php echo 0; ?>" class="dropdown-toggle no-arrow">
                  <div class="weight-700 font-24 text-dark"></div>
                  <div class="font-14 text-secondary weight-500">
                    Mes donneées
                  </div>
              </div>
              </a>
              <div class="widget-icon">
                <a href="fiche_employe.php?id_emp=<?php echo $_SESSION['id_membre']; ?>&nb=<?php echo 0; ?>" class="dropdown-toggle no-arrow">
                  <div class="icon" data-color="#00eccf">
                    <i class="fa fa-database" aria-hidden="true"> </i>
                  </div>
                </a>
              </div>

            </div>
          </div>
        </div>
        <div class="col-xl-2 col-lg-2 col-md-6 mb-20">
          <div class="card-box height-100-p widget-style3">
            <div class="d-flex flex-wrap">
              <div class="widget-data">
                <a href="bulletins.php?id_emp=<?php echo $_SESSION['id_membre']; ?>&nb=<?php echo 0; ?>">
                  <div class="weight-700 font-24 text-dark"></div>
                  <div class="font-14 text-secondary weight-500">
                    Mes Bulletins de Paie
                  </div>
              </div>
              </a>
              <div class="widget-icon">
                <a href="bulletins.php?id_emp=<?php echo $_SESSION['id_membre']; ?>&nb=<?php echo 0; ?>">
                  <div class="icon" data-color="#ff5b5b">

                    <i class=" ion-document-text" aria-hidden="true"> </i>
                  </div>
                </a>
              </div>

            </div>
          </div>
        </div>
        <div class="col-xl-2 col-lg-2 col-md-6 mb-20">
          <div class="card-box height-100-p widget-style3">
            <div class="d-flex flex-wrap">
              <div class="widget-data">
                <a href="recapitulatif.php?id_emp=<?php echo $_SESSION['id_membre']; ?>&nb=<?php echo 0; ?>">
                  <div class="weight-700 font-24 text-dark"> </div>
                  <div class="font-14 text-secondary weight-500">
                    Mon Recap Annuel
                  </div>
              </div>
              </a>
              <div class="widget-icon">
                <a href="recapitulatif.php?id_emp=<?php echo $_SESSION['id_membre']; ?>&nb=<?php echo 0; ?>">
                  <div class="icon" data-color="#ff5b5b">
                    <i class=" dw dw-analytics-9" aria-hidden="true"> </i>
                  </div>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="col-xl-2 col-lg-2 col-md-6 mb-20">
          <div class="card-box height-100-p widget-style3">
            <div class="d-flex flex-wrap">
              <div class="widget-data">
                <a href="conges_user.php?id_emp=<?php echo $_SESSION['id_membre']; ?>&nb=<?php echo 0; ?>" class="dropdown-toggle no-arrow">
                  <div class="weight-700 font-24 text-dark"></div>
                  <div class="font-14 text-secondary weight-500">
                    Mes Congés
                  </div>
              </div>
              </a>
              <div class="widget-icon">
                <a href="conges_user.php?id_emp=<?php echo $_SESSION['id_membre']; ?>&nb=<?php echo 0; ?>" class="dropdown-toggle no-arrow">
                  <div class="icon" data-color="#ff5b5b">
                    <i class="bi bi-calendar-week"></i>
                  </div>
                </a>
              </div>
            </div>
          </div>
        </div>


        <div class="col-xl-2 col-lg-2 col-md-6 mb-20">
          <div class="card-box height-100-p widget-style3">
            <div class="d-flex flex-wrap">
              <div class="widget-data">
                <a href="organigramme.php?id_emp=<?php echo $_SESSION['id_membre']; ?>&nb=<?php echo 0; ?>">
                  <div class="weight-700 font-24 text-dark"></div>
                  <div class="font-14 text-secondary weight-500">
                    Organigramme
                  </div>
              </div>
              </a>
              <div class="widget-icon">
                <a href="organigramme.php?id_emp=<?php echo $_SESSION['id_membre']; ?>&nb=<?php echo 0; ?>">
                  <div class="icon" data-color="#09cc06">
                    <i class=" fa fa-sitemap "></i>
                  </div>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="col-xl-2 col-lg-2 col-md-6 mb-20">
          <div class="card-box height-100-p widget-style3">
            <div class="d-flex flex-wrap">
              <div class="widget-data">
                <a href="ma_division.php?id_emp=<?php echo $_SESSION['id_membre']; ?>&nb=<?php echo 0; ?>">
                  <div class="weight-700 font-24 text-dark"></div>
                  <div class="font-14 text-secondary weight-500">
                    Nos Missions
                  </div>
              </div>
              </a>
              <div class="widget-icon">
                <a href="ma_division.php?id_emp=<?php echo $_SESSION['id_membre']; ?>&nb=<?php echo 0; ?>">
                  <div class="icon" data-color="#09cc06">
                    <i class="fi-torsos-all-female"></i>
                  </div>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    <?php  } ?>

    <?php
    if ($_SESSION['droit_membre'] === 'SSC') {
    ?>
      <?php include_once 'index_ssc.php'; ?>

    <?php  } ?>
    <?php
    if ($_SESSION['droit_membre'] === 'SDRH') {
    ?>
      <?php include_once 'index_sdrh.php'; ?>

    <?php  } ?>
    <?php
    if ($_SESSION['droit_membre'] === 'SAAS') {
    ?>
      <?php include_once 'index_saas.php'; ?>

    <?php  } ?>
    <?php
    if ($_SESSION['droit_membre'] === 'SDS') {
    ?>
      <?php include_once 'index_sds.php'; ?>

    <?php  } ?>
    <?php
    if ($_SESSION['droit_membre'] === 'SC') {
    ?>
      <?php include_once 'index_sc.php'; ?>

    <?php  } ?>
    <?php
    if ($_SESSION['droit_membre'] === 'BR') {
    ?>
      <?php include_once 'index_br.php'; ?>

    <?php  } ?>
    <?php
    if ($_SESSION['droit_membre'] === 'BA') {
    ?>
      <?php include_once 'index_ba.php'; ?>

    <?php  } ?>
    <?php
    if ($_SESSION['droit_membre'] === 'BS') {
    ?>
      <?php include_once 'index_bs.php'; ?>

    <?php  } ?>
    <?php
    if ($_SESSION['droit_membre'] === 'BD') {
    ?>
      <?php include_once 'index_bd.php'; ?>

    <?php  } ?>
    <?php
    if ($_SESSION['droit_membre'] === 'BAAS') {
    ?>
      <?php include_once 'index_baas.php'; ?>

    <?php  } ?>
    <?php include_once 'footer.php'; ?>
    <!-- welcome modal start -->


    <script src="src/plugins/apexcharts/apexcharts.min.js"></script>

    <!-- welcome modal end -->
    <script src="src/plugins/sweetalert2/sweetalert2.all.js"></script>
    <!--   Core JS Files   -->
    <script src="assets/js/core/jquery-3.7.1.min.js"></script>
    <script src="assets/js/core/popper.min.js"></script>
    <script src="assets/js/core/bootstrap.min.js"></script>

    <!-- jQuery Scrollbar -->
    <script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

    <!-- Chart JS -->
    <script src="jschart/jsc/jscharting.js"></script>
    <script src="assets/js/plugin/chart.js/chart.js"></script>
    <script src="assets/js/plugin/chart.js/chartjs-plugin-datalabels.js"></script>

    <!-- jQuery Sparkline -->
    <script src="assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

    <!-- Chart Circle -->
    <script src="assets/js/plugin/chart-circle/circles.min.js"></script>

    <!-- Datatables -->
    <script src="assets/js/plugin/datatables/datatables.min.js"></script>

    <!-- Bootstrap Notify -->
    <script src="assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>

    <!-- jQuery Vector Maps -->
    <script src="assets/js/plugin/jsvectormap/jsvectormap.min.js"></script>

    <!-- js -->
    <script src="vendors/scripts/core.js"></script>
    <script src="vendors/scripts/script.min.js"></script>
    <script src="vendors/scripts/process.js"></script>
    <script src="vendors/scripts/layout-settings.js"></script>

    <script src="src/plugins/datatables/js/jquery.dataTables.min.js"></script>
    <script src="src/plugins/datatables/js/dataTables.bootstrap4.min.js"></script>
    <script src="src/plugins/datatables/js/dataTables.responsive.min.js"></script>
    <script src="src/plugins/datatables/js/responsive.bootstrap4.min.js"></script>

    <script src="src/plugins/jQuery-Knob-master/jquery.knob.min.js"></script>
    <script src="vendors/scripts/knob-chart-setting.js"></script>
    <!-- Monthly js -->
    <script src="assets/plugins/monthly/monthly.js" type="text/javascript"></script>


    <!-- End Google Tag Manager (noscript) -->
    <script>
      // Variable pour stocker la référence du graphique

      $(document).ready(function() {
        // Obtenir la première valeur du sélect
        var annee = $("#annee_select").val();
        $('#annee_py2').text(annee);
        $.ajax({
          url: 'db/get_count.php', // Remplacez par le chemin du fichier de traitement
          type: 'POST',
          data: {
            annee: annee
          },
          success: function(response) {

            // Afficher le résultat dans l'élément souhaité
            var data = JSON.parse(response);
            var $nombre_1 = data.homme;
            var $nombre_2 = data.femme;
            var $nombre_3 = data.cab;
            var $nombre_4 = data.daaf;
            var $nombre_5 = data.derd;
            var $nombre_6 = data.depp;
            var $nombre_7 = data.dexval;
            var $nombre_8 = data.cadre;
            var $nombre_9 = data.agent;
            var $nombre_10 = data.agent_m;
            var $nombre_t = $nombre_1 + $nombre_2;

            $('#h_eff').text($nombre_1);
            $('#f_eff').text($nombre_2);
            $('#t_eff').text($nombre_t);
            $('#t_cab').text($nombre_3);
            $('#t_daaf').text($nombre_4);
            $('#t_derd').text($nombre_5);
            $('#t_depp').text($nombre_6);
            $('#t_dexval').text($nombre_7);
            $('#t_cadre').text($nombre_8);
            $('#t_agent').text($nombre_9);
            $('#t_agent_m').text($nombre_10);
            $('#annee_sat').text(annee);
            $('#annee_sat2').text(annee);
            $('#annee_sat3').text(annee);
            $('#annee_sat4').text(annee);
            $('#annee_sat5').text(annee);
            $('#annee_sat6').text(annee);
            $('#annee_sat7').text(annee);
            $('#annee_sat8').text(annee);
            $('#annee_sat9').text(annee);
          }
        });
        $("#annee_select").change(function() {
          var annee = $(this).val();
          $('#annee_py2').text(annee);
          // Si le graphique existe déjà, le détruire


          $.ajax({
            url: 'db/get_count.php', // Remplacez par le chemin du fichier de traitement
            type: 'POST',
            data: {
              annee: annee
            },
            success: function(response) {
              // Afficher le résultat dans l'élément souhaité
              var data = JSON.parse(response);

              var $nombre_1 = data.homme;
              var $nombre_2 = data.femme;
              var $nombre_3 = data.cab;
              var $nombre_4 = data.daaf;
              var $nombre_5 = data.derd;
              var $nombre_6 = data.depp;
              var $nombre_7 = data.dexval;
              var $nombre_8 = data.cadre;
              var $nombre_9 = data.agent;
              var $nombre_10 = data.agent_m;
              var $nombre_t = $nombre_1 + $nombre_2;

              $('#h_eff').text($nombre_1);
              $('#f_eff').text($nombre_2);
              $('#t_eff').text($nombre_t);
              $('#t_cab').text($nombre_3);
              $('#t_daaf').text($nombre_4);
              $('#t_derd').text($nombre_5);
              $('#t_depp').text($nombre_6);
              $('#t_dexval').text($nombre_7);
              $('#t_cadre').text($nombre_8);
              $('#t_agent').text($nombre_9);
              $('#t_agent_m').text($nombre_10);
              $('#annee_sat').text(annee);
              $('#annee_sat2').text(annee);
              $('#annee_sat3').text(annee);
              $('#annee_sat4').text(annee);
              $('#annee_sat5').text(annee);

            }
          });
        });
      });
    </script>
    <script>
      <?php
      if ($_SESSION['droit_membre'] == 'DG' || $_SESSION['droit_membre'] == 'DAAF'|| $_SESSION['droit_membre'] == 'DEXVAL') {
      ?>
        console.log("droit");
        let myChart3;
        let myMultipleBarChart;
        let myMultipleBarChart3;
        let myMultipleBarChart4;
        let myChart4; // Variable pour garder la référence au graphique
        const ctx1 = document.getElementById('myChart3').getContext('2d');
        const ctx2 = document.getElementById('multipleBarChart').getContext('2d');
        const ctx3 = document.getElementById('multipleBarChart2').getContext('2d');

        const ctx4 = document.getElementById('multipleBarChart4').getContext('2d');
        // Préparez les données pour Chart.js


        function createChart() {
          var annee = $("#annee_select").val();
          $.ajax({
            url: 'db/get_stat_data.php?annee=' + annee,
            method: 'GET',
            success: function(data) {
              const data1 = data.slice(0, 12);
              const data2 = data.slice(12, 24);
              const data3 = data.slice(24);
              console.log(data);
              const chartData = {
                labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc'],
                datasets: [{
                    label: 'Cadre',
                    data: data1,
                    backgroundColor: "#1d7af3", // Bleu clair

                    borderWidth: 1
                  },
                  {
                    label: 'Agent de Maîtrise',
                    data: data2,
                    backgroundColor: "#59d05d", // Jaune clair

                    borderWidth: 1
                  },
                  {
                    label: 'Agent d\'Exécution',
                    data: data3,
                    backgroundColor: "#f3545d", // Vert clair

                    borderWidth: 1
                  }
                ]
              };

              myChart3 = new Chart(ctx1, {
                type: 'bar',
                data: chartData,
                options: {
                  scales: {
                    y: {
                      beginAtZero: true,
                      ticks: {
                        // Configuration des ticks pour afficher uniquement des entiers
                        stepSize: 1 // Chaque tick sera affiché tous les 1
                      }
                    }
                  },
                  plugins: {
                    datalabels: {
                      anchor: 'end',
                      align: 'end',
                      color: 'black',
                      font: {
                        weight: 'bold'
                      },
                      formatter: (value) => {
                        return value;
                      }
                    }
                  }
                },
                plugins: [ChartDataLabels]
              });

            },
            error: function(err) {
              console.error('Erreur lors de la récupération des données:', err);
            }
          });
        }

        function masse_sal() {
          var annee_sal = $("#annee_select").val();
          $.ajax({
            url: 'db/get_stat_data.php?annee_sal=' + annee_sal,
            method: 'GET',
            success: function(data) {
              const data1 = data.slice(0, 12);
              const data2 = data.slice(12, 24);
              const data3 = data.slice(24, 36);
              const data4 = data.slice(36);
              console.log(data);
              myMultipleBarChart = new Chart(ctx2, {
                type: "line",
                data: {
                  labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec", ],
                  datasets: [{
                      label: "Cadre",
                      borderColor: "#1d7af3",
                      pointBorderColor: "#FFF",
                      pointBackgroundColor: "#1d7af3",
                      pointBorderWidth: 2,
                      pointHoverRadius: 4,
                      pointHoverBorderWidth: 1,
                      pointRadius: 4,
                      backgroundColor: "transparent",
                      fill: true,
                      borderWidth: 2,
                      data: data1,
                    },
                    {
                      label: "Agent de Maitrise",
                      borderColor: "#59d05d",
                      pointBorderColor: "#FFF",
                      pointBackgroundColor: "#59d05d",
                      pointBorderWidth: 2,
                      pointHoverRadius: 4,
                      pointHoverBorderWidth: 1,
                      pointRadius: 4,
                      backgroundColor: "transparent",
                      fill: true,
                      borderWidth: 2,
                      data: data2,
                    },
                    {
                      label: "Agent d\'Exécution",
                      borderColor: "#FFFF00",
                      pointBorderColor: "#FFF",
                      pointBackgroundColor: "#59d05d",
                      pointBorderWidth: 2,
                      pointHoverRadius: 4,
                      pointHoverBorderWidth: 1,
                      pointRadius: 4,
                      backgroundColor: "transparent",
                      fill: true,
                      borderWidth: 2,
                      data: data3,
                    },
                    {
                      label: "Salaire Global",
                      borderColor: "#f3545d",
                      pointBorderColor: "#FFF",
                      pointBackgroundColor: "#f3545d",
                      pointBorderWidth: 2,
                      pointHoverRadius: 4,
                      pointHoverBorderWidth: 1,
                      pointRadius: 4,
                      backgroundColor: "transparent",
                      fill: true,
                      borderWidth: 2,
                      data: data4,
                    },
                  ],
                },
                options: {
                  responsive: true,
                  maintainAspectRatio: false,
                  legend: {
                    position: "top",
                  },
                  tooltips: {
                    bodySpacing: 4,
                    mode: "nearest",
                    intersect: 0,
                    position: "nearest",
                    xPadding: 10,
                    yPadding: 10,
                    caretPadding: 10,
                  },
                  layout: {
                    padding: {
                      left: 15,
                      right: 15,
                      top: 15,
                      bottom: 15
                    },
                  },
                  plugins: {
                    datalabels: {
                      anchor: 'start',

                      color: 'black',
                      font: {
                        weight: 'bold'
                      },
                      formatter: (value) => {
                        return value;
                      }
                    }
                  }
                },
                plugins: [ChartDataLabels]
              });
            },
            error: function(err) {
              console.error('Erreur lors de la récupération des données:', err);
            }
          });

        }

        function masse_prog() {
          var annee_sal = $("#annee_select").val();
          $.ajax({
            url: 'db/get_stat_data.php?annee_prog=' + annee_sal,
            method: 'GET',
            success: function(data) {
              const data1 = data.slice(0, 12);
              const data2 = data.slice(12, 24);
              const data3 = data.slice(24, 36);
              const data4 = data.slice(36);
              console.log(data);
              myMultipleBarChart4 = new Chart(ctx4, {
                type: "line",
                data: {
                  labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec", ],
                  datasets: [{
                      label: "Sous-Prog1",
                      borderColor: "#1d7af3",
                      pointBorderColor: "#FFF",
                      pointBackgroundColor: "#1d7af3",
                      pointBorderWidth: 2,
                      pointHoverRadius: 4,
                      pointHoverBorderWidth: 1,
                      pointRadius: 4,
                      backgroundColor: "transparent",
                      fill: true,
                      borderWidth: 2,
                      data: data1,
                    },
                    {
                      label: "Sous-Prog2",
                      borderColor: "#59d05d",
                      pointBorderColor: "#FFF",
                      pointBackgroundColor: "#59d05d",
                      pointBorderWidth: 2,
                      pointHoverRadius: 4,
                      pointHoverBorderWidth: 1,
                      pointRadius: 4,
                      backgroundColor: "transparent",
                      fill: true,
                      borderWidth: 2,
                      data: data2,
                    },
                    {
                      label: "Sous-Prog3",
                      borderColor: "#FFFF00",
                      pointBorderColor: "#FFF",
                      pointBackgroundColor: "#59d05d",
                      pointBorderWidth: 2,
                      pointHoverRadius: 4,
                      pointHoverBorderWidth: 1,
                      pointRadius: 4,
                      backgroundColor: "transparent",
                      fill: true,
                      borderWidth: 2,
                      data: data3,
                    },
                    {
                      label: "Salaire Global",
                      borderColor: "#f3545d",
                      pointBorderColor: "#FFF",
                      pointBackgroundColor: "#f3545d",
                      pointBorderWidth: 2,
                      pointHoverRadius: 4,
                      pointHoverBorderWidth: 1,
                      pointRadius: 4,
                      backgroundColor: "transparent",
                      fill: true,
                      borderWidth: 2,
                      data: data4,
                    },
                  ],
                },
                options: {
                  responsive: true,
                  maintainAspectRatio: false,
                  legend: {
                    position: "top",
                  },
                  tooltips: {
                    bodySpacing: 4,
                    mode: "nearest",
                    intersect: 0,
                    position: "nearest",
                    xPadding: 10,
                    yPadding: 10,
                    caretPadding: 10,
                  },
                  layout: {
                    padding: {
                      left: 15,
                      right: 15,
                      top: 15,
                      bottom: 15
                    },
                  },
                  plugins: {
                    datalabels: {
                      anchor: 'start',

                      color: 'black',
                      font: {
                        weight: 'bold'
                      },
                      formatter: (value) => {
                        return value;
                      }
                    }
                  }
                },
                plugins: [ChartDataLabels]
              });
            },
            error: function(err) {
              console.error('Erreur lors de la récupération des données:', err);
            }
          });

        }

        function refreshChart() {
          // Si le graphique existe déjà, on le détruit avant de le recréer
          if (myChart3) {
            myChart3.destroy();
          }
          if (myMultipleBarChart) {
            myMultipleBarChart.destroy();
          }
          if (myMultipleBarChart3) {
            myMultipleBarChart3.destroy();
          }
          if (myMultipleBarChart4) {
            myMultipleBarChart4.destroy();
          }
          if (chart) {
            chart.destroy();
          }
          // S'il y a un graphique précédemment créé, détruisez-le
          createChart();
          masse_sal();

        }

        var chart; // Déclarez une variable pour garder la référence au graphique

        function effectif_chart() {
          var annee = $("#annee_select").val();
          $.ajax({
            url: 'db/get_count.php',
            type: 'POST',
            data: {
              annee: annee
            },
            success: function(response) {
              var data = JSON.parse(response);
              var $nombre_1 = data.homme;
              var $nombre_2 = data.femme;
              var $nombre_t = $nombre_1 + $nombre_2;

              if ($nombre_t > 0) {
                var pourh = ($nombre_1 * 100 / $nombre_t).toFixed(2);
                var pourf = ($nombre_2 * 100 / $nombre_t).toFixed(2);

                // Conversion des pourcentages en valeurs réelles
                pourh = parseFloat(pourh);
                pourf = parseFloat(pourf);

                console.log("Pourcentage Hommes : " + pourh);
                console.log("Pourcentage Femmes : " + pourf);

                var secto = {
                  series: [pourh, pourf],
                  chart: {
                    type: 'pie',
                  },
                  labels: ['Hommes: ' + pourh + '%', 'Femmes: ' + pourf + '%', 'Effectif Total: ' + $nombre_t],
                  responsive: [{
                    breakpoint: 480,
                    options: {
                      chart: {
                        width: 200
                      },
                      legend: {
                        position: 'bottom'
                      }
                    }
                  }],
                  legend: {
                    position: 'right',
                    offsetY: 0,
                    height: 230
                  }
                };
                chart = new ApexCharts(document.querySelector("#chart_eff"), secto);
                chart.render();
                document.getElementById('id_secto').onclick = function() {
                  chart.dataURI().then(function(uri) {
                    var link = document.createElement('a');
                    link.href = uri.imgURI;
                    link.download = 'diagramme_secteur.png';
                    link.click();
                  });
                };
              } else {
                console.log("Aucun effectif disponible pour l'année sélectionnée.");
              }
            },
            error: function(xhr, status, error) {
              console.error("Erreur lors de la requête AJAX:", status, error);
            }
          });
        }
        $(document).ready(function() {
          createChart();
          masse_sal();
          masse_sal_dir();
          updateProgressBar();
          pyramide();
          effectif_chart();
          masse_prog();

        });
        $("#annee_select").change(function() {
          refreshChart();
          updateProgressBar();
          masse_sal_dir();
          pyramide();
          effectif_chart();
          masse_prog();
        });
        $("#annee_debut").change(function() {
          updateProgressBar();
        });
        $("#annee_fin").change(function() {
          updateProgressBar();
        });

        function masse_sal_dir() {
          var annee_sal = $("#annee_select").val();
          $.ajax({
            url: 'db/get_stat_data.php?annee_sal_dir=' + annee_sal,
            method: 'GET',
            success: function(data) {
              const data1 = data.slice(0, 12);
              const data2 = data.slice(12, 24);
              const data3 = data.slice(24, 36);
              const data4 = data.slice(36, 48);
              const data5 = data.slice(48, 60);
              const data6 = data.slice(60, 72);
              const data7 = data.slice(72);
              console.log(data2);
              myMultipleBarChart3 = new Chart(ctx3, {
                type: "line",
                data: {
                  labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec", ],
                  datasets: [{
                      label: "CAB & PCA",
                      borderColor: "#1d7af3",
                      pointBorderColor: "#FFF",
                      pointBackgroundColor: "#1d7af3",
                      pointBorderWidth: 2,
                      pointHoverRadius: 4,
                      pointHoverBorderWidth: 1,
                      pointRadius: 4,
                      backgroundColor: "transparent",
                      fill: true,
                      borderWidth: 2,
                      data: data1,
                    },
                    {
                      label: "DAAF",
                      borderColor: "#59d05d",
                      pointBorderColor: "#FFF",
                      pointBackgroundColor: "#59d05d",
                      pointBorderWidth: 2,
                      pointHoverRadius: 4,
                      pointHoverBorderWidth: 1,
                      pointRadius: 4,
                      backgroundColor: "transparent",
                      fill: true,
                      borderWidth: 2,
                      data: data2,
                    },
                    {
                      label: "DEXDEF",
                      borderColor: "#FFFF00",
                      pointBorderColor: "#FFF",
                      pointBackgroundColor: "#FFFF00",
                      pointBorderWidth: 2,
                      pointHoverRadius: 4,
                      pointHoverBorderWidth: 1,
                      pointRadius: 4,
                      backgroundColor: "transparent",
                      fill: true,
                      borderWidth: 2,
                      data: data3,
                    },
                    {
                      label: "DEXVAL",
                      borderColor: "#A52A2A",
                      pointBorderColor: "#FFF",
                      pointBackgroundColor: "#A52A2A",
                      pointBorderWidth: 2,
                      pointHoverRadius: 4,
                      pointHoverBorderWidth: 1,
                      pointRadius: 4,
                      backgroundColor: "transparent",
                      fill: true,
                      borderWidth: 2,
                      data: data4,
                    },
                    {
                      label: "DEPP",
                      borderColor: "#f3545d",
                      pointBorderColor: "#FFF",
                      pointBackgroundColor: "#f3545d",
                      pointBorderWidth: 2,
                      pointHoverRadius: 4,
                      pointHoverBorderWidth: 1,
                      pointRadius: 4,
                      backgroundColor: "transparent",
                      fill: true,
                      borderWidth: 2,
                      data: data5,
                    },
                    {
                      label: "SD ",
                      borderColor: "#000000",
                      pointBorderColor: "#FFF",
                      pointBackgroundColor: "#4B0082",
                      pointBorderWidth: 2,
                      pointHoverRadius: 4,
                      pointHoverBorderWidth: 1,
                      pointRadius: 4,
                      backgroundColor: "transparent",
                      fill: true,
                      borderWidth: 2,
                      data: data6,
                    },
                    {
                      label: "Global Salaire ",
                      borderColor: "#4B0082",
                      pointBorderColor: "#FFF",
                      pointBackgroundColor: "#4B0082",
                      pointBorderWidth: 2,
                      pointHoverRadius: 4,
                      pointHoverBorderWidth: 1,
                      pointRadius: 4,
                      backgroundColor: "transparent",
                      fill: true,
                      borderWidth: 2,
                      data: data7,
                    },
                  ],
                },
                options: {
                  responsive: true,
                  maintainAspectRatio: false,
                  legend: {
                    position: "top",
                  },
                  tooltips: {
                    bodySpacing: 4,
                    mode: "nearest",
                    intersect: 0,
                    position: "nearest",
                    xPadding: 10,
                    yPadding: 10,
                    caretPadding: 10,
                  },
                  layout: {
                    padding: {
                      left: 15,
                      right: 15,
                      top: 15,
                      bottom: 15
                    },
                  },
                  scales: {
                    y: {
                      min: 500000,
                    }
                  },
                  plugins: {
                    datalabels: {
                      anchor: 'start',

                      color: 'black',
                      font: {
                        weight: 'bold'
                      },
                      formatter: (value) => {
                        return value;
                      }
                    }
                  }
                },
                plugins: [ChartDataLabels]
              });
            },
            error: function(err) {
              console.error('Erreur lors de la récupération des données:', err);
            }
          });

        }

        function updateProgressBar() {
          var fin = $("#annee_fin").val();
          var debut = $("#annee_debut").val();
          var en_cour = $("#annee_select").val();
          if (debut > fin) {
            alert("Bien vouloir choisir une periode correcte!");
            return;
          }
          $.ajax({
            url: 'db/get_recru.php', // Remplacez par le chemin du fichier de traitement
            type: 'POST',
            data: {
              annee_recru: fin,
              debut: debut,
              en_cour: en_cour
            },
            success: function(response) {
              // Afficher le résultat dans l'élément souhaité
              var data = JSON.parse(response);
              var $cadre = data.cadre;
              $('#prog1_1').text(data.prog1_1);
              $('#prog2_1').text(data.prog2_1);
              $('#prog3_1').text(data.prog3_1);

              $('#nb_cab_1').text(data.nb_cab_1);
              $('#nb_deval_1').text(data.nb_deval_1);
              $('#nb_cab_dexdef_1').text(data.nb_cab_dexdef_1);
              $('#nb_cab_daaf_1').text(data.nb_cab_daaf_1);
              $('#nb_cab_depp_1').text(data.nb_cab_depp_1);
              $('#nb_cab_sd_1').text(data.nb_cab_sd_1);

              $('#prog1_2').text(data.prog1_2);
              $('#prog2_2').text(data.prog2_2);
              $('#prog3_2').text(data.prog3_2);

              $('#nb_cab_2').text(data.nb_cab_2);
              $('#nb_deval_2').text(data.nb_deval_2);
              $('#nb_cab_dexdef_2').text(data.nb_cab_dexdef_2);
              $('#nb_cab_daaf_2').text(data.nb_cab_daaf_2);
              $('#nb_cab_depp_2').text(data.nb_cab_depp_2);
              $('#nb_cab_sd_2').text(data.nb_cab_sd_2);

              $('#prog1_3').text(data.prog1_3);
              $('#prog2_3').text(data.prog2_3);
              $('#prog3_3').text(data.prog3_3);

              $('#nb_cab_3').text(data.nb_cab_3);
              $('#nb_deval_3').text(data.nb_deval_3);
              $('#nb_cab_dexdef_3').text(data.nb_cab_dexdef_3);
              $('#nb_cab_daaf_3').text(data.nb_cab_daaf_3);
              $('#nb_cab_depp_3').text(data.nb_cab_depp_3);
              $('#nb_cab_sd_3').text(data.nb_cab_sd_3);

              $('#total_nbre').text(data.total_nbre);
              $('#total_prog1').text(data.total_prog1);
              $('#total_prog2').text(data.total_prog2);
              $('#total_prog3').text(data.total_prog3);

              var $cadre = data.cadre;
              var $agent_m = data.agent_m;
              var $agent_e = data.agent_e;
              var $p_cadre = data.p_cadre;
              var $p_agent_m = data.p_agent_m
              var $p_agent_e = data.p_agent_e;

              var $cadre2 = data.cadre2;
              var $agent_m2 = data.agent_m2;
              var $agent_e2 = data.agent_e2;






              const progressValue_cadre = ($cadre / $p_cadre * 100).toFixed(2);
              const progressValue_maitrise = ($agent_m / $p_agent_m * 100).toFixed(2);
              const progressValue_execution = ($agent_e / $p_agent_e * 100).toFixed(2);
              const cadreBar = document.getElementById('cadres');
              const maitriseBar = document.getElementById('maitrise');
              const executionBar = document.getElementById('execution');

              // Assurez-vous que la valeur est comprise entre 0 et 100
              const value_cadre = Math.max(0, Math.min(100, progressValue_cadre));

              // Mettez à jour la barre de progression
              cadreBar.style.width = value_cadre + '%';
              cadreBar.setAttribute('aria-valuenow', value_cadre);

              const value_maitrise = Math.max(0, Math.min(100, progressValue_maitrise));
              maitriseBar.style.width = value_maitrise + '%';
              maitriseBar.setAttribute('aria-valuenow', value_maitrise);

              const value_execution = Math.max(0, Math.min(100, progressValue_execution));
              executionBar.style.width = value_execution + '%';
              executionBar.setAttribute('aria-valuenow', value_execution);
              // Reset classes
              executionBar.classList.remove('bg-success', 'bg-warning', 'bg-danger');

              // Apply new class based on progress value
              if (progressValue_execution <= 50) {
                executionBar.classList.add('bg-success');
              } else if (progressValue_execution <= 80) {
                executionBar.classList.add('bg-warning');
              } else {
                executionBar.classList.add('bg-danger');
              }
              // Reset classes
              maitriseBar.classList.remove('bg-success', 'bg-warning', 'bg-danger');

              // Apply new class based on progress value
              if (progressValue_maitrise <= 50) {
                maitriseBar.classList.add('bg-success');
              } else if (progressValue_maitrise <= 80) {
                maitriseBar.classList.add('bg-warning');
              } else {
                maitriseBar.classList.add('bg-danger');
              }
              // Reset classes
              cadreBar.classList.remove('bg-success', 'bg-warning', 'bg-danger');

              // Apply new class based on progress value
              if (progressValue_cadre <= 50) {
                cadreBar.classList.add('bg-success');
              } else if (progressValue_cadre <= 80) {
                cadreBar.classList.add('bg-warning');
              } else {
                cadreBar.classList.add('bg-danger');
              }
              console.log(progressValue_cadre);
              console.log(progressValue_maitrise);
              console.log(progressValue_execution);
              $('#pour_cadre').text(progressValue_cadre);
              $('#pour_maitrise').text(progressValue_maitrise);
              $('#pour_execution').text(progressValue_execution);

              $('#cadre').text($cadre);
              $('#p_cadre').text($p_cadre);
              $('#cadre2').text($cadre2);

              $('#agent_m').text($agent_m);
              $('#agent_m_2').text($agent_m2);
              $('#p_agent_m').text($p_agent_m);

              $('#agent_e').text($agent_e);
              $('#p_agent_e').text($p_agent_e);
              $('#agent_e_2').text($agent_e2);
            }
          });
        }
        $("#annee_debut").change(function() {
          updateProgressBar();


        });
    </script>
    <script>
      // Sélectionnez le lien
      const notifLink = document.getElementById("notifDropdown");

      // Ajoutez un gestionnaire d'événement pour le clic
      notifLink.addEventListener("click", function() {
        // Récupérez l'id_membre de l'attribut data-id-membre
        const idMembre = this.dataset.idMembre;

        // Envoyez une requête AJAX
        $.ajax({
          url: 'db/valider_temporaire.php', // Remplacez par le chemin du fichier de traitement
          type: 'POST',
          data: {
            idMembre: idMembre
          },
          success: function(response) {
            // Afficher le résultat dans l'élément souhaité
            var data = JSON.parse(response);

          }
        });
      });
      <?php
      }
      ?>
      //monthly calender
      $('#m_calendar').monthly({
        mode: 'event',
        //jsonUrl: 'events.json',
        //dataType: 'json'
        xmlUrl: 'events.xml'
      });

      function start2() {
        alert("way");
      }

      function alert(message) {
        swal({
          type: 'error',
          title: 'Oops...',
          text: message,
        })
      }

      function success(nom) {
        swal({
          title: 'Reussie!',
          text: 'Données de M./Mlle/Mme :' + nom + ' mises à jours',
          type: 'success',
          showCancelButton: false,
          confirmButtonClass: 'btn btn-success',

        })
      };

      function start(mois, moi, year) {


        console.log(year);
        if (mois === "0") {
          alert("Bien vouloir demarrer un nouveau mois!");
          return;
        }

        swal({
          title: 'Vous êtes sur le point de Génerer les salaires du mois de : ' + moi + ' ?',
          text: "Êtes vous sur de vouloir continuer ?",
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
              url: 'db/calcul_salaire.php',
              method: 'POST',
              data: {
                mois: mois,
                year: year
              },
              success: function(response) {

                var data = JSON.parse(response);
                console.log(data);
                if (data === "stop") {

                  alert("Verifiez que les primes de tous les personnels sont definies");
                  return;
                } else {

                  $('#process_bar').modal('show');

                  animateProgressBar(response);

                }

              },
              error: function() {
                console.error('Erreur lors de la suppression.');
              }
            });
          }
        });
      }

      function success2() {
        swal({
          title: 'Salaires Genérés avec Succès!',
          text: '',
          type: 'success',
          showCancelButton: false,
          confirmButtonClass: 'btn btn-success',
        })
      };

      function animateProgressBar(response) {
        let progress = 0;
        let interval = setInterval(() => {
          if (progress > response) {
            console.log(response);
            clearInterval(interval);
          } else {
            $('.dial2').val(progress);
            $('.dial2').trigger('change');
            message = "Traitement efectué à " + response + "%"
            $('#nombre').text(message)
            progress++;
          }
        }, 50); // 50ms pour une animation fluide
      }

      function done() {
        document.addEventListener('click', function() {
          window.location.href = 'paie.php'

        });
      }

      function pyramide() {
        var annee = $("#annee_select").val();
        $('#annee_py').text(annee);
        $.ajax({
          url: 'db/get_stat_data.php?annee_py=' + annee,
          method: 'GET',
          success: function(data) {
            const data1 = data.slice(0, 12);
            const data2 = data.slice(12, 24);
            console.log(data2[0]);
            var chart = JSC.chart('chartDiv', {
              debug: true,
              type: 'horizontal column',
              title_label_text: 'Effectif du CENEEMA en ' + annee,
              yAxis: {
                scale_type: 'stacked',
                tickInterval: 1,
                defaultTick_label_text: '{Math.abs(%Value)}'
              },
              xAxis: {
                label_text: 'Age',
                crosshair_enabled: true
              },
              defaultTooltip_label_text: 'Ages %xValue:<br><b>%points</b>',
              defaultPoint_tooltip: '%icon {Math.abs(%Value)}',
              legend_template: '%name %icon {Math.abs(%Value)}',
              series: [{
                  name: 'Hommes',

                  points: [
                    data1[0],
                    data1[1],
                    data1[2],
                    data1[3],
                    data1[4],
                    data1[5],
                    data1[6],
                    data1[7],
                    data1[8],
                    data1[9],
                    data1[10],
                    data1[11]
                  ]
                },
                {
                  name: 'Femmes',
                  points: [
                    data2[0],
                    data2[1],
                    data2[2],
                    data2[3],
                    data2[4],
                    data2[5],
                    data2[6],
                    data2[7],
                    data2[8],
                    data2[9],
                    data2[10],
                    data2[11]

                  ]
                }
              ]
            });
            // Fonction pour télécharger l'image
            document.getElementById('downloadPyramide').onclick = function() {
              // Utilisation de HTMLCanvasElement.toDataURL() pour capturer le graphique
              var canvas = document.querySelector('#chartDiv canvas'); // Sélectionner le canvas du graphique
              if (canvas) {
                var imgData = canvas.toDataURL('image/jpg'); // Exporter le canvas au format PNG
                var link = document.createElement('a');
                link.href = imgData;
                link.download = 'graphique.jpg'; // Nom du fichier à télécharger
                link.click(); // Simuler un clic pour télécharger
              } else {
                console.error("Canvas non trouvé.");
              }
            };
          }
        });
      }



      function perso(nb) {
        var annee = $("#annee_select").val();
        window.location.href = 'personnel.php?nb=' + nb + '&annee=' + annee;
      }
      // Code pour le téléchargement du graphique
    </script>

    </body>

</html>