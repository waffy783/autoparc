<?php
	session_start();
	require_once('./conn.php');
if ( isset ($_POST['id_civilite'] )){
    $id_civilite= $_POST['id_civilite'];
    $result = mysqli_query($bri_mysqli, "SELECT * FROM civilite WHERE id_civilite= '$id_civilite' ");
    $row_count = mysqli_num_rows($result);
    
    if ($row_count > 0) {
      $result1 = mysqli_query($bri_mysqli, "DELETE FROM civilite WHERE id_civilite= '$id_civilite' ");
      if ($result1) {
        $response = array("success" => true, "message" => "Données supprimés avec succès.");
      } else {
        $response = array("success" => false, "message" => "Erreur lors de la suppression des données.");
      }
    } else {
      $response = array("success" => false, "message" => "Aucun enregistrement trouvé.");
    }
    
    // Renvoyez la réponse au format JSON
    header("Content-Type: application/json");
    echo json_encode($response);
  }
    if ( isset ($_POST['id_del_p'] )){
    $id_del_p= $_POST['id_del_p'];
    $result = mysqli_query($bri_mysqli, "SELECT * FROM demande_presta WHERE id_demande_presta= '$id_del_p' ");
    $row_count = mysqli_num_rows($result);
    
    if ($row_count > 0) {
      $result1 = mysqli_query($bri_mysqli, "DELETE FROM demande_presta WHERE id_demande_presta= '$id_del_p' ");   
      if ($result1) {
        $response = array("success" => true, "message" => "Elemment supprimé avec succès.");
      } else {
        $response = array("success" => false, "message" => "Erreur lors de la suppression de l'enregistrement.");
      }
    } else {
      $response = array("success" => false, "message" => "Aucun enregistrement trouvé.");
    }
    header("Content-Type: application/json");
    echo json_encode($response);
  }
  if ( isset ($_POST['id_emp'] )){
    $id_membre= $_POST['id_emp'];
    $result = mysqli_query($bri_mysqli, "SELECT * FROM employer WHERE id_emp= '$id_membre' ");
    $row_count = mysqli_num_rows($result);
    
    if ($row_count > 0) {
      $result1 = mysqli_query($bri_mysqli, "DELETE FROM employer WHERE id_emp= '$id_membre'");
    
      // Affichez un message de succès
    
      if ($result1) {
        $response = array("success" => true, "message" => "Employeer supprimé avec succès.");
      } else {
        $response = array("success" => false, "message" => "Erreur lors de la suppression de l'employer.");
      }
    } else {
      $response = array("success" => false, "message" => "Aucun enregistrement trouvé.");
    }
    
    // Renvoyez la réponse au format JSON
    header("Content-Type: application/json");
    echo json_encode($response);
  }
  if ( isset ($_POST['id_chrono'] )){
    $id_membre= $_POST['id_chrono'];
    $result = mysqli_query($bri_mysqli, "SELECT * FROM chronogramme WHERE id_temp= '$id_membre' ");
    $row_count = mysqli_num_rows($result);
    
    if ($row_count > 0) {
      $result1 = mysqli_query($bri_mysqli, "DELETE FROM chronogramme WHERE id_temp= '$id_membre'");
    
      // Affichez un message de succès
    
      if ($result1) {
        echo "success";
      } else {
        echo "false";
      }
    }
    
    // Renvoyez la réponse au format JSON
    header("Content-Type: application/json");

  }
?>