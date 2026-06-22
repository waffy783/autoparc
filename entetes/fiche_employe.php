<!DOCTYPE html>
<html>
	<head>
		<style>
			  #bul_salaire {
    font-size: 12px; /* Réduit la taille du texte */
   
    width: 100%; /* Ajuste la largeur du tableau */
  }

  #bul_salaire th, #bul_salaire td {
    padding: 3px; /* Réduit l'espacement intérieur */
    overflow: hidden; /* Cache le texte qui dépasse */

  }
			   #multi-filter-select2 {
            font-size: 9px; /* Définit la taille de police à 10px pour le tableau */
        }
	
			.section {
      display: none; /* Masquer toutes les sections par défaut */
    }
    .section.active {
      display: block; /* Afficher la section active */
    }
    .cache_date {
      display: none; /* Masquer toutes les sections par défaut */
    }
    .cache_date.active {
      display: block; /* Afficher la section active */
    }
	.sticky-header {
    position: sticky;
    top: 0;
    background-color: white; /* Assurez-vous que l'arrière-plan est opaque */
    z-index: 10; /* Pour s'assurer qu'il reste au-dessus des autres éléments */
}
.icon-large {
  font-size: 24px;  /* Taille de la police pour les icônes */
}
.icon-large {
  font-size: 24px; /* Taille de la police pour les icônes */
}

.icon-margin {
  margin-right: 10px; /* Marge à droite de l'icône (ajustez selon vos besoins) */
}
			</style>
			<link
			rel="stylesheet"
			type="text/css"
			href="src/plugins/sweetalert2/sweetalert2.css"
		/>
		<link rel="stylesheet" type="text/css" href="vendors/styles/style.css" />
	<?php include_once 'header.php'; ?>

		<div class="mobile-menu-overlay"></div>

		<div class="main-container">
			<div class="pd-ltr-20 xs-pd-20-10">
				<div class="min-height-200px">
					<div class="page-header">
						<div class="row">
							<div class="col-md-12 col-sm-12">
								<div class="title">
									<h4>Fiche de l'employé</h4>
								</div>
								<nav aria-label="breadcrumb" role="navigation">
									<ol class="breadcrumb">
									<li class="breadcrumb-item">
											<a href="accueil.php">Accueil</a>
										</li>
										<li class="breadcrumb-item">
											Gestion du Personnel
										</li>
										<li class="breadcrumb-item">
											<a href="employes.php">Les Employés</a>
										</li>
										<li class="breadcrumb-item active" aria-current="page">
											Fiche du Personnel
										</li>
									</ol>
								</nav>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 mb-30">
							<div class="pd-20 card-box height-100-p" >
								<div class="profile-photo">
								<?php
									include_once('db/conn.php');
									$result_info = mysqli_query($bri_mysqli, "SELECT * FROM employer WHERE id_emp = " . $_GET['id_emp']);
									$row = mysqli_fetch_assoc($result_info);
									$nom =$row["noms"] . " " . $row["prenoms"];
									?>
									<img
										src="<?php echo $row["photo"]; ?>"
										alt=""
										class="avatar-photo"
									/>
									<div
										class="modal fade"
										id="modal"
										tabindex="-1"
										role="dialog"
										aria-labelledby="modalLabel"
										aria-hidden="true"
									>
										
									</div>
								</div>
								<h5 class="text-center h5 mb-0"><?php echo $nom ; ?> <i onclick="statut(0.5)" class="fa fa-pencil-square-o" aria-hidden="true"></i></h5>
								<p class="text-center text-muted font-14">
								    
								</p>
				
								<div class="profile-info">
									<h5 class="mb-20 h5 text-blue">Informations</h5>
									<ul>
										<li>
											<span>Catégorie Socio Professionnelle <i onclick="cat()" class="fa fa-pencil-square-o" aria-hidden="true"></i>:</span>
											<?php echo $row["cat"] ?><?php echo $row["ech"] ?>
										</li>
										<li>
											<span>Matricule <i onclick="mat()" class="fa fa-pencil-square-o" aria-hidden="true"></i>:</span>
											<?php echo $row["matricule"] ?>
										</li>
										<li>
											<span>Type de Contrat 
											<?php $result_con = mysqli_query($bri_mysqli,"SELECT * FROM employer where id_emp = '" . $_GET['id_emp'] . "' "); 
											$row = mysqli_fetch_assoc($result_con); 
											if($row['type_cont']<>'CDI'  && $row['type_cont']<>'DTC' ){
											?>
											<i onclick="contrat()" class="fa fa-pencil-square-o" aria-hidden="true"></i>
											<?php } ?>:</span>
											<?php echo $row["type_cont"] ?>
										</li>
										<li>
											<span> Spécialité <i onclick="spe()" class="fa fa-pencil-square-o" aria-hidden="true"></i>:</span>
											<?php echo $row["specialite"] ?>
										</li>
										<li>
											<span>Fonction <i onclick="poste()" class="fa fa-pencil-square-o" aria-hidden="true"></i>:</span>
											<?php echo $row["poste_accord"] ?>
										</li>
										<li>
											<span>Poste <i onclick="statut(0.6)" class="fa fa-pencil-square-o" aria-hidden="true"></i>:</span>
											<?php echo $row["postes_r"] ?>
										</li>
										<li>
										<?php 
										include_once('db/conn.php');
										$result_av = mysqli_query($bri_mysqli,"SELECT * FROM avancement  where id_emp = '" . $_GET['id_emp'] . "' ");
										$row_count = mysqli_num_rows($result_av);
									$result_an  = mysqli_query($bri_mysqli,"SELECT * FROM employer  where id_emp = '" . $_GET['id_emp'] . "' ");
									$ancien = mysqli_fetch_assoc($result_an); 
									
									$dateRecrutement = $ancien['date_recru'];
									$dateActuelle = date('Y-m-d');
									$annee =   strtotime($dateActuelle)-strtotime($dateRecrutement);
									$annee = floor($annee / (365.25 * 24 * 60 * 60)); // Conversion en années
									$avance_t = floor($annee / 2);
									// Créer des objets DateTime
$date1 = new DateTime($dateRecrutement);
$date2 = new DateTime($dateActuelle);

// Calculer la différence
$interval = $date1->diff($date2);

// Extraire les années et les mois
$annees = $interval->y;
$mois = $interval->m;
$jours = $interval->d;
									if ($avance_t < 1) {
									$avance_t = 0;
													}                                    
								?>
											<span>Ancienneté - Avancement <i onclick="avance()" class="fa fa-pencil-square-o" aria-hidden="true"></i>:</span>
											<div class="row">
                      <div class="col-8 pe-0">
                
                    
                        <h6 class="fw-bold mb-1"><?php echo  $annees ; ?>ans <?php echo  $mois ; ?>mois et <?php echo  $jours ; ?>jours</h6>
                        <div class="text-small text-uppercase fw-bold op-8">
                          Ancienneté
                        </div>
                      </div>
                      <div class="col-4 ps-0 text-end">
                        <h3 class="fw-bold mb-1"><?php echo  $row_count ; ?>/<?php echo  $avance_t ; ?></h3>
                        <div class="text-small text-uppercase fw-bold op-8">
                          Avancement 
                        </div>
                      </div>
                    </div>
					</li>
									</ul>
								</div>
								
							
							</div>
						</div>
						<div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 mb-30">
    <div class="card-box height-100-p overflow-hidden">
        <div class=" card-box height-100-p" style="max-height: 800px; overflow: auto;">
            <div class="tab height-100-p">
                <ul class="nav nav-tabs customtab sticky-header" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#timeline" role="tab">Parcours </a>
                    </li>
                    <li class="nav-item">
                        <a id="coordonnees" class="nav-link" data-toggle="tab" href="#tasks"  role="tab">Coordonnées</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="contrat_tab"  data-toggle="tab" href="#contrat" role="tab">Contrat</a>
                    </li>
					<li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#primes_tab" role="tab">Primes</a>
                    </li>
					<li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#salaires_tab" role="tab">Salaires</a>
                    </li>
					<li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#document_tab" role="tab">Documents</a>
                    </li>
                </ul>
										
													
										<div class="tab-content">
											<!-- Timeline Tab start -->
											<div
												class="tab-pane fade show active"
												id="timeline"
												role="tabpanel"
											>
											<div class="text-right">
												<i class="fi-print icon-large icon-margin"></i>
												<i onclick="downloadPDF('<?php echo $_GET['id_emp']; ?>', '<?php echo htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $row['noms'])); ?>', '<?php echo htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $row['prenoms'])); ?>')"  class=" fi-page-export-pdf icon-large icon-margin"></i>
												</div>

												<div class="pd-20">

												<div class="row">
        <div class="col-md-6">
		<div class="profile-timeline ">
              <div class="timeline-month">
              
               <h5>Formations <i  onclick="modif('<?php echo $_GET['id_emp']; ?>', '<?php echo htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $row['noms'])); ?>', '<?php echo htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $row['prenoms'])); ?>');"   class=" fi-plus"  aria-hidden="true" data-toggle="modal" data-target="#modif"></i></h5>
              </div>
              
              <div class="profile-timeline-list">
               <ul>
               <?php 
               $result  = mysqli_query($bri_mysqli,"SELECT * FROM formations   where id_emp = '" . $_GET['id_emp'] . "' order by date_obt desc ");                                                           
               while ($post =mysqli_fetch_object($result)) { ?>
                <li>
                 
                 <div class="date"><?php echo wordwrap($post -> niveau, 9, "<br>"); ?></div>
                 <div class="task-name">
                 <i class="fa fa-mortar-board" ></i><?php echo $post -> spe; ?><span style="margin:5px;"></span><span onclick="modif_spe('<?php echo $post -> id_for; ?>', 
				 '<?php echo htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $row['noms'])); ?>',
				 '<?php echo htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $row['prenoms'])); ?>',
				 '<?php echo htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $post -> niveau)); ?>',
				 '<?php echo htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $post -> spe)); ?>',
				 '<?php echo htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $post -> ecole)); ?>',
				 '<?php echo htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $post -> date_obt)); ?>');"  class=" ti-pencil-alt" data-toggle="modal" data-target="#modif_spe">
				</span>
				<span  onclick="delete_for('<?php echo $post -> id_for; ?>')" class="icon-copy ti-trash"></span>
                 </div>
                 <p>
                 <?php echo $post -> ecole; ?>
                 </p>
                 <div class="task-time"><?php echo $post -> date_obt; ?></div>
                </li>
                <?php } ?>
				</div>
             </div>
        </div>
        <div class="col-md-6">
		<div class="profile-timeline ">
              <div class="timeline-month">
              
               <h5>Parcours Pro au CENEEMA <i  onclick="formations('<?php echo $_GET['id_emp']; ?>', '<?php echo htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $row['noms'])); ?>', '<?php echo htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $row['prenoms'])); ?>');" class=" fi-plus" aria-hidden="true" data-toggle="modal" data-target="#formation"></i></h5>
              </div>
              
              <div class="profile-timeline-list">
               <ul>
               <?php 
			    $result = mysqli_query($bri_mysqli, "SELECT p.*, d.*,c.*,s.*,b.* FROM parcours p  
				LEFT JOIN direction d on p.s_direction= d.sigle_div  
				LEFT JOIN cellule c on p.s_cellule= c.sigle_cel 
				LEFT JOIN services s on p.s_services =s.sigle_service
				LEFT JOIN bureau b on p.s_bureau =b.sigle_bu
				WHERE p.id_emp  = '" . $_GET['id_emp'] . "' order by p.date_obt desc " ); 
                                                                        
               while ($post =mysqli_fetch_object($result)) {  ?>
			  
                <li>
				<div class="date">
					<?php 
					if (!empty($post->s_direction)) {
						echo $post->s_direction;
					} if (!empty($post->s_cellule)) {
						echo "/" .'<br>'. $post->s_cellule;
					} if (!empty($post->s_services)) {
						 echo "/" .'<br>'. $post->s_services;
					} if (!empty($post->s_bureau)) {
						 echo "/" .'<br>'. $post->s_bureau;
					}
					?>
				</div>

                 <div class="task-name">
							<i class="ion-briefcase"></i><?php echo $post->s_poste; ?><span style="margin:10px;"></span>
			<span onclick="modif_pro('<?php echo $post->id_par; ?>', 
				'<?php echo htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $row['noms'])); ?>',
				'<?php echo htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $row['prenoms'])); ?>',
				'<?php echo htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $post->s_direction)); ?>',
				'<?php echo htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $post->nom_cel)); ?>',
				'<?php echo htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $post->s_services)); ?>',
				'<?php echo htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $post->s_bureau)); ?>',
				'<?php echo htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $post->date_obt)); ?>',
				'<?php echo htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $post->date_fin)); ?>',
				'<?php echo htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $post->s_poste)); ?>'
				);"  class="ti-pencil-alt" data-toggle="modal" data-target="#modif_pro"> 
			</span>

			<span onclick="cummul('<?php echo $post->id_par; ?>', 
				'<?php echo htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $row['noms'])); ?>',
				'<?php echo htmlspecialchars(mysqli_real_escape_string($bri_mysqli, $row['prenoms'])); ?>'
				);"  class="ti-plus" data-toggle="modal" data-target="#cummul"></span>
				
				<span  onclick="delete_par('<?php echo $post -> id_par; ?>')" class=" ti-trash"></span>
                 </div>
				 <p>
				<?php 
					if (!empty($post->nom_bu)) {
						echo $post->bureau;
					} elseif (!empty($post->nom_service)) {
						echo $post->nom_service;
					} elseif (!empty($post->nom_cel)) {
						echo $post->nom_cel;
					} elseif (!empty($post->direction)) {
						echo $post->direction;
					}
				?>
				</p>
				<div class="task-time"><?php echo $post -> date_obt; ?>-<?php echo $post -> date_fin; ?></div>
                </li>
                <?php } ?>
				</div>
             </div>
        </div>
    </div>

						
											</div>
											</div>
											
												
											<!-- Timeline Tab End -->
											<!-- Tasks Tab start -->
											<div class="tab-pane fade" id="tasks" role="tabpanel">
												<div class="pd-20 profile-task-wrap">
													<div class="container pd-0">
														<!-- Open Task start -->
														
															<div class="col-md-12 col-sm-12 pd-20 " >
																<h5>Etat Civil</h5>
															</div>
															<div class="row pd-20 ">
    <div class="col-md-4 col-sm-12 col-md-offset-1">
            <label style="font-weight: bold; color: blue;">Statut Matrimonial  <i onclick="statut(1)" class="fa fa-pencil-square-o" aria-hidden="true"></i>:</label>
        	<?php
			include_once('db/conn.php');
			$result_stat = mysqli_query($bri_mysqli, "SELECT * FROM employer WHERE id_emp = " . $_GET['id_emp']);
			$row = mysqli_fetch_assoc($result_stat);
			$statut =$row["statut"];
			
			if ($row["statut"]==""){
			?>
<span style="color: grey; font-style: italic;">"Ajoutez un statut"</span>
<?php } else {?>
	<span class="weight-600 " style="font-style: italic;"><?php echo $statut ?></span>
	<?php } ?>
    </div>
    <div class="col-md-4 col-sm-12  ">
            <label style="font-weight: bold; color: blue;">Nombre d'enfant  <i onclick="statut(2)" class="fa fa-pencil-square-o" aria-hidden="true"></i>:</label>
		<?php if ($row["nbre_enf"]=="") {?>
			<span style="color: grey; font-style: italic;">"Ajoutez le nombre d'enfant"</span>
			<?php } else {?>
				<span class="weight-600 ;" style="font-style: italic;"><?php echo $row["nbre_enf"]; ?></span>
				<?php } ?>
    </div>
    <div class="col-md-4 col-sm-12  ">
            <label style="font-weight: bold; color: blue;">Nationalité  <i onclick="statut(3)" class="fa fa-pencil-square-o" aria-hidden="true"></i>:</label>
		<?php if ($row["nat"]=="") {?>
			<span style="color: grey; font-style: italic;">"Ajoutez une nationalité"</span>
			<?php } else {?>
				<span class="weight-600 " style="font-style: italic;"><?php echo $row["nat"] ?></span>
				<?php } ?>
    </div>
</div>
</div>

<div class=" profile-info">

</div>			
<div class="container ">
																<div class="col-md-12 col-sm-12 pd-10 " >
																<h5>Adresse  <i onclick="statut(4)" class="fa fa-pencil-square-o" aria-hidden="true"></i>:</h5>
															</div>												
	<div class="row pd-20 ">
	<div class="col-md-6 col-sm-12 col-md-offset-1">

<label style="font-weight: bold; color: blue;">Region :</label>


<?php			
if ($row["region_resi"]==""){
?>
<span style="color: grey; font-style: italic;">"Ajoutez une region"</span>
<?php } else {?>
<span class="weight-600 " style="font-style: italic;"><?php echo $row["region_resi"] ?></span>
<?php } ?>
</div>
    <div class="col-md-6 col-sm-12 col-md-offset-1">

            <label style="font-weight: bold; color: blue;">Departement :</label>
      
        
		<?php			
			if ($row["departement_hab"]==""){
			?>
<span style="color: grey; font-style: italic;">"Ajoutez un departement"</span>
<?php } else {?>
	<span class="weight-600 " style="font-style: italic;"><?php echo $row["departement_hab"] ?></span>
	<?php } ?>
    </div>
	</div>
	<div class="row pd-20 ">
    <div class="col-md-6 col-sm-12  ">
            <label style="font-weight: bold; color: blue;">Arrondissement :</label>
		<?php if ($row["arrond_hab"]=="") {?>
			<span style="color: grey; font-style: italic;">"Ajoutez un Arrondissement"</span>
			<?php } else {?>
				<span class="weight-600 ;" style="font-style: italic;"><?php echo $row["arrond_hab"]; ?></span>
				<?php } ?>
    </div>
    <div class="col-md-6 col-sm-12  ">
            <label style="font-weight: bold; color: blue;">Quartier :</label>
		<?php if ($row["quartier"]=="") {?>
			<span style="color: grey; font-style: italic;">"quartier"</span>
			<?php } else {?>
				<span class="weight-600 " style="font-style: italic;"><?php echo $row["quartier"] ?></span>
				<?php } ?>
</div>
</div>
<div class="row pd-20">
    <div class="col-md-6 col-sm-12  col-md-offset-1">
            <label style="font-weight: bold; color: blue;">Mail  <i onclick="statut(5)" class="fa fa-pencil-square-o" aria-hidden="true"></i>:</label>
		<?php			
			if ($row["mail_emp"]==""){
			?>
<span style="color: grey; font-style: italic;">"Ajoutez Mail"</span>
<?php } else {?>
	<span class="weight-600 " style="font-style: italic;"><?php echo $row["mail_emp"] ?></span>
	<?php } ?>
    </div>
    <div class="col-md-6 col-sm-12  ">
            <label style="font-weight: bold; color: blue;">Boîte Postal  <i onclick="statut(6)" class="fa fa-pencil-square-o" aria-hidden="true"></i>:</label>
		<?php if ($row["postal"]=="") {?>
			<span style="color: grey; font-style: italic;">"Ajoutez une BP"</span>
			<?php } else {?>
				<span class="weight-600 ;" style="font-style: italic;"><?php echo $row["postal"]; ?></span>
				<?php } ?>
    </div>
	</div>
													
<div class="row pd-20">
<div class="col-md-6 col-sm-12 col-md-offset-1 ">
            <label style="font-weight: bold; color: blue;">Contact Urgence  <i onclick="statut(7)" class="fa fa-pencil-square-o" aria-hidden="true"></i>:</label>
		<?php if ($row["urgence"]=="") {?>
			<span style="color: grey; font-style: italic;">"Ajoutez un nom complet"</span>
			<?php } else {?>
				<span class="weight-600 " style="font-style: italic;"><?php echo $row["urgence"] ?></span>
				<?php } ?>
</div>    
<div class="col-md-6 col-sm-12  ">
            <label style="font-weight: bold; color: blue;">Tel. Urgence  <i onclick="statut(8)" class="fa fa-pencil-square-o" aria-hidden="true"></i>:</label>
		<?php			
			if ($row["num_urgence"]==""){
			?>
<span style="color: grey; font-style: italic;">"contact Urgence"</span>
<?php } else {?>
	<span class="weight-600 " style="font-style: italic;"><?php echo $row["num_urgence"] ?></span>
	<?php } ?>
    </div>
	

