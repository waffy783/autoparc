<?php
session_start();
require_once('../dompdf/autoload.inc.php');
use Dompdf\Dompdf;
use Dompdf\Options;
$options = new Options();
$options->setChroot(__DIR__);
$options->setIsRemoteEnabled(true);
$options->setIsPhpEnabled(true);
$options->set('margin-top', 0);
$options->set('margin-bottom', 0);
$options->set('margin-left', 0);
$options->set('margin-right', 0);

$document = new Dompdf($options);

 

require_once('./conn.php');

$colonnes = $_POST['colonnes'];
$titre = $_POST['titre'];
$footer = $_POST['footerSelections'][$colonnes[0]];
$nombreColonnes = count($colonnes);
// Inclure le contenu du header
ob_start(); // Commencez la mise en mémoire tampon de la sortie
if ($nombreColonnes <=15){
    include_once '../entetes/sdrh_pay.php'; // Inclure le fichier header.php
}else {
    include_once '../entetes/sdrh_pay_A3.php'; // Inclure le fichier header.php
}


$header = ob_get_clean(); // Récupérer le contenu et nettoyer la mémoire tampon
$contenu = '';

// Initialiser un tableau pour stocker les résultats
$resultats = [];
$resultats2 = [];
$searchValue=mysqli_real_escape_string($bri_mysqli, $_GET['searchValue']); 

        $colonnesEscaped = array_map(function($col) use ($bri_mysqli) {
            return mysqli_real_escape_string($bri_mysqli, $col);
        }, $colonnes);
        $colonnesEscaped2 = array_map(function($col) use ($bri_mysqli) {
            return mysqli_real_escape_string($bri_mysqli, $col);
        }, array(implode(', ',  $colonnes) ) );
    
        $whereClauses = array(); // Initialiser un tableau pour stocker les clauses WHERE
    
        // Échapper et stocker les valeurs pour chaque colonne
        for ($i = 0; $i < $nombreColonnes; $i++) {
           
          // Vérifier si l'index existe avant de l'utiliser
if (isset($_POST['footerSelections'][$colonnes[$i]])) {
    $whereClause = mysqli_real_escape_string($bri_mysqli, $_POST['footerSelections'][$colonnes[$i]]);
} else {
    // Gérer le cas où l'index n'existe pas (par exemple, assigner une valeur par défaut)
    $whereClause = ''; // ou une autre valeur par défaut appropriée
    
}
    
            // Vérifier si la valeur de la colonne actuelle n'est pas vide
            if (!empty($whereClause)) {
               
                $whereClauses[] = mysqli_real_escape_string($bri_mysqli, $colonnes[$i]) . " = '" . $whereClause . "'";
            }
       
        }
        if (empty($searchValue)) { 
      
                $sql = "SELECT " . implode(", ", $colonnesEscaped) . " FROM prestations";
            
        } else {
       
          
            $sql = "SELECT  " . implode(", ", $colonnesEscaped) . " FROM prestations WHERE (type_engin LIKE '%" . $searchValue . "%' OR sn LIKE '%" . $searchValue . "%' OR code_engin LIKE '%" . $searchValue . "%')";
        }
        
        // Vérifier s'il y a des conditions WHERE à ajouter
        if (!empty($whereClauses)) {
            // Si des conditions WHERE existent, on les ajoute
            if (empty($searchValue)) { 
                // Si $searchValue est vide, on commence la clause WHERE pour les conditions
                $sql .= " WHERE " . implode(" AND ", $whereClauses);
            } else {
                // Sinon, on ajoute les clauses WHERE supplémentaires à celles déjà présentes
                $sql .= " AND " . implode(" AND ", $whereClauses);
            }
        }

        $result_list = mysqli_query($bri_mysqli, $sql);
        foreach ($colonnesEscaped2 as & $col) {
            if ($col === 'poste_accord') {
                $col = 'fonction';
            } else if ($col === 'tel_emp') {
                $col = 'Téléphone';
            }else if ($col === 'dat_nais') {
                $col = 'date naiss.';
            }else if ($col === 'lieu_nais') {
                $col = 'lieu naiss.';
            }else if ($col === 'departement_resi') {
                $col = 'Depart. Origine';
            }else if ($col === 'mail_emp') {
                $col = 'mail';
            }else if ($col === 'date_val') {
                $col = 'Recruté l';
            }
        }
        
            $resultats2[] = array( implode(', ',  $colonnesEscaped2)  );
