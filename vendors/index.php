<?php 
session_start();
if ((!isset($_SESSION['droit_membre'])))
header("location:../index.php");
?>
<!-- <?php 

var_dump($_SESSION);


?> -->

<!DOCTYPE html>

<html lang="fr"> 

    <head>
        <title>AGEF-CENEEMA</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="description" content="CodedThemes">
        <meta name="keywords" content=" Admin , Responsive, Landing, Bootstrap, App, Template, Mobile, iOS, Android, apple, creative app">
        <meta name="author" content="CodedThemes">
        <!-- Favicon icon -->
        <link rel="icon" href="assets/images/ceneemaa.png" type="image/x-icon">
        <!-- Google font-->
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600" rel="stylesheet">
        <!-- Required Fremwork -->
        <link rel="stylesheet" type="text/css" href="assets/css/bootstrap/css/bootstrap.min.css">
        <!-- themify-icons line icon -->
        <link rel="stylesheet" type="text/css" href="assets/icon/themify-icons/themify-icons.css">
        <!-- ico font -->
        <link rel="stylesheet" type="text/css" href="assets/icon/icofont/css/icofont.css">
        <!-- Style.css -->
        <link rel="stylesheet" type="text/css" href="assets/css/style.css">
        <link rel="stylesheet" type="text/css" href="assets/css/jquery.mCustomScrollbar.css">
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css">
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap4.min.css">
        <style type="text/css">
            #spinner{
            position: absolute;
            top: 180%;
            left: 40%;
            }
            .row {
  justify-content: center;
}
        </style>
    </head>

    <body>
        <!-- Pre-loader start -->
        <div class="theme-loader">
            <div class="ball-scale">
                <div class='contain'>
                    <div class="ring">
                        <div class="frame"></div>
                    </div>
                    <div class="ring">
                        <div class="frame"></div>
                    </div>
                    <div class="ring">

                        <div class="frame"></div>
                    </div>
                    <div class="ring">
                        <div class="frame"></div>
                    </div>
                    <div class="ring">
                        <div class="frame"></div>
                    </div>
                    <div class="ring">
                        <div class="frame"></div>
                    </div>
                    <div class="ring">
                        <div class="frame"></div>
                    </div>
                    <div class="ring">
                        <div class="frame"></div>
                    </div>
                    <div class="ring">
                        <div class="frame"></div>
                    </div>
                    <div class="ring">
                        <div class="frame"></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Pre-loader end -->
        <div id="pcoded" class="pcoded">
            <div class="pcoded-overlay-box"></div>
            <div class="pcoded-container navbar-wrapper">
                <nav class="navbar header-navbar pcoded-header">
                    <div class="navbar-wrapper">
                        <div class="navbar-logo">
                            <a class="mobile-menu" id="mobile-collapse" href="#!">
                                <i class="ti-menu"></i>
                            </a>
                            <a class="mobile-search morphsearch-search" href="#">
                                <i class="ti-search"></i>
                            </a>
                            <a href="index.php">
                            
                                <img class="img-fluid" src="assets/images/ceneemaa.png" width="70" height="70" alt="Theme-Logo" />
                                <h9>&nbsp;&nbsp;AGEF<span>-CENEEMA</span></h9>
                            </a>
                            <a class="mobile-options">
                                <i class="ti-more"></i>
                            </a>
                        </div>
                        <div class="navbar-container container-fluid">
                            <ul class="nav-left">
                                <li>
                                    <div class="sidebar_toggle"><a href="javascript:void(0)"><i class="ti-menu"></i></a></div>
                                </li>
                                <li>
                                    <a href="#!" onclick="javascript:toggleFullScreen()">
                                        <i class="ti-fullscreen"></i>
                                    </a>
                                </li>
                            </ul>
                            <ul class="nav-right">
                                <li class="header-notification">
                                    <a href="#!">
                                        <i class="ti-bell"></i>
                                        <span class="badge bg-c-pink"></span>
                                    </a>
                                    <ul class="show-notification">
                                        <li>
                                            <h6>Notifications</h6>
                                            <label class="label label-danger">Nouvelles</label>
                                        </li>
                                        <li>
                                        <?php
                                        
                                        include_once('../db/conn.php');
                                       
// Supposons que vous ayez déjà récupéré l'ID de l'utilisateur connecté à partir de votre système d'authentification
$userId = $_SESSION['id_membre'];
// Requête pour récupérer les informations de l'utilisateur connecté
$requete = mysqli_query($cfoma_mysqli, "SELECT * FROM membre WHERE id_membre = '$userId'");
$user = mysqli_fetch_assoc($requete);
$requetession = mysqli_query($cfoma_mysqli, "SELECT * FROM demarrage");
$requetession2 = mysqli_query($cfoma_mysqli, "SELECT * FROM demarrage");
// Vérifiez si l'utilisateur existe dans la base de données
if ($user) {
    $nomMembre = $user['nom_membre'];
    $photoProfil = $user['image_membre'];
    $formation = $user['formationDemandee'];
    $codeCfoma = $user['codeCfoma'];

    // Affichez les informations récupérées dans le div.media
    echo '<div class="media">';
    echo '<div class="media-body">';
    echo '<h5 class="notification-user">' . $nomMembre . '</h5>';
    echo '<img class="d-flex align-self-center img-radius" src="'.$photoProfil .'" alt="Photo de profil">';
    echo '<p class="notification-msg">Lorem ipsum dolor sit amet, consectetuer elit.</p>';
    echo '<span class="notification-time">30 minutes ago</span>';
    echo '</div>';
    echo '</div>';
}

