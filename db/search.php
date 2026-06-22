<?php
  session_start();
  require_once('./conn.php');
      if (isset($_POST['a_resp'])) {
    $search = $_POST['a_resp'];

    // Construction de la requête SQL avec des conditions OR pour la recherche dans noms ou prenoms
    $test = mysqli_query($bri_mysqli,"SELECT * FROM employer WHERE noms or prenoms LIKE '%$search%'");
    $row_count = mysqli_num_rows($test);

    // Vérification si des résultats sont trouvés
    if ( $row_count > 0) {
      while ($row = mysqli_fetch_assoc($test)) {
  
        echo '<li data-id="' . $row['id_emp'] . '">' . htmlspecialchars($row['noms']) . ' ' . htmlspecialchars($row['prenoms']) . '</li>';
      }
    } else {
      echo "<li>Aucun résultat trouvé</li>";
    }
  }
      if (isset($_POST['resp'])) {
    $search = $_POST['resp'];

    // Construction de la requête SQL avec des conditions OR pour la recherche dans noms ou prenoms
    $test = mysqli_query($bri_mysqli,"SELECT * FROM employer WHERE noms or prenoms LIKE '%$search%'");
    $row_count = mysqli_num_rows($test);

    // Vérification si des résultats sont trouvés
    if ( $row_count > 0) {
      while ($row = mysqli_fetch_assoc($test)) {
  
        echo '<li data-id="' . $row['id_emp'] . '">' . htmlspecialchars($row['noms']) . ' ' . htmlspecialchars($row['prenoms']) . '</li>';
      }
    } else {
      echo "<li>Aucun résultat trouvé</li>";
    }
  }
  if (isset($_POST['search'])) {
    $search = $_POST['search'];

    // Construction de la requête SQL avec des conditions OR pour la recherche dans noms ou prenoms
    $test = mysqli_query($bri_mysqli,"SELECT * FROM employer WHERE noms  LIKE '%$search%'");
    $row_count = mysqli_num_rows($test);

    // Vérification si des résultats sont trouvés
    if ( $row_count > 0) {
      while ($row = mysqli_fetch_assoc($test)) {
  
        echo '<li data-id="' . $row['id_emp'] . '">' . htmlspecialchars($row['noms']) . ' ' . htmlspecialchars($row['prenoms']) . '</li>';
      }
    } else {
      echo "<li>Aucun résultat trouvé</li>";
    }
  }
  if (isset($_POST['poste'])) {
    $search = $_POST['poste'];

    // Construction de la requête SQL avec des conditions OR pour la recherche dans noms ou prenoms
    $test = mysqli_query($bri_mysqli,"SELECT * FROM postes WHERE poste LIKE '%$search%'");
    $row_count = mysqli_num_rows($test);

    // Vérification si des résultats sont trouvés
    if ( $row_count > 0) {
      while ($row = mysqli_fetch_assoc($test)) {
  
        echo '<li data-id="' . $row['sigle'] . '">' . htmlspecialchars($row['poste']) .  '</li>';
      }
    } else {
      echo "<li>Aucun résultat trouvé</li>";
    }
  }
  if (isset($_POST['s_poste'])) {
    $search = $_POST['s_poste'];

    // Construction de la requête SQL avec des conditions OR pour la recherche dans noms ou prenoms
    $test = mysqli_query($bri_mysqli,"SELECT * FROM postes WHERE poste LIKE '%$search%'");
    $row_count = mysqli_num_rows($test);

    // Vérification si des résultats sont trouvés
    if ( $row_count > 0) {
      while ($row = mysqli_fetch_assoc($test)) {
  
        echo '<li data-id="' . $row['sigle'] . '">' . htmlspecialchars($row['poste']) .  '</li>';
      }
    } else {
      echo "<li>Aucun résultat trouvé</li>";
    }
  }
  if (isset($_POST['poste_c'])) {
    $search = $_POST['poste_c'];

    // Construction de la requête SQL avec des conditions OR pour la recherche dans noms ou prenoms
    $test = mysqli_query($bri_mysqli,"SELECT * FROM postes WHERE poste LIKE '%$search%'");
    $row_count = mysqli_num_rows($test);

    // Vérification si des résultats sont trouvés
    if ( $row_count > 0) {
      while ($row = mysqli_fetch_assoc($test)) {
  
        echo '<li data-id="' . $row['sigle'] . '">' . htmlspecialchars($row['poste']) .  '</li>';
      }
    } else {
      echo "<li>Aucun résultat trouvé</li>";
    }
  }
  if (isset($_POST['postes'])) {
    $search = $_POST['postes'];

    // Construction de la requête SQL avec des conditions OR pour la recherche dans noms ou prenoms
    $test = mysqli_query($bri_mysqli,"SELECT * FROM postes WHERE poste LIKE '%$search%'");
    $row_count = mysqli_num_rows($test);

    // Vérification si des résultats sont trouvés
    if ( $row_count > 0) {
      while ($row = mysqli_fetch_assoc($test)) {
  
        echo '<li data-id="' . $row['sigle'] . '">' . htmlspecialchars($row['poste']) .  '</li>';
      }
    } else {
      echo "<li>Aucun résultat trouvé</li>";
    }
  }
  if (isset($_POST['supervieur'])) {
    $search = $_POST['supervieur'];

    // Construction de la requête SQL avec des conditions OR pour la recherche dans noms ou prenoms
    $test = mysqli_query($bri_mysqli,"SELECT * FROM employer WHERE noms LIKE '%$search%'");
    $row_count = mysqli_num_rows($test);

    // Vérification si des résultats sont trouvés
    if ( $row_count > 0) {
      while ($row = mysqli_fetch_assoc($test)) {
  
        echo '<li data-id="' . $row['id_emp'] . '">' . htmlspecialchars($row['noms']) . ' ' . htmlspecialchars($row['prenoms']) . '</li>';
      }
    } else {
      echo "<li>Aucun résultat trouvé</li>";
    }
  }
  if (isset($_POST['id_notif'])) {
    $id_membre = $_POST['id_notif'];
    $result_notif = mysqli_query($bri_mysqli, "SELECT COUNT(*) AS nb4 FROM notifications WHERE etat = '0' and id_membre= '$id_membre' ");
    $row_count = mysqli_fetch_assoc($result_notif);
    $nb = $row_count ['nb4'];
      $data = array('nb' => $nb );
        echo json_encode($data);
     
  }
  if (isset($_POST['id_consult'])) {
    $id_membre = $_POST['id_consult'];
    $membres_notif = mysqli_query($bri_mysqli, "SELECT * FROM notifications WHERE id_membre = '$id_membre' ");
    if ( $membres_notif) {
      while ($row = mysqli_fetch_assoc( $membres_notif)) {
    $resultmodif = mysqli_query($bri_mysqli,"UPDATE notifications SET etat = '1' WHERE id_membre = '$id_membre' ");
  }
  }
     
  }
?>