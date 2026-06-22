<?php
/*define( 'FS_METHOD', 'direct' );
define( 'FS_CHMOD_DIR', 0777 );
define( 'FS_CHMOD_FILE', 0777 );*/
$bri_mysqli=mysqli_connect('localhost','root','','bri') or die(mysql_error($bri_mysqli));
mysqli_query($bri_mysqli,"SET NAMES 'utf8mb4_general_ci'");
?>