?>

                                        </li>                                       
                                    </ul>
                                </li>
                                <li class="user-profile header-notification">
                                    <a href="#!">
                                    <img src="<?php echo $photoProfil ;?>" alt='Photo de profil' class='profile-pictures    '>
                                       
    									<span><?php echo $nomMembre ;?></span>
                                        <i class="ti-angle-down"></i>
                                    </a>
                                    <ul class="show-notification profile-notification">
                                        <li>
                                            <a href="#!">
                                                <i class="ti-settings"></i> Paramètres
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#">
                                                <i class="ti-user"></i> Profil
                                            </a>
                                        </li>
                                       
                                        <li>
                                            <a href="auth-normal-sign-in.html">
                                                <i class="ti-layout-sidebar-left"></i> <a href = "logout.php">Deconnexion</a>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
                <div class="pcoded-main-container">
                    <div class="pcoded-wrapper">
                        <div class="pcoded-main-container">
                            <div class="pcoded-wrapper">
                                <nav class="pcoded-navbar">
                                    <div class="sidebar_toggle"><a href="#"><i class="icon-close icons"></i></a></div>
                                    <div class="pcoded-inner-navbar main-menu">
                                        <div class="pcoded-navigatio-lavel" data-i18n="nav.category.navigation"></div>
                                        <ul class="pcoded-item pcoded-left-item">
                                            <li class="active">
                                                <a href="./index.php">
                                                <img src="assets/images/bord.png" class="image" style="width: 45px; height: 45px;">
                                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Tableau de bord</span>
                                                    <span class="pcoded-mcaret"></span>
                                                    <hr>
                                                </a>
                                            </li>                           
                                        </ul>
      

                                        <div class="pcoded-navigatio-lavel" data-i18n="nav.category.forms">Gestionnaire de données</div>
                                        <ul class="pcoded-item pcoded-left-item">
                                      
                                            
                                        <?php  if ( $_SESSION['droit_membre']==1 || $_SESSION['droit_membre']==2 ) {?>
                                            <li>
                                                <a onclick="goPage('./demarrage.php');" href= "#inscriptions.php">
                                                <img   src="assets/images/demarrer.jpg"  class="image" style="margin-right:12px; width: 45px; height: 45px;">
                                                    <span class="pcoded-mtext" style="font-family:Maiandra GD; color:green;font-size:12pt;" data-i18n="nav.form-components.main">Demarrer une Session</span>
                                                    <span class="pcoded-mcaret"></span>
                                                </a>
                                            </li>
                                             <li>
                                                <a onclick="goPage('./inscriptions.php');" href= "#inscriptions.php">
                                                <img   src="assets/images/demande.png"  class="image" style="margin-right:12px; width: 45px; height: 45px;">
                                                    <span class="pcoded-mtext" style="font-family:Maiandra GD; color:green;font-size:12pt;" data-i18n="nav.form-components.main">Valider les Inscriptions</span>
                                                    <span class="pcoded-mcaret"></span>
                                                </a>
                                            </li>
                                                <li>
                                                <a onclick="goPage('./personnel_utilisateur.php');" href="#">
                                                <img  src="assets/images/personnel.png"  class="image" style="margin-right:8px; width: 45px; height: 45px;">
                                                    <span class="pcoded-mtext" style="font-family:Maiandra GD; color:green;font-size:12pt;" data-i18n="nav.form-components.main">Personnels & utilisateur</span>
                                                    <span class="pcoded-mcaret"></span>
                                                </a>
                                            </li>

                                            <li>
                                                <a onclick="openModalFormation();" href="#">
                                                <img  src="assets/images/apprenant.png" class="image" style="margin-right:12px; width: 55px; height: 55px;">
                                                    <span class="pcoded-mtext" style="font-family:Maiandra GD; color:green;font-size:12pt;" data-i18n="nav.form-components.main">Liste d'apprenant</span>
                                                    <span class="pcoded-mcaret"></span>
                                                    </a>
                                            </li>
                                            <li>
                                                <a onclick="openModalModule();" href="#">
                                                <img src="assets/images/module.png" class="image" style="margin-right:14px;width: 42px; height: 45px;">
                                                    <span class="pcoded-mtext" style="font-family:Maiandra GD; color:green;font-size:12pt;" data-i18n="nav.form-components.main">Modules</span>
                                                    <span class="pcoded-mcaret"></span>
                                                </a>
                                            </li>
                                            <li>
                                                <a onclick="openModalaffectation();" href="#">
                                                <img src="assets/images/affec.png"  class="image" style="width: 25px; height: 25px;">
                                                <img src="assets/images/tation.png"  class="image" style="margin-right:12px; width: 45px; height: 45px;">
                                                    <span class="pcoded-mtext" style="font-family:Maiandra GD; color:green;font-size:12pt;" data-i18n="nav.form-components.main">Affection Module</span>
                                                    <span class="pcoded-mcaret"></span>
                                                </a>
                                            </li>
                                            <li>
                                                <a  onclick="openModalPlaning();" href="#">
                                                <img src="assets/images/planning.png"  class="image" style="margin-right:14px; width: 45px; height: 45px;">
                                                    <span class="pcoded-mtext" style="font-family:Maiandra GD; color:green;font-size:12pt;" data-i18n="nav.form-components.main">Planning de Session</span>
                                                    <span class="pcoded-mcaret"></span>
                                                </a>

                                            </li>
                                            <li>
                                            <a  onclick="openModalemploitemps();" href="#">
                                            <img src="assets/images/emploi.png"  class="image" style="margin-right:12px; width: 45px; height: 45px;">
                                                    <span class="pcoded-mtext" style="font-family:Maiandra GD; color:green;font-size:12pt;" data-i18n="nav.form-components.main">Creer Un Emploi de temps</span>
                                                    <span class="pcoded-mcaret"></span>
                                                </a>
                                            </li>
                                           
                                            <li>
                                                <a onclick="openModalBadge();" href="#">
                                                <img src="assets/images/badge.png"  class="image" style="margin-right:14px; width: 45px; height: 45px;">
                                                    <span class="pcoded-mtext" style="font-family:Maiandra GD; color:green;font-size:12pt;" data-i18n="nav.form-components.main">Badge Apprenant</span>
                                                    <span class="pcoded-mcaret"></span>
                                                </a>
                                            </li>
                                            
                                            <li>
                                                <a onclick="openModalAbscence();" href="#">
                         
                                                <img src="assets/images/absent.png"  class="image" style="margin-right:14px; width: 45px; height: 45px;">
                                                    <span class="pcoded-mtext" style="font-family:Maiandra GD; color:green;font-size:12pt;" data-i18n="nav.form-components.main">Absences</span>
                                                    <span class="pcoded-mcaret"></span>
                                                </a>
                                            </li>
                                            <li>
                                                <a onclick="openModalNote();" href="#">
                                                <img src="assets/images/note.png"  class="image" style="margin-right:14px; width: 45px; height: 45px;">
                                                    <span class="pcoded-mtext" style="font-family:Maiandra GD; color:green;font-size:12pt;" data-i18n="nav.form-components.main"> Inserrer Notes</span>
                                                    <span class="pcoded-mcaret"></span>
                                                </a>
                                                </li>
                                                <li>
                                                <a onclick="openModalconsulterNote();" href="#">
                                                <img src="assets/images/consulte.png"  class="image" style="margin-right:14px; width: 45px; height: 45px;">
                                                    <span class="pcoded-mtext" style="font-family:Maiandra GD; color:green;font-size:12pt;" data-i18n="nav.form-components.main"> consulter Notes</span>
                                                    <span class="pcoded-mcaret"></span>
                                                </a>
                                            </li>
                                            <li>
                                            <a onclick="openModalconsulterRNote();" href="#">
                                            <img src="assets/images/releve.png"  class="image" style="margin-right:14px; width: 45px; height: 45px;">
                                                    <span class="pcoded-mtext" style="font-family:Maiandra GD; color:green;font-size:12pt;" data-i18n="nav.form-components.main">Relevés de Note</span>
                                                    <span class="pcoded-mcaret"></span>
                                                </a>
                                            </li>
                                            <li>
                                                <a onclick="openModaldeliberation();" href="#">
                                                    <span class="pcoded-micon"><i class="ti-layers"></i><b>FC</b></span>
                                                    <span class="pcoded-mtext" style="font-family:Maiandra GD; color:green;font-size:12pt;"  data-i18n="nav.form-components.main">deliberation</span>
                                                    <span class="pcoded-mcaret"></span>
                                                </a>
                                            </li>
                                            <li>
                                                <a onclick="openModalPv();" href="#">
                                                <img src="assets/images/diplome.png"  class="image" style="margin-right:14px; width: 45px; height: 45px;">
                                                    <span class="pcoded-mtext" style="font-family:Maiandra GD; color:green;font-size:12pt;" data-i18n="nav.form-components.main">Proccès Verbal</span>
                                                    <span class="pcoded-mcaret"></span>
                                                </a>
                                            </li>
                                            <li>
                                                <a onclick="openModalAttestation();" href="#">
                                                <img src="assets/images/diplom.png"  class="image" style="margin-right:14px; width: 45px; height: 45px;">
                                                    <span class="pcoded-mtext" style="font-family:Maiandra GD; color:green;font-size:12pt;" data-i18n="nav.form-components.main">Attestation de Formation</span>
                                                    <span class="pcoded-mcaret"></span>
                                                </a>
                                            </li>
                                            <li>
                                                <a onclick="openModalPayement();" href="#">
                                                <img src="assets/images/frais.png"  class="image" style="margin-right:14px; width: 45px; height: 45px;">
                                                    <span class="pcoded-mtext" style="font-family:Maiandra GD; color:green;font-size:12pt;" data-i18n="nav.form-components.main">Frais de Scolarité</span> 
                                                    <span class="pcoded-mcaret"></span>
                                                </a>
                                            </li>
                                            <li>
                                            <a onclick="goPage('./dortoirs.php');" href="#">
                                            <img src="assets/images/dortoir.png"  class="image" style="margin-right:14px; width: 45px; height: 45px;">
                                                    <span class="pcoded-mtext" style="font-family:Maiandra GD; color:green;font-size:12pt;" data-i18n="nav.form-components.main">Dortoirs</span>
                                                    <span class="pcoded-mcaret"></span>
                                                </a>
                                            </li>
                                           
                                            <li>
                                            <a  onclick="openModalSuivi();" href="#">
                                            <img src="assets/images/suivi.png"  class="image" style="margin-right:14px; width: 45px; height: 45px;">
                                                    <span class="pcoded-mtext" style="font-family:Maiandra GD; color:green;font-size:12pt;" data-i18n="nav.form-components.main">Statistiques</span>
                                                    <span class="pcoded-mcaret"></span>
                                                </a>
                                            </li>
                                            <li>
                                            <a onclick="goPage('./cloture.php');" href="#">
                                            <img src="assets/images/fermer.png"  class="image" style="margin-right:14px; width: 45px; height: 45px;">
                                                    <span class="pcoded-mtext" style="font-family:Maiandra GD; color:green;font-size:12pt;" data-i18n="nav.form-components.main">Clôture</span>
                                                    <span class="pcoded-mcaret"></span>
                                                </a>
                                            </li>
                                           
                                            <li>
                                            <?php }?>     
                                            <?php  if ($_SESSION['droit_membre']==5  ) {?>  
                                                <li>
                                                <a  onclick=" goPage('./planingsession.php?k='+<?php echo $formation ;?>);" href="#">
                                                <img src="assets/images/planning.png"  class="image" style="margin-right:14px; width: 45px; height: 45px;">
                                                    <span class="pcoded-mtext" style="font-family:Maiandra GD; color:green;font-size:12pt;" data-i18n="nav.form-components.main">Planning de Session</span>
                                                    <span class="pcoded-mcaret"></span>
                                                </a>

                                            </li>
                                                <li>
                                            <a  onclick=" goPage('./emploitemps.php?k='+<?php echo $formation ;?>);" href="#">
                                            <img src="assets/images/emploi.png"  class="image" style="margin-right:12px; width: 45px; height: 45px;">
                                                    <span class="pcoded-mtext" style="font-family:Maiandra GD; color:green;font-size:12pt;" data-i18n="nav.form-components.main">Mon Emploi de Temps</span>
                                                    <span class="pcoded-mcaret"></span>
                                                </a>
                                            </li>
                                            <li>
                                            <li>
                                            <a  onclick=" goPage('./modul.php?k='+<?php echo $formation ;?>);" href="#">
                                                <img src="assets/images/module.png" class="image" style="margin-right:14px;width: 42px; height: 45px;">
                                                    <span class="pcoded-mtext" style="font-family:Maiandra GD; color:green;font-size:12pt;" data-i18n="nav.form-components.main">Mes Modules</span>
                                                    <span class="pcoded-mcaret"></span>
                                                </a>
                                            </li>
                                            <li>
                                            <a  onclick=" goPage('./consulternotes.php?k='+<?php echo $formation ;?>);" href="#">
                                                <img src="assets/images/consulte.png"  class="image" style="margin-right:14px; width: 45px; height: 45px;">
                                                    <span class="pcoded-mtext" style="font-family:Maiandra GD; color:green;font-size:12pt;" data-i18n="nav.form-components.main"> consulter Notes</span>
                                                    <span class="pcoded-mcaret"></span>
                                                </a>
                                            </li>
                                            <li>
                                            <a  onclick=" goPage('./relevernote.php?k='+<?php echo $formation ;?>);" href="#">
                                            <img src="assets/images/releve.png"  class="image" style="margin-right:14px; width: 45px; height: 45px;">
                                                    <span class="pcoded-mtext" style="font-family:Maiandra GD; color:green;font-size:12pt;" data-i18n="nav.form-components.main">Relevés de Note</span>
                                                    <span class="pcoded-mcaret"></span>
                                                </a>
                                            </li>
                                            <li>
                                            <a onclick="goPage('./consulter_absence.php?k=<?php echo $formation ;?>&codeCfoma=<?php echo $codeCfoma;?>');" href="#">
                         
                                                <img src="assets/images/absent.png"  class="image" style="margin-right:14px; width: 45px; height: 45px;">
                                                    <span class="pcoded-mtext" style="font-family:Maiandra GD; color:green;font-size:12pt;" data-i18n="nav.form-components.main"> Consuter Mes Absences</span>
                                                    <span class="pcoded-mcaret"></span>
                                                </a>
                                            </li>
                                            <?php }?>
                                        </ul>                                                         
                                    </div>
                                </nav>
                                <div class="pcoded-content">
    <div class="pcoded-inner-content">
        <div class="main-body">
            <div class="page-wrapper" id="content">
                <div class="page-body">
                    <div class="row">
                        <div class="col-12">
                            <!-- card1 start -->
                            <div class="card widget-card-1">
                                <div class="card-block">
                                    <div class="form-group row">
                                        <div class="col-sm-8">
                                            <img src="assets/images/tracteur.png" class="card1-icon" alt="Tracteur">
                                            <span style="font-size: 23px; color: #febd33;">Application de Gestion des Formations du CENEEMA</span>
                                                        </div>
                                                       
                                                        <div class="col-sm-2">
                                                        <?php   
