<?php
session_start();
require_once('./conn.php');
$annee = date('d/m/Y H:i:s');
if (isset($_POST['n_parc'])) {
  $n_parc = $_POST['n_parc'];

  $result = mysqli_query($bri_mysqli, "SELECT * FROM engin WHERE  code_engin = '$n_parc'  ");
  $row_count = mysqli_num_rows($result);
  if ($row_count > 0) {
    echo "déjà";
  } else {
    $photo_membre = mysqli_real_escape_string($bri_mysqli, $_SESSION['photo']);
    $nom_user = mysqli_real_escape_string($bri_mysqli, $_SESSION['nom_membre']);

    $marq = mysqli_real_escape_string($bri_mysqli, $_POST['marq']);
    $type_engin = mysqli_real_escape_string($bri_mysqli, $_POST['type_engin']);
    $sn = mysqli_real_escape_string($bri_mysqli, $_POST['sn']);
    $mod = mysqli_real_escape_string($bri_mysqli, $_POST['mod']);
    $im = mysqli_real_escape_string($bri_mysqli, $_POST['im']);
    $annee_ser = mysqli_real_escape_string($bri_mysqli, $_POST['annee_ser']);
    $source_ener = mysqli_real_escape_string($bri_mysqli, $_POST['source_ener']);
    $cat_assur = mysqli_real_escape_string($bri_mysqli, $_POST['cat_assur']);
    $puiss_ad = mysqli_real_escape_string($bri_mysqli, $_POST['puiss_ad']);
    $poids_engin = mysqli_real_escape_string($bri_mysqli, $_POST['poids_engin']);
    $cylin = mysqli_real_escape_string($bri_mysqli, $_POST['cylin']);
    $val_grise = mysqli_real_escape_string($bri_mysqli, $_POST['val_grise']);
    $date_vidange = mysqli_real_escape_string($bri_mysqli, $_POST['debut_vidange']);
    $aff_engin = mysqli_real_escape_string($bri_mysqli, $_POST['aff_engin']);
    $resp = mysqli_real_escape_string($bri_mysqli, $_POST['resp']);
    $a_resp = mysqli_real_escape_string($bri_mysqli, $_POST['a_resp']);
    $debut_ass = mysqli_real_escape_string($bri_mysqli, $_POST['debut_ass']);
    $fin_ass = mysqli_real_escape_string($bri_mysqli, $_POST['fin_ass']);
    $d_tech = mysqli_real_escape_string($bri_mysqli, $_POST['d_tech']);
    $f_tech = mysqli_real_escape_string($bri_mysqli, $_POST['f_tech']);
    $d_vidange = mysqli_real_escape_string($bri_mysqli, $_POST['d_vidange']);
    $f_vidange = mysqli_real_escape_string($bri_mysqli, $_POST['f_vidange']);
    $niv_cab = mysqli_real_escape_string($bri_mysqli, $_POST['niv_cab']);
    $c_reser = mysqli_real_escape_string($bri_mysqli, $_POST['c_reser']);
    $date_aff_engin = mysqli_real_escape_string($bri_mysqli, $_POST['date_aff_engin']);
    $date_aff_resp = mysqli_real_escape_string($bri_mysqli, $_POST['date_aff_resp']);
    $date_aff_a_resp = mysqli_real_escape_string($bri_mysqli, $_POST['date_aff_a_resp']);
    $d_niv_cab = mysqli_real_escape_string($bri_mysqli, $_POST['d_niv_cab']);
    $type_cab = mysqli_real_escape_string($bri_mysqli, $_POST['type_cab']);
    $nb_place = mysqli_real_escape_string($bri_mysqli, $_POST['etat_engin']);
    $etat_engin = mysqli_real_escape_string($bri_mysqli, $_POST['nb_place']);
    $km = mysqli_real_escape_string($bri_mysqli, $_POST['km']);
    $date_km = mysqli_real_escape_string($bri_mysqli, $_POST['date_km']);
    $result1 = mysqli_query($bri_mysqli, "INSERT INTO engin SET 
        marque= '$marq',
        type_engin = '$type_engin',
        sn = '$sn',
        modele = '$mod',
        capacite_reser = '$c_reser',
        poids= '$poids_engin',
        etat_engin= '$etat_engin',
        source_energie= '$source_ener',
 	      imma = '$im',
   	    responsable= '$resp',
        date_aff_engin= '$date_aff_engin',
        date_aff_resp= '$date_aff_resp',
        a_resp= '$a_resp',
        date_aff_a_resp= '$date_aff_a_resp',
        annee_ser= '$annee_ser',
        aff_engin = '$aff_engin',
      	km = '$km',
        date_km = '$date_km',
        val_grise = '$val_grise',
        code_engin = '$n_parc',
        nb_place = '$nb_place',
        cylindree = '$cylin',
        puissance= '$puiss_ad',
        cat_assur = '$cat_assur',
        debut_assur= '$debut_ass',
        fin_assur = '$fin_ass',
        debut_tech = '$d_tech',
        fin_tech = '$f_tech',
        date_vidange= '$date_vidange',
        d_vidange= '$d_vidange',
        f_vidange= '$d_vidange',
        niv_caburant = '$niv_cab',
        type_cab = '$type_cab',
        date_niv_cab= '$d_niv_cab'
  ");
    if (! $result1) {
      echo "Erreur de requête : " . mysqli_error($bri_mysqli);
    }
    if ($result1) {
      echo "success";
    } else {
      echo "false";
    }
  }
}
if (isset($_POST['sigle'])) {
  $sigle = $_POST['sigle'];

  $result = mysqli_query($bri_mysqli, "SELECT * FROM civilite WHERE  sigle = '$sigle'  ");
  $row_count = mysqli_num_rows($result);
  if ($row_count > 0) {
    echo "déjà";
  } else {
    $photo_membre = mysqli_real_escape_string($bri_mysqli, $_SESSION['photo']);
    $nom_user = mysqli_real_escape_string($bri_mysqli, $_SESSION['nom_membre']);

    $sigle = mysqli_real_escape_string($bri_mysqli, $_POST['sigle']);
    $civilite = mysqli_real_escape_string($bri_mysqli, $_POST['titre']);


    $result1 = mysqli_query($bri_mysqli, "INSERT INTO civilite SET 
        sigle= '$sigle',
        titre = '$civilite'
  ");
    if (! $result1) {
      echo "Erreur de requête : " . mysqli_error($bri_mysqli);
    }
    if ($result1) {
      echo "success";
    } else {
      echo "false";
    }
  }
}
if (isset($_POST['nom_presta'])) {
  $nom_presta = mysqli_real_escape_string($bri_mysqli, $_POST['nom_presta']);

  $result = mysqli_query($bri_mysqli, "SELECT * FROM prestations WHERE  nom_presta = '$nom_presta'  ");
  $row_count = mysqli_num_rows($result);
  if ($row_count > 0) {
    echo "déjà";
  } else {
    $photo_membre = mysqli_real_escape_string($bri_mysqli, $_SESSION['photo']);
    $nom_user = mysqli_real_escape_string($bri_mysqli, $_SESSION['nom_membre']);

    $type_presta = mysqli_real_escape_string($bri_mysqli, $_POST['type_presta']);


    $result1 = mysqli_query($bri_mysqli, "INSERT INTO prestations SET 
        nom_presta= '$nom_presta',
        type_presta = '$type_presta '
  ");
    if (! $result1) {
      echo "Erreur de requête : " . mysqli_error($bri_mysqli);
    }
    if ($result1) {
      echo "success";
    } else {
      echo "false";
    }
  }
}
if (isset($_POST['obj_presta'])) {
  $photo_membre = mysqli_real_escape_string($bri_mysqli, $_SESSION['photo']);
  $nom_user = mysqli_real_escape_string($bri_mysqli, $_SESSION['nom_membre']);

  $select_id = mysqli_query($bri_mysqli, "SELECT Max(id_demande_presta) AS max_id FROM demande_presta 
");
  $row = mysqli_fetch_assoc($select_id);
  $dernier_id = $row['max_id'];
  $new_id = $dernier_id + 1;


  $civ = mysqli_real_escape_string($bri_mysqli, $_POST['civ']);
  $nom_client = mysqli_real_escape_string($bri_mysqli, $_POST['nom_client']);
  $prenom_client = mysqli_real_escape_string($bri_mysqli, $_POST['prenom_client']);
  $fonc_client = mysqli_real_escape_string($bri_mysqli, $_POST['fonc_client']);
  $ent_client = mysqli_real_escape_string($bri_mysqli, $_POST['ent_client']);
  $tel_client = mysqli_real_escape_string($bri_mysqli, $_POST['tel_client']);
  $rccm_client = mysqli_real_escape_string($bri_mysqli, $_POST['rccm_client']);
  $niu_client = mysqli_real_escape_string($bri_mysqli, $_POST['niu_client']);
  $email_client = mysqli_real_escape_string($bri_mysqli, $_POST['email_client']);
  $region_client = mysqli_real_escape_string($bri_mysqli, $_POST['region_client']);
  $dep_client = mysqli_real_escape_string($bri_mysqli, $_POST['dep_client']);
  $arrond_client = mysqli_real_escape_string($bri_mysqli, $_POST['arrond_client']);
  $quartier_client = mysqli_real_escape_string($bri_mysqli, $_POST['quartier_client']);

  $obj_presta = mysqli_real_escape_string($bri_mysqli, $_POST['obj_presta']);
  $date_depot_presta = mysqli_real_escape_string($bri_mysqli, $_POST['date_depot_presta']);

  $presta1 = mysqli_real_escape_string($bri_mysqli, $_POST['presta1']);
  $presta2 = mysqli_real_escape_string($bri_mysqli, $_POST['presta2']);
  $presta3 = mysqli_real_escape_string($bri_mysqli, $_POST['presta3']);
  $presta4 = mysqli_real_escape_string($bri_mysqli, $_POST['presta4']);

  $region_presta = mysqli_real_escape_string($bri_mysqli, $_POST['region_presta']);
  $arrond_presta = mysqli_real_escape_string($bri_mysqli, $_POST['arrond_presta']);
  $dep_presta = mysqli_real_escape_string($bri_mysqli, $_POST['dep_presta']);
  $quartier_presta = mysqli_real_escape_string($bri_mysqli, $_POST['quartier_presta']);

  $struct = mysqli_real_escape_string($bri_mysqli, $_POST['struct']);
  $sup_presta = mysqli_real_escape_string($bri_mysqli, $_POST['sup_presta']);
  $inst_dg = mysqli_real_escape_string($bri_mysqli, $_POST['inst_dg']);
  $date_trans = mysqli_real_escape_string($bri_mysqli, $_POST['date_trans']);
  $disstance_presta = mysqli_real_escape_string($bri_mysqli, $_POST['disstance_presta']);
  $result1 = mysqli_query($bri_mysqli, "INSERT INTO demande_presta SET 
    id_demande_presta = '$new_id',
    civ = '$civ',
    nom_client = '$nom_client',
    prenom_client = '$prenom_client',
    fonc_client = '$fonc_client',
    ent_client = '$ent_client',
    tel_client = '$tel_client',
    rccm_client = '$rccm_client',
    niu_client = '$niu_client',
    email_client = '$email_client',
    region_client = '$region_client',
    dep_client = '$dep_client',
    arrond_client = '$arrond_client',
    quartier_client = '$quartier_client',
    obj_presta = '$obj_presta',
    date_depot_presta = '$date_depot_presta',
    presta_1 = '$presta1',
    presta_2 = '$presta2',
    presta_3 = '$presta3',
    presta_4 = '$presta4',
    region_presta = '$region_presta',
    arrond_presta = '$arrond_presta',
    dep_presta = '$dep_presta',
    quartier_presta = '$quartier_presta',
    struct = '$struct',
    sup_presta = '$sup_presta',
    inst_dg = '$inst_dg',
    date_trans = '$date_trans',
    distance_presta = '$disstance_presta'
");
  if (! $result1) {
    echo "Erreur de requête : " . mysqli_error($bri_mysqli);
  }
  if ($result1) {
    echo "success";
  } else {
    echo "false";
  }
  $hide_prospection = "hide_prospection";
  $result_hide = mysqli_query($bri_mysqli, "INSERT INTO id_section SET 
  id_demande_presta  = '$new_id',
  bouton='$hide_prospection'
                ");
  if (! $result_hide) {
    echo "Erreur de requête : " . mysqli_error($bri_mysqli);
  }
}







if (isset($_POST['id_recru'])) {
  $id_recru = $_POST['id_recru'];
  $type_con = $_POST['type_recru'];
  $direction = mysqli_real_escape_string($bri_mysqli, $_POST['direction']);
  $cellule = mysqli_real_escape_string($bri_mysqli, $_POST['cellule']);
  $services = mysqli_real_escape_string($bri_mysqli, $_POST['services']);
  $bureau = mysqli_real_escape_string($bri_mysqli, $_POST['bureau']);
  $fonction = mysqli_real_escape_string($bri_mysqli, $_POST['poste_f']);
  $poste_accord = mysqli_real_escape_string($bri_mysqli, $_POST['poste_p']);

  $result = mysqli_query($bri_mysqli, "SELECT * FROM recrutement WHERE  id_emp = '$id_recru'  ");
  $row_count = mysqli_num_rows($result);
  if ($row_count > 0) {

    $row = mysqli_fetch_assoc($result);
    $noms = mysqli_real_escape_string($bri_mysqli, $row['noms']);
    $prenoms = mysqli_real_escape_string($bri_mysqli, $row['prenoms']);
    $lieu_nais = mysqli_real_escape_string($bri_mysqli, $row['lieu_nais']);
    $region = mysqli_real_escape_string($bri_mysqli, $row['region_resi']);
    $departement_resi = mysqli_real_escape_string($bri_mysqli, $row['departement_resi']);
    $arrond = mysqli_real_escape_string($bri_mysqli, $row['arrond']);
    $diplome = mysqli_real_escape_string($bri_mysqli, $row['diplome']);
    $specialite = mysqli_real_escape_string($bri_mysqli, $row['spe']);
    $poste_demande = mysqli_real_escape_string($bri_mysqli, $row['poste']);
    $result1 = mysqli_query($bri_mysqli, "INSERT INTO employer SET 
         noms = '$noms',
        prenoms = '$prenoms',
        dat_nais = '" . $row['dat_nais'] . "',
        lieu_nais = '$lieu_nais',
        sexe = '" . $row['sexe'] . "',
        n_cni = '" . $row['n_cni'] . "',
        region = '$region',
    direction = '$direction',
    cellule = '$cellule',
    services = '$services',
    bureau = '$bureau',
    type_con = '$type_con',
    date_recru= '" . $_POST['date_recru'] . "',
    cat = '" . $_POST['cat'] . "',
    ech = '" . $_POST['ech'] . "',
    poste_accord = '$fonction',
    postes_r = '$poste_accord',
    tel_emp = '" . $row['tel'] . "',
    mail_emp = '" . $row['mail'] . "',
    diplome = '$diplome',
    specialite = '$specialite',
    exp = '" . $row['exp'] . "',
    date_depot = '" . $row['date_depot'] . "',
    poste_demande = '$poste_demande',
    date_val ='" . $annee . "'
  ");
    if (! $result1) {
      echo "Erreur de requête : " . mysqli_error($bri_mysqli);
    }
    if ($result1) {

      $result3 = mysqli_query($bri_mysqli, "DELETE FROM recrutement where id_emp = '$id_recru'");
      if ($result3) {
        echo "success";
      } else {
        echo "false";
      }
    }
  }
}

if (isset($_POST['n_secu'])) {
  $mat = mysqli_real_escape_string($bri_mysqli, $_POST['matricule']);
  $result0 = mysqli_query($bri_mysqli, "SELECT * FROM employer WHERE  matricule = '$mat'  ");
  $row_count0 = mysqli_num_rows($result0);

  if ($row_count0 > 0) {
    echo "matricule";
  } else {
    $photo_membre = mysqli_real_escape_string($bri_mysqli, $_SESSION['photo']);
    $nom_user = mysqli_real_escape_string($bri_mysqli, $_SESSION['nom_membre']);

    $direction = mysqli_real_escape_string($bri_mysqli, $_POST['direction']);
    $cellule = mysqli_real_escape_string($bri_mysqli, $_POST['cellule']);
    $services = mysqli_real_escape_string($bri_mysqli, $_POST['services']);
    $bureau = mysqli_real_escape_string($bri_mysqli, $_POST['bureau']);
    $n_secu = mysqli_real_escape_string($bri_mysqli, $_POST['n_secu']);
    $noms = mysqli_real_escape_string($bri_mysqli, $_POST['nom']);

    $prenoms = mysqli_real_escape_string($bri_mysqli, $_POST['prenom']);

    $date_nais = mysqli_real_escape_string($bri_mysqli, $_POST['date_naiss']);
    $lieu_nais = mysqli_real_escape_string($bri_mysqli, $_POST['lieu_naiss']);
    $sexe = mysqli_real_escape_string($bri_mysqli, $_POST['sexe']);
    $region = mysqli_real_escape_string($bri_mysqli, $_POST['region']);
    $departement_resi = mysqli_real_escape_string($bri_mysqli, $_POST['departement']);
    $arrond = mysqli_real_escape_string($bri_mysqli, $_POST['arrond']);
    $diplome = mysqli_real_escape_string($bri_mysqli, $_POST['diplome']);
    $specialite = mysqli_real_escape_string($bri_mysqli, $_POST['option']);
    $poste_demande = mysqli_real_escape_string($bri_mysqli, $_POST['poste']);
    $poste_accord = mysqli_real_escape_string($bri_mysqli, $_POST['poste_f']);
    $poste_p = mysqli_real_escape_string($bri_mysqli, $_POST['poste_p']);
    $exp = mysqli_real_escape_string($bri_mysqli, $_POST['exp']);
    $tel = mysqli_real_escape_string($bri_mysqli, $_POST['tel']);
    $mail = mysqli_real_escape_string($bri_mysqli, $_POST['mail']);
    $n_cni = mysqli_real_escape_string($bri_mysqli, $_POST['n_cni']);

    $cat = mysqli_real_escape_string($bri_mysqli, $_POST['cat']);
    $ech = mysqli_real_escape_string($bri_mysqli, $_POST['ech']);
    $cat_d = mysqli_real_escape_string($bri_mysqli, $_POST['cat_d']);
    $ech_d = mysqli_real_escape_string($bri_mysqli, $_POST['ech_d']);
    $date_depot = mysqli_real_escape_string($bri_mysqli, $_POST['date_depot']);
    $date_recru_d = mysqli_real_escape_string($bri_mysqli, $_POST['date_recru_d']);
    $n_secu = mysqli_real_escape_string($bri_mysqli, $_POST['n_secu']);
    $type_recru = mysqli_real_escape_string($bri_mysqli, $_POST['type_recru']);
    $antenne = mysqli_real_escape_string($bri_mysqli, $_POST['antenne']);
    $pools = mysqli_real_escape_string($bri_mysqli, $_POST['pools']);

    if ($type_recru == "CEE") {
      $date_recru_f = mysqli_real_escape_string($bri_mysqli, $_POST['date_recru_f']);

      $result1 = mysqli_query($bri_mysqli, "INSERT INTO employer SET 
         noms = '$noms',
        prenoms = '$prenoms',
        dat_nais = '$date_nais',
        lieu_nais = '$lieu_nais',
        sexe = '$sexe',
        n_cni = '$n_cni',
        region = '$region',
        departement_resi = '$departement_resi',
        arrond = '$arrond',
        diplome= '$diplome',
        specialite= '$specialite',
        poste_demande= '$poste_demande',
        poste_accord= '$poste_accord',
         postes_r= '$poste_p',
    direction = '$direction',
    cellule = '$cellule',
    services = '$services',
    bureau = '$bureau',
    antenne = '$antenne',
    pools = '$pools',
    date_recru= '$date_recru_d',
    date_fin_recru= '$date_recru_f',
    cat = '$cat',
    ech = '$ech', 
    cat_d = '$cat_d',
    ech_d = '$ech_d',
    matricule = '$mat',
    tel_emp = '$tel',
    mail_emp = '$mail',
    exp = '$exp',
    type_cont= '$type_recru',
    n_secu = '$n_secu',
    date_depot = '$date_depot',
    date_val ='" . $annee . "'
  ");
    } else {
      $date_recru_f = "Non Définie";
      $result1 = mysqli_query($bri_mysqli, "INSERT INTO employer SET 
      noms = '$noms',
     prenoms = '$prenoms',
     dat_nais = '$date_nais',
     lieu_nais = '$lieu_nais',
     sexe = '$sexe',
     n_cni = '$n_cni',
     region = '$region',
     departement_resi = '$departement_resi',
     arrond = '$arrond',
     diplome= '$diplome',
     specialite= '$specialite',
     poste_demande= '$poste_demande',
     poste_accord= '$poste_accord',
     postes_r= '$poste_p',
      antenne = '$antenne',
    pools = '$pools',
 direction = '$direction',
 cellule = '$cellule',
 services = '$services',
 bureau = '$bureau',
 date_recru= '$date_recru_d',
 date_fin_recru= '$date_recru_f',
 cat = '$cat',
 ech = '$ech',
  cat_d = '$cat_d',
    ech_d = '$ech_d',
 matricule = '$mat',
 tel_emp = '$tel',
 mail_emp = '$mail',
 exp = '$exp',
 type_cont= '$type_recru',
 n_secu = '$n_secu',
 date_depot = '$date_depot',
 date_val ='" . $annee . "'
");
    }
    if (! $result1) {
      echo "Erreur de requête : " . mysqli_error($bri_mysqli);
    }
    if ($result1) {
      $message = "Nouveau employé poste de " . $poste_accord . " ajouté";
      $etat = 0;
      $jour = date('d');
      $mois = date('m');
      $annee = date('Y');
      $heure = date('H:i:s');
      $types = "notif";
      $operation = "salarie";
      $date_notif = date('d/m/Y H:i:s');

      $membres_query = mysqli_query($bri_mysqli, "SELECT id_membre FROM membre");
      $result_ders = mysqli_query($bri_mysqli, "SELECT num_notif FROM notifications ORDER BY num_notif DESC LIMIT 1");
      $row_der = mysqli_fetch_assoc($result_ders);
      $derniere_num_notif = $row_der['num_notif'];
      $result_der = $derniere_num_notif + 1;
      if ($membres_query) {
        while ($row = mysqli_fetch_assoc($membres_query)) {
          $id_membre = $row['id_membre'];
          $result2 = mysqli_query($bri_mysqli, "INSERT INTO notifications SET 
    messages = '$message',  
    etat = '$etat',
       jour= '$jour' ,
      mois= '$mois',
      annee= '$annee',
      heure= '$heure',
    dates = '$date_notif',
    operation='$operation',
    id_membre= '$id_membre',
    num_notif='$result_der',
      photo= '$photo_membre' ,
      nom_membre='$nom_user' ,
  types = '$types'
");
        }
      }
      if ($result2) {
        echo "success";
      } else {
        echo "false";
      }
    }
  }
}
if (isset($_POST['nom_stage'])) {
  $nom_stage = mysqli_real_escape_string($bri_mysqli, $_POST['nom_stage']);
  $prenom_stage = mysqli_real_escape_string($bri_mysqli, $_POST['prenom']);
  $result0 = mysqli_query($bri_mysqli, "SELECT * FROM temporaires WHERE  noms = '$nom_stage' and  prenoms = '$prenom_stage'  ");
  $row_count0 = mysqli_num_rows($result0);

  if ($row_count0 > 0) {
    echo "deja";
  } else {
    $direction = mysqli_real_escape_string($bri_mysqli, $_POST['direction']);
    $cellule = mysqli_real_escape_string($bri_mysqli, $_POST['cellule']);
    $services = mysqli_real_escape_string($bri_mysqli, $_POST['services']);
    $bureau = mysqli_real_escape_string($bri_mysqli, $_POST['bureau']);
    $antenne = mysqli_real_escape_string($bri_mysqli, $_POST['antenne']);
    $pools = mysqli_real_escape_string($bri_mysqli, $_POST['pools']);

    $date_nais = mysqli_real_escape_string($bri_mysqli, $_POST['date_naiss']);
    $lieu_nais = mysqli_real_escape_string($bri_mysqli, $_POST['lieu_naiss']);
    $sexe = mysqli_real_escape_string($bri_mysqli, $_POST['sexe']);
    $region = mysqli_real_escape_string($bri_mysqli, $_POST['region']);
    $departement_resi = mysqli_real_escape_string($bri_mysqli, $_POST['departement']);
    $arrond = mysqli_real_escape_string($bri_mysqli, $_POST['arrond']);


    $n_cni = mysqli_real_escape_string($bri_mysqli, $_POST['n_cni']);
    $tel = mysqli_real_escape_string($bri_mysqli, $_POST['tel']);
    $mail = mysqli_real_escape_string($bri_mysqli, $_POST['mail']);



    $date_depot = mysqli_real_escape_string($bri_mysqli, $_POST['date_depot']);
    $date_recru_d = mysqli_real_escape_string($bri_mysqli, $_POST['date_recru_d']);
    $date_recru_f = mysqli_real_escape_string($bri_mysqli, $_POST['date_recru_f']);


    $type_recru = mysqli_real_escape_string($bri_mysqli, $_POST['type_recru']);


    if ($type_recru == "stage_aca") {
      $theme = mysqli_real_escape_string($bri_mysqli, $_POST['theme']);
      $niveau = mysqli_real_escape_string($bri_mysqli, $_POST['niveau']);
      $ecole = mysqli_real_escape_string($bri_mysqli, $_POST['ecole']);

      $result1 = mysqli_query($bri_mysqli, "INSERT INTO temporaires SET 
         noms = '$nom_stage',
        prenoms = '$prenom_stage',
        date_nais = '$date_nais',
        lieu_nais = '$lieu_nais',
        sexe = '$sexe',
        n_cni = '$n_cni',
        region_hab = '$region',
        depart_hab = '$departement_resi',
        arrond_hab = '$arrond',
        theme= '$theme',
        niveau= '$niveau',
    direction = '$direction',
    cellule = '$cellule',
    services = '$services',
    bureau = '$bureau',
    antenne = '$antenne',
    pools = '$pools',
    debut_eff= '$date_recru_d',
    fin_eff= '$date_recru_f',
    tel = '$tel',
    mail = '$mail',
    type_stage= '$type_recru',
    date_depot = '$date_depot',
    date_op ='" . $annee . "'
  ");
    } else {
      $diplome = mysqli_real_escape_string($bri_mysqli, $_POST['diplome']);
      $specialite = mysqli_real_escape_string($bri_mysqli, $_POST['option']);
      $result1 = mysqli_query($bri_mysqli, "INSERT INTO temporaires SET 
       noms = '$nom_stage',
        prenoms = '$prenom_stage',
        date_nais = '$date_nais',
        lieu_nais = '$lieu_nais',
        sexe = '$sexe',
        n_cni = '$n_cni',
       region_hab = '$region',
        depart_hab = '$departement_resi',
        arrond_hab = '$arrond',
        diplome= '$diplome',
        spe= '$specialite ',
    direction = '$direction',
    cellule = '$cellule',
    services = '$services',
    bureau = '$bureau',
    antenne = '$antenne',
    pools = '$pools',
    debut_eff= '$date_recru_d',
    fin_eff= '$date_recru_f',
    tel = '$tel',
    mail = '$mail',
    type_stage= '$type_recru',
    date_depot = '$date_depot',
    date_op ='" . $annee . "'
");
      if (! $result1) {
        echo "Erreur de requête : " . mysqli_error($bri_mysqli);
      }
    }

    if ($result1) {
      echo "success";
    } else {
      echo "false";
    }
  }
}
if (isset($_POST['id_recon'])) {
  $id_recru = $_POST['id_recon'];
  $type_con = $_POST['type_recru_'];


  $idebut_recon = $_POST['date_recru_d_'];
  $fin_recon = $_POST['date_recru_f_'];

  $result = mysqli_query($bri_mysqli, "SELECT * FROM temporaires WHERE  id = '$id_recru'  ");
  $row_count = mysqli_num_rows($result);
  if ($row_count > 0) {

    $row = mysqli_fetch_assoc($result);
    $noms = mysqli_real_escape_string($bri_mysqli, $row['noms']);
    $prenoms = mysqli_real_escape_string($bri_mysqli, $row['prenoms']);
    $lieu_nais = mysqli_real_escape_string($bri_mysqli, $row['lieu_nais']);
    $region = mysqli_real_escape_string($bri_mysqli, $row['region_resi']);
    $departement_resi = mysqli_real_escape_string($bri_mysqli, $row['depart_hab']);
    $arrond = mysqli_real_escape_string($bri_mysqli, $row['arrond_hab']);
    $diplome = mysqli_real_escape_string($bri_mysqli, $row['diplome']);
    $specialite = mysqli_real_escape_string($bri_mysqli, $row['spe']);
    $banque = mysqli_real_escape_string($bri_mysqli, $row['banque']);
    $quartier = mysqli_real_escape_string($bri_mysqli, $row['quartier']);
    $rib = $row['code_bank'] . ' ' . $row['guichet'] . ' ' . $row['num_compte'] . ' ' . $row['cle_compte'];
    $result1 = mysqli_query($bri_mysqli, "INSERT INTO temporaires SET 
           noms = '$noms',
          prenoms = '$prenoms',
          date_nais = '" . $row['date_nais'] . "',
          lieu_nais = '$lieu_nais',
          sexe = '" . $row['sexe'] . "',
          n_cni = '" . $row['n_cni'] . "',
          region_resi = '$region',
          depart_hab = '$departement_resi',
          arrond_hab='$arrond',
      direction = '" . $row['direction'] . "',
      cellule = '" . $row['cellule'] . "',
      services = '" . $row['services'] . "',
      bureau = '" . $row['bureau'] . "',
      type_stage = '" . $row['type_stage'] . "',
      debut_eff= '$idebut_recon',
     fin_eff= '$fin_recon',
      tel = '" . $row['tel'] . "',
      mail= '" . $row['mail'] . "',
      diplome = '$diplome',
      spe = '$specialite',
      postal = '" . $row['postal'] . "',
      date_depot = '" . $row['date_depot'] . "',
 banque = ' $banque',
 code_bank = '" . $row['code_bank'] . "',
  guichet= '" . $row['guichet'] . "',
  num_compte='" . $row['num_compte'] . "',
  cle_compte='" . $row['cle_compte'] . "',
  rib='$rib',
  quartier='$quartier',
      date_op ='" . $annee . "'
    ");
    if (! $result1) {
      echo "Erreur de requête : " . mysqli_error($bri_mysqli);
    }
    if ($result1) {
      echo "success";
    } else {
      echo "false";
    }
  }
}