$chaineColonnes = $resultats2[0][0];
$colonnes3 = explode(', ', $chaineColonnes);
$nombreColonnes3 = count($colonnes3);
   
      if ($result_list) {
        while ($row = mysqli_fetch_assoc($result_list)) {
            $resultats[] = $row;
        }
    }

    $i = 1; // Initialiser le compteur
    foreach ($resultats as $row) {
        $contenu .= '<tr style="border: 1px solid black;">';
        $contenu .= '<td style="border: 1px solid black; padding: 5px; font-size: 10px">' . $i . '</td>'; // Ajouter le numéro de ligne
        foreach ($row as $key => $value) {
            $contenu .= '<td style="border: 1px solid black; padding: 5px; font-size: 10px">' . $value . '</td>'; // Ajouter les valeurs de la ligne
        }
        $contenu .= '</tr>';
        $i++; // Incrémenter le numéro de ligne
    }
   $html = '
    <!DOCTYPE html>
    <html>
    <head>
    <style>
    @page { margin-top: 30px; }
    </style>
    </head>
    <body>
    ' . $header . '
    
    ';

    if ($nombreColonnes <= 15) {
        $html .= '<p style="text-align: center; font-size: 14pt;">'; // Correction ici
    } else {
        $html .= '<p style="margin-top: 230pt; text-align: center; font-size: 18pt;">'; // Correction ici
    }
        if ($titre ==''){
   $titre =' .' ;
       $html .= '
        <span style="font-family: Maiandra GD;text-align: center; color: #f2f2f2;">'.$titre.'</span>
        </p>
        <table style="width: 100%; margin-bottom: 0; border: 1px solid #000; border-collapse: collapse;">
            <tr style="font-weight: bold; border: 1px solid #000; background-color: #f2f2f2;">
    ';
}else {

        $html .= '
        <strong><u><span style="font-family: Maiandra GD;text-align: center; ">'.$titre.'</span></u></strong>
        </p>
        <table style="width: 100%; margin-bottom: 0; border: 1px solid #000; border-collapse: collapse;">
            <tr style="font-weight: bold; border: 1px solid #000; background-color: #f2f2f2;">
    ';
}

    
    $html .= '<td style="border: 1px solid #000; text-align: center; padding: 5px;"> N° </td>';
    for ($j = 0; $j < $nombreColonnes3; $j++) {
        if ($colonnes3[$j] === 'sn') {
            $colonnes3[$j] = 'châssis';
        } else if ($colonnes3[$j] === 'tel_emp') {
            $colonnes3[$j] = 'Téléphone';
        }else if ($colonnes3[$j] === 'dat_nais') {
            $colonnes3[$j] = 'date_naiss.';
        }else if ($colonnes3[$j] === 'lieu_nais') {
            $colonnes3[$j] = 'lieu naiss.';
        }else if ($colonnes3[$j] === 'departement_resi') {
            $colonnes3[$j] = 'Depart. Origine';
        }else if ($colonnes3[$j] === 'mail_emp') {
            $colonnes3[$j] = 'mail';
        }else if ($colonnes3[$j] === 'date_val') {
            $colonnes3[$j] = 'Recruté le';
        }
        $html .= '<td style="border: 1px solid #000; text-align: center; padding: 5px; font-size: 10px">' . htmlspecialchars($colonnes3[$j]) . '</td>';
    }
    
    $html .= '
            </tr>
            ' . $contenu . '
        </table>
    </body>
    </html>
    ';
    
    $document->loadHtml($html);
    if ($nombreColonnes <=15){
        $document->setPaper('A4', 'landscape');
    }else {
        $document->setPaper('A3', 'landscape');
    }
 
    $document->render();
    
    // Ajout du texte en bas de chaque page
    $totalPages = $document->getCanvas()->get_page_count(); 
	if ($nombreColonnes <=15){
          // Parcourir chaque page du PDF 
    for ($pageNumber = 1; $pageNumber <= $totalPages; $pageNumber++) { 
        // Sélectionner la page actuelle 
        $document->getCanvas()->page_text(297, 577, "Téléchargé sur CARO PAR AUTO le " . date('d/m/Y') . " par " . $_SESSION['nom_membre'] . " \"Page $pageNumber / $totalPages\"", null, 8, array(0, 0, 0));
       
      }   
    }else {
       // Parcourir chaque page du PDF 
       for ($pageNumber = 1; $pageNumber <= $totalPages; $pageNumber++) { 
        // Sélectionner la page actuelle 
        $document->getCanvas()->page_text(297, 817, "Téléchargé sur CARO PARC AUTO le " . date('d/m/Y') . " par " . $_SESSION['nom_membre'] . " \"Page $pageNumber / $totalPages\"", null, 8, array(0, 0, 0));
       
      } 

    }

    // Préparation pour le téléchargement
    header("Content-Type: application/pdf");
    header('Content-Disposition: attachment; filename="Liste_de_personnel.pdf"');
    header("Cache-Control: no-cache, no-store, must-revalidate"); // Pas de cache
    header("Pragma: no-cache");
    header("Expires: 0");
    
    // Envoyer le PDF généré - cela envoie le PDF en tant que blob
    $document->stream("Liste_de_personnel", array("Attachment" => true));

?>