if ($_SESSION['droit_membre'] == 1 || $_SESSION['droit_membre'] == 2) {   
?>   
    <select class="form-control" name="annee" id="annee" > 
        <?php  
        while ($ses = mysqli_fetch_assoc($requetession)) { 
        ?> 
        <?php if( !empty($ses['ouvert']) ){ ?>
            <option><?php echo $ses['ouvert']; ?></option> 
        <?php } ?>
        <?php if( !empty($ses['ferme']) ){ ?>
            <option><?php echo $ses['ferme']; ?></option> 
        <?php } ?>
        <?php 
        } 
        ?>
    </select>
<?php
}
?>
    
                                                        <?php  if ($_SESSION['droit_membre']==5 ) {?>  
                                                            <h5><?php echo "Année  :" .$user['annee_formation'] ; ?></h5>
                                                            <?php }?>
                                                    </div>
                                                        <div class="col-sm-2">
                                                        <?php  
if ($_SESSION['droit_membre'] == 1 || $_SESSION['droit_membre'] == 2) {  
?>  
    <select class="form-control" name="session" id="session">
        <?php 
        while ($sess = mysqli_fetch_assoc($requetession2)) {
        ?>
            <option><?php echo $sess['sessionFormation']; ?></option>
          
        <?php
        }
        ?>
    </select>
<?php  
} 
?>
                                                            <?php  if ($_SESSION['droit_membre']==5 ) {?>  
                                                            <h5><?php echo "Année  :" .$user['sessionFormation'] ; ?></h5>
                                                            <?php }?>


                                                        </div>
                                                       
                                                        </div>
                                                    </div>
                                                    </div>
                                                   
                                                    </div>
                                                    </div>
                                                        </div>
                                                        <?php  if ($_SESSION['droit_membre']==1 || $_SESSION['droit_membre']==2 ) {?>     
                                                    <center> <span style="font-size: 23px; color: #FF0000;">Les demandes de formation en attente</span></center> 
                                                   
                                                    <div class ="row">
                                                   
                                                        <!-- card1 start -->
                                                        <div class="col-md-4 col-xl-3">
                                                            <div class="card widget-card-1">
                                                                <div class="card-block-small">
                                                                <img src="assets/images/tracteur.png"  class="card1-icon" alt="Tracteur">
                                                                <span class="text-c-red f-w-600" style="font-size: 17px;color:  #febd33;">UTILISATEURS</span>
                                                                
                                                                <strong> <p> <h6 id="formation1"></h6> </p>
                                                                               <p> <h6 id="formation2"></h6> </p></strong>

                                                                   <div>
                                                                       
                                                                       </div>
                                                                   </div>
                                                               </div>
                                                           </div>
                                                       
                                                        <!-- card1 end -->
                                                      
                                                        <!-- card1 start -->
                                                        <div class="col-md-4 col-xl-3">
                                                            <div class="card widget-card-1">
                                                                <div class="card-block-small">
                                                                <img src="assets/images/picto-formateur.png"  class="card1-icon" alt="formateur">
                                                                <span class="text-c-red f-w-600" style="font-size: 18px; color:  #ff3c00;">FORMATEURS</span>
                                                                <p> <h6 id="formation3"></h6>  </p>
                                                                               <p> <h6 id="formation4"></h6>  </p>
                                                                   <div>
                                                                       
                                                                       </div>
                                                                   </div>
                                                               </div>
                                                           </div>
                                                        <!-- card1 end -->
                                                        <!-- card1 start -->
                                                        <div class="col-md-4 col-xl-3">
                                                            <div class="card widget-card-1">
                                                                <div class="card-block-small">
                                                                <img src="assets/images/artisan.png"  class="card1-icon" alt="fabricant">
                                                                <span class="text-c-red f-w-600" style="font-size: 17px;color:  #56333d;">FABRICANTS</span>
                                                                
                                                                <p><h6 id="formation5"></h6> </p>
            
                                                                <div>

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                        <!-- card1 end -->
                                                        <!-- card1 start -->
                                                        <div class="col-md-4 col-xl-3">
                                                            <div class="card widget-card-1">
                                                                <div class="card-block-small">
                                                                <img src="assets/images/stage.jpg"  class="card1-icon" alt="stage">
                                                                <span class="text-c-red f-w-600" style="font-size: 17px;color:  #d09a06;">STAGIAIRES</span>
                                                                <p><h6 id="stage1"></h6> </p> 
                                                                   <p> <h6 id="stage2"> </h6> </p>
                                                                    <div>
                                                                     
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- card1 end -->
                                                        </div>
                                                        
                                                        <?php }?> 
                                                      
                                                        
                                                        
                                                        <?php  if ($_SESSION['droit_membre']==1 || $_SESSION['droit_membre']==2 ) {?>
                                                        <center><span style="font-size: 23px;color: #00FF00;">Les Apprenants inscris Par fomation</span></center>
                                                    <div class ="row">
                                                   
                                                  
                                                        <!-- card1 start -->
                                                        <div class="col-md-4 col-xl-3">
                                                            <div class="card widget-card-1">
                                                                <div class="card-block-small">
                                                                <img src="assets/images/tracteur.png"  class="card1-icon" alt="Tracteur">
                                                                <span class="text-c-red f-w-600" style="font-size: 17px;color:  #febd33;">UTILISATEURS</span>
                                                                
                                                                <strong> <p> <h6 id="formation11"></h6> </p>
                                                                               <p> <h6 id="formation21"></h6> </p></strong>

                                                                   <div>
                                                                       
                                                                       </div>
                                                                   </div>
                                                               </div>
                                                           </div>
                                                       
                                                        <!-- card1 end -->
                                                      
                                                        <!-- card1 start -->
                                                        <div class="col-md-4 col-xl-3">
                                                            <div class="card widget-card-1">
                                                                <div class="card-block-small">
                                                                <img src="assets/images/picto-formateur.png"  class="card1-icon" alt="formateur">
                                                                <span class="text-c-red f-w-600" style="font-size: 18px; color:  #ff3c00;">FORMATEURS</span>
                                                                <p> <h6 id="formation31"></h6>  </p>
                                                                               <p> <h6 id="formation41"></h6>  </p>
                                                                   <div>
                                                                       
                                                                       </div>
                                                                   </div>
                                                               </div>
                                                           </div>
                                                        <!-- card1 end -->
                                                        <!-- card1 start -->
                                                        <div class="col-md-4 col-xl-3">
                                                            <div class="card widget-card-1">
                                                                <div class="card-block-small">
                                                                <img src="assets/images/artisan.png"  class="card1-icon" alt="fabricant">
                                                                <span class="text-c-red f-w-600" style="font-size: 17px;color:  #56333d;">FABRICANTS</span>
                                                                
                                                                <p><h6 id="formation51"></h6> </p>
            
                                                                <div>

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                        <!-- card1 end -->
                                                        <!-- card1 start -->
                                                        <div class="col-md-4 col-xl-3">
                                                            <div class="card widget-card-1">
                                                                <div class="card-block-small">
                                                                <img src="assets/images/stage.jpg"  class="card1-icon" alt="stage">
                                                                <span class="text-c-red f-w-600" style="font-size: 17px;color:  #d09a06;">STAGIAIRES</span>
                                                                <p><h6 id="stage11"></h6> </p> 
                                                                   <p> <h6 id="stage21"> </h6> </p>
                                                                    <div>
                                                                     
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- card1 end -->
                                                        </div>
                                                        <?php }?>  

                                                    </div>
                                                </div>
                                            </div>
                                           
                                            <div id="styleSelector">

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                </div>
                        </div>
                        
                        </div>
                        

                                    
                       
                    </div>
                </div>
            </div>
        </div>
  
        <!-- Modal -->

        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Sélectionnez une formation</h5>
               <!--  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
              </div>
              <div class="modal-body">
                <select class="form-control" name="formationDemandee" id="selectBox" onchange="chooseFormation();">
                    <option>------</option>
                    <optgroup label="i-Formation des utilisateurs des machines agricoles">
                        <option value="1">Récyclage</option>
                        <option value="2">Formation complète</option>
                    </optgroup>
                    <optgroup label="ii-Formation des formateurs">
                        <option value="3">Récyclage</option>
                        <option value="4">Formation complète</option>
                    </optgroup>
                    <option value="5">iii-Formation des fabricants locaux</option>
                    <optgroup label="iv-Stages">
                        <option value="6">Académique</option>
                        <option value="7">Professionnel</option>
                    </optgroup>
                </select>
              </div>                                                  
                    
             <!--  <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
              </div> -->
            </div>
          </div>
        </div>
        <div class="modal fade" id="exampleModalAttestation" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Sélectionnez une formation</h5>
               <!--  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
              </div>
              <div class="modal-body">
                <select class="form-control" name="formationDemandee" id="selectBoxatt" onchange="chooseAttestation();">
                    <option>------</option>
                    <optgroup label="i-Formation des utilisateurs des machines agricoles">
                        <option value="1">Récyclage</option>
                        <option value="2">Formation complète</option>
                    </optgroup>
                    <optgroup label="ii-Formation des formateurs">
                        <option value="3">Récyclage</option>
                        <option value="4">Formation complète</option>
                    </optgroup>
                    <option value="5">iii-Formation des fabricants locaux</option>
                    <optgroup label="iv-Stages">
                        <option value="6">Académique</option>
                        <option value="7">Professionnel</option>
                    </optgroup>
                </select>
              </div>                                                  
                    
             <!--  <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
              </div> -->
            </div>
          </div>
        </div>
        <div class="modal fade" id="exampleModalBadge" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Sélectionnez une formation</h5>
               <!--  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
              </div>
              <div class="modal-body">
                <select class="form-control" name="formationDemandee" id="selectBoxbad" onchange="chooseBadge();">
                    <option>------</option>
                    <optgroup label="i-Formation des utilisateurs des machines agricoles">
                        <option value="1">Récyclage</option>
                        <option value="2">Formation complète</option>
                    </optgroup>
                    <optgroup label="ii-Formation des formateurs">
                        <option value="3">Récyclage</option>
                        <option value="4">Formation complète</option>
                    </optgroup>
                    <option value="5">iii-Formation des fabricants locaux</option>
                    <optgroup label="iv-Stages">
                        <option value="6">Académique</option>
                        <option value="7">Professionnel</option>
                    </optgroup>
                </select>
              </div>                                                  
                    
             <!--  <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
              </div> -->
            </div>
          </div>
        </div>
        <div class="modal fade" id="exampleModalSuivi" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Sélectionnez une formation</h5>
               <!--  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
              </div>
              <div class="modal-body">
                <select class="form-control" name="formationDemandee" id="selectBoxstat" onchange="chooseSuivi();">
                    <option>------</option>
                    <optgroup label="i-Formation des utilisateurs des machines agricoles">
                        <option value="1">Récyclage</option>
                        <option value="2">Formation complète</option>
                    </optgroup>
                    <optgroup label="ii-Formation des formateurs">
                        <option value="3">Récyclage</option>
                        <option value="4">Formation complète</option>
                    </optgroup>
                    <option value="5">iii-Formation des fabricants locaux</option>
                    <optgroup label="iv-Stages">
                        <option value="6">Académique</option>
                        <option value="7">Professionnel</option>
                    </optgroup>
                </select>
              </div>                                                  
                    
             <!--  <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
              </div> -->
            </div>
          </div>
        </div>
        <div class="modal fade" id="exampleModalModule" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog ">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Sélectionnez une formation</h5>
               <!--  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
              </div>
              <div class="modal-body">
                <select class="form-control" name="formationDemandee" id="selectBoxm" onchange="chooseModule();">
                    <option>------</option>
                    <optgroup label="i-Formation des utilisateurs des machines agricoles">
                        <option value="1" >Récyclage</option>
                        <option value="2">Formation complète</option>
                    </optgroup>
                    <optgroup label="ii-Formation des formateurs">
                        <option value="3">Récyclage</option>
                        <option value="4">Formation complète</option>
                    </optgroup>
                    <option value="5">iii-Formation des fabricants locaux</option>

                </select>
              </div> 
                           <!--  <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
              </div> -->
            </div>
          </div>
        </div>
        <div class="modal fade" id="exampleModalNote" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog ">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Sélectionnez une formation</h5>
               <!--  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
              </div>
              <div class="modal-body">
                <select class="form-control" name="formationDemandee" id="selectBoxn" onchange="chooseNote();">
                    <option>------</option>
                    <optgroup label="i-Formation des utilisateurs des machines agricoles">
                        <option value="1">Récyclage</option>
                        <option value="2">Formation complète</option>
                    </optgroup>
                    <optgroup label="ii-Formation des formateurs">
                        <option value="3">Récyclage</option>
                        <option value="4">Formation complète</option>
                    </optgroup>
                    <option value="5">iii-Formation des fabricants locaux</option>

                </select>
              </div> 
                           <!--  <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
              </div> -->
            </div>
          </div>
        </div>
        <div class="modal fade" id="exampleModalconsulterNote" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog ">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Sélectionnez une formation</h5>
               <!--  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
              </div>
        <div class="modal-body">
                <select class="form-control" name="formationDemandee" id="selectBoxcn" onchange="chooseconsulterNote();">
                    <option>------</option>
                    <optgroup label="i-Formation des utilisateurs des machines agricoles">
                        <option value="1">Récyclage</option>
                        <option value="2">Formation complète</option>
                    </optgroup>
                    <optgroup label="ii-Formation des formateurs">
                        <option value="3">Récyclage</option>
                        <option value="4">Formation complète</option>
                    </optgroup>
                    <option value="5">iii-Formation des fabricants locaux</option>

                </select>
              </div> 
                           <!--  <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
              </div> -->
            </div>
          </div>
        </div>
        <div class="modal fade" id="exampleModalconsulterRNote" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog ">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Sélectionnez une formation</h5>
               <!--  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
              </div>
        <div class="modal-body">
                <select class="form-control" name="formationDemandee" id="selectBoxr" onchange="chooseconsulterRNote();">
                    <option>------</option>
                    <optgroup label="i-Formation des utilisateurs des machines agricoles">
                        <option value="1">Récyclage</option>
                        <option value="2">Formation complète</option>
                    </optgroup>
                    <optgroup label="ii-Formation des formateurs">
                        <option value="3">Récyclage</option>
                        <option value="4">Formation complète</option>
                    </optgroup>
                    <option value="5">iii-Formation des fabricants locaux</option>

                </select>
              </div> 
                           <!--  <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
              </div> -->
            </div>
          </div>
        </div>
        <div class="modal fade" id="exampleModalAffection" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog ">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Sélectionnez une formation</h5>
               <!--  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
              </div>
              <div class="modal-body">
                <select class="form-control" name="formationDemandee" id="selectBoxa" onchange="chooseaffectation();">
                    <option>------</option>
                    <optgroup label="i-Formation des utilisateurs des machines agricoles">
                        <option value="1">Récyclage</option>
                        <option value="2">Formation complète</option>
                    </optgroup>
                    <optgroup label="ii-Formation des formateurs">
                        <option value="3">Récyclage</option>
                        <option value="4">Formation complète</option>
                    </optgroup>
                    <option value="5">iii-Formation des fabricants locaux</option>

                </select>
              </div> 
                           <!--  <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
              </div> -->
            </div>
          </div>
        </div>
        <div class="modal fade" id="exampleModalUtilisateur" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog ">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Sélectionnez une formation</h5>
               <!--  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
              </div>
              <div class="modal-body">
                <select class="form-control" name="formationDemandee" id="selectBoxu" onchange="chooseutilisateur();">
                    <option>------</option>
                    <optgroup label="i-Formation des utilisateurs des machines agricoles">
                        <option value="1">Récyclage</option>
                        <option value="2">Formation complète</option>
                    </optgroup>
                    <optgroup label="ii-Formation des formateurs">
                        <option value="3">Récyclage</option>
                        <option value="4">Formation complète</option>
                    </optgroup>
                    <option value="5">iii-Formation des fabricants locaux</option>

                </select>
              </div> 
                           <!--  <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
              </div> -->
            </div>
          </div>
        </div>
        <div class="modal fade" id="exampleModalemploitemps" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog ">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Sélectionnez une formation</h5>
               <!--  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
              </div>
              <div class="modal-body">
                <select class="form-control" name="formationDemandee" id="selectBoxe" onchange="chooseemploitemps();">
                    <option>------</option>
                    <optgroup label="i-Formation des utilisateurs des machines agricoles">
                        <option value="1">Récyclage</option>
                        <option value="2">Formation complète</option>
                    </optgroup>
                    <optgroup label="ii-Formation des formateurs">
                        <option value="3">Récyclage</option>
                        <option value="4">Formation complète</option>
                    </optgroup>
                    <option value="5">iii-Formation des fabricants locaux</option>

                </select>
              </div> 
                           <!--  <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
              </div> -->
            </div>
          </div>
        </div>
        <div class="modal fade" id="exampleModalemploitempscon" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog ">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Sélectionnez une formation</h5>
               <!--  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
              </div>
              <div class="modal-body">
                <select class="form-control" name="formationDemandee" id="selectBoxeco" onchange="chooseemploitempscon();">
                    <option>------</option>
                    <optgroup label="i-Formation des utilisateurs des machines agricoles">
                        <option value="1">Récyclage</option>
                        <option value="2">Formation complète</option>
                    </optgroup>
                    <optgroup label="ii-Formation des formateurs">
                        <option value="3">Récyclage</option>
                        <option value="4">Formation complète</option>
                    </optgroup>
                    <option value="5">iii-Formation des fabricants locaux</option>

                </select>
              </div> 
                           <!--  <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
              </div> -->
            </div>
          </div>
        </div>
        <div class="modal fade" id="exampleModalAbscence" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog ">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Sélectionnez une formation</h5>
               <!--  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
              </div>
              <div class="modal-body">
                <select class="form-control" name="formationDemandee" id="selectBoxAb" onchange="chooseAbscence();">
                    <option>------</option>
                    <optgroup label="i-Formation des utilisateurs des machines agricoles">
                        <option value="1">Récyclage</option>
                        <option value="2">Formation complète</option>
                    </optgroup>
                    <optgroup label="ii-Formation des formateurs">
                        <option value="3">Récyclage</option>
                        <option value="4">Formation complète</option>
                    </optgroup>
                    <option value="5">iii-Formation des fabricants locaux</option>

                </select>
              </div> 
                           <!--  <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
              </div> -->
            </div>
          </div>
        </div>
        <div class="modal fade" id="exampleModalPlanning" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog ">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Sélectionnez une formation</h5>
               <!--  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
              </div>
              <div class="modal-body">
                <select class="form-control" name="formationDemandee" id="selectBoxp" onchange="choosePlanning();">
                    <option>------</option>
                    <optgroup label="i-Formation des utilisateurs des machines agricoles">
                        <option value="1">Récyclage</option>
                        <option value="2">Formation complète</option>
                    </optgroup>
                    <optgroup label="ii-Formation des formateurs">
                        <option value="3">Récyclage</option>
                        <option value="4">Formation complète</option>
                    </optgroup>
                    <option value="5">iii-Formation des fabricants locaux</option>

                </select>
              </div> 
                           <!--  <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
              </div> -->
            </div>
          </div>
        </div>
        <div class="modal fade" id="exampleModalPayement" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog ">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Sélectionnez une formation</h5>
               <!--  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
              </div>
              <div class="modal-body">
                <select class="form-control" name="formationDemandee" id="selectBoxpa" onchange="choosePayement();">
                    <option>------</option>
                    <optgroup label="i-Formation des utilisateurs des machines agricoles">
                        <option value="1">Récyclage</option>
                        <option value="2">Formation complète</option>
                    </optgroup>
                    <optgroup label="ii-Formation des formateurs">
                        <option value="3">Récyclage</option>
                        <option value="4">Formation complète</option>
                    </optgroup>
                    <option value="5">iii-Formation des fabricants locaux</option>

                </select>
              </div> 
                           <!--  <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
              </div> -->
            </div>
          </div>
        </div>
        <div class="modal fade" id="exampleModalPv" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog ">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Sélectionnez une formation</h5>
               <!--  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
              </div>
              <div class="modal-body">
                <select class="form-control" name="formationDemandee" id="selectBoxpv" onchange="choosePv();">
                    <option>------</option>
                    <optgroup label="i-Formation des utilisateurs des machines agricoles">
                        <option value="1">Récyclage</option>
                        <option value="2">Formation complète</option>
                    </optgroup>
                    <optgroup label="ii-Formation des formateurs">
                        <option value="3">Récyclage</option>
                        <option value="4">Formation complète</option>
                    </optgroup>
                    <option value="5">iii-Formation des fabricants locaux</option>

                </select>
              </div> 
                           <!--  <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
              </div> -->
            </div>
          </div>
        </div>
        <div class="modal fade" id="exampleModalTypenote" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog ">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Sélectionnez le type de Note</h5>
               <!--  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
              </div>
              <div class="modal-body">
                <select class="form-control" name="formationDemandee" id="selectBoxtypenote" onchange="chooseTypenote();">
                    <option>------</option>
                    <optgroup label="i-Note dez la Phase Theorique :NKOLBISSON">
                    <option value="1">Note Theorique</option>
                              
                     
                     </optgroup>
                     <optgroup label="ii-Note de la Phase Pratique : NANGA EBOKO">
                    <option value="2">Note Pratique</option>

                     </optgroup>
                     </optgroup>
                     <optgroup label="Matières complementaires">
                    <option value="3">Complément</option>
                              
               
                     </optgroup>
                       

                </select>
              </div> 
                           <!--  <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
              </div> -->
            </div>
          </div>
        </div>
        <style>
    .image:hover {
        transform: translate(10px, 10px);
    }
