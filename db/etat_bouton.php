<?php
session_start();
require_once('./conn.php');

if (isset($_POST['id_1'])) {
    $id1 = $_POST['id_1'];
    $id_demande = $_POST['id_demande'];
    $rubrique_1 = "Expertise Technique";
    $rubrique_2 = "Frais de subsistance de l’équipe technique";
    $rubrique_2 = mysqli_real_escape_string($bri_mysqli, $rubrique_2);
    $designation_1 = "Frais d’études techniques";
    $unite_1 = "FF";
    $qte_1 = "1";
    $pu_1 = "30000";
    $trans_presta = $_POST['trans_presta'];
    $nb_per= $_POST['nb_per'];
    if ($trans_presta == '1') {
        $rubrique_3 = "Déplacement de l’équipe technique";
        $rubrique_3 = mysqli_real_escape_string($bri_mysqli, $rubrique_3);
             $designation_1= mysqli_real_escape_string($bri_mysqli, $designation_1);
    } else if ($trans_presta == '2') {
        $rubrique_3 = "Carburant";
    }
    $test = mysqli_query($bri_mysqli, "SELECT * FROM id_section WHERE id_demande_presta= '$id_demande' ");
    $row_count = mysqli_num_rows($test);
    if ($row_count > 0) {
        $row1 = mysqli_fetch_assoc($test);
        $result1 = mysqli_query($bri_mysqli, "INSERT INTO proforma_prospection SET 
        id_pro_prospection_c   = '$id_demande',
        rubrique_1  = '$rubrique_1',
        designation_1='$designation_1',
        rubrique_2  = '$rubrique_2',
        rubrique_3  = '$rubrique_3',
        unite_1  = '$unite_1',
        qte_1  = '$qte_1',
        nb_per  = '$nb_per',
        pu_1  = '$pu_1'
                ");
        $etat = "1";
    if (! $result1) {
            echo "Erreur de requête : " . mysqli_error($bri_mysqli);
        }
        $result2 = mysqli_query($bri_mysqli, "UPDATE id_section SET etat = '$etat' WHERE bouton = '$id1' and id_demande_presta='$id_demande' ");
        if (! $result2) {
            echo "Erreur de requête : " . mysqli_error($bri_mysqli);
        }
        $data = array(
            'hide_prospection' => $row1['etat'],
            'id_demande_presta' => $row1['id_demande_presta']
        );
    } else {
         $data = array(
            'hide_prospection' => '',
            'id_demande_presta' => ''
        );
    }
    echo json_encode($data);
}
if (isset($_POST['id1'])) {
    $id1 = $_POST['id1'];

    // Construction de la requête SQL avec des conditions OR pour la recherche dans noms ou prenoms
    $test = mysqli_query($bri_mysqli, "SELECT * FROM id_section WHERE id_demande_presta= '$id1'");
    $row_count = mysqli_num_rows($test);
    if ($row_count > 0) {
        $row1 = mysqli_fetch_assoc($test);

        $data = array(
            'hide_prospection' => $row1['etat'],
            'id_demande_presta' => $row1['id_demande_presta']
        );
        
    } else {
        $data = array(
            'hide_prospection' => '',
            'id_demande_presta' => ''
        );
    }
    echo json_encode($data);
}
if (isset($_GET['id_affi_pro'])) {
    $id_affi_pro = $_GET['id_affi_pro'];
    $result_cab = mysqli_query($bri_mysqli, "SELECT * FROM proforma_prospection   WHERE  	id_pro_prospection_c ='$id_affi_pro'");
    $row_count = mysqli_num_rows($result_cab);
       
    if ($row_count > 0){
        $data = array();
       
        while ($row = mysqli_fetch_assoc($result_cab)) {
                  $data[] = $row;
             
        }
        echo json_encode($data);
    }else {
     
        echo json_encode("vide");
    }
}
?>