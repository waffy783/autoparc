<?php

 include ('./conn.php');
// Récupérer les données envoyées par le formulaire en POST
$inputData = json_decode(file_get_contents('php://input'), true);

// Vérifier les identifiants (simulé ici avec des valeurs en dur)
$username = $inputData['username'];
$password = $inputData['password'];


  session_start();
  $requete = mysqli_query($bri_mysqli, "SELECT * FROM membre WHERE nom_membre='$username'");

  if ($post = mysqli_fetch_object($requete)) {
   
    $var = $post->nom_membre;

    $droit_membre = $post->droit_membre;
    $hashed_password = $post->passwords;
    $_SESSION['id_membre'] = $post->id_membre;
    $_SESSION['nom_membre'] = $post->nom_membre;
    $_SESSION['droit_membre'] = $post->droit_membre;
    $_SESSION['photo'] = $post->photo;
    $_SESSION['count'] = $post->count;
    if ($username == $var && password_verify($password, $hashed_password)) {
      echo json_encode(array('success' => true, 'redirect' => './accueil'));
    } else {
      echo json_encode(array('success' => false, 'message' => 'Identifiants incorrects'));
    }
  } else {
    echo json_encode(array('success' => false, 'message' => 'Utilisateur non trouvé'));
  }
?>