</style>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        
        <script>
            function goPageAndScroll(url, anchor) {
    window.location.href = url + '#' + anchor;
}
    // Fonction pour mettre à jour les données en fonction de l'année et de la session sélectionnées
    function updateData(annee, session) {
        // Appeler le script PHP pour récupérer les données en fonction de l'année et de la session
        $.ajax({
            url: '../db/get_data.php',
            type: 'POST',
            data: { annee: annee, session: session },
            success: function(response) {
                var data = JSON.parse(response);

                var $nombre_1= data.recyclage1;
                var $nombre_2= data.formationComplete2;
                var $nombre_3 = data.recyclage3;
                var $nombre_4 = data.formationComplete4;
                var nombreRecyclage = data.recyclage5;
                var $nombre_6 = data.stageacademique;
                var $nombre_7 = data.stageprofessionel;

                var $ombre_1= data.recyclage11;
                var $ombre_2= data.formationComplete21;
                var $ombre_3 = data.recyclage31;
                var $ombre_4 = data.formationComplete41;
                var  $ombre_6 = data.stageacademique1;
                var $ombre_5 = data.recyclage51;
                var $ombre_6 = data.stageacademique1;
                var $ombre_7 = data.stageprofessionel1;

                // Mettre à jour les valeurs affichées
                $('#formation1').text('Demandes en Recyclage: ' +  $ombre_1 );
                $('#formation2').text('Demandes en Formation complète: ' +$ombre_2);
                $('#formation3').text('Demandes en Recyclage: ' +  $ombre_3);
                $('#formation4').text('Demandes en Formation complète: ' + $ombre_4);
            
                $('#formation5').text('Demandes en Formation complète: ' +  $ombre_5);
                $('#stage1').text('Demandes en Stage Academique: ' + $ombre_6 );
                $('#stage2').text('Demandes en Stage Professionnel: ' + $ombre_7 );

                $('#formation11').text('Inscrits en Recyclage: ' +  $nombre_1 );
                $('#formation21').text('Inscrits en Formation complète: ' +$nombre_2);
                $('#formation31').text('Inscrits en Recyclage: ' +  $nombre_3);
                $('#formation41').text('Inscrits en Formation complète: ' + $nombre_4);
               
                $('#formation51').text('Inscrits en Formation complète: ' +  nombreRecyclage);
                $('#stage11').text('Inscrits en Stage Academique: ' + $nombre_6 );
                $('#stage21').text('Inscrits en Stage Professionnel: ' + $nombre_7 );
                
            }
        });
    }
      
    // Écouter les changements de l'année et de la session sélectionnées dans le formulaire
    $('#annee, #session').change(function() {
        var selectedYear = $('#annee').val();
        var selectedSession = $('#session').val();
        updateData(selectedYear, selectedSession);
    });

    // Appeler la fonction initiale avec l'année et la session actuellement sélectionnées dans le formulaire
    var initialYear = $('#annee').val();
    var initialSession = $('#session').val();
    updateData(initialYear, initialSession);