</div>	
<div class="row pd-20">
<div class="col-md-6 col-sm-12 col-md-offset-1 ">
<label style="font-weight: bold; color: blue;">Banque  <i onclick="statut(10)" class="fa fa-pencil-square-o" aria-hidden="true"></i>:</label>
		<?php if ($row["banque"]=="") {?>
			<span style="color: grey; font-style: italic;">"Ajoutez une banque"</span>
			<?php } else {?>
				<span class="weight-600 ;" style="font-style: italic;"><?php echo $row["banque"]; ?></span>
				<?php } ?>
          
</div>  
<div class="col-md-6 col-sm-12  ">
<label style="font-weight: bold; color: blue;">RIB  <i onclick="statut(9)" class="fa fa-pencil-square-o" aria-hidden="true"></i>:</label>
		<?php if ($row["rib"]=="") {?>
			<span style="color: grey; font-style: italic;">"Ajoutez un RIB"</span>
			<?php } else {?>
				<span class="weight-600 " style="font-style: italic;"><?php echo $row["rib"] ?></span>
				<?php } ?>
    </div>  
</div>														
<div class="col-md-8 col-sm-12  ">
<label style="font-weight: bold; color: blue;">N° Sécurité Social  <i onclick="statut(11)" class="fa fa-pencil-square-o" aria-hidden="true"></i>:</label>
		<?php if ($row["n_secu"]=="") {?>
			<span style="color: grey; font-style: italic;">"Ajoutez un N° Sécurité Social "</span>
			<?php } else {?>
				<span class="weight-600 " style="font-style: italic;"><?php echo $row["n_secu"] ?></span>
				<?php } ?>
    </div>  

								<!-- add task popup End -->
													
													</div>
												</div>		
											</div>
											<!-- Tasks Tab End -->
											<div class="tab-pane fade" id="contrat" role="tabpanel">
												<div class="pd-20 profile-task-wrap">
													<div class="container pd-0">
														<!-- Open contrat start -->
														<div class=" profile-info"></div>							

<div class="col-md-12 col-sm-12 pd-10 " >
	<h5>Données lors du Recrutement <i onclick="statut(15)" class="fa fa-pencil-square-o" aria-hidden="true"></i>:</h5>
</div>	
<div class="row pd-20 ">
<div class="col-md-6 col-sm-12 col-md-offset-1 ">
<label style="font-weight: bold; color: blue;">Cat. socio-pro:</label>
<?php if ($row["cat_d"]=="") {?>
<span style="color: grey; font-style: italic;">"catégorie"</span>
<?php } else {?>
<span class="weight-600 " style="font-style: italic;"><?php echo $row["cat_d"]?></span>
<?php } ?>
</div>  
<div class="col-md-6 col-sm-12  ">
<label style="font-weight: bold; color: blue;">Echelon</label>
<?php if ($row["ech_d"]=="") {?>
<span style="color: grey; font-style: italic;">"Echelon"</span>
<?php } else {?>
<span class="weight-600 ;" style="font-style: italic;"><?php echo $row["ech_d"]; ?></span>
<?php } ?>
</div>  
</div>
															
																<div class="col-md-12 col-sm-12 pd-10 " >
																<h5>Informations sur le Contrat</h5>
															</div>												
	<div class="row pd-20 ">
    <div class="col-md-4 col-sm-12 col-md-offset-1">

            <label style="font-weight: bold; color: blue;">Type de Contrat :</label>
      
        
		<?php			
			if ($row["type_cont"]==""){
			?>
<span style="color: grey; font-style: italic;">"Nature du contrat"</span>
<?php } else {?>
	<span class="weight-600 " style="font-style: italic;"><?php echo $row["type_cont"] ?></span>
	<?php } ?>
    </div>
    <div class="col-md-4 col-sm-12  ">
            <label style="font-weight: bold; color: blue;">Date de Début :</label>
		<?php if ($row["date_recru"]=="") {?>
			<span style="color: grey; font-style: italic;">"Debut du contrat"</span>
			<?php } else {?>
				<span class="weight-600 ;" style="font-style: italic;"><?php echo $row["date_recru"]; ?></span>
				<?php } ?>
    </div>
    <div class="col-md-4 col-sm-12  ">
            <label style="font-weight: bold; color: blue;">Fin de contrat :</label>
		<?php if ($row["date_fin_recru"]=="") {?>
			<span style="color: grey; font-style: italic;">"Fin de contrat"</span>
			<?php } else {?>
				<span class="weight-600 " style="font-style: italic;"><?php echo $row["date_fin_recru"] ?></span>
				<?php } ?>
</div>
</div>
<div class="row pd-20">
    <div class="col-md-6 col-sm-12  col-md-offset-1">
            <label style="font-weight: bold; color: blue;">Num. Réference <i onclick="statut(14)" class="fa fa-pencil-square-o" aria-hidden="true"></i>:</label>
		<?php			
			if ($row["ref_contrat"]==""){
			?>
<span style="color: grey; font-style: italic;">"Num. Contrat"</span>
<?php } else {?>
	<span class="weight-600 " style="font-style: italic;"><?php echo $row["ref_contrat"] ?></span>
	<?php } ?>
    </div>
    <div class="col-md-6 col-sm-12  ">
            <label style="font-weight: bold; color: blue;">Type de contrat :</label>
		<?php if ($row["type_cont"]=="") {?>
			<span style="color: grey; font-style: italic;">"Type de contrat"</span>
			<?php } else  if($row["type_cont"]=="CEE") {
$contrat="Contrat d'Engagement à l'essaie";

			} if ($row["type_cont"]=="CDI"){
				$contrat="Contrat à Durée Indéterminée";
			} if ($row["type_cont"]=="DTC"){
				$contrat="Detachement";
			}
			{?>
				<span class="weight-600 ;" style="font-style: italic;"><?php echo $contrat; ?></span>
				<?php } ?>
    </div>
	</div>
													
	

<div class="row ">
<div class="col-md-6 col-sm-12 col-md-offset-1 ">
            <label style="font-weight: bold; color: blue;">Cat. socio-pro:</label>
		<?php if ($row["cat"]=="") {?>
			<span style="color: grey; font-style: italic;">"catégorie"</span>
			<?php } else {?>
				<span class="weight-600 " style="font-style: italic;"><?php echo $row["cat"]?></span>
				<?php } ?>
</div>  
<div class="col-md-6 col-sm-12  ">
            <label style="font-weight: bold; color: blue;">Echelon</label>
		<?php if ($row["ech"]=="") {?>
			<span style="color: grey; font-style: italic;">"Echelon"</span>
			<?php } else {?>
				<span class="weight-600 ;" style="font-style: italic;"><?php echo $row["ech"]; ?></span>
				<?php } ?>
    </div>  
</div>	

								<div class=" profile-info"></div>	
															<div class="col-md-12 col-sm-12 pd-10 " >
																<h5>Informations sur le Poste <i onclick="statut(12)" class="fa fa-pencil-square-o" aria-hidden="true"></i>:</h5>
															</div>
															<div class="row pd-20">
    <div class="col-md-4 col-sm-12 col-md-offset-1">

            <label style="font-weight: bold; color: blue;">Direction :</label>
      
        
		<?php			
			if ($row["direction"]==""){
			?>
<span style="color: grey; font-style: italic;">"inserez une direction"</span>
<?php } else {?>
	<span class="weight-600 " style="font-style: italic;"><?php echo $row["direction"] ?></span>
	<?php } ?>
    </div>
	<?php			
			if ($row["direction"]=="SD"){
			?>
			    <div class="col-md-4 col-sm-12  ">
            <label style="font-weight: bold; color: blue;">Antenne :</label>
		<?php if ($row["antenne"]=="") {?>
			<span style="color: grey; font-style: italic;">"antenne"</span>
			<?php } else {?>
				<span class="weight-600 ;" style="font-style: italic;"><?php echo $row["antenne"]; ?></span>
				<?php } ?>
    </div>
    <div class="col-md-4 col-sm-12  ">
            <label style="font-weight: bold; color: blue;">Pools :</label>
		<?php if ($row["pools"]=="") {?>
			<span style="color: grey; font-style: italic;">"pools"</span>
			<?php } else {?>
				<span class="weight-600 " style="font-style: italic;"><?php echo $row["pools"] ?></span>
				<?php } ?>
</div>
</div>
			<?php } else {?>
    <div class="col-md-4 col-sm-12  ">
            <label style="font-weight: bold; color: blue;">Cellule :</label>
		<?php if ($row["cellule"]=="") {?>
			<span style="color: grey; font-style: italic;">"cellulle"</span>
			<?php } else {?>
				<span class="weight-600 ;" style="font-style: italic;"><?php echo $row["cellule"]; ?></span>
				<?php } ?>
    </div>
    <div class="col-md-4 col-sm-12  ">
            <label style="font-weight: bold; color: blue;">Service :</label>
		<?php if ($row["services"]=="") {?>
			<span style="color: grey; font-style: italic;">"service"</span>
			<?php } else {?>
				<span class="weight-600 " style="font-style: italic;"><?php echo $row["services"] ?></span>
				<?php } ?>
</div>
</div>
<?php } ?>
<div class="row pd-20">
<div class="col-md-4 col-sm-12 col-md-offset-1 ">
            <label style="font-weight: bold; color: blue;">Bureau:</label>
		<?php if ($row["bureau"]=="") {?>
			<span style="color: grey; font-style: italic;">"bureau"</span>
			<?php } else {?>
				<span class="weight-600 " style="font-style: italic;"><?php echo $row["bureau"]?></span>
				<?php } ?>
</div>  

<div class="col-md-8 col-sm-12  ">
            <label style="font-weight: bold; color: blue;">Fonction:</label>
		<?php if ($row["poste_accord"]=="") {?>
			<span style="color: grey; font-style: italic;">"fonction"</span>
			<?php } else {?>
				<span class="weight-600 ;" style="font-style: italic;"><?php echo $row["poste_accord"]; ?></span>
				<?php } ?>
    </div>  
</div>
<div class=" profile-info"></div>	
<!-- add task popup End -->
													
</div>
												</div>		
											</div>
											<!-- Tasks contrat End -->
											<!-- primesTab start -->
											<div class="tab-pane fade" id="primes_tab" role="tabpanel">
												<div class="pd-20 profile-task-wrap">
													<div class="container pd-0">
													<div class="row">
                      <div class="col-md-12 col-sm-12" style = "text-align:center;"><label class="weight-800" >Primes du Personnel <i onclick="statut(13)" class="fa fa-pencil-square-o" aria-hidden="true"></i>:</label></div>
                      </div>
                      <div class="row">
					  <?php
include_once('db/conn.php');



$result_primes = mysqli_query($bri_mysqli, "SELECT * FROM prime_salaire WHERE id_emp = " . $_GET['id_emp']." ");

if ($result_primes) {
    $row = mysqli_fetch_assoc($result_primes);   
?>
    <div class="col-md-5 col-sm-12">
      <div class="custom-control custom-checkbox mb-5">
        <input type="checkbox" class="custom-control-input" id="p1" name="rendement" <?php if ($row["rendement"] == "1") { echo 'checked'; } ?>  disabled/>
        <label class="custom-control-label" for="p1">Prime de Rendement</label>
      </div>
    

    <div class="custom-control custom-checkbox mb-5">
	  <input type="checkbox" class="custom-control-input" id="p2"  <?php if ($row["transport"] == "1"){ echo 'checked'; } ?>  disabled/>
      <label class="custom-control-label" for="p2">Prime de Transport</label>
    </div>
    <div class="custom-control custom-checkbox mb-5">
	  <input type="checkbox" class="custom-control-input" id="p3" <?php if ($row["tech_ast_caisse"] == "1"){echo 'checked'; } ?>  disabled/>
      <label class="custom-control-label" for="p3">Prime technicité/Astreinte/Caisse</label>
    </div>
    <div class="custom-control custom-checkbox mb-5">
	  <input type="checkbox" class="custom-control-input" id="p4"  <?php if ($row["sujetion"] == "1"){echo 'checked'; } ?>  disabled/>
      <label class="custom-control-label" for="p4">Prime de Sujetion </label>
    </div>
    <div class="custom-control custom-checkbox mb-5">
	  <input type="checkbox" class="custom-control-input" id="p5"  <?php if ($row["risque"] == "1"){echo 'checked'; } ?>  disabled/>
      <label class="custom-control-label" for="p5">Prime de Risque     </label>
    </div>
  </div>
  <div class="col-md-6 col-sm-12">
    <div class="custom-control custom-checkbox mb-5">
	  <input type="checkbox" class="custom-control-input" id="p6"  <?php if ($row["logement"] == "1"){echo 'checked'; } ?>  disabled/>
      <label class="custom-control-label" for="p6">Prime de Logement</label>
    </div>
    <div class="custom-control custom-checkbox mb-5">
	  <input type="checkbox" class="custom-control-input" id="p7"  <?php if ($row["representation"] == "1"){echo 'checked'; } ?>  disabled/>
      <label class="custom-control-label" for="p7">Indemnité de Représentation </label>
    </div>
    <div class="custom-control custom-checkbox mb-5">
	  <input type="checkbox" class="custom-control-input" id="p8" <?php if ($row["ilogement"] == "1"){echo 'checked'; } ?>  disabled/>
      <label class="custom-control-label" for="p8">Indemnité de non logement </label>
    </div>
    <div class="custom-control custom-checkbox mb-5">
	  <input type="checkbox" class="custom-control-input" id="p9"  <?php if ($row["chauffeur_dg"] == "1"){echo 'checked'; } ?>  disabled/>
      <label class="custom-control-label" for="p9">Indemnité de Chauﬀeur DG </label>
    </div>
    <div class="custom-control custom-checkbox mb-5">
	  <input type="checkbox" class="custom-control-input" id="p10"  <?php if ($row["sec_dg"] == "1"){echo 'checked'; } ?>  disabled/>
      <label class="custom-control-label" for="p10">Indemnité de secrétaire DG </label>
    </div>
	<?php } ?>
  </div>
</div>




													</div>  
												</div>
											</div>
											<!-- Tasks primes End -->
											<!-- document Tab start -->
											<div class="tab-pane fade" id="salaires_tab" role="tabpanel">
												<div class="pd-20 profile-task-wrap">
													
													<div class="col-md-12 col-sm-12 pd-10 " >
																<h5>Salaires des Mois Echus</h5>
															</div>	
															<table id="bul_salaire"  class=" table-bordered5"  ></table> 
															
													
												</div>
											</div>
											<div class="tab-pane fade" id="document_tab" role="tabpanel">
												<div class="pd-20 profile-task-wrap">
													<div class="container pd-0">
													</div>  
												</div>
											</div>
											<div
												class="tab-pane fade height-100-p"
												id="setting"
												role="tabpanel"
											>
												<div class="profile-setting">
													<form>
														<ul class="profile-edit-list row">
															<li class="weight-500 col-md-6">
																<h4 class="text-blue h5 mb-20">
																	Edit Your Personal Setting
																</h4>
																<div class="form-group">
																	<label>Full Name</label>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																	/>
																</div>
																<div class="form-group">
																	<label>Title</label>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																	/>
																</div>
																<div class="form-group">
																	<label>Email</label>
																	<input
																		class="form-control form-control-lg"
																		type="email"
																	/>
																</div>
																<div class="form-group">
																	<label>Date of birth</label>
																	<input
																		class="form-control form-control-lg date-picker"
																		type="text"
																	/>
																</div>
																<div class="form-group">
																	<label>Gender</label>
																	<div class="d-flex">
																		<div
																			class="custom-control custom-radio mb-5 mr-20"
																		>
																			<input
																				type="radio"
																				id="customRadio4"
																				name="customRadio"
																				class="custom-control-input"
																			/>
																			<label
																				class="custom-control-label weight-400"
																				for="customRadio4"
																				>Male</label
																			>
																		</div>
																		<div
																			class="custom-control custom-radio mb-5"
																		>
																			<input
																				type="radio"
																				id="customRadio5"
																				name="customRadio"
																				class="custom-control-input"
																			/>
																			<label
																				class="custom-control-label weight-400"
																				for="customRadio5"
																				>Female</label
																			>
																		</div>
																	</div>
																</div>
																<div class="form-group">
																	<label>Country</label>
																	<select
																		class="selectpicker form-control form-control-lg"
																		data-style="btn-outline-secondary btn-lg"
																		title="Not Chosen"
																	>
																		<option>United States</option>
																		<option>India</option>
																		<option>United Kingdom</option>
																	</select>
																</div>
																<div class="form-group">
																	<label>State/Province/Region</label>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																	/>
																</div>
																<div class="form-group">
																	<label>Postal Code</label>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																	/>
																</div>
																<div class="form-group">
																	<label>Phone Number</label>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																	/>
																</div>
																<div class="form-group">
																	<label>Address</label>
																	<textarea class="form-control"></textarea>
																</div>
																<div class="form-group">
																	<label>Visa Card Number</label>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																	/>
																</div>
																<div class="form-group">
																	<label>Paypal ID</label>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																	/>
																</div>
																<div class="form-group">
																	<div
																		class="custom-control custom-checkbox mb-5"
																	>
																		<input
																			type="checkbox"
																			class="custom-control-input"
																			id="customCheck1-1"
																		/>
																		<label
																			class="custom-control-label weight-400"
																			for="customCheck1-1"
																			>I agree to receive notification
																			emails</label
																		>
																	</div>
																</div>
																<div class="form-group mb-0">
																	<input
																		type="submit"
																		class="btn btn-primary"
																		value="Update Information"
																	/>
																</div>
															</li>
															<li class="weight-500 col-md-6">
																<h4 class="text-blue h5 mb-20">
																	Edit Social Media links
																</h4>
																<div class="form-group">
																	<label>Facebook URL:</label>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																		placeholder="Paste your link here"
																	/>
																</div>
																<div class="form-group">
																	<label>Twitter URL:</label>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																		placeholder="Paste your link here"
																	/>
																</div>
																<div class="form-group">
																	<label>Linkedin URL:</label>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																		placeholder="Paste your link here"
																	/>
																</div>
																<div class="form-group">
																	<label>Instagram URL:</label>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																		placeholder="Paste your link here"
																	/>
																</div>
																<div class="form-group">
																	<label>Dribbble URL:</label>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																		placeholder="Paste your link here"
																	/>
																</div>
																<div class="form-group">
																	<label>Dropbox URL:</label>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																		placeholder="Paste your link here"
																	/>
																</div>
																<div class="form-group">
																	<label>Google-plus URL:</label>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																		placeholder="Paste your link here"
																	/>
																</div>
																<div class="form-group">
																	<label>Pinterest URL:</label>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																		placeholder="Paste your link here"
																	/>
																</div>
																<div class="form-group">
																	<label>Skype URL:</label>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																		placeholder="Paste your link here"
																	/>
																</div>
																<div class="form-group">
																	<label>Vine URL:</label>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																		placeholder="Paste your link here"
																	/>
																</div>
																<div class="form-group mb-0">
																	<input
																		type="submit"
																		class="btn btn-primary"
																		value="Save & Update"
																	/>
																</div>
															</li>
														</ul>
													</form>
												</div>
											</div>
											<!-- Setting Tab End -->
										</div>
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
									aria-hidden="true"
								>
									<div class="modal-dialog modal-lg modal-dialog-centered">
										<div class="modal-content">
											<div class="modal-header custom-header">
												<h5 class="modal-title" id="myLargeModalLabel" style="color: white;">
													Ajout de données de M./Mlle/Mme :  <span id="nom_modif"  style='margin-right: 10px;'></span><span id="prenom_modif" ></span>
												</h5>
												<button
													type="button"
													class="close"
													data-dismiss="modal"
													aria-hidden="true"
												>
												<img src="assets/img/supprime.png" style="width: 25px; height: 25px;">
												</button>
											</div>
											<div class="modal-body">
											<input type="hidden" id="id_modif">
											<div class="row">