</script>
        <!-- Required Jquery -->
        <script type="text/javascript" src="assets/js/jquery/jquery.min.js"></script>
        <script type="text/javascript" src="assets/js/jquery-ui/jquery-ui.min.js"></script>
        <script type="text/javascript" src="assets/js/popper.js/popper.min.js"></script>
        <script type="text/javascript" src="assets/js/bootstrap/js/bootstrap.min.js"></script>
        <!-- data table js -->
        <script src="assets/js/jquery.dataTables.min.js"></script>
        <script src="assets/js/dataTables.bootstrap4.min.js"></script>
        <!-- jquery slimscroll js -->
        <script type="text/javascript" src="assets/js/jquery-slimscroll/jquery.slimscroll.js"></script>
        <!-- modernizr js -->
        <script type="text/javascript" src="assets/js/modernizr/modernizr.js"></script>
        <!-- am chart -->
        <script src="assets/pages/widget/amchart/amcharts.min.js"></script>
        <script src="assets/pages/widget/amchart/serial.min.js"></script>
        <!-- Todo js -->
        <script type="text/javascript " src="assets/pages/todo/todo.js "></script>
        <!-- Custom js -->
        <script type="text/javascript" src="assets/pages/dashboard/custom-dashboard.js"></script>
        <script type="text/javascript" src="assets/js/script.js"></script>
        <script type="text/javascript " src="assets/js/SmoothScroll.js"></script>
        <script src="assets/js/pcoded.min.js"></script>
        <script src="assets/js/demo-12.js"></script>
        <script src="assets/js/jquery.mCustomScrollbar.concat.min.js"></script>
        <script src="assets/js/route.js"></script>
        <script>
            var $window = $(window);
            var nav = $('.fixed-button');
            $window.scroll(function(){
                if ($window.scrollTop() >= 200) {
                    nav.addClass('active');
                }else {
                    nav.removeClass('active');
                }
            });

            function openModalFormation(){
                $('#exampleModal').modal('show');
            }
            function openModalAttestation(){
                $('#exampleModalAttestation').modal('show');
            }
            function openModalBadge(){
                $('#exampleModalBadge').modal('show');
            }
            function openModalPv(){
                $('#exampleModalPv').modal('show');
            }
            function openModalSuivi(){
                $('#exampleModalSuivi').modal('show');
            }
            function openModalModule(){
                $('#exampleModalModule').modal('show');
            }
            function openModalAbscence(){
                $('#exampleModalAbscence').modal('show');
            }
            function openModalPlaning(){
                $('#exampleModalPlanning').modal('show');
            }
            function openModalNote(){
                $('#exampleModalNote').modal('show');
            }
            function openModalconsulterNote(){
                $('#exampleModalconsulterNote').modal('show');
            }
            function openModalconsulterRNote(){
                $('#exampleModalconsulterRNote').modal('show');
            }
            function openModalaffectation(){
                $('#exampleModalAffection').modal('show');
            }
            function openModalutilisateur(){
                $('#exampleModalUtilisateur').modal('show');
            }
                function openModalemploitemps(){
                $('#exampleModalemploitemps').modal('show');
            }
            function openModalemploitempscon(){
                $('#exampleModalemploitempscon').modal('show');
            }
            function openModalPayement(){
                $('#exampleModalPayement').modal('show');
            }
            function choosePayement(){
              
              var selectBoxpa = document.getElementById("selectBoxpa");
              var selectedValue = selectBoxpa.options[selectBoxpa.selectedIndex].value;
              goPage('./payement.php?k='+selectedValue);
              $("#exampleModalPayement").modal('hide');
              $('#selectBoxpa').prop('selectedIndex',0);
          
          }
            function chooseFormation(){
              
                var selectBox = document.getElementById("selectBox");
                var selectedValue = selectBox.options[selectBox.selectedIndex].value;
                goPage('./formation.php?k='+selectedValue);
                $("#exampleModal").modal('hide');
                $('#selectBox').prop('selectedIndex',0);
            
            }
            function chooseAttestation(){
              
              var selectBoxatt = document.getElementById("selectBoxatt");
              var selectedValue = selectBoxatt.options[selectBoxatt.selectedIndex].value;
              goPage('./attestation.php?k='+selectedValue);
              $("#exampleModalAttestation").modal('hide');
              $('#selectBoxatt').prop('selectedIndex',0);
          
          }
          function chooseBadge(){
              
              var selectBoxbad = document.getElementById("selectBoxbad");
              var selectedValue = selectBoxbad.options[selectBoxbad.selectedIndex].value;
              goPage('./badge.php?k='+selectedValue);
              $("#exampleModalBadge").modal('hide');
              $('#selectBoxbad').prop('selectedIndex',0);
          
          }
            function chooseModule(){
              
              var selectBoxm = document.getElementById("selectBoxm");
              var selectedValue = selectBoxm.options[selectBoxm.selectedIndex].value;
              goPage('./modul.php?k='+selectedValue);
              $("#exampleModalModule").modal('hide');
              $('#selectBoxm').prop('selectedIndex',0);
          
          }
          function choosePv(){
              
              var selectBoxpv = document.getElementById("selectBoxpv");
              var selectedValue = selectBoxpv.options[selectBoxpv.selectedIndex].value;
              goPage('./pv.php?k='+selectedValue);
              $("#exampleModalPv").modal('hide');
              $('#selectBoxpv').prop('selectedIndex',0);
          
          }
          function chooseSuivi(){
              
              var selectBoxstat = document.getElementById("selectBoxstat");
              var selectedValue = selectBoxstat.options[selectBoxstat.selectedIndex].value;
              goPage('./statistiques.php?k='+selectedValue);
              $("#exampleModalSuivi").modal('hide');
              $('#selectBoxstat').prop('selectedIndex',0);
          
          }
            
            function choosePlanning(){
              
              var selectBoxp = document.getElementById("selectBoxp");
              var selectedValue = selectBoxp.options[selectBoxp.selectedIndex].value;
              goPage('./planingsession.php?k='+selectedValue);
              $("#exampleModalPlanning").modal('hide');
              $('#selectBoxp').prop('selectedIndex',0);
            }
              function chooseconsulterNote(){
              
              var selectBoxcn = document.getElementById("selectBoxcn");
              var selectedValue = selectBoxcn.options[selectBoxcn.selectedIndex].value;
              goPage('./consulternotes.php?k='+selectedValue);
              $("#exampleModalconsulterNote").modal('hide');
              $('#selectBoxcn').prop('selectedIndex',0);
          
          }
          function chooseconsulterRNote(){
              
              var selectBoxr = document.getElementById("selectBoxr");
              var selectedValue = selectBoxr.options[selectBoxr.selectedIndex].value;
              goPage('./relevernote.php?k='+selectedValue);
              $("#exampleModalconsulterRNote").modal('hide');
              $('#selectBoxr').prop('selectedIndex',0);
          
          }
          function chooseaffectation(){
              
              var selectBoxa = document.getElementById("selectBoxa");
              var selectedValue = selectBoxa.options[selectBoxa.selectedIndex].value;
              goPage('./affectationmodule.php?k='+selectedValue);
              $("#exampleModalAffection").modal('hide');
              $('#selectBoxa').prop('selectedIndex',0);
          
          }
          function chooseutilisateur(){
              
              var selectBoxu = document.getElementById("selectBoxu");
              var selectedValue = selectBoxu.options[selectBoxu.selectedIndex].value;
              goPage('./personnel_utilisateur.php?k='+selectedValue);
              $("#exampleModalUtilisateur").modal('hide');
              $('#selectBoxu').prop('selectedIndex',0);
          
          }
          function chooseemploitempscon(){
              
              var selectBoxeco = document.getElementById("selectBoxeco");
              var selectedValue = selectBoxeco.options[selectBoxeco.selectedIndex].value;
              goPage('./consulter_emploi.php?k='+selectedValue);
              $("#exampleModalemploitempscon").modal('hide');
              $('#selectBoxeco').prop('selectedIndex',0);
          
          }
          function chooseemploitemps(){
              
              var selectBoxe = document.getElementById("selectBoxe");
              var selectedValue = selectBoxe.options[selectBoxe.selectedIndex].value;
              goPage('./emploitemps.php?k='+selectedValue);
              $("#exampleModalemploitemps").modal('hide');
              $('#selectBoxe').prop('selectedIndex',0);  
          }
          function chooseAbscence(){  
              var selectBoxAb = document.getElementById("selectBoxAb");
              var selectedValue = selectBoxAb.options[selectBoxAb.selectedIndex].value;
              goPage('./abscence.php?k='+selectedValue);
              $("#exampleModalAbscence").modal('hide');
              $('#selectBoxAb').prop('selectedIndex',0);  
          }
            function afficherOptions() {
        var optionsDiv = document.getElementById("options");
        optionsDiv.style.display = "block";
    }
    function chooseTypenote(){
        var selectBoxn = document.getElementById("selectBoxn");
              var selectedValuen = selectBoxn.options[selectBoxn.selectedIndex].value;

              var selectBoxtypenote = document.getElementById("selectBoxtypenote");
              var selectedValue = selectBoxtypenote.options[selectBoxtypenote.selectedIndex].value;
            
              goPage('./note.php?n=' + selectedValue + '&k=' + selectedValuen);
              $("#exampleModalTypenote").modal('hide');
              $("#exampleModalNote").modal('hide');
              $('#selectBoxtypenote').prop('selectedIndex',0);
          
        }
    function chooseNote() {
  var selectedOption = document.getElementById("selectBoxn").value;

  // Vérifiez quelle option a été sélectionnée et effectuez l'action correspondante
  if (selectedOption == 1) {
    // Afficher la fenêtre modale pour l'option 1
    $('#exampleModalTypenote').modal('show');
  } else if (selectedOption == 2) {
    // Afficher la fenêtre modale pour l'option 2
    $('#exampleModalTypenote').modal('show');
  } else if (selectedOption == 3) {
    // Afficher la fenêtre modale pour l'option 3
    $('#exampleModalTypenote').modal('show');
  } else if (selectedOption == 4) {
    // Afficher la fenêtre modale pour l'option 4
    $('#exampleModalTypenote').modal('show');
  } else if (selectedOption == 5) {
    // Afficher la fenêtre modale pour l'option 5
    $('#exampleModalTypenote').modal('show');
  }
}

    function executerAction(action) {
        if (action === "modifier") {
            // Effectuer l'action de modification
            alert("Action de modification effectuée !");
        } else if (action === "supprimer") {
            // Effectuer l'action de suppression
            alert("Action de suppression effectuée !");
        }

        // Masquer la fenêtre déroulante après avoir sélectionné une action
        var optionsDiv = document.getElementById("options");
        optionsDiv.style.display = "none";
    }

    



       
        </script>
    </body>
</html>