<div class="col-md-4 col-md-offset-1">
  <div class="form-group">
	<label class="control-label">Niveau*/ </label>
	<select name="diplome" onchange="changeFunc()" id="diplome" required="true" class="form-control">
            <option value="">----</option>
            <optgroup label="i-Etudes primaires">
                <option value="CEP">CEP (Certificat d'Études Primaires)</option>
                <option value="CFP">CFP (Certificat de Fin d'Études Primaires)</option>
            </optgroup>
            <optgroup label="i-Etudes Secondaires">
                <option value="BEPC">BEPC (Brevet d'Études du Premier Cycle)</option>
                <option value="CAP">CAP (Certificat d'Aptitude Professionnelle)</option>
                <option value="GCE-O">GCE-O (General Certificate of Education - Ordinary Level)</option>
				<option value="PROBA">Probatoire</option>
                <option value="BAC">BAC (Baccalauréat)</option>
                <option value="GCE-A">GCE-A (General Certificate of Education - Advanced Level)</option>
            </optgroup>
            <optgroup label="i-Etudes Supérieures">
                <option value="BTS">DEUG/BTS ou équivalent</option>
                <option value="LICENCE">Licence</option>
                <option value="INGENIEUR DES TRAVAUX">Ingénieur des Travaux</option>
                <option value="MASTER II">Master II</option>
                <option value="INGENIEUR DE CONCEPTION">Ingénieur de Conception</option>
                <option value="DOCTORAT">Doctorat</option>
            </optgroup>
        </select>
  </div>
</div>

<div class="col-md-4 section" id="hide_spe">
  <div class="form-group">
	<label class="control-label">Spéciallité*/</label>
	<input type="text" class="form-control" required="true" name="spe" id="spe">
	
  </div>
</div>

<div class="col-md-4">
  <div class="form-group">
	<label class="control-label">Etablissement*/</label>
	<input type="text" class="form-control" required="true" name="ecole" id="ecole">
  </div>
</div>
<div class="col-md-4 ">
<div class="form-group">
<?php
 include_once('db/conn.php');
 $resul_an = mysqli_query($bri_mysqli, "SELECT MAX(annee) AS max_annee FROM exercice");
 if ($resul_an) {
	 $row = mysqli_fetch_assoc($resul_an);
	 $max_annee = $row['max_annee'];
	 $min_annee= $max_annee-55;
 }
    ?>
    <label class="control-label">Date d'Obtention*</label>
    <input type="number" class="form-control" required="true" name="date_obt" id="date_obt" >
</div>
</div>
</div>




											</div>
											<?php
                   echo   "(*) Champ obligatoire"
                ?>
											<div class="modal-footer">
												<button
													type="button"
													class="btn btn-secondary"
													data-dismiss="modal"
												>
													Fermer
												</button>
												<button type="button" id="sa-close" class="btn btn-primary" onclick="save()">
													Enregistrer
												</button>
											</div>
										</div>
									</div>
								</div>
								<div
									class="modal fade bs-example-modal-lg"
									id="modif_spe"
									tabindex="-1"
									role="dialog"
									aria-labelledby="myLargeModalLabel"
									aria-hidden="true"
								>
									<div class="modal-dialog modal-lg modal-dialog-centered">
										<div class="modal-content">
											<div class="modal-header custom-header">
												<h5 class="modal-title" id="myLargeModalLabel" style="color: white;">
													Modification de données de M./Mlle/Mme :  <span id="nom_spe"  style='margin-right: 10px;'></span><span id="prenom_spe" ></span>
												</h5>
												<button
													type="button"
													class="close"
													data-dismiss="modal"
													aria-hidden="true"
												>
												<img src="assets/img/supprime.png" style="width: 25px; height: 25px;">
												</button>
											</div>
											<div class="modal-body">
											<input type="hidden" id="id_modif">
											<input type="hidden" id="id_for">
											<div class="row">

											<div class="col-md-4 col-md-offset-1">
  <div class="form-group">
	<label class="control-label">Niveau*/ </label>
	<select name="diplome2" onchange="changeFunc2()" id="diplome2" required="true" class="form-control">
	<option value="">----</option>
            <optgroup label="i-Etudes primaires">
                <option value="CEP">CEP (Certificat d'Études Primaires)</option>
                <option value="CFP">CFP (Certificat de Fin d'Études Primaires)</option>
            </optgroup>
            <optgroup label="i-Etudes Secondaires">
                <option value="BEPC">BEPC (Brevet d'Études du Premier Cycle)</option>
                <option value="CAP">CAP (Certificat d'Aptitude Professionnelle)</option>
                <option value="GCE-O">GCE-O (General Certificate of Education - Ordinary Level)</option>
				<option value="PROBA">Probatoire</option>
                <option value="BAC">BAC (Baccalauréat)</option>
                <option value="GCE-A">GCE-A (General Certificate of Education - Advanced Level)</option>
            </optgroup>
            <optgroup label="i-Etudes Supérieures">
                <option value="BTS">DEUG/BTS ou équivalent</option>
                <option value="LICENCE">Licence</option>
                <option value="INGENIEUR DES TRAVAUX">Ingénieur des Travaux</option>
                <option value="MASTER II">Master II</option>
                <option value="INGENIEUR DE CONCEPTION">Ingénieur de Conception</option>
                <option value="DOCTORAT">Doctorat</option>
            </optgroup>
        </select>
  </div>
</div>

<div class="col-md-4 section" id="hide_spe2">
  <div class="form-group">
	<label class="control-label">Spéciallité*/</label>
	<input type="text" class="form-control" required="true" name="spe2" id="spe2">
	
  </div>
</div>

<div class="col-md-4">
  <div class="form-group">
	<label class="control-label">Etablissement*/</label>
	<input type="text" class="form-control" required="true" name="ecole2" id="ecole2">
  </div>
</div>
<div class="col-md-4 ">
<div class="form-group">
<?php
 include_once('db/conn.php');
 $resul_an = mysqli_query($bri_mysqli, "SELECT MAX(annee) AS max_annee FROM exercice");
 if ($resul_an) {
	 $row = mysqli_fetch_assoc($resul_an);
	 $max_annee = $row['max_annee'];
	 $min_annee= $max_annee-55;
 }
    ?>
    <label class="control-label">Date d'Obtention*</label>
    <input type="date" class="form-control" required="true" name="date_obt2" id="date_obt2" >
</div>
</div>
</div>




											</div>
											<?php
                   echo   "(*) Champ obligatoire"
                ?>
											<div class="modal-footer">
												<button
													type="button"
													class="btn btn-secondary"
													data-dismiss="modal"
												>
													Fermer
												</button>
												<button type="button" id="sa-close" class="btn btn-primary" onclick="update_for()">
													Mettre à Jour
												</button>
											</div>
										</div>
									</div>
								</div>
								<div
									class="modal fade bs-example-modal-lg"
									id="formation"
									tabindex="-1"
									role="dialog"
									aria-labelledby="myLargeModalLabel"
									aria-hidden="true"
								>
									<div class="modal-dialog modal-lg modal-dialog-centered">
										<div class="modal-content">
											<div class="modal-header custom-header">
												<h5 class="modal-title" id="myLargeModalLabel" style="color: white;">
													Modification de données de M./Mlle/Mme :  <span id="nom_pro"  style='margin-right: 10px;'></span><span id="prenom_pro" ></span>
												</h5>
												<button
													type="button"
													class="close"
													data-dismiss="modal"
													aria-hidden="true"
												>
												<img src="assets/img/supprime.png" style="width: 25px; height: 25px;">
												</button>
											</div>
											<div class="modal-body">
											<input type="hidden" id="id_modif">
											<input type="hidden" id="id_for">
											<div class="row">

											<div class="col-md-4 col-md-offset-1">
  <div class="form-group">
  <label class="control-label">Direction*/</label>
              <select class="form-control" id="direction" name="direction" >
              <option value= "">...<option>
<?php
                    include_once('db/conn.php');
                    $resul_direction = mysqli_query($bri_mysqli,"SELECT * FROM direction ");
                    while ($row = mysqli_fetch_assoc( $resul_direction)) {
                    echo "<option value='" . $row["sigle_div"] . "'>" . $row["direction"] . "</option>";
                 }
                                                                   
                                                                 
                  ?>
           </select>
  </div>
</div>

<div class="col-md-4 " >
  <div class="form-group">
  <label class="control-label">Cellule/</label>
    <select class="form-control" id="cellule" name="cellule" >
      <option value="">Sélectionnez une Division/Direction</option>
      <?php
      // Code pour afficher les cellules en fonction de la direction sélectionnée
      ?>
    </select>
	
  </div>
</div>

<div class="col-md-4">
  <div class="form-group">
  <label class="control-label">Service/</label>
    <select class="form-control" id="service" name="service" >
      <option value="">Sélectionnez une Direction/cellule</option>
      <?php
      // Code pour afficher les cellules en fonction de la direction sélectionnée
      ?>
    </select>
  </div>
</div>
</div>
<div class="row">
<div class="col-md-4 col-md-offset-1">
<div class="form-group">
<label class="control-label">Bureau/</label>
    <select class="form-control" id="bureau" name="bureau" >
      <option value="">Sélectionnez une Direction/cellule</option>
      <?php
      // Code pour afficher les cellules en fonction de la direction sélectionnée
      ?>
    </select>
</div>
</div>
<div class="col-md-4" >
  <div class="form-group">
	<label class="control-label">Poste*/</label>
	<input type="text" class="form-control" required="true" name="poste" id="poste">
	<input type='hidden' class="form-control" required="true" name="sigle" id="sigle">
	<ul id="suggestions" style="list-style-type:none; padding:0;"></ul>
  </div>
</div>
<div class="col-md-4 ">
<div class="form-group">
<?php
 include_once('db/conn.php');
 $resul_an = mysqli_query($bri_mysqli, "SELECT MAX(annee) AS max_annee FROM exercice");
 if ($resul_an) {
	 $row = mysqli_fetch_assoc($resul_an);
	 $max_annee = $row['max_annee'];
	 $min_annee= $max_annee-55;
 }
    ?>
    <label class="control-label">Fiche d'occupation*</label>
    <input type="date" class="form-control" required="true" name="date_no" id="date_no" >
</div>
</div>
</div>
<div class="row">

											<div class="col-md-4 col-md-offset-1">
  <div class="form-group">
  <label class="control-label">fin d'occupation*/</label>
  <input type="date" class="form-control" required="true" name="date_fin" id="date_fin" >
  </div>
</div>
</div>


											</div>
											<?php
                   echo   "(*) Champ obligatoire"
                ?>
											<div class="modal-footer">
												<button
													type="button"
													class="btn btn-secondary"
													data-dismiss="modal"
												>
													Fermer
												</button>
												<button type="button" id="sa-close" class="btn btn-primary" onclick="pro()">
													Enregistrer
												</button>
											</div>
										</div>
									</div>
								</div>
								<div
									class="modal fade bs-example-modal-lg"
									id="modif_pro"
									tabindex="-1"
									role="dialog"
									aria-labelledby="myLargeModalLabel"
									aria-hidden="true"
								>
									<div class="modal-dialog modal-lg modal-dialog-centered">
										<div class="modal-content">
											<div class="modal-header custom-header">
												<h5 class="modal-title" id="myLargeModalLabel" style="color: white;">
													Modification de données de M./Mlle/Mme :  <span id="nom_pro_modif"  style='margin-right: 10px;'></span><span id="prenom_pro_modif" ></span>
												</h5>
												<button
													type="button"
													class="close"
													data-dismiss="modal"
													aria-hidden="true"
												>
												<img src="assets/img/supprime.png" style="width: 25px; height: 25px;">
												</button>
											</div>
											<div class="modal-body">
											
											<input type="hidden" id="id_par">
											<div class="row">

											<div class="col-md-4 col-md-offset-1">
  <div class="form-group">
  <label class="control-label">Direction*/</label>
              <select class="form-control" id="dir" name="dir" >
              <option value= "">...<option>
<?php
                    include_once('db/conn.php');
                    $resul_direction = mysqli_query($bri_mysqli,"SELECT * FROM direction ");
                    while ($row = mysqli_fetch_assoc( $resul_direction)) {
                    echo "<option value='" . $row["sigle_div"] . "'>" . $row["direction"] . "</option>";
                 }
                                                                   
                                                                 
                  ?>
           </select>
  </div>
</div>

<div class="col-md-4 " >
  <div class="form-group">
  <label class="control-label">Cellule/</label>
    <select class="form-control" id="cel" name="cel" >
	<option value="">Sélectionnez une Division/Direction</option>
      <?php
      // Code pour afficher les cellules en fonction de la direction sélectionnée
      ?>
    </select>
	
  </div>
</div>

<div class="col-md-4">
  <div class="form-group">
  <label class="control-label">Service/</label>
    <select class="form-control" id="ser" name="ser" >
      <option value="">Sélectionnez une Direction/cellule</option>
      <?php
      // Code pour afficher les cellules en fonction de la direction sélectionnée
      ?>
    </select>
  </div>
</div>
</div>
<div class="row">
<div class="col-md-4 col-md-offset-1">
<div class="form-group">
<label class="control-label">Bureau/</label>
    <select class="form-control" id="bur" name="bur" >
      <option value="">Sélectionnez une Direction/cellule</option>
      <?php
      // Code pour afficher les cellules en fonction de la direction sélectionnée
      ?>
    </select>
</div>
</div>
<div class="col-md-4" >
  <div class="form-group">
	<label class="control-label">Poste*/</label>
	<input type="text" class="form-control" required="true" name="s_poste" id="s_poste">
	<input type='hidden' class="form-control" required="true" name="sigle" id="sigle">
	<ul id="s_suggestions" style="list-style-type:none; padding:0;"></ul>
  </div>
</div>
<div class="col-md-4 ">
<div class="form-group">
<?php
 include_once('db/conn.php');
 $resul_an = mysqli_query($bri_mysqli, "SELECT MAX(annee) AS max_annee FROM exercice");
 if ($resul_an) {
	 $row = mysqli_fetch_assoc($resul_an);
	 $max_annee = $row['max_annee'];
	 $min_annee= $max_annee-55;
 }
    ?>
    <label class="control-label">debut d'occupation*</label>
    <input type="date" class="form-control" required="true" name="d_debut" id="d_debut" >
</div>
</div>
</div>
<div class="row">

											<div class="col-md-4 col-md-offset-1">
  <div class="form-group">
  <label class="control-label">fin d'occupation /</label>
  <input type="date" class="form-control" required="true" name="d_fin" id="d_fin" >
  </div>
</div>
</div>


											</div>
											<?php
                   echo   "(*) Champ obligatoire"
                ?>
											<div class="modal-footer">
												<button
													type="button"
													class="btn btn-secondary"
													data-dismiss="modal"
												>
													Fermer
												</button>
												<button type="button" id="sa-close" class="btn btn-primary" onclick="modif_pro2()">
													Enregistrer
												</button>
											</div>
										</div>
									</div>
								</div>
								<div
									class="modal fade bs-example-modal-lg"
									id="cummul"
									tabindex="-1"
									role="dialog"
									aria-labelledby="myLargeModalLabel"
									aria-hidden="true"
								>
									<div class="modal-dialog modal-lg modal-dialog-centered">
										<div class="modal-content">
											<div class="modal-header custom-header">
												<h5 class="modal-title" id="myLargeModalLabel" style="color: white;">
													Ajoutez un Cummul pour M./Mlle/Mme :  <span id="nom_cummul"  style='margin-right: 10px;'></span><span id="prenom_cummul" ></span>
												</h5>
												<button
													type="button"
													class="close"
													data-dismiss="modal"
													aria-hidden="true"
												>
												<img src="assets/img/supprime.png" style="width: 25px; height: 25px;">
												</button>
											</div>
											<div class="modal-body">
											
											<input type="hidden" id="id_cummul">
											<div class="row">

											<div class="col-md-4 col-md-offset-1">
  <div class="form-group">
  <label class="control-label">Direction*/</label>
              <select class="form-control" id="direction_c" name="direction_c" >
              <option value= "">...<option>
<?php
                    include_once('db/conn.php');
                    $resul_direction = mysqli_query($bri_mysqli,"SELECT * FROM direction ");
                    while ($row = mysqli_fetch_assoc( $resul_direction)) {
                    echo "<option value='" . $row["sigle_div"] . "'>" . $row["direction"] . "</option>";
                 }
                                                                   
                                                                 
                  ?>
           </select>
  </div>
</div>

<div class="col-md-4 " >
  <div class="form-group">
  <label class="control-label">Cellule/</label>
    <select class="form-control" id="cellule_c" name="cellule_c" >
      <option value="">Sélectionnez une Division/Direction</option>
      <?php
      // Code pour afficher les cellules en fonction de la direction sélectionnée
      ?>
    </select>
	
  </div>
</div>

<div class="col-md-4">
  <div class="form-group">
  <label class="control-label">Service/</label>
    <select class="form-control" id="service_c" name="service_c" >
      <option value="">Sélectionnez une Direction/cellule</option>
      <?php
      // Code pour afficher les cellules en fonction de la direction sélectionnée
      ?>
    </select>
  </div>
</div>
</div>
<div class="row">
<div class="col-md-4 col-md-offset-1">
<div class="form-group">
<label class="control-label">Bureau/</label>
    <select class="form-control" id="bureau_c" name="bureau_c" >
      <option value="">Sélectionnez une Direction/cellule</option>
      <?php
      // Code pour afficher les cellules en fonction de la direction sélectionnée
      ?>
    </select>
</div>
</div>
<div class="col-md-4" >
  <div class="form-group">
	<label class="control-label">Poste*/</label>
	<input type="text" class="form-control" id="poste_c">
	<ul id="suggestions_c" style="list-style-type:none; padding:0;"></ul>
  </div>
</div>

<div class="col-md-4 ">
<div class="form-group">
<?php
 include_once('db/conn.php');
 $resul_an = mysqli_query($bri_mysqli, "SELECT MAX(annee) AS max_annee FROM exercice");
 if ($resul_an) {
	 $row = mysqli_fetch_assoc($resul_an);
	 $max_annee = $row['max_annee'];
	 $min_annee= $max_annee-55;
 }
    ?>
    <label class="control-label">Fiche d'occupation*</label>
    <input type="date" class="form-control" required="true" name="date_c" id="date_c" >
</div>
</div>
</div>
<div class="row">

											<div class="col-md-4 col-md-offset-1">
  <div class="form-group">
  <label class="control-label">fin d'occupation*/</label>
  <input type="date" class="form-control" required="true" name="date_fin_c" id="date_fin_c" >
  </div>
</div>
</div>


											</div>
											<?php
                   echo   "(*) Champ obligatoire"
                ?>
											<div class="modal-footer">
												<button
													type="button"
													class="btn btn-secondary"
													data-dismiss="modal"
												>
													Fermer
												</button>
												<button type="button" id="sa-close" class="btn btn-primary" onclick="cummul2()">
													Ajouter un Cummul
												</button>
											</div>
										</div>
									</div>
								</div>
								<div
									class="modal fade bs-example-modal-lg"
									id="modif2"
									tabindex="-1"
									role="dialog"
									aria-labelledby="myLargeModalLabel"
									aria-hidden="true"
								>
									<div class="modal-dialog modal-lg modal-dialog-centered">
										<div class="modal-content">
											<div class="modal-header custom-header">
												<h5 class="modal-title" id="myLargeModalLabel" style="color: white;">
													Modification des données de M./Mlle/Mme :  <span id="nom_modif2" ></span>
												</h5>
												<button
													type="button"
													class="close"
													data-dismiss="modal"
													aria-hidden="true"
												>
												<img src="assets/img/supprime.png" style="width: 25px; height: 25px;">
												<input type="hidden" id="nom_modif3">
												</button>
											</div>
											<div class="modal-body">
											<div class="row">

<div class="col-md-6 col-md-offset-1">
  <div class="form-group">
  <label class="control-label">Catégorie */</label>
	<select name="cat2" id="cat2" required="true" class="form-control">
	<option value = "" >----</option>
	  <option value="1">1</option>
	  <option value="2">2</option>
	  <option value="3">3</option>
	  <option value="4">4</option>
	  <option value="5">5</option>
	  <option value="6">6</option>
    <option value="7">7</option>
	  <option value="8">8</option>
	  <option value="9">9</option>
	  <option value="10">10</option>
	  <option value="11">11</option>
	  <option value="12">12</option>
	</select>
  </div>
</div>

<div class="col-md-6 section">
  <div class="form-group">
  <label class="control-label">Echélon */</label>
	<select name="ech2" id="ech2" required="true" class="form-control">
	  <option value="A">A</option>
	  <option value="B">B</option>
	  <option value="C">C</option>
	  <option value="D">D</option>
	  <option value="E">E</option>
	  <option value="F">F</option>
	</select>
  </div>
</div>


</div>

											</div>
											<div class="modal-footer">
												<button
													type="button"
													class="btn btn-secondary"
													data-dismiss="modal"
												>
													Fermer
												</button>
												<button type="button" class="btn btn-primary" onclick="mise_a_jour()">
													mise à jour
												</button>
											</div>
										</div>
									</div>
								</div>
								<div
									class="modal fade bs-example-modal-lg"
									id="modif_avance"
									tabindex="-1"
									role="dialog"
									aria-labelledby="myLargeModalLabel"
									aria-hidden="true"
								>
									<div class="modal-dialog modal-lg modal-dialog-centered">
										<div class="modal-content">
											<div class="modal-header custom-header">
												<h5 class="modal-title" id="myLargeModalLabel" style="color: white;">
													Modification des données de M./Mlle/Mme :  <span id="nom_modif_av" ></span>
												</h5>
												<button
													type="button"
													class="close"
													data-dismiss="modal"
													aria-hidden="true"
												>
												<img src="assets/img/supprime.png" style="width: 25px; height: 25px;">
												<input type="hidden" id="nom_modif_a">
												</button>
											</div>
											<div class="modal-body">
											<div class="row">

<div class="col-md-6 col-md-offset-1">
  <div class="form-group">
  <label class="control-label">Catégorie </label>
  <input type="text" class="form-control" required="true" name="cat_a" id="cat_a" readonly>
	</select>
  </div>
</div>

<div class="col-md-6 ">
  <div class="form-group">
  <label class="control-label">Echélon */</label>
	<select name="ech_a" id="ech_a" required="true" class="form-control">
	<?php 
	$result_av = mysqli_query($bri_mysqli,"SELECT * FROM avancement  where id_emp = '" . $_GET['id_emp'] . "' ");
	$row_count2 = mysqli_num_rows($result_av);
	$result_an  = mysqli_query($bri_mysqli,"SELECT * FROM employer  where id_emp = '" . $_GET['id_emp'] . "' ");
	$ancien = mysqli_fetch_assoc($result_an); 
	$ech=$ancien['ech'];
	$dateRecrutement = $ancien['date_recru'];
	$dateActuelle = date('Y-m-d');
	$annee =   strtotime($dateActuelle)-strtotime($dateRecrutement);
	$annee = floor($annee / (365.25 * 24 * 60 * 60)); // Conversion en années
	$avance_t = floor($annee / 2);
	if ($avance_t < 1) {
	$avance_t = 0;
	} 
	$count=($avance_t-$row_count2) ; 
	if($count>0) { 
		$j=1;  
	for  ($i=1;$i<=$count;$i++ ){ 
		
		$new_ech=  chr(ord($ech) + $j); 
		if ($j >=6){
			$j=0; 
			$new_ech= 'A';
		}
	                         
?>
	  <option value="<?php echo $new_ech?>"><?php echo $new_ech?><?php echo $i?> Avancement </option>
	  
	  <?php 
	    $j=$j+1;  
}
}
?>

	</select>
	<input type="hidden" id="old_ech" value="<?php echo $ech?>">
  </div>
</div>


</div>

											</div>
											<div class="modal-footer">
												<button
													type="button"
													class="btn btn-secondary"
													data-dismiss="modal"
												>
													Fermer
												</button>
												<button type="button" class="btn btn-primary" onclick="valider_avance()">
													mise à jour
												</button>
											</div>
										</div>
									</div>
								</div>
								<div
									class="modal fade bs-example-modal-lg"
									id="modif_mat"
									tabindex="-1"
									role="dialog"
									aria-labelledby="myLargeModalLabel"
									aria-hidden="true"
								>
									<div class="modal-dialog modal-lg modal-dialog-centered">
										<div class="modal-content">
											<div class="modal-header custom-header">
												<h5 class="modal-title" id="myLargeModalLabel" style="color: white;">
													Modification des données de M./Mlle/Mme :  <span id="nom_modif_m" ></span>
												</h5>
												<button
													type="button"
													class="close"
													data-dismiss="modal"
													aria-hidden="true"
												>
												<img src="assets/img/supprime.png" style="width: 25px; height: 25px;">
												<input type="hidden" id="nom_modif_mat">
												</button>
											</div>
											<div class="modal-body">
											<div class="row">

<div class="col-md-6 col-md-offset-1">
  <div class="form-group">
  <label class="control-label">Matricule </label>
  <input type="text" class="form-control" required="true" name="mat_m" id="mat_m" >

  </div>
</div>

<?php
include_once('db/conn.php');
$id_emp = mysqli_real_escape_string($bri_mysqli, $_GET['id_emp']);
$resul_mat = mysqli_query($bri_mysqli, "SELECT * FROM employer WHERE id_emp='$id_emp'");
$rowv = mysqli_fetch_assoc($resul_mat);
$types=$rowv['type_cont'];
                                                                                
?>

</div>

											</div>
											<div class="modal-footer">
												<button
													type="button"
													class="btn btn-secondary"
													data-dismiss="modal"
												>
													Fermer
												</button>
												<button type="button" class="btn btn-primary" onclick="valider_mat('<?php echo $types ?>')">
													mise à jour
												</button>
											</div>
										</div>
									</div>
								</div>
								<div
									class="modal fade bs-example-modal-lg"
									id="modif_contrat"
									tabindex="-1"
									role="dialog"
									aria-labelledby="myLargeModalLabel"
									aria-hidden="true"
								>
									<div class="modal-dialog modal-lg modal-dialog-centered">
										<div class="modal-content">
											<div class="modal-header custom-header">
												<h5 class="modal-title" id="myLargeModalLabel" style="color: white;">
													Modification des données de M./Mlle/Mme :  <span id="nom_modif_cont" ></span>
												</h5>
												<button
													type="button"
													class="close"
													data-dismiss="modal"
													aria-hidden="true"
												>
												<img src="assets/img/supprime.png" style="width: 25px; height: 25px;">
												<input type="hidden" id="nom_modif_c">
												</button>
											</div>
											<div class="modal-body">
											<div class="row">

<div class="col-md-6 col-md-offset-1">
  <div class="form-group">
  <label class="control-label">Type Contrat */</label>
	<select name="type_con" id="type_con" required="true" class="form-control">
	  <option value="CDI">CONTRAT A DUREE INETERMINE</option>
	</select>
  </div>
</div>



</div>

											</div>
											<div class="modal-footer">
												<button
													type="button"
													class="btn btn-secondary"
													data-dismiss="modal"
												>
													Fermer
												</button>
												<button type="button" class="btn btn-primary" onclick="valider_cont()">
													mise à jour
												</button>
											</div>
										</div>
									</div>
								</div>
								<div
									class="modal fade bs-example-modal-lg"
									id="modif_spe_2"
									tabindex="-1"
									role="dialog"
									aria-labelledby="myLargeModalLabel"
									aria-hidden="true"
								>
									<div class="modal-dialog modal-lg modal-dialog-centered">
										<div class="modal-content">
											<div class="modal-header custom-header">
												<h5 class="modal-title" id="myLargeModalLabel" style="color: white;">
													Modification des données de M./Mlle/Mme :  <span id="nom_modif_s" ></span>
												</h5>
												<button
													type="button"
													class="close"
													data-dismiss="modal"
													aria-hidden="true"
												>
												<img src="assets/img/supprime.png" style="width: 25px; height: 25px;">
												<input type="hidden" id="nom_modif_spe">
												</button>
											</div>
											<div class="modal-body">
											<div class="row">

<div class="col-md-12 col-md-offset-1">
  <div class="form-group">
  <label class="control-label">Spécialite */</label>

	<input type="text" class="form-control" required="true"  name="spe_m" id="spe_m">
	
  </div>
</div>



</div>

											</div>
											<div class="modal-footer">
												<button
													type="button"
													class="btn btn-secondary"
													data-dismiss="modal"
												>
													Fermer
												</button>
												<button type="button" class="btn btn-primary" onclick="valider_spe()">
													mise à jour
												</button>
											</div>
										</div>
									</div>
								</div>
								<div
									class="modal fade bs-example-modal-lg"
									id="modif_p"
									tabindex="-1"
									role="dialog"
									aria-labelledby="myLargeModalLabel"
									aria-hidden="true"
								>
									<div class="modal-dialog modal-lg modal-dialog-centered">
										<div class="modal-content">
											<div class="modal-header custom-header">
												<h5 class="modal-title" id="myLargeModalLabel" style="color: white;">
													Modification des données de M./Mlle/Mme :  <span id="nom_modif_p" ></span>
												</h5>
												<button
													type="button"
													class="close"
													data-dismiss="modal"
													aria-hidden="true"
												>
												<img src="assets/img/supprime.png" style="width: 25px; height: 25px;">
												<input type="hidden" id="nom_modif_poste">
												</button>
											</div>
											<div class="modal-body">
											<div class="row">

<div class="col-md-12 col-md-offset-1">
  <div class="form-group">
  <label class="control-label">Atrribuer une Fonction */</label>
	<select name="accord" id="accord" required="true" class="form-control">
	<option value= "">...<option>
	<?php
include_once('db/conn.php');
$resul_poste = mysqli_query($bri_mysqli,"SELECT * FROM postes ");
while ($row = mysqli_fetch_assoc( $resul_poste)) {
echo "<option value='" . $row["poste"] . "'>" . $row["poste"] . "</option>";
}                                                                                     
?>
	</select>
	
  </div>
</div>



</div>

											</div>
											<div class="modal-footer">
												<button
													type="button"
													class="btn btn-secondary"
													data-dismiss="modal"
												>
													Fermer
												</button>
												<button type="button" class="btn btn-primary" onclick="valider_poste()">
													mise à jour
												</button>
											</div>
										</div>
									</div>
								</div>
								<div
									class="modal fade bs-example-modal-lg"
									id="modif_statut"
									tabindex="-1"
									role="dialog"
									aria-labelledby="myLargeModalLabel"
									aria-hidden="true"
								>
									<div class="modal-dialog modal-lg modal-dialog-centered">
										<div class="modal-content">
											<div class="modal-header custom-header">
												<h5 class="modal-title" id="myLargeModalLabel" style="color: white;">
													Modification des données de M./Mlle/Mme :  <span id="nom_modif_stat" ></span>
												</h5>
												<button
													type="button"
													class="close"
													data-dismiss="modal"
													aria-hidden="true"
												>
												<img src="assets/img/supprime.png" style="width: 25px; height: 25px;">
												<input type="hidden" id="nom_modif_statut">
												<input type="hidden" id="choix">
												</button>
											</div>
											<div class="modal-body">
											<div class="row">

<div class="col-md-6 col-md-offset-1 section" id="hide_statut_m">
  <div class="form-group">
  <label class="control-label">Statut Matrimonial */</label>
	<select name="statut_m" id="statut_m" required="true" class="form-control">
	<option value="Célibataire">Célibataire</option>
	  <option value="Marié(e)">Marié(e)</option>
	  <option value="Divorcé">Divorcé(e)</option>
	  <option value="Veuf(ve)">Veuf(ve)</option>
	</select>
  </div>
</div>
<div class="col-md-6 col-md-offset-1 section" id="hide_nbre_enf_m">
  <div class="form-group">
  <label class="control-label">Nombre d'enfant */</label>
	<select name="nbre_enf_m" id="nbre_enf_m" required="true" class="form-control">
	<option value="0">0</option>
	  <option value="1">1</option>
	  <option value="2">2</option>
	  <option value="3">3</option>
	  <option value="4">4</option>
	  <option value="5">5</option>
	  <option value="6">6</option>
	  <option value="7">7</option>
	  <option value="8">8</option>
	  <option value="9">9</option>
	  <option value="10">10</option>
	  <option value="11">11</option>
	  <option value="12">12</option>
	  <option value="13">13</option>
	  <option value="14">14</option>
	  <option value="15">15</option>
	  <option value="16">16</option>
	  <option value="17">17</option>
	  <option value="18">18</option>
	  <option value="19">19</option>
	  <option value="20">20</option>
	  <option value="21">21</option>
	</select>
  </div>
</div>
<div class="col-md-6 col-md-offset-1 section" id="hide_nat_m" >
  <div class="form-group">
  <label class="control-label">Nationalité */</label>
	<select name="nat_m" id="nat_m" required="true" class="form-control">
	<option value="Camerounaise">Camerounaise</option>
    <option value="Gabonaise">Gabonaise</option>
    <option value="Equato-guinéenne">Equato-guinéenne</option>
    <option value="Congolaise">Congolaise (Brazzaville)</option>
    <option value="Centrafricaine">Centrafricaine</option>
    <option value="Tchadienne">Tchadienne</option>
	</select>
  </div>
</div>
<div class="col-md-6 col-md-offset-1 section" id="hide_mail_emp_m" >
  <div class="form-group">
  <label class="control-label">Mail */</label>
	<input type="text" name="mail_emp_m" id="mail_emp_m" required="true" class="form-control">
  </div>
</div>
<div class="col-md-6 col-md-offset-1 section" id="hide_postal_m">
  <div class="form-group">
  <label class="control-label">Boite postal*/</label>
	<input type="text"  id="postal_m" required="true" class="form-control">
  </div>
</div>
<div class="col-md-6 col-md-offset-1 section" id="hide_urgence_m">
  <div class="form-group">
  <label class="control-label">Personne à Contacter en Urgence*/</label>
	<input type="text"  id="urgence_m" required="true" class="form-control">
  </div>
</div>
<div class="col-md-6  section"  id="hide_num_urgence_m" >
  <div class="form-group">
  <label class="control-label">Numéros à Contacter en Urgence*/</label>
	<input type="text"  id="num_urgence_m" required="true" class="form-control">
  </div>
</div>
<div class="col-md-6 col-md-offset-1 section" id="hide_banque_m">
  <div class="form-group">
  <label class="control-label">Banque */</label>
	<select name="banque_m" id="banque_m" required="true" class="form-control">
	<option value = "Access Bank" >Access Bank </option>
 <option value = "AFB" >AFB: Afriland First Bank </option>
 <option value = "SCB">SCB: Société Commerciale de Banque</option>
 <option value = "SGC" >Société Générale Cameroun</option>
 <option value = "UBC">UBC: Union Bank of Cameroon </option>
 <option value = "UBA">UBA: United Bank for Africa</option>
 <option value = "CBC">CBC: Commercial Bank </option>
 <option value = "CCA-BANK">CCA-BANK: Crédit Communautaire d’Afrique – Bank</option>
 <option value = "ECOBANK" >Ecobank Cameroun </option>
 <option value = "La Régionale Bank" >La Régionale Bank</option>
 <option value = "NFC-Bank">NFC-Bank: National Financial Credit-Bank</option>
 <option value = "BANGE">BANGE: Banco Nacional de Guinea Ecuatorial</option>
 <option value = "BACM">BACM: Banque Atlantique</option>
 <option value = "BC-PME" >BC-PME: Banque Camerounaise des Petites et Moyennes Entreprises</option>
 <option value = "BGFIBANK" >BGFIBANK:Banque Gabonaise pour le Financement International </option>
 <option value = "BICEC">BICEC:Banque Internationale du Cameroun pour l’Epargne et le Crédit</option>
 <option value = "Citibank" >Citibank Cameroun</option>
 <option value = "SCBC">SCBC: Standard Chatered Bank Cameroon</option>
	</select>
  </div>
</div>
<div class="col-md-3 col-md-offset-1 section" id="hide_code_bank_m">
            <div class="form-group">
              <label for="date_naiss" class="visually-show">code bank*/</label>
              <input type="text" class="form-control" required="true" name="code_bank_m" id="code_bank_m">
            </div>
          </div>
<div class="col-md-3  section" id="hide_guichet_m">
            <div class="form-group">
              <label for="date_naiss" class="visually-show">code Guichet*/</label>
              <input type="text" class="form-control" required="true" name="guichet_m" id="guichet_m">
            </div>
          </div>
		
          <div class="col-md-3 section" id="hide_num_compte_m">
            <div class="form-group">
              <label class="control-label">Num Compte*/</label>
              <input type="text" class="form-control" required="true" name="num_compte_m" id="num_compte_m">
            </div>
          </div>
          <div class="col-md-3 section" id="hide_cle_compte_m">
          <div class="form-group">
            <label class="control-label">clé compte*/</label>
            <input type="text" class="form-control" required="true" name="cle_compte_m" id="cle_compte_m">
            </div>
          </div>
		  <div class="row section" id="hide_departement_hab_m">
		  <div class="col-md-6 col-md-offset-1 " >
            <div class="form-group">
              <label class="control-label">Region hab.*/</label>
              <select name="region_hab_m" required id="region_hab_m" class="form-control">
			  <option value= "">...<option>
                    
                  <?php
                    foreach ($region as $key => $value) {
                      echo '<option value="'.$value.'">'.$value.'</option>';
                    }
                  ?>
                 
                </select>
            </div>
          </div>
		  <div class="col-md-6 " >
            <div class="form-group">
              <label class="control-label">Departement hab.*/</label>
              <select name="departement_hab_m" required id="departement_hab_m" class="form-control">
			  <option value= "">...<option>
                </select>
            </div>
          </div>
		  </div>
		  <div class="row section" id="hide_arrond_hab_m">
          <div class="col-md-6 " >
          <div class="form-group">
		  <label class="control-label">Commune */</label>
	<select name="arrond_hab_m" id="arrond_hab_m" required="true" class="form-control">
	<option value= "">...<option>
	</select>
            </div>
          </div>
          <div class="col-md-6 " >
          <div class="form-group">
          <label class="control-label">Quartier*/</label>
              <input type="text" class="form-control" required="true" name="quartier_m" id="quartier_m">
            </div>
          </div>
</div>
</div>
<div class="row " >
<div class="col-md-4 col-md-offset-1 section" id="hide_type_mvt">
<div class="form-group">
<label class="control-label">Type de Mouvement*/</label>
<select class="form-control" id="type_mvt" name="type_mvt" >
<option value="0">Sélectionnez un type</option>
<option value = "1" >Modification de données </option>
<option value = "2" >Affectation de Persnonnel </option>
</select>
</div>
</div>
<div class="col-md-4 section" id="hide_date_aff">
          <div class="form-group">
          <label class="control-label">Date d'Affectation */</label>
              <input type="date" class="form-control" required="true" name="date_aff" id="date_aff">
            </div>
          </div>




</div>
<div class="row " >
<div class="col-md-4 section"  id="hide_info_dir">
<div class="form-group">
<label class="control-label">Direction*/</label>
<select class="form-control" id="direction_m" name="direction_m" >
<option value= "">...<option>
<?php
include_once('db/conn.php');
$resul_direction = mysqli_query($bri_mysqli,"SELECT * FROM direction ");
while ($row = mysqli_fetch_assoc( $resul_direction)) {
echo "<option value='" . $row["sigle_div"] . "'>" . $row["direction"] . "</option>";
}                                                                                     
?>
</select>
</div>
</div>
<div class="col-md-4 section" id="hide_info_cel">
<div class="form-group">
<label class="control-label">Cellule/</label>
<select class="form-control" id="cellule_m" name="cellule_m" >
<option value="">Sélectionnez une Division/Direction</option>
<?php
// Code pour afficher les cellules en fonction de la direction sélectionnée
?>
</select>

</div>
</div>
<div class="col-md-4 section" id="hide_antenne">
<div class="form-group">
<label class="control-label">Antenne/</label>
<select class="form-control" id="antenne_m" name="antenne_m" >
<?php
// Code pour afficher les cellules en fonction de la direction sélectionnée
?>
</select>

</div>
</div>
<div class="col-md-4 col-md-offset-1 section" id="hide_pools">
<div class="form-group">
<label class="control-label">pools/</label>
<select class="form-control" id="pools_m" name="pools_m" >
<?php
// Code pour afficher les cellules en fonction de la direction sélectionnée
?>
</select>

</div>
</div>
</div>
<div class="row " >
<div class="col-md-4 col-md-offset-1 section" id="hide_info_bu">
<div class="form-group">
<label class="control-label">Bureau/</label>
<select class="form-control" id="bureau_m" name="bureau_m" >
<option value="">Sélectionnez une Direction/cellule</option>
<?php
// Code pour afficher les cellules en fonction de la direction sélectionnée
?>
</select>
</div>
</div>
<div class="col-md-4 section" id="hide_info_ser">
<div class="form-group">
<label class="control-label">Service/</label>
<select class="form-control" id="services_m" name="services_m" >
<option value="">Sélectionnez une Direction/cellule</option>
<?php
// Code pour afficher les cellules en fonction de la direction sélectionnée
?>
</select>
</div>
</div>

</div>
<div class="row " >
<div class="col-md-4 section" id="hide_num_aff">
          <div class="form-group">
          <label class="control-label">Num Ref */</label>
              <input type="text" class="form-control" required="true" name="num_aff" id="num_aff">
            </div>
          </div>

<div class="col-md-4 section" id="hide_poste_aff">
          <div class="form-group">
          <label class="control-label">Poste /</label>
		  <input type="text" class="form-control" required="true" name="poste_aff" id="poste_aff">
	<input type='hidden' class="form-control" required="true" name="sigle" id="sigle">
	<ul id="s_suggestions" style="list-style-type:none; padding:0;"></ul>
            </div>
          </div>
</div>
<div class="col-md-6 section" id="hide_n_secu_m">
          <div class="form-group">
          <label class="control-label">N° Sécurité Social */</label>
              <input type="text" class="form-control" required="true" name="n_secu_m" id="n_secu_m">
            </div>
          </div>
		  <div class="row section" id="hide_primes_m">
					  <?php
include_once('db/conn.php');



$result_primes2 = mysqli_query($bri_mysqli, "SELECT * FROM prime_salaire WHERE id_emp = " . $_GET['id_emp']." ");

if ($result_primes2) {
    $row = mysqli_fetch_assoc($result_primes2);   
?>
    <div class="col-md-5 col-sm-12">
      <div class="custom-control custom-checkbox mb-5">
        <input type="checkbox" class="custom-control-input" id="pp1" name="rendement" <?php if ($row["rendement"] == "1") { echo 'checked'; } ?>  />
        <label class="custom-control-label" for="pp1">Prime de Rendement</label>
      </div>
    

    <div class="custom-control custom-checkbox mb-5">
	  <input type="checkbox" class="custom-control-input" id="pp2"  <?php if ($row["transport"] == "1"){ echo 'checked'; } ?> />
      <label class="custom-control-label" for="pp2">Prime de Transport</label>
    </div>
    <div class="custom-control custom-checkbox mb-5">
	  <input type="checkbox" class="custom-control-input" id="pp3" <?php if ($row["tech_ast_caisse"] == "1"){echo 'checked'; } ?>  >
      <label class="custom-control-label" for="pp3">Prime technicité/Astreinte/Caisse</label>
    </div>
    <div class="custom-control custom-checkbox mb-5">
	  <input type="checkbox" class="custom-control-input" id="pp4"  <?php if ($row["sujetion"] == "1"){echo 'checked'; } ?>  />
      <label class="custom-control-label" for="pp4">Prime de Sujetion </label>
    </div>
    <div class="custom-control custom-checkbox mb-5">
	  <input type="checkbox" class="custom-control-input" id="pp5"  <?php if ($row["risque"] == "1"){echo 'checked'; } ?>  />
      <label class="custom-control-label" for="pp5">Prime de Risque     </label>
    </div>
  </div>
  <div class="col-md-6 col-sm-12">
    <div class="custom-control custom-checkbox mb-5">
	  <input type="checkbox" class="custom-control-input" id="pp6"  <?php if ($row["logement"] == "1"){echo 'checked'; } ?>  />
      <label class="custom-control-label" for="pp6">Prime de Logement</label>
    </div>
    <div class="custom-control custom-checkbox mb-5">
	  <input type="checkbox" class="custom-control-input" id="pp7"  <?php if ($row["representation"] == "1"){echo 'checked'; } ?>  />
      <label class="custom-control-label" for="pp7">Indemnité de Représentation </label>
    </div>
    <div class="custom-control custom-checkbox mb-5">
	  <input type="checkbox" class="custom-control-input" id="pp8" <?php if ($row["ilogement"] == "1"){echo 'checked'; } ?>  />
      <label class="custom-control-label" for="pp8">Indemnité de non logement </label>
    </div>
    <div class="custom-control custom-checkbox mb-5">
	  <input type="checkbox" class="custom-control-input" id="pp9"  <?php if ($row["chauffeur_dg"] == "1"){echo 'checked'; } ?>  />
      <label class="custom-control-label" for="pp9">Indemnité de Chauﬀeur DG </label>
    </div>
    <div class="custom-control custom-checkbox mb-5">
	  <input type="checkbox" class="custom-control-input" id="pp10"  <?php if ($row["sec_dg"] == "1"){echo 'checked'; } ?>  />
      <label class="custom-control-label" for="pp10">Indemnité de secrétaire DG </label>
    </div>
	<?php } ?>
  </div>
</div>
<div class="row section" id="hide_noms_prenoms_m">
<div class="col-md-6 " >
          <div class="form-group">
          <label class="control-label">Noms*/</label>
		  <input class="form-control" style="text-transform: uppercase" type="text" required="true" name="nom_m" id="nom_m" />
            </div>
          </div>
<div class="col-md-6 " >
          <div class="form-group">
          <label class="control-label">Prenoms/</label>
		  <input class="form-control" style="text-transform: uppercase" type="text" required="true" name="prenom_m" id="prenom_m" />
            </div>
          </div>
		  </div> 
		  <div class="row section" id="hide_num_ref">
<div class="col-md-8 " >
          <div class="form-group">
          <label class="control-label">Numéros de Reférence du Contrat*/</label>
		  <input class="form-control" type="text" required="true" name="num_ref_m" id="num_ref_m" />
            </div>
          </div>
		  </div> 
		  <div class="row section" id="hide_cat_debut">
<div class="col-md-6 " >
          <div class="form-group">
          <label class="control-label">Cat. debut */</label>
<select name="cat_d_m" id="cat_d_m" required="true" class="form-control">
<option value = "" >----</option>
<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>
<option value="6">6</option>
<option value="7">7</option>
<option value="8">8</option>
<option value="9">9</option>
<option value="10">10</option>
<option value="11">11</option>
<option value="12">12</option>
</select>
            </div>
          </div>
<div class="col-md-6 " >
          <div class="form-group">
          <label class="control-label">Ech. debut */</label>
<select name="ech_d_m" id="ech_d_m" required="true" class="form-control">
<option value = "" >----</option>
<option value="A">A</option>
<option value="B">B</option>
<option value="C">C</option>
<option value="D">D</option>
<option value="E">E</option>
<option value="F">F</option>
</select>
            </div>
          </div>
		  </div> 
		  <div class="row section" id="hide_poste_maj">
		  <div class="col-md-6 ">
<div class="form-group">
<label class="control-label">Poste */</label>
<input type="text" class="form-control" required="true" id="poste_p" value="">
    <ul id="suggestions2" style="list-style-type:none; padding:0;"></ul>
</div>
</div>

</div>
											</div>
											<div class="modal-footer">
												<button
													type="button"
													class="btn btn-secondary"
													data-dismiss="modal"
												>
													Fermer
												</button>
												<button type="button" class="btn btn-primary" onclick="valider_coordo()">
													mise à jour
												</button>
											</div>
										</div>
									</div>
								</div>
				<?php include_once 'footer.php'; ?>
		<!-- welcome modal start -->
		<div class="welcome-modal">
			<button class="welcome-modal-close">
				<i class="bi bi-x-lg"></i>
			</button>
			<iframe
				class="w-100 border-0"
				src="https://embed.lottiefiles.com/animation/31548"
			></iframe>
			<div class="text-center">
				<h3 class="h5 weight-500 text-center mb-2">
					Open source
					<span role="img" aria-label="gratitude">❤️</span>
				</h3>
				<div class="pb-2">
					<a
						class="github-button"
						href="https://github.com/dropways/deskapp"
						data-color-scheme="no-preference: dark; light: light; dark: light;"
						data-icon="octicon-star"
						data-size="large"
						data-show-count="true"
						aria-label="Star dropways/deskapp dashboard on GitHub"
						>Star</a
					>
					<a
						class="github-button"
						href="https://github.com/dropways/deskapp/fork"
						data-color-scheme="no-preference: dark; light: light; dark: light;"
						data-icon="octicon-repo-forked"
						data-size="large"
						data-show-count="true"
						aria-label="Fork dropways/deskapp dashboard on GitHub"
						>Fork</a
					>
				</div>
			</div>
			<div class="text-center mb-1">
				<div>
					<a
						href="https://github.com/dropways/deskapp"
						target="_blank"
						class="btn btn-light btn-block btn-sm"
					>
						<span class="text-danger weight-600">STAR US</span>
						<span class="weight-600">ON GITHUB</span>
						<i class="fa fa-github"></i>
					</a>
				</div>
				<script
					async
					defer="defer"
					src="https://buttons.github.io/buttons.js"
				></script>
			</div>
			<a
				href="https://github.com/dropways/deskapp"
				target="_blank"
				class="btn btn-success btn-sm mb-0 mb-md-3 w-100"
			>
				DOWNLOAD
				<i class="fa fa-download"></i>
			</a>
			<p class="font-14 text-center mb-1 d-none d-md-block">
				Available in the following technologies:
			</p>
			<div class="d-none d-md-flex justify-content-center h1 mb-0 text-danger">
				<i class="fa fa-html5"></i>
			</div>
		</div>
		<button class="welcome-modal-btn">
			<i class="fa fa-download"></i> Download
		</button>
		<!-- welcome modal end -->
		<script src="src/plugins/sweetalert2/sweetalert2.all.js"></script>
		
		<!-- js -->
		<script src="vendors/scripts/core.js"></script>
		<script src="vendors/scripts/script.min.js"></script>
		<script src="vendors/scripts/process.js"></script>
		<script src="vendors/scripts/layout-settings.js"></script>
		<script src="src/plugins/cropperjs/dist/cropper.js"></script>
		<script>
			window.addEventListener("DOMContentLoaded", function () {
				var image = document.getElementById("image");
				var cropBoxData;
				var canvasData;
				var cropper;

				$("#modal")
					.on("shown.bs.modal", function () {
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
							ready: function () {
								cropper.setCropBoxData(cropBoxData).setCanvasData(canvasData);
							},
						});
					})
					.on("hidden.bs.modal", function () {
						cropBoxData = cropper.getCropBoxData();
						canvasData = cropper.getCanvasData();
						cropper.destroy();
					});
			});
		</script>
		<!-- Google Tag Manager (noscript) -->
		<noscript
			><iframe
				src="https://www.googletagmanager.com/ns.html?id=GTM-NXZMQSS"
				height="0"
				width="0"
				style="display: none; visibility: hidden"
			></iframe
		></noscript>
		<!-- End Google Tag Manager (noscript) -->
		 <script>
			function modif(id_membre,nom_membre,prenom_membre) {
  $('#nom_modif').text(nom_membre);
  $('#prenom_modif').text(prenom_membre);
  $('#id_modif').val(id_membre);
}
function modif_spe(id_membre,nom_membre,prenom_membre,niveau,spe,ecole,date_obt) {
  $('#nom_spe').text(nom_membre);
  $('#prenom_spe').text(prenom_membre);
  $('#id_for').val(id_membre);
  if (niveau == '' ||niveau == 'CEP' || niveau == 'CFP'|| niveau == 'GCE-O'){
	document.getElementById("hide_spe2").classList.add("section");
  }else {
		document.getElementById("hide_spe2").classList.remove("section");
        $('#spe2').val(spe);
    }
  $('#diplome2').val(niveau);

  $('#ecole2').val(ecole); 
  $('#date_obt2').val(date_obt); 
}

function modif_pro(id_membre,nom_membre,prenom_membre,dir,cel,ser,bur,d_debut,d_fin,s_poste) {
  $('#nom_pro_modif').text(nom_membre);
  $('#prenom_pro_modif').text(prenom_membre);
  $('#id_par').val(id_membre);
  $('#dir').val(dir);
   
  $('#ser').val(ser); 
  $('#bur').val(bur); 
  $('#d_debut').val(d_debut); 
  $('#d_fin').val(d_fin);
  $('#s_poste').val(s_poste);
  console.log(cel);

}
function cummul(id_membre,nom_membre,prenom_membre) {
	var empty ="";
  $('#nom_cummul').text(nom_membre);
  $('#prenom_cummul').text(prenom_membre);
  $('#id_cummul').val(id_membre);
  search ();

}
$('#s_poste').on('click', function() {

		$('#s_poste').on('keyup', function() {
        let query = $(this).val();
        if (query.length > 0) {
            $.ajax({
                url: 'db/search.php', // le fichier PHP qui traite la recherche
                method: 'POST',
                data: { s_poste: query },
                success: function(data) {
                    $('#s_suggestions').html(data);
                }
            });
        } else {
            $('#s_suggestions').empty();
        }
    });

    // Écoutez le clic sur un élément de la liste de suggestions
    $(document).on('click', 'li', function() {
        $('#s_poste').val($(this).text());
        
   // Supposons que vos éléments <li> contiennent un attribut data-id avec l'ID
   let sigle = $(this).data('id'); // Récupérez l'ID de l'élément
        $('#sigle').val(sigle); // Placez l'ID dans le champ id_emp
        $('#s_suggestions').empty();
    });
	

});
$('#s_poste').on('click', function() {

$('#poste_aff').on('keyup', function() {
let query = $(this).val();
if (query.length > 0) {
	$.ajax({
		url: 'db/search.php', // le fichier PHP qui traite la recherche
		method: 'POST',
		data: { s_poste: query },
		success: function(data) {
			$('#aff_suggestions').html(data);
		}
	});
} else {
	$('#aff_suggestions').empty();
}
});

// Écoutez le clic sur un élément de la liste de suggestions
$(document).on('click', 'li', function() {
$('#aff_poste').val($(this).text());

// Supposons que vos éléments <li> contiennent un attribut data-id avec l'ID
let sigle = $(this).data('id'); // Récupérez l'ID de l'élément
$('#sigle_aff').val(sigle); // Placez l'ID dans le champ id_emp
$('#aff_suggestions').empty();
});


});
function formations(id_membre,nom_membre,prenom_membre) {
  $('#nom_pro').text(nom_membre);
  $('#prenom_pro').text(prenom_membre);
  $('#id_pro').val(id_membre);
}
function changeFunc() {
    var selectBox = document.getElementById("diplome").value;
    console.log(selectBox);
    if (selectBox == '' ||selectBox == 'CEP' || selectBox == 'CFP'||selectBox == 'GCE-O'||selectBox == 'GCE-A' ||selectBox == 'BEPC') {
	
	  document.getElementById("hide_spe").classList.add("section");
    } else {
		document.getElementById("hide_spe").classList.remove("section");
      
    }
}
function changeFunc2() {
    var selectBox2 = document.getElementById("diplome2").value;
    console.log(selectBox2);
    if (selectBox2 == '' ||selectBox2 == 'CEP' || selectBox2 == 'CFP'||selectBox2 == 'GCE-O'||selectBox == 'GCE-A' ||selectBox == 'BEPC') {
	
	  document.getElementById("hide_spe2").classList.add("section");
    } else {
		document.getElementById("hide_spe2").classList.remove("section");
      
    }
}
function modif(id_membre,nom_membre,droit_membre,tel_user,mail) {
  $('#nom_modif').text(nom_membre);
  $('#id_modif').val(id_membre);
  $("#telephone").val(tel_user);
   $("#email2").val(mail);
}
function save() {
    const id_for = <?php echo $_GET['id_emp']; ?>;
    var diplome = document.getElementById("diplome").value;
    var ecole = document.getElementById("ecole").value;
    var date_obt = document.getElementById("date_obt").value;
	var  min=<?php echo $min_annee; ?>;
	var  max=<?php echo $max_annee; ?> ;
	var nom = "<?php echo $nom ; ?>";
	
	var message ="";
if (diplome===""){
	message= "Veuillez selectionner le niveau correspondant au diplome";
	alert (message);
	return;
}
if (ecole===""){
	message= "Veuillez saisir le lieu d'obtention du diplome";
	alert (message);
	return;
}
if (diplome  != '' && diplome  != 'CEP' && diplome  != 'CFP' && diplome != 'GCE-O' && diplome != 'BEPC' && diplome != 'GCE-A') {
	
	var spe = document.getElementById("spe").value;
	if (spe===""){
	message= "Veuillez saisir la spécialité correspondante au diplome";
	alert (message);
	return;
}

  }
  if (date_obt==="" || date_obt < min || date_obt > max) {
    var message = "Veuillez saisir une année comprise entre " + min + " et " + max;
    alert(message);
    return;
}
if (diplome  == 'CEP'){
	spe="Certificat d'Études Primaires";
}
if (diplome  == 'CFP'){
	spe="Certificat de Fin d'Études Primaires";
}
if (diplome  == 'BEPC'){
	spe="Brevet d'Études du Premier Cycle";
}
if (diplome  == 'CAP'){
	spe="Certificat d'Aptitude Professionnelle";
}
if (diplome  == 'GCE-O'){
	spe="General Certificate of Education - Ordinary Level";
}
if (diplome  == 'GCE-A'){
	spe="General Certificate of Education - Avanced Level";
}
if (diplome  == 'BAC'){
	spe="Baccalauréat"+" "+spe;
}
if (diplome  == 'PROBA'){
	spe="Probatoire"+" "+spe;
}
    var data = {
        id_for: id_for,
        diplome: diplome,
        ecole: ecole,
		date_obt:date_obt,
		spe:spe
		
    };

    $.ajax({
        url: 'db/parcours.php',
        method: 'POST',
        data: data,
        success: function(response) {
			var data = JSON.parse(response);
			console.log(data);
            if (data==="success") {
				success (nom);
				document.addEventListener('click', function () {
            window.location.href = 'fiche_employe.php?id_emp='+id_for+'&nb='+nb;
        });
            } else if (data=== "false") {
                alert('Ce diplome a déjà été enregistré !');
            } else {
                alert('Une erreur s\'est produite lors de l\'enregistrement des données.');
            }
        },
     
    });
}

function alert (message) {
	swal(
                {
                    type: 'error',
                    title: 'Oops...',
                    text: message,
                }
            )
        }
		function success (nom) {
            swal(
                {
                    title: 'Reussie!',
                    text: 'Données de M./Mlle/Mme :' +nom+ ' mises à jours',
                    type: 'success',
                    showCancelButton: false,
                    confirmButtonClass: 'btn btn-success',
             
                }
            )
        };
		function update_for(){
			const id_emp = <?php echo $_GET['id_emp']; ?>;
			const id_for2 = document.getElementById("id_for").value;
    var diplome = document.getElementById("diplome2").value;
    var ecole = document.getElementById("ecole2").value;
    var date_obt = document.getElementById("date_obt2").value;
	var  min=<?php echo $min_annee; ?>;
	var  max=<?php echo $max_annee; ?> ;
	var nom = "<?php echo $nom ; ?>";
	
	var message ="";
if (diplome===""){
	message= "Veuillez selectionner le niveau correspondant au diplome";
	alert (message);
	return;
}
if (ecole===""){
	message= "Veuillez saisir le lieu d'obtention du diplome";
	alert (message);
	return;
}
if (diplome  != '' && diplome  != 'CEP' && diplome  != 'CFP' && diplome != 'GCE-O') {
	
	var spe = document.getElementById("spe").value;
	if (spe===""){
	message= "Veuillez saisir la spécialité correspondante au diplome";
	alert (message);
	return;
}

  }
  if (date_obt==="" || date_obt < min || date_obt > max) {
    var message = "Veuillez saisir une année comprise entre " + min + " et " + max;
    alert(message);
    return;
}
if (diplome  == 'CEP'){
	spe="Certificat d'Études Primaires"
}
if (diplome  == 'CFP'){
	spe="Certificat de Fin d'Études Primaires"
}
if (diplome  == 'BEPC'){
	spe="Brevet d'Études du Premier Cycle"
}
if (diplome  == 'CAP'){
	spe="Certificat d'Aptitude Professionnelle"
}
if (diplome  == 'GCE-O'){
	spe="General Certificate of Education - Ordinary Level"
}
    var data = {
        id_for2: id_for2,
        diplome: diplome,
        ecole: ecole,
		date_obt:date_obt,
		spe:spe
		
    };

    $.ajax({
        url: 'db/parcours.php',
        method: 'POST',
        data: data,
        success: function(response) {
			var data = JSON.parse(response);
			console.log(data);
            if (data==="success") {
				success (nom);
				document.addEventListener('click', function () {
            window.location.href = 'fiche_employe.php?id_emp='+id_emp+'&nb='+nb;
        });
            } else if (data=== "false") {
                alert('Les données sont identiques !');
            } else {
                alert('Une erreur s\'est produite lors de l\'enregistrement des données.');
            }
        },
     
    });
		}
		  // Gestionnaire d'événement pour le changement de direction
		  document.getElementById('direction').addEventListener('change', function() {
    var direction_selectionne = this.value; // Récupérer la valeur sélectionnée
    $("#cellule").empty(); // Effacer les options existantes
    $("#service").empty(); // Effacer les options existantes
    $("#bureau").empty(); // Effacer les options existantes
    // Envoyer une requête AJAX pour récupérer les cellules
    if (direction_selectionne=='CAB'){
      var xhr1 = new XMLHttpRequest();
    xhr1.open('POST', 'db/get_cellules.php', true);
    xhr1.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr1.onload = function() {
      if (xhr1.status === 200) {
        // Remplacer le contenu du select "cellule"
        document.getElementById('service').innerHTML = xhr1.responseText;
      } else {
        console.error('Une erreur s\'est produite lors de la récupération des services');
      }
    };
    xhr1.send('sigle_direction_ser=' + direction_selectionne);
    }
    if (direction_selectionne=='CAB'){
      var xhr2 = new XMLHttpRequest();
    xhr2.open('POST', 'db/get_cellules.php', true);
    xhr2.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr2.onload = function() {
      if (xhr2.status === 200) {
        // Remplacer le contenu du select "cellule"
        document.getElementById('bureau').innerHTML = xhr2.responseText;
      } else {
        console.error('Une erreur s\'est produite lors de la récupération des bureaux');
      }
    };
    xhr2.send('sigle_direction_bur=' + direction_selectionne);
    }
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'db/get_cellules.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
      if (xhr.status === 200) {
        // Remplacer le contenu du select "cellule"
        document.getElementById('cellule').innerHTML = xhr.responseText;
      } else {
        console.error('Une erreur s\'est produite lors de la récupération des cellules');
      }
    };
    xhr.send('sigle_direction=' + direction_selectionne);
  });
    // Gestionnaire d'événement pour le changement de direction
    document.getElementById('cellule').addEventListener('change', function() {
    var cellule_selectionne = this.value; // Récupérer la valeur sélectionnée
    var direction_selectionne = $('#direction').val();
    $("#service").empty(); // Effacer les options existantes
    $("#bureau").empty(); 
    // Envoyer une requête AJAX pour récupérer les cellules
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'db/get_cellules.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
      if (xhr.status === 200) {
        // Remplacer le contenu du select "cellule"
        document.getElementById('service').innerHTML = xhr.responseText;
      } else {
        console.error('Une erreur s\'est produite lors de la récupération des services');
      }
    };
    xhr.send('sigle_cellule=' + cellule_selectionne + '&sigle_div=' + direction_selectionne);
  });
  document.getElementById('service').addEventListener('change', function() {
    var service_selectionne = this.value; // Récupérer la valeur sélectionnée
    var cel_selectionne = $('#cellule').val();
    var direction_selectionne = $('#direction').val();
    $("#bureau").empty(); // Effacer les options existantes
    // Envoyer une requête AJAX pour récupérer les cellules
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'db/get_cellules.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
      if (xhr.status === 200) {
        // Remplacer le contenu du select "cellule"
        document.getElementById('bureau').innerHTML = xhr.responseText;
      } else {
        console.error('Une erreur s\'est produite lors de la récupération des bureaux');
      }
    };
    xhr.send('sigle_service=' + service_selectionne + '&sigle_cel=' + cel_selectionne+ '&sigle_directio=' + direction_selectionne);
  });
  $(document).ready(function() {
    $('#poste').on('keyup', function() {
        let query = $(this).val();
        if (query.length > 0) {
            $.ajax({
                url: 'db/search.php', // le fichier PHP qui traite la recherche
                method: 'POST',
                data: { poste: query },
                success: function(data) {
                    $('#suggestions').html(data);
                }
            });
        } else {
            $('#suggestions').empty();
        }
    });

    // Écoutez le clic sur un élément de la liste de suggestions
    $(document).on('click', '#suggestions li', function() {
        $('#poste').val($(this).text());
        
        // Supposons que vos éléments <li> contiennent un attribut data-id avec l'ID
        let sigle = $(this).data('id'); // Récupérez l'ID de l'élément
        $('#sigle').val(sigle); // Placez l'ID dans le champ id_emp

        $('#suggestions').empty();
    });
});
function mise_a_jour() {
    const id_emp = <?php echo $_GET['id_emp']; ?>;
    var cat = document.getElementById("cat2").value;
    var nom = document.getElementById("nom_modif3").value;
    var message = "Catégorie socio-professionnelle de " + nom + " mise à jour ";
    var nom_membre = "<?php echo $_SESSION['nom_membre']; ?>";
    var photo = "<?php echo $photoProfil ; ?>";
    var data = {
        id_emp: id_emp,
        cat: cat
   
    };

    $.ajax({
        url: 'db/mise_a_jour_employer.php',
        method: 'POST',
        data: data,
        success: function(response) {
            console.log(response);
            if (response === "success") {
                success2();
                var xhr = new XMLHttpRequest();
                xhr.open('POST', 'db/notification.php', true);
                xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
                xhr.send('message=' + encodeURIComponent(message) + '&photo=' + photo + '&nom_membre=' + nom_membre);
				window.location.href = 'fiche_employe.php?id_emp='+id_emp+'&nb='+nb;
            } else if (response === "false") {
                alert('Les données sont identiques !');
            } else {
                alert('Une erreur s\'est produite lors de l\'enregistrement des données.');
            }
        },
        error: function() {
            alert('Une erreur s\'est produite lors de la communication avec le serveur.');
        }
    });
}
function valider_avance(){
	const id_emp = <?php echo $_GET['id_emp']; ?>;
    var ech = document.getElementById("ech_a").value;
	var old_ech = document.getElementById("old_ech").value;
    var nom = document.getElementById("nom_modif_a").value;
    var message = "Avancement de " + nom + " mise à jour ";
    var nom_membre = "<?php echo $_SESSION['nom_membre']; ?>";
    var photo = "<?php echo $photoProfil ; ?>";
    var data = {
        id_emp: id_emp,
        ech: ech,
		old_ech:old_ech
    };

    $.ajax({
        url: 'db/mise_a_jour_employer.php',
        method: 'POST',
        data: data,
        success: function(response) {
            console.log(response);
            if (response === "success") {
                success2();
                var xhr = new XMLHttpRequest();
                xhr.open('POST', 'db/notification.php', true);
                xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
                xhr.send('message=' + encodeURIComponent(message) + '&photo=' + photo + '&nom_membre=' + nom_membre);
				window.location.href = 'fiche_employe.php?id_emp='+id_emp+'&nb='+nb;
            } else if (response === "false") {
                alert('Les données sont identiques !');
            } else {
                alert('Une erreur s\'est produite lors de l\'enregistrement des données.');
            }
        },
        error: function() {
            alert('Une erreur s\'est produite lors de la communication avec le serveur.');
        }
    });


}
function valider_mat(types){ 
	const id_emp = <?php echo $_GET['id_emp']; ?>;
    var mat = document.getElementById("mat_m").value;
    var nom = document.getElementById("nom_modif_mat").value;
console.log(types);
	if (mat == "") {
alert("Veuillez saisir un matricule");
return;
}else{
	if (types!="DTC" ){
    var regexMatricule = /^\d{3}C$/;
if (!regexMatricule.test(mat) ) {
  alert("Veuillez saisir un matricule valide,exemple 189C  ");
  return;
} 
  }  
}
    var message = "Matricule de " + nom + " mis à jour ";
    var nom_membre = "<?php echo $_SESSION['nom_membre']; ?>";
    var photo = "<?php echo $photoProfil ; ?>";
    var data = {
        id_emp: id_emp,
        mat: mat
		
    };

    $.ajax({
        url: 'db/mise_a_jour_employer.php',
        method: 'POST',
        data: data,
        success: function(response) {
            console.log(response);
            if (response === "success") {
                success2();
                var xhr = new XMLHttpRequest();
                xhr.open('POST', 'db/notification.php', true);
                xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
                xhr.send('message=' + encodeURIComponent(message) + '&photo=' + photo + '&nom_membre=' + nom_membre);
				window.location.href = 'fiche_employe.php?id_emp='+id_emp+'&nb='+nb;
            } else if (response === "false") {
                alert('Les données sont identiques !');
            }  else if (response === "echec") {
                alert('Ce matricule existe déjà !');
            }else {
                alert('Une erreur s\'est produite lors de l\'enregistrement des données.');
            }
        },
        error: function() {
            alert('Une erreur s\'est produite lors de la communication avec le serveur.');
        }
    });


}
function valider_cont(){
	const id_emp = <?php echo $_GET['id_emp']; ?>;
    var type_con = document.getElementById("type_con").value;
    var nom = document.getElementById("nom_modif_c").value;
    var message = "contrat de " + nom + " mis à jour ";
    var nom_membre = "<?php echo $_SESSION['nom_membre']; ?>";
    var photo = "<?php echo $photoProfil ; ?>";
    var data = {
        id_emp: id_emp,
        type_con: type_con
		
    };

    $.ajax({
        url: 'db/mise_a_jour_employer.php',
        method: 'POST',
        data: data,
        success: function(response) {
            console.log(response);
            if (response === "success") {
                success2();
                var xhr = new XMLHttpRequest();
                xhr.open('POST', 'db/notification.php', true);
                xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
                xhr.send('message=' + encodeURIComponent(message) + '&photo=' + photo + '&nom_membre=' + nom_membre);
				window.location.href = 'fiche_employe.php?id_emp='+id_emp+'&nb='+nb;
            } else if (response === "false") {
                alert('Les données sont identiques !');
            }  else if (response === "echec") {
                alert('Ce matricule existe déjà !');
            }else {
                alert('Une erreur s\'est produite lors de l\'enregistrement des données.');
            }
        },
        error: function() {
            alert('Une erreur s\'est produite lors de la communication avec le serveur.');
        }
    });


}
function valider_spe(){
	const id_emp = <?php echo $_GET['id_emp']; ?>;
    var spe = document.getElementById("spe_m").value;
    var nom = document.getElementById("nom_modif_spe").value;
    var message = "Formation de " + nom + " mis à jour ";
    var nom_membre = "<?php echo $_SESSION['nom_membre']; ?>";
    var photo = "<?php echo $photoProfil ; ?>";
    var data = {
        id_emp: id_emp,
        spe: spe
		
    };

    $.ajax({
        url: 'db/mise_a_jour_employer.php',
        method: 'POST',
        data: data,
        success: function(response) {
            console.log(response);
            if (response === "success") {
                success2();
                var xhr = new XMLHttpRequest();
                xhr.open('POST', 'db/notification.php', true);
                xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
                xhr.send('message=' + encodeURIComponent(message) + '&photo=' + photo + '&nom_membre=' + nom_membre);
				window.location.href = 'fiche_employe.php?id_emp='+id_emp+'&nb='+nb;
            } else if (response === "false") {
                alert('Les données sont identiques !');
            } else {
                alert('Une erreur s\'est produite lors de l\'enregistrement des données.');
            }
        },
        error: function() {
            alert('Une erreur s\'est produite lors de la communication avec le serveur.');
        }
    });


}
function valider_poste(){
	const id_emp = <?php echo $_GET['id_emp']; ?>;
    var poste = document.getElementById("accord").value;
    var nom = document.getElementById("nom_modif_poste").value;
    var message = "Formation de " + nom + " mis à jour ";
    var nom_membre = "<?php echo $_SESSION['nom_membre']; ?>";
    var photo = "<?php echo $photoProfil ; ?>";
    var data = {
        id_emp: id_emp,
        poste: poste
		
    };

    $.ajax({
        url: 'db/mise_a_jour_employer.php',
        method: 'POST',
        data: data,
        success: function(response) {
            console.log(response);
            if (response === "success") {
                success2();
                var xhr = new XMLHttpRequest();
                xhr.open('POST', 'db/notification.php', true);
                xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
                xhr.send('message=' + encodeURIComponent(message) + '&photo=' + photo + '&nom_membre=' + nom_membre);
				window.location.href = 'fiche_employe.php?id_emp='+id_emp+'&nb='+nb;
            } else if (response === "false") {
                alert('Les données sont identiques !');
            } else {
                alert('Une erreur s\'est produite lors de l\'enregistrement des données.');
            }
        },
        error: function() {
            alert('Une erreur s\'est produite lors de la communication avec le serveur.');
        }
    });


}

		  // Gestionnaire d'événement pour le changement de direction
		  document.getElementById('dir').addEventListener('change', function() {
    var direction_selectionne = this.value; // Récupérer la valeur sélectionnée
    $("#cel").empty(); // Effacer les options existantes
    $("#ser").empty(); // Effacer les options existantes
    $("#bur").empty(); // Effacer les options existantes
    // Envoyer une requête AJAX pour récupérer les cellules
    if (direction_selectionne=='CAB'){
      var xhr1 = new XMLHttpRequest();
    xhr1.open('POST', 'db/get_cellules.php', true);
    xhr1.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr1.onload = function() {
      if (xhr1.status === 200) {
        // Remplacer le contenu du select "cellule"
        document.getElementById('ser').innerHTML = xhr1.responseText;
      } else {
        console.error('Une erreur s\'est produite lors de la récupération des services');
      }
    };
    xhr1.send('sigle_direction_ser=' + direction_selectionne);
    }
    if (direction_selectionne=='CAB'){
      var xhr2 = new XMLHttpRequest();
    xhr2.open('POST', 'db/get_cellules.php', true);
    xhr2.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr2.onload = function() {
      if (xhr2.status === 200) {
        // Remplacer le contenu du select "cellule"
        document.getElementById('bur').innerHTML = xhr2.responseText;
      } else {
        console.error('Une erreur s\'est produite lors de la récupération des bureaux');
      }
    };
    xhr2.send('sigle_direction_bur=' + direction_selectionne);
    }
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'db/get_cellules.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
      if (xhr.status === 200) {
        // Remplacer le contenu du select "cellule"
        document.getElementById('cel').innerHTML = xhr.responseText;
      } else {
        console.error('Une erreur s\'est produite lors de la récupération des cellules');
      }
    };
    xhr.send('sigle_direction=' + direction_selectionne);
  });
    // Gestionnaire d'événement pour le changement de direction
    document.getElementById('cel').addEventListener('change', function() {
    var cellule_selectionne = this.value; // Récupérer la valeur sélectionnée
    var direction_selectionne = $('#dir').val();
    $("#ser").empty(); // Effacer les options existantes
    $("#bur").empty(); 
    // Envoyer une requête AJAX pour récupérer les cellules
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'db/get_cellules.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
      if (xhr.status === 200) {
        // Remplacer le contenu du select "cellule"
        document.getElementById('ser').innerHTML = xhr.responseText;
      } else {
        console.error('Une erreur s\'est produite lors de la récupération des services');
      }
    };
    xhr.send('sigle_cellule=' + cellule_selectionne + '&sigle_div=' + direction_selectionne);
  });
  document.getElementById('ser').addEventListener('change', function() {
    var service_selectionne = this.value; // Récupérer la valeur sélectionnée
    var cel_selectionne = $('#cel').val();
    var direction_selectionne = $('#dir').val();
    $("#bur").empty(); // Effacer les options existantes
    // Envoyer une requête AJAX pour récupérer les cellules
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'db/get_cellules.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
      if (xhr.status === 200) {
        // Remplacer le contenu du select "cellule"
        document.getElementById('bur').innerHTML = xhr.responseText;
      } else {
        console.error('Une erreur s\'est produite lors de la récupération des bureaux');
      }
    };
    xhr.send('sigle_service=' + service_selectionne + '&sigle_cel=' + cel_selectionne+ '&sigle_directio=' + direction_selectionne);
  });

function modif_pro2(){
	const id_pro2 = <?php echo $_GET['id_emp']; ?>;
	const id_modif_pro = document.getElementById("id_par").value;
    var direction = document.getElementById("dir").value;
    var cellule = document.getElementById("cel").value;
    var services = document.getElementById("ser").value;
	var bureau = document.getElementById("bur").value;
	var poste = document.getElementById("s_poste").value;
	var date_no = document.getElementById("d_debut").value;
	var date_fin = document.getElementById("d_fin").value;
	var nom = "<?php echo $nom ; ?>";
	var message ="";
if (direction===""){
	message= "Veuillez selectionner une Direction/Division";
	alert (message);
	return;
}
if (poste ===""){
	message= "Veuillez saisir un poste";
	alert (message);
	return;
}

  
  if (date_no==="" ) {
    var message = "Veuillez saisir une année ";
    alert(message);
    return;
}

    var data = {
        id_modif_pro: id_modif_pro,
        direction: direction,
        cellule: cellule,
		services:services,
		bureau:bureau,
		poste:poste,
		date_no:date_no,
		date_fin:date_fin
    };

    $.ajax({
        url: 'db/parcours.php',
        method: 'POST',
        data: data,
        success: function(response) {
			var data = JSON.parse(response);
			console.log(data);
            if (data==="success") {
				success (nom);
				document.addEventListener('click', function () {
            window.location.href = 'fiche_employe.php?id_emp='+id_pro2+'&nb='+nb;;
        });
            }  else {
                alert('Une erreur s\'est produite lors de l\'enregistrement des données.');
            }
        },
     
    });
}
function downloadPDF(id_emp, nom, prenom) {
    var url = 'generatePDF.php?id_emp=' + id_emp + '&nom=' + nom + '&prenom=' + prenom;
    window.open(url, '_blank');
}
function delete_for2(id_for) {

   var data = {
	   id_for:  id_for
   };
   $.ajax({
	 url: 'db/deleteuser.php',
	 method: 'POST',
	 data: data,
	 success: function(response) {
	   if (response.success) {
		 alert('Utilisateur  supprimé avec Succès !');
		 window.location.href='utilisateurs.php'; 
	   } else  if (response.false) {
		 alert('Aucun utilisateur trouvé !');
	   } 
	   
	   else {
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
 function delete_for(id_for) {
  const id_pro2 = <?php echo $_GET['id_emp']; ?>; // Récupère la valeur PHP

  swal({
    title: 'Êtes-vous sûr de vouloir supprimer ?',
    text: "Cette opération est irréversible !",
    type: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Oui !',
    cancelButtonText: 'Non !',
    confirmButtonClass: 'btn btn-danger margin-5',
    cancelButtonClass: 'btn btn-success margin-5',
    buttonsStyling: false
  }).then((result) => { 
    if (result.value) { // Vérifie si l'utilisateur a cliqué sur "Oui"
      $.ajax({
        url: 'db/delete_for.php', 
        method: 'POST',
        data: { id_for: id_for }, 
        success: function(response) {
          console.log(response);
		  success2();
		  document.addEventListener('click', function () {
            window.location.href = 'fiche_employe.php?id_emp='+id_pro2+'&nb='+nb;;
        });
        },
        error: function() {
          console.error('Erreur lors de la suppression.');
        }
      });
    }
  });
}
function delete_par(id_par) {
  const id_pro2 = <?php echo $_GET['id_emp']; ?>; // Récupère la valeur PHP

  swal({
    title: 'Êtes-vous sûr de vouloir supprimer ?',
    text: "Cette opération est irréversible !",
    type: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Oui !',
    cancelButtonText: 'Non !',
    confirmButtonClass: 'btn btn-danger margin-5',
    cancelButtonClass: 'btn btn-success margin-5',
    buttonsStyling: false
  }).then((result) => { 
    if (result.value) { // Vérifie si l'utilisateur a cliqué sur "Oui"
      $.ajax({
        url: 'db/delete_for.php', 
        method: 'POST',
        data: { id_par: id_par }, 
        success: function(response) {
          console.log(response);
		  success2();
		  document.addEventListener('click', function () {
            window.location.href = 'fiche_employe.php?id_emp='+id_pro2;
        });
        },
        error: function() {
          console.error('Erreur lors de la suppression.');
        }
      });
    }
  });
}
function success2() {
            swal(
                {
                    title: 'Mise à jour Reuissie!',
                    text: '',
                    type: 'success',
                    showCancelButton: false,
                    confirmButtonClass: 'btn btn-success',
                }
            )
        };

		// Gestionnaire d'événement pour le changement de direction
		document.getElementById('direction_c').addEventListener('change', function() {
    var direction_selectionne = this.value; // Récupérer la valeur sélectionnée
    $("#cellule_c").empty(); // Effacer les options existantes
    $("#service_c").empty(); // Effacer les options existantes
    $("#bureau_c").empty(); // Effacer les options existantes
    // Envoyer une requête AJAX pour récupérer les cellules
    if (direction_selectionne=='CAB'){
      var xhr1 = new XMLHttpRequest();
    xhr1.open('POST', 'db/get_cellules.php', true);
    xhr1.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr1.onload = function() {
      if (xhr1.status === 200) {
        // Remplacer le contenu du select "cellule"
        document.getElementById('service_c').innerHTML = xhr1.responseText;
      } else {
        console.error('Une erreur s\'est produite lors de la récupération des services');
      }
    };
    xhr1.send('sigle_direction_ser=' + direction_selectionne);
    }
    if (direction_selectionne=='CAB'){
      var xhr2 = new XMLHttpRequest();
    xhr2.open('POST', 'db/get_cellules.php', true);
    xhr2.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr2.onload = function() {
      if (xhr2.status === 200) {
        // Remplacer le contenu du select "cellule"
        document.getElementById('bureau_c').innerHTML = xhr2.responseText;
      } else {
        console.error('Une erreur s\'est produite lors de la récupération des bureaux');
      }
    };
    xhr2.send('sigle_direction_bur=' + direction_selectionne);
    }
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'db/get_cellules.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
      if (xhr.status === 200) {
        // Remplacer le contenu du select "cellule"
        document.getElementById('cellule_c').innerHTML = xhr.responseText;
      } else {
        console.error('Une erreur s\'est produite lors de la récupération des cellules');
      }
    };
    xhr.send('sigle_direction=' + direction_selectionne);
  });
    // Gestionnaire d'événement pour le changement de direction
    document.getElementById('cellule_c').addEventListener('change', function() {
    var cellule_selectionne = this.value; // Récupérer la valeur sélectionnée
    var direction_selectionne = $('#direction_c').val();
    $("#service_c").empty(); // Effacer les options existantes
    $("#bureau_c").empty(); 
    // Envoyer une requête AJAX pour récupérer les cellules
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'db/get_cellules.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
      if (xhr.status === 200) {
        // Remplacer le contenu du select "cellule"
        document.getElementById('service_c').innerHTML = xhr.responseText;
      } else {
        console.error('Une erreur s\'est produite lors de la récupération des services');
      }
    };
    xhr.send('sigle_cellule=' + cellule_selectionne + '&sigle_div=' + direction_selectionne);
  });
  document.getElementById('service_c').addEventListener('change', function() {
    var service_selectionne = this.value; // Récupérer la valeur sélectionnée
    var cel_selectionne = $('#cellule_c').val();
    var direction_selectionne = $('#direction_c').val();
    $("#bureau_c").empty(); // Effacer les options existantes
    // Envoyer une requête AJAX pour récupérer les cellules
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'db/get_cellules.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
      if (xhr.status === 200) {
        // Remplacer le contenu du select "cellule"
        document.getElementById('bureau_c').innerHTML = xhr.responseText;
      } else {
        console.error('Une erreur s\'est produite lors de la récupération des bureaux');
      }
    };
    xhr.send('sigle_service=' + service_selectionne + '&sigle_cel=' + cel_selectionne+ '&sigle_directio=' + direction_selectionne);
  });

  function search() {
  // Cache les suggestions par défaut
  $('#suggestions_c').hide();

  // Écoute les événements keyup sur #poste_c
  $('#poste_c').on('keyup', function() {
    let query = $(this).val();
    // Si la valeur saisie est non vide
    if (query.length > 0) {
      // Envoie une requête AJAX
      $.ajax({
        url: 'db/search2.php',
        method: 'POST',
        data: { poste_c: query },
        success: function(data) {
          // Affiche les suggestions
          $('#suggestions_c').html(data).show();
        }
      });
    } else {
      // Cache les suggestions si la valeur est vide
      $('#suggestions_c').hide();
    }
  });

  // Écoute les événements de clic sur les éléments li dans #suggestions_c
  $(document).on('click', '#suggestions_c li', function() {
    // Définit la valeur de #poste_c avec le texte de l'élément li cliqué
    $('#poste_c').val($(this).text());
    // Cache les suggestions
    $('#suggestions_c').hide();
  });
}
function cummul2(){
	const id_pro_cummul = <?php echo $_GET['id_emp']; ?>;
	const id_cummul = document.getElementById("id_cummul").value;
    var direction = document.getElementById("direction_c").value;
    var cellule = document.getElementById("cellule_c").value;
    var services = document.getElementById("service_c").value;
	var bureau = document.getElementById("bureau_c").value;
	var poste = document.getElementById("poste_c").value;
	var date_no = document.getElementById("date_c").value;
	var date_fin = document.getElementById("date_fin_c").value;
	var nom = "<?php echo $nom ; ?>";
	
	var message ="";
if (direction===""){
	message= "Veuillez selectionner une Direction/Division";
	alert (message);
	return;
}
if (poste ===""){
	message= "Veuillez saisir un poste";
	alert (message);
	return;
}

  
  if (date_no==="" ) {
    var message = "Veuillez saisir une année ";
    alert(message);
    return;
}

    var data = {
        id_cummul : id_cummul ,
        direction: direction,
        cellule: cellule,
		services:services,
		bureau:bureau,
		poste:poste,
		date_no:date_no,
		date_fin:date_fin
    };

    $.ajax({
        url: 'db/parcours.php',
        method: 'POST',
        data: data,
        success: function(response) {
			var data = JSON.parse(response);
			console.log(data);
            if (data==="success") {
				success (nom);
				document.addEventListener('click', function () {
            window.location.href = 'fiche_employe.php?id_emp='+id_pro_cummul+'&nb='+nb; ;
        });
            }  else {
                alert('Une erreur s\'est produite lors de l\'enregistrement des données.');
            }
        },
     
    });
}
function cat(){
id_emp =<?php  echo $_GET['id_emp']; ?>;
console.log (id_emp);
var data = {
        id_emp: id_emp,	
    };
    $.ajax({
        url: 'db/info_fiche.php',
        method: 'POST',
        data: data,
        success: function(response) {
			var data = JSON.parse(response);
			console.log(data[1]['cat']);
			$('#modif2').modal('show');
				$('#cat2').val(data[1]['cat']); 
				$('#ech2').val(data[1]['ech']); 
				nom=data[1]['noms']+' '+data[1]['prenoms'];
				$('#nom_modif2').text(nom); 
				$('#nom_modif3').val(nom); 
        },
     
    });
}
function avance(){
id_emp =<?php  echo $_GET['id_emp']; ?>;
console.log (id_emp);
var data = {
        id_emp: id_emp,	
    };
    $.ajax({
        url: 'db/info_fiche.php',
        method: 'POST',
        data: data,
        success: function(response) {
			var data = JSON.parse(response);
			console.log(data[1]['cat']);
			$('#modif_avance').modal('show');
				$('#cat_a').val(data[1]['cat']); 
				nom=data[1]['noms']+' '+data[1]['prenoms'];
				$('#nom_modif_a').text(nom); 
				$('#nom_modif_av').val(nom); 
        },
     
    });
}
function mat(){
id_emp =<?php  echo $_GET['id_emp']; ?>;
console.log (id_emp);
var data = {
        id_emp: id_emp,	
    };
    $.ajax({
        url: 'db/info_fiche.php',
        method: 'POST',
        data: data,
        success: function(response) {
			var data = JSON.parse(response);
			console.log(data[1]['matricule']);
			$('#modif_mat').modal('show');
				$('#mat_m').val(data[1]['matricule']); 
				nom=data[1]['noms']+' '+data[1]['prenoms'];
				$('#nom_modif_m').text(nom); 
				$('#nom_modif_mat').val(nom); 
        },
     
    });
}
function spe(){
id_emp =<?php  echo $_GET['id_emp']; ?>;
console.log (id_emp);
var data = {
        id_emp: id_emp,	
    };
    $.ajax({
        url: 'db/info_fiche.php',
        method: 'POST',
        data: data,
        success: function(response) {
			var data = JSON.parse(response);
			console.log(data[1]['cat']);
			$('#modif_spe_2').modal('show');
				$('#spe_m').val(data[1]['specialite']); 
				nom=data[1]['noms']+' '+data[1]['prenoms'];
				$('#nom_modif_s').text(nom); 
				$('#nom_modif_spe').val(nom); 
        },
     
    });
}
function poste(){
id_emp =<?php  echo $_GET['id_emp']; ?>;
console.log (id_emp);
var data = {
        id_emp: id_emp,	
    };
    $.ajax({
        url: 'db/info_fiche.php',
        method: 'POST',
        data: data,
        success: function(response) {
			var data = JSON.parse(response);
			console.log(data[1]['cat']);
			$('#modif_p').modal('show');
				$('#accord').val(data[1]['poste_accord']); 
				nom=data[1]['noms']+' '+data[1]['prenoms'];
				$('#nom_modif_p').text(nom); 
				$('#nom_modif_poste').text(nom); 
        },
     
    });
}
function contrat(){
id_emp =<?php  echo $_GET['id_emp']; ?>;
console.log (id_emp);
var data = {
        id_emp: id_emp,	
    };
    $.ajax({
        url: 'db/info_fiche.php',
        method: 'POST',
        data: data,
        success: function(response) {
			var data = JSON.parse(response);
			console.log(data[1]['cat']);
			$('#modif_contrat').modal('show');
				$('#type_con').val(data[1]['type_cont']); 
				nom=data[1]['noms']+' '+data[1]['prenoms'];
				$('#nom_modif_cont').text(nom); 
				$('#nom_modif_c').val(nom); 
        },
     
    });
}
function capitalizeFirstLetterOfEachWord(str) {
    return str.split(' ').map(word => {
        return word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
    }).join(' ');
}
function valider_coordo(){
	const id_emp = <?php echo $_GET['id_emp']; ?>;
    var nb = document.getElementById("choix").value;
	var nom = document.getElementById("nom_modif_statut").value;
	if(nb==="0.5"){
		var noms = document.getElementById("nom_m").value;
		var prenoms = document.getElementById("prenom_m").value;
		var prenoms  = capitalizeFirstLetterOfEachWord(prenoms );
		var noms = noms.toUpperCase();
		var message = "Noms et Prenoms de " + nom + " mis à jour ";
    var nom_membre = "<?php echo $_SESSION['nom_membre']; ?>";
    var photo = "<?php echo $photoProfil ; ?>";
	if(noms===""){
			alert("veuillez saisir un nom");
			return;
		}
    var data = {
        id_emp: id_emp,
        noms : noms,
		prenoms : prenoms,
		nb:nb
		
    };

	}
	if(nb==="1"){
		var statut = document.getElementById("statut_m").value;
		var message = "statut Matrimonial de " + nom + " mis à jour ";
    var nom_membre = "<?php echo $_SESSION['nom_membre']; ?>";
    var photo = "<?php echo $photoProfil ; ?>";
    var data = {
        id_emp: id_emp,
        statut : statut,
		nb:nb
		
    };

	}
	if(nb==="2"){
		var nbre_enf_m = document.getElementById("nbre_enf_m").value;
		var message = "Nobre d'enfant de " + nom + " mis à jour ";
    var nom_membre = "<?php echo $_SESSION['nom_membre']; ?>";
    var photo = "<?php echo $photoProfil ; ?>";
    var data = {
        id_emp: id_emp,
        nbre_enf_m: nbre_enf_m,
		nb:nb
		
    };
	}
	if(nb==="3"){
		var nat_m = document.getElementById("nat_m").value;
		var message = "Nationalité de " + nom + " mis à jour ";
    var nom_membre = "<?php echo $_SESSION['nom_membre']; ?>";
    var photo = "<?php echo $photoProfil ; ?>";
    var data = {
        id_emp: id_emp,
        nat_m: nat_m,
		nb:nb
		
    };
	}
	if(nb==="4"){
		var region_hab_m = document.getElementById("region_hab_m").value;
		var departement_hab_m = document.getElementById("departement_hab_m").value;
		var arrond_hab_m = document.getElementById("arrond_hab_m").value;
		var quartier_m = document.getElementById("quartier_m").value;
		if(region_hab_m===""){
			alert("veuillez selectionner une region");
			return;
		}
		if(departement_hab_m===""){
			alert("veuillez selectionner un Département");
			return;
		}
		if(arrond_hab_m===""){
			alert("veuillez selectionner une commune");
			return;
		}
		if(quartier_m ===""){
			alert("veuillez saisir le quatier (lieu dit)");
			return;
		}
		var message = "Adresse de " + nom + " mis à jour ";
    var nom_membre = "<?php echo $_SESSION['nom_membre']; ?>";
    var photo = "<?php echo $photoProfil ; ?>";
    var data = {
        id_emp: id_emp,
		region_hab_m:region_hab_m,
        departement_hab_m: departement_hab_m,
		arrond_hab_m: arrond_hab_m,
		quartier_m : quartier_m ,
		nb:nb
		
    };
	}
	if(nb==="5"){
		var mail_emp_m = document.getElementById("mail_emp_m").value;
		var regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  if (!regexEmail.test(mail_emp_m)) {
    alert("L'email n'est pas valide !");
    return;
} 
		var message = "Email de " + nom + " mis à jour ";
    var nom_membre = "<?php echo $_SESSION['nom_membre']; ?>";
    var photo = "<?php echo $photoProfil ; ?>";
    var data = {
        id_emp: id_emp,
        mail_emp_m: mail_emp_m,
		nb:nb
		
    };
	}
	if(nb==="6"){
		var postal_m= document.getElementById("postal_m").value;
		if(postal_m ===""){
			alert("veuillez saisir une Boîte Postale");
			return;
		}
		var message = "Boite Postale de " + nom + " mis à jour ";
    var nom_membre = "<?php echo $_SESSION['nom_membre']; ?>";
    var photo = "<?php echo $photoProfil ; ?>";
    var data = {
        id_emp: id_emp,
        postal_m: postal_m,
		nb:nb
		
    };
	}
	if(nb==="7"){
		var urgence_m= document.getElementById("urgence_m").value;
		if(urgence_m ===""){
			alert("veuillez saisir le nom d'une personne à contacter en cas d'urgence");
			return;
		}
		var message = "Personne à Contacter en Urgence de " + nom + " mis à jour ";
    var nom_membre = "<?php echo $_SESSION['nom_membre']; ?>";
    var photo = "<?php echo $photoProfil ; ?>";
    var data = {
        id_emp: id_emp,
		urgence_m: urgence_m,
		nb:nb
		
    };
	}
	if(nb==="8"){
		var num_urgence_m= document.getElementById("num_urgence_m").value;
		var telRegex = /^(?:\+237|0)[6-7]\d{8}$/; 
    if (!telRegex.test(num_urgence_m)) {
        alert('Le numéro de téléphone doit respecter le format camerounais +237XXXXXXXXXX.');
        return;
    }
		if(num_urgence_m ===""){
			alert("veuillez saisir le numéros de la personne à contacter en cas d'urgence");
			return;
		}
		var message = "Numéros d'Urgence de " + nom + " mis à jour ";
    var nom_membre = "<?php echo $_SESSION['nom_membre']; ?>";
    var photo = "<?php echo $photoProfil ; ?>";
    var data = {
        id_emp: id_emp,
		num_urgence_m: num_urgence_m,
		nb:nb
		
    };
	}
	if(nb==="9"){
		
		var code_bank = document.getElementById("code_bank_m").value;
var guichet_m = document.getElementById("guichet_m").value;
var num_compte_m = document.getElementById("num_compte_m").value;
var cle_compte_m = document.getElementById("cle_compte_m").value;

const codeBankPattern = /^\d{5}$/;
const guichetPattern = /^\d{5}$/;
const numComptePattern = /^[0-9a-zA-Z]{11}$/;
const clePattern = /^\d{2}$/;

console.log(code_bank);

if (!codeBankPattern.test(code_bank)) {
    alert("Le code banque doit comporter 5 chiffres.");
    return;
}

if (!guichetPattern.test(guichet_m)) {
    alert("Le guichet doit comporter 5 chiffres.");
    return;
}

if (!numComptePattern.test(num_compte_m)) {
    alert("Le numéro de compte doit comporter 11 caractères alphanumériques.");
    return;
}

if (!clePattern.test(cle_compte_m)) {
    alert("La clé du compte doit comporter 2 chiffres.");
    return;
}


		var message = "RIB de compte de " + nom + " mis à jour ";
    var nom_membre = "<?php echo $_SESSION['nom_membre']; ?>";
    var photo = "<?php echo $photoProfil ; ?>";
    var data = {
        id_emp: id_emp,
		code_bank:code_bank,
        guichet_m: guichet_m,
		num_compte_m: num_compte_m,
		cle_compte_m : cle_compte_m ,
		nb:nb
		
    };
	}
	if(nb==="10"){
		var banque_m= document.getElementById("banque_m").value;
		var message = "Banque de " + nom + " mis à jour ";
    var nom_membre = "<?php echo $_SESSION['nom_membre']; ?>";
    var photo = "<?php echo $photoProfil ; ?>";
    var data = {
        id_emp: id_emp,
		banque_m: banque_m,
		nb:nb
		
    };
	}
	if(nb==="11"){
		var n_secu_m= document.getElementById("n_secu_m").value;
		if(n_secu_m ===""){
			alert("veuillez saisir le numéros de securité social");
			return;
		}
		var message = "N° Sécurité Social de " + nom + " mis à jour ";
    var nom_membre = "<?php echo $_SESSION['nom_membre']; ?>";
    var photo = "<?php echo $photoProfil ; ?>";
    var data = {
        id_emp: id_emp,
		n_secu_m: n_secu_m,
		nb:nb
		
    };
	}
	if(nb==="12"){
		var type_mvt= document.getElementById("type_mvt").value;
		var direction_m= document.getElementById("direction_m").value;
		var cellule_m= document.getElementById("cellule_m").value;
		var service_m= document.getElementById("services_m").value;
		var bureau_m= document.getElementById("bureau_m").value;
		var pools_m= document.getElementById("pools_m").value;
		var antenne_m= document.getElementById("antenne_m").value;
		var date_aff= document.getElementById("date_aff").value;

		var poste_aff= document.getElementById("poste_aff").value;
		var num_aff= document.getElementById("num_aff").value;

		if(type_mvt ==="0"){
			alert("veuillez selectionner une action à effectuer");
			return;
		}else if ((type_mvt !=="0"||type_mvt ==="2")  && direction_m===""){
			alert("veuillez selectionner au moins une Direction");
		} else if(type_mvt ==="2" &&  date_aff ===""){
			alert("veuillez saisir une date d'affectation ");
		}
		var message = "Structures d'affilation de " + nom + " mis à jour ";
    var nom_membre = "<?php echo $_SESSION['nom_membre']; ?>";
    var photo = "<?php echo $photoProfil ; ?>";
    var data = {
        id_emp: id_emp,
		direction_m: direction_m,
		type_mvt:type_mvt,
		cellule_m:cellule_m,
		service_m:service_m,
		bureau_m:bureau_m,
		date_aff:date_aff,
		antenne_m:antenne_m,
		pools_m:pools_m,
		poste_aff:poste_aff,
		num_aff:num_aff,
		nb:nb
		
    };
	}
	if(nb==="13"){
	
		var message = "Primes de " + nom + " mis à jour ";
    var nom_membre = "<?php echo $_SESSION['nom_membre']; ?>";
    var photo = "<?php echo $photoProfil ; ?>";
      
    var data = {
        id_emp: id_emp,
		nb:nb
		
    };
	$('input[type="checkbox"]').each(function() {
          data[$(this).attr('id')] = $(this).is(':checked') ? 1 : 0;
        });
	}
	if(nb==="14"){
		var ref_contrat_m= document.getElementById("num_ref_m").value;
		if(ref_contrat_m ===""){
			alert("veuillez saisir le numéros du contrat d'embauche");
			return;
		}
		ref_contrat_m = ref_contrat_m.toUpperCase()
		var message = "numéros du contrat d'embauche de " + nom + " mis à jour ";
    var nom_membre = "<?php echo $_SESSION['nom_membre']; ?>";
    var photo = "<?php echo $photoProfil ; ?>";
    var data = {
        id_emp: id_emp,
		ref_contrat_m: ref_contrat_m,
		nb:nb
		
    };
	}
	if(nb==="15"){
		var cat_d_m = document.getElementById("cat_d_m").value;
		var ech_d_m = document.getElementById("ech_d_m").value;
		if(cat_d_m ===""){
			alert("veuillez selectionner une categorie socio-professionnelle");
			return;
		}
		if(ech_d_m ===""){
			alert("veuillez selectionner un Echelon");
			return;
		}

		var message = "Catégorie socioprofessionelle et échelon d'embauche de " + nom + " mis à jour ";
    var nom_membre = "<?php echo $_SESSION['nom_membre']; ?>";
    var photo = "<?php echo $photoProfil ; ?>";
    var data = {
        id_emp: id_emp,
		cat_d_m: cat_d_m,
		ech_d_m: ech_d_m,
		nb:nb
		
    };
	}
	if(nb==="0.6"){
		var poste_r = document.getElementById("poste_p").value;
		if(poste_r===""){
			poste_r="PA";
		}
		var message = "Poste de " + nom + " mis à jour ";
    var nom_membre = "<?php echo $_SESSION['nom_membre']; ?>";
    var photo = "<?php echo $photoProfil ; ?>";
    var data = {
        id_emp: id_emp,
		poste_r:poste_r,
		nb:nb
		
    };
	}
	$.ajax({
        url: 'db/mise_a_jour_employer.php',
        method: 'POST',
        data: data,
        success: function(response) {
            console.log(response);
            if (response === "success") {
                success2();
                var xhr = new XMLHttpRequest();
                xhr.open('POST', 'db/notification.php', true);
                xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
                xhr.send('message=' + encodeURIComponent(message) + '&photo=' + photo + '&nom_membre=' + nom_membre);
				window.location.href = 'fiche_employe.php?id_emp='+id_emp+'&nb='+nb;
					
				
				
            } else if (response === "false") {
                alert('Les données sont identiques !');
            }  else if (response === "echec") {
                alert('Ce matricule existe déjà !');
            }else {
                alert('Une erreur s\'est produite lors de l\'enregistrement des données.');
            }
        },
        error: function() {
            alert('Une erreur s\'est produite lors de la communication avec le serveur.');
        }
    });

}
function statut(nb){
id_emp =<?php  echo $_GET['id_emp']; ?>;
console.log (id_emp);
var data = {
        id_emp: id_emp,	
    };
    $.ajax({
        url: 'db/info_fiche.php',
        method: 'POST',
        data: data,
        success: function(response) {
			var data = JSON.parse(response);
			console.log(data);
			$('#modif_statut').modal('show');
			desactive_all();
			console.log(nb);
			if(nb===1){
				document.getElementById("hide_statut_m").classList.remove("section");
				$('#statut_m').val(data[1]['statut']);
			}else if (nb===2){
				document.getElementById("hide_nbre_enf_m").classList.remove("section");
				$('#nbre_enf_m').val(data[1]['nbre_enf']); 
			}
			else if (nb===3){ 
				document.getElementById("hide_nat_m").classList.remove("section");
				$('#nat_m').val(data[1]['nat']);
			}
			else if (nb===4){ 
				$('#region_hab_m').val(data[1]['region_resi']);
				$('#departement_hab_m').val(data[1]['departement_hab']);
				$('#arrond_hab_m').val(data[1]['arrond_hab']);
				$('#quartier_m').val(data[1]['quartier']);
				document.getElementById("hide_departement_hab_m").classList.remove("section");
				document.getElementById("hide_arrond_hab_m").classList.remove("section");
				
			}
			else if (nb===5){
				$('#mail_emp_m').val(data[1]['mail_emp']); 
				document.getElementById("hide_mail_emp_m").classList.remove("section");
			}
			else if (nb===6){ 
				$('#postal_m').val(data[1]['postal']);
				document.getElementById("hide_postal_m").classList.remove("section");
			}else if (nb===8){ 
				document.getElementById("hide_num_urgence_m").classList.remove("section");
				$('#num_urgence_m').val(data[1]['num_urgence']);
			}else if (nb===7){ 
				document.getElementById("hide_urgence_m").classList.remove("section");
				$('#urgence_m').val(data[1]['urgence']);
			}else if (nb===9){ 
				document.getElementById("hide_num_compte_m").classList.remove("section");
				document.getElementById("hide_cle_compte_m").classList.remove("section");
				document.getElementById("hide_banque_m").classList.add("section");
				document.getElementById("hide_guichet_m").classList.remove("section");
				document.getElementById("hide_code_bank_m").classList.remove("section");
				$('#code_bank_m').val(data[1]['code_bank']);
				$('#guichet_m').val(data[1]['guichet']);
				$('#num_compte_m').val(data[1]['num_compte']);
				$('#cle_compte_m').val(data[1]['cle_compte']);
			
			}else if (nb===10){ 
				document.getElementById("hide_banque_m").classList.remove("section");
				$('#banque_m').val(data[1]['banque']);
			}
			else if (nb===11){ 
				document.getElementById("hide_n_secu_m").classList.remove("section");
				$('#n_secu_m').val(data[1]['n_secu']);
			}
			else if (nb===12){ 
				document.getElementById("hide_type_mvt").classList.remove("section");
				
				$('#cellule_m').val(data[1]['cellule']);
				$('#direction_m').val(data[1]['direction']);
				
				$('#service_m').val(data[1]['services']);
				$('#bureau_m').val(data[1]['bureau']);
				
			}	
			else if (nb===13){ 
				document.getElementById("hide_primes_m").classList.remove("section");
				
			}else if (nb===0.5){ 
				document.getElementById("hide_noms_prenoms_m").classList.remove("section");
				$('#nom_m').val(data[1]['noms']);
				$('#prenom_m').val(data[1]['prenoms']);

			}else if (nb===14){ 
				document.getElementById("hide_num_ref").classList.remove("section");
				
			}else if (nb===15){ 
				document.getElementById("hide_cat_debut").classList.remove("section");
				
			}else if (nb===0.6){ 
				document.getElementById("hide_poste_maj").classList.remove("section");
				$('#poste_p').val(data[1]['poste_r']);
			

			}
				nom=data[1]['noms']+' '+data[1]['prenoms'];
				$('#nom_modif_stat').text(nom); 
				$('#nom_modif_statut').val(nom); 
				$('#choix').val(nb); 
				
			
				
        },
     
    });
	
}
function desactive_all(){
	document.getElementById("hide_statut_m").classList.add("section");
	document.getElementById("hide_nbre_enf_m").classList.add("section");
	document.getElementById("hide_nat_m").classList.add("section");	
	document.getElementById("hide_mail_emp_m").classList.add("section");
	document.getElementById("hide_postal_m").classList.add("section");
	document.getElementById("hide_urgence_m").classList.add("section");
	document.getElementById("hide_num_urgence_m").classList.add("section");
	document.getElementById("hide_guichet_m").classList.add("section");
	document.getElementById("hide_num_compte_m").classList.add("section");
	document.getElementById("hide_code_bank_m").classList.add("section");
	document.getElementById("hide_cle_compte_m").classList.add("section");
	document.getElementById("hide_banque_m").classList.add("section");
	document.getElementById("hide_departement_hab_m").classList.add("section");
	document.getElementById("hide_arrond_hab_m").classList.add("section");
	document.getElementById("hide_poste_maj").classList.add("section");

	document.getElementById("hide_n_secu_m").classList.add("section");
	document.getElementById("hide_primes_m").classList.add("section");
	document.getElementById("hide_noms_prenoms_m").classList.add("section");
	document.getElementById("hide_num_ref").classList.add("section");
}
function fillDepartements(region) {
        var selectDepartements = $("#departement_hab_m");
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
        var selectArrondissements = $("#arrond_hab_m");
        selectArrondissements.empty(); // Effacer les options existantes
        selectArrondissements.append("<option value=''>Veuillez selectionné un arrondissement</option>");
        var region = $("#region_hab_m").val();
        if (regionsData.hasOwnProperty(region) && regionsData[region].hasOwnProperty(departement)) {
            var arrondissements = regionsData[region][departement];
            for (var arrondissement in arrondissements) {
                selectArrondissements.append("<option value='" + arrondissements[arrondissement] + "'>" + arrondissements[arrondissement] + "</option>");
            }
        }
    }

    // Gestion des changements de sélection pour les régions
    $(document).ready(function() {
        $("#region_hab_m").change(function() {
            var region = $(this).val();
            fillDepartements(region);
            fillArrondissements(""); // Réinitialiser les arrondissements
        });

        // Gestion des changements de sélection pour les départements
        $("#departement_hab_m").change(function() {
            var departement = $(this).val();
            fillArrondissements(departement);
        });
    });



	$(document).ready(function() {
		nb = <?php echo $_GET['nb'] ; ?>;
		if(nb>=1 && nb<=11){ 
		document.getElementById('coordonnees').click();
	}
	if(nb==13){ 
		document.getElementById('primes_tab').click();
	}
	if(nb==14 || nb==12){ 
		document.getElementById('contrat_tab').click();
	}
	if(nb==15){ 
		document.getElementById('contrat_tab').click();
	}
    });
	

	$(document).ready(function() {
		salaire_traite_actu();

        $("#annee_select").change(function() {
			salaire_traite_actu();
        });
    });
	function salaire_traite_actu() {
 var annee_salaire_actu  = $("#annee_select").val();
 id_emp = <?php echo $_GET['id_emp'] ; ?>;
 $.ajax({
   type: "POST",
   url: 'db/get_tab_data.php',
   
   data: {  annee_salaire_actu : annee_salaire_actu, id_emp:id_emp  },
   type: "GET",
   dataType: "json",
   success: function(data) {
	 var n= 1;
	 var tableHtml = "";
	tableHtml +=
	  "<thead ><tr><th>Mois</th><th>Noms et Prénoms</th> <th>Salaire de base</th><th>P. Rendement</th> <th>P. Transport</th>  <th>P. Risque</th><th>P. Tech.</th><th>Salaire Brut</th><th>IRPP</th><th>CAC/IRPP</th><th>RAV</th><th>CFC/SAL</th><th>TDL</th> <th>CNPS</th><th>Autre Retenue</th><th>Total Retenue</th><th>Net à Percevoir</th><th>Action</th></tr></thead><tbody>";       

	  var mois_1_s01 = 0;
	  var mois_2_s01 = 0;
	  var mois_3_s01 = 0;
	  var mois_4_s01 = 0;
	  var mois_5_s01 = 0;
	  var mois_6_s01 = 0;
	  var mois_7_s01 = 0;
	  var mois_8_s01 = 0;
	  var mois_9_s01 = 0;
	  var mois_10_s01 = 0;
	  var mois_11_s01 = 0;
	  var mois_12_s01 = 0;

	  let mois = [];
let noms = [];
let s_base1tab = [];
let p_rendement = [];
let p_transport = [];
let p_risque = [];
let p_tech_ast_caisse = [];
let s_brut = [];
let irpp = [];
let crtv = [];
let cfc = [];
let cnps = [];
let mutuelle = [];
let total_retenue = [];
let mt_salaire = [];

	  for (var i =0 ; i < data.length; i++) {
   const tab = data[i];
 for (j=1;j<13;j++){
   if ( ( tab['mois']== j && typeof tab['mt_salaire']!= 'undefined')){
			mois.push(tab['mois']);
            mois.push(tab['nom']);
            mois.push(tab['s_base']);
            mois.push(tab['p_rendement']);
            mois.push(tab['p_transport']);
            mois.push(tab['p_risque']);
            mois.push(tab['p_tech_ast_caisse']);
            mois.push(tab['s_brut']);
            mois.push(tab['irpp']);
			mois.push(tab['cac']);
            mois.push(tab['crtv']);
            mois.push(tab['cfc']);
			mois.push(tab['tdl']);
            mois.push(tab['cnps']);
            mois.push(tab['mutuelle']);
            mois.push(tab['total_retenue']);
            mois.push(tab['mt_salaire']);
		}
	   }
	


	  }
  console.log (mois)
	  n=0;
	  u=mois.length / 17;

	  for (var l =0 ; l < u; l++) {
    
        tableHtml += "<tr>";      
		tableHtml += "<td>" + mois[17 * l + 0] + "</td>";  
		tableHtml += "<td>" + mois[17 * l + 1] + "</td>"; 
tableHtml += "<td>" + mois[17 * l + 2] + "</td>"; 
tableHtml += "<td>" + mois[17 * l + 3] + "</td>"; 
tableHtml += "<td>" + mois[17 * l + 4] + "</td>"; 
tableHtml += "<td>" + mois[17 * l + 5] + "</td>"; 
tableHtml += "<td>" + mois[17 * l + 6] + "</td>"; 
tableHtml += "<td>" + mois[17 * l + 7] + "</td>"; 
tableHtml += "<td>" + mois[17 * l + 8] + "</td>"; 
tableHtml += "<td>" + mois[17 * l + 9] + "</td>"; 
tableHtml += "<td>" + mois[17 * l + 10] + "</td>"; 
tableHtml += "<td>" + mois[17 * l + 11] + "</td>"; 
tableHtml += "<td>" + mois[17 * l + 12] + "</td>"; 
tableHtml += "<td>" + mois[17 * l + 13] + "</td>"; 
tableHtml += "<td>" + mois[17 * l + 14] + "</td>"; 
tableHtml += "<td>" + mois[17 * l + 15] + "</td>"; 
tableHtml += "<td>" + mois[17 * l + 16] + "</td>"; 
tableHtml += "<td>" + '<button onclick="print_fiche(\'' +   mois[17 * l + 0]+ '\',\'' +  id_emp + '\',\'' + annee_salaire_actu + '\');" type="button" style="float: none; background: none; border: none; padding: 0; margin: 1px;"><i class=" bi bi-printer-fill"></i></button>' + "</td>"; 
        tableHtml += '</tr>';
   

    n++;
}
	  
tableHtml += "</tbody>";

$("#bul_salaire").html(tableHtml);
// Initialisation de DataTables
}


});
}
function print_fiche (mois,id_emp,exercice){
	console.log(mois,id_emp,exercice);
	var url = 'db/paiePdf.php?mois=' + mois + '&annee=' + exercice +'&id_emp=' + id_emp ;
        window.open(url,'_blank');
}
document.getElementById('direction_m').addEventListener('change', function() {
    var direction_selectionne = this.value; // Récupérer la valeur sélectionnée
	var type_mvt= document.getElementById("type_mvt").value;
    $("#cellule_m").empty(); // Effacer les options existantes
    $("#services_m").empty(); // Effacer les options existantes
    $("#bureau_m").empty(); // Effacer les options existantes
    $("#antenne_m").empty(); // Effacer les options existantes
    $("#pools_m").empty(); // Effacer les options existantes
    // Envoyer une requête AJAX pour récupérer les cellules
    if (direction_selectionne=='CAB'){
      var xhr1 = new XMLHttpRequest();
    xhr1.open('POST', 'db/get_cellules.php', true);
    xhr1.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr1.onload = function() {
      if (xhr1.status === 200) {
        // Remplacer le contenu du select "cellule"
        document.getElementById('services_m').innerHTML = xhr1.responseText;
      } else {
        console.error('Une erreur s\'est produite lors de la récupération des services');
      }
    };
	document.getElementById("hide_info_cel").classList.remove("section");
	document.getElementById("hide_info_bu").classList.remove("section");
	document.getElementById("hide_info_ser").classList.remove("section");
    xhr1.send('sigle_direction_ser=' + direction_selectionne);
    }
    if (direction_selectionne=='CAB'){
      var xhr2 = new XMLHttpRequest();
    xhr2.open('POST', 'db/get_cellules.php', true);
    xhr2.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr2.onload = function() {
      if (xhr2.status === 200) {
        // Remplacer le contenu du select "cellule"
        document.getElementById('bureau_m').innerHTML = xhr2.responseText;
      } else {
        console.error('Une erreur s\'est produite lors de la récupération des bureaux');
      }
    };
    xhr2.send('sigle_direction_bur=' + direction_selectionne);
    } 
    if (direction_selectionne=='SD'){
      var xhr3 = new XMLHttpRequest();
    xhr3.open('POST', 'db/get_cellules.php', true);
    xhr3.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr3.onload = function() {
      if (xhr3.status === 200) {
        // Remplacer le contenu du select "cellule"
        document.getElementById("hide_info_cel").classList.add("section");
        document.getElementById("hide_info_bu").classList.add("section");
		document.getElementById("hide_info_ser").classList.add("section");
        document.getElementById("hide_antenne").classList.remove("section");
        document.getElementById("hide_pools").classList.remove("section");
        document.getElementById('antenne_m').innerHTML = xhr3.responseText;
      } else {
        console.error('Une erreur s\'est produite lors de la récupération des cellules');
      }
    };
    xhr3.send('sigle_direction_ant=' + direction_selectionne);
    }
    if (direction_selectionne=='SD'){
      var xhr4 = new XMLHttpRequest();
    xhr4.open('POST', 'db/get_cellules.php', true);
    xhr4.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr4.onload = function() {
      if (xhr4.status === 200) {
        // Remplacer le contenu du select "cellule"
        document.getElementById('pools_m').innerHTML = xhr4.responseText;
      } else {
        console.error('Une erreur s\'est produite lors de la récupération des cellules');
      }
    };
    xhr4.send('sigle_direction_pools=' + direction_selectionne);
    } else {
      var xhr = new XMLHttpRequest();
    xhr.open('POST', 'db/get_cellules.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
      if (xhr.status === 200) {
        // Remplacer le contenu du select "cellule"
        document.getElementById('cellule_m').innerHTML = xhr.responseText;
      } else {
        console.error('Une erreur s\'est produite lors de la récupération des cellules');
      }
    };
    xhr.send('sigle_direction=' + direction_selectionne);
    document.getElementById("hide_antenne").classList.add("section");
    document.getElementById("hide_pools").classList.add("section");
	
    }

  });
    // Gestionnaire d'événement pour le changement de direction
    document.getElementById('cellule_m').addEventListener('change', function() {
    var cellule_selectionne = this.value; // Récupérer la valeur sélectionnée
    var direction_selectionne = $('#direction_m').val();
    $("#services_m").empty(); // Effacer les options existantes
    $("#bureau_m").empty(); 
    // Envoyer une requête AJAX pour récupérer les cellules
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'db/get_cellules.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
      if (xhr.status === 200) {
        // Remplacer le contenu du select "cellule"
        document.getElementById('services_m').innerHTML = xhr.responseText;
      } else {
        console.error('Une erreur s\'est produite lors de la récupération des services');
      }
    };
    xhr.send('sigle_cellule=' + cellule_selectionne + '&sigle_div=' + direction_selectionne);
  });
  document.getElementById('services_m').addEventListener('change', function() {
    var service_selectionne = this.value; // Récupérer la valeur sélectionnée
    var cel_selectionne = $('#cellule_m').val();
    var direction_selectionne = $('#direction_m').val();
    $("#bureau_m").empty(); // Effacer les options existantes
    // Envoyer une requête AJAX pour récupérer les cellules
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'db/get_cellules.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
      if (xhr.status === 200) {
        // Remplacer le contenu du select "cellule"
        document.getElementById('bureau_m').innerHTML = xhr.responseText;
      } else {
        console.error('Une erreur s\'est produite lors de la récupération des bureaux');
      }
    };
    xhr.send('sigle_service=' + service_selectionne + '&sigle_cel=' + cel_selectionne+ '&sigle_directio=' + direction_selectionne);
  });
  $(document).ready(function() {
	var type_mvt= document.getElementById("type_mvt").value;
        if (type_mvt=="0"){
			console.log(type_mvt);
			document.getElementById("hide_info_dir").classList.add("section");
			document.getElementById("hide_info_cel").classList.add("section");
			document.getElementById("hide_info_bu").classList.add("section");
			document.getElementById("hide_info_ser").classList.add("section");
			document.getElementById("hide_date_aff").classList.add("section");
			document.getElementById("hide_poste_aff").classList.add("section");
			document.getElementById("hide_num_aff").classList.add("section");
		}
	});
        document.getElementById('type_mvt').addEventListener('change', function() {
			var type_mvt= document.getElementById("type_mvt").value;
			if (type_mvt=="1"){
			console.log(type_mvt);
			document.getElementById("hide_info_dir").classList.remove("section");
			document.getElementById("hide_info_cel").classList.remove("section");
			document.getElementById("hide_info_bu").classList.remove("section");
			document.getElementById("hide_info_ser").classList.remove("section");
			document.getElementById("hide_date_aff").classList.add("section");
			document.getElementById("hide_poste_aff").classList.add("section");
			document.getElementById("hide_num_aff").classList.add("section");
		} else if(type_mvt=="2") {
			document.getElementById("hide_info_dir").classList.remove("section");
			document.getElementById("hide_info_cel").classList.remove("section");
			document.getElementById("hide_info_bu").classList.remove("section");
			document.getElementById("hide_info_ser").classList.remove("section");
			document.getElementById("hide_date_aff").classList.remove("section");
			document.getElementById("hide_poste_aff").classList.remove("section");
			document.getElementById("hide_num_aff").classList.remove("section");
		}else{
			document.getElementById("hide_info_dir").classList.add("section");
			document.getElementById("hide_info_cel").classList.add("section");
			document.getElementById("hide_info_bu").classList.add("section");
			document.getElementById("hide_info_ser").classList.add("section");
			document.getElementById("hide_date_aff").classList.add("section");
			document.getElementById("hide_poste_aff").classList.add("section");
			document.getElementById("hide_num_aff").classList.add("section");
		}
        });
		$(document).ready(function() {
    $('#poste_p').on('keyup', function() {
        let query = $(this).val();
        if (query.length > 0) {
            $.ajax({
                url: 'db/search.php', // le fichier PHP qui traite la recherche
                method: 'POST',
                data: { poste_c: query },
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
			</script>
	</body>
</html>
