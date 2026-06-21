<?PHP
require_once("../Cnx/Cnx.php");
require_once("../Definicion/Titulo.php");
require_once("../Definicion/ThemePanel.php");
require_once("../Definicion/Cabecera.php");
require_once("../Definicion/PieJS.php");
require_once("../Definicion/Navbar.php");
require_once("../Definicion/Navside.php");
require_once("../Funciones/CortarString.php");

?>

<!DOCTYPE html>
<!--REFRESCA LA PANTALLA CADA 300 SEGUNDOS equivale a 5 minutos
<meta http-equiv="refresh" content="300">-->
<meta http-equiv="cache-control" content="no-cache">
<html>
<!-- <head> Cabecera.php -->
<?PHP //Cabeza1($var_titulo); ?>

<?PHP 
	date_default_timezone_set('America/La_Paz');
	echo "MOTOR MYSQLMON HORA ".date("Y-m-d H:i:s");
    
?>
<!-- Fin <head> Cabecera.php -->

<body>

<?PHP 

$sql0="SELECT ID_BD
	   , 	 NOMBRE_BD
       ,      IP
       ,      PUERTO
       ,      USER_BD
       ,      PASS_BD
       ,      ID_BD_TIPO
       FROM bd
       WHERE ID_ESTADO_MONITOREO = 1
       AND PUERTO like '3%'";
$row_bd = $cnx->prepare($sql0);
$row_bd->execute();
$row0=$row_bd->fetch(PDO::FETCH_ASSOC);
?>


 <table border="1" cellspacing="1" cellpadding="1">
                <thead>
                    <tr>
                        <th>IP BD</th>
                        <th>NOMBRE BD</th>
                        <th>USUARIO</th>
                        <th>IP_USUARIO</th>
                        <th>DATO 5</th>
                        <th>DATA 6</th>
                    </tr>
                </thead>
                <tbody>
<?PHP
do{
    $var_id_bd=$row0['ID_BD'];
    $var_host=$row0['IP'];
    $var_nombre_bd=$row0['NOMBRE_BD'];
    $var_port=$row0['PUERTO'];
    $var_user=TRIM($row0['USER_BD']);
    $var_pass=TRIM($row0['PASS_BD']);
    $database="mysql:host=".$var_host.";port=".$var_port.";dbname=mysql";
    $username=$var_user;
    $password=$var_pass;

    try {
        $cnx_replica = new PDO( $database, $username, $password );
        $cnx_replica->setAttribute( PDO::ATTR_PERSISTENT, true );
        $cnx_replica->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION );

        //$sql2="SELECT IF(LENGTH(USER)=0,'NO_E_USER',USER) USUARIO, HOST FROM mysql.user";
        //$sql2="SELECT USER, HOST FROM mysql.user WHERE USER LIKE 'app%' AND user NOT IN ('appkafka','appbi','appdwh_pentaho','appdwh_dstage')";
        //$sql2="SELECT USER, HOST FROM mysql.user WHERE USER LIKE 'dbac%' AND user NOT IN ('appkafka','appbi','appdwh_pentaho','appdwh_dstage')";
        $query="SELECT COLUMN_NAME
                FROM information_schema.columns
                WHERE table_schema='mysql'
                AND TABLE_NAME='user'
                AND COLUMN_NAME='authentication_string'";
        $row_sql_columna = $cnx_replica->prepare($query);
        $row_sql_columna->execute();
        $sql_columna = $row_sql_columna->fetch(PDO::FETCH_ASSOC); 

        // CAMBIAR NOMBRE DE USUARIO A BUSCAR
        $var_nombre_user="%moy%";

        if ($sql_columna['COLUMN_NAME']=='authentication_string') {
            $sql2=" SELECT USER, HOST 
                    FROM mysql.user 
                    WHERE USER NOT LIKE 'mysql%'
                    AND USER  LIKE '".$var_nombre_user."'
                    AND USER NOT IN ('root')
                    AND authentication_string NOT LIKE '%!%'";
        }
        else {
            $sql2="SELECT USER, HOST 
                   FROM mysql.user 
                   WHERE USER NOT IN ('root')
                   AND USER NOT LIKE 'mysql.%'
                   AND USER LIKE '".$var_nombre_user."'
                   AND Password NOT LIKE '%!%'";
        }
        $row_sql_user = $cnx_replica->prepare($sql2);
        $row_sql_user->execute();
        $sql_user = $row_sql_user->fetch(PDO::FETCH_ASSOC);  
        do{

            $var_usuario = $sql_user['USER'];
            $var_host_user = $sql_user['HOST']; 

            $sql3="SHOW GRANTS FOR '".$var_usuario."'@'".$var_host_user."'";
            $row_sql_user_grant = $cnx_replica->prepare($sql3);
            $row_sql_user_grant->execute();
            $sql_user_grant = $row_sql_user_grant->fetch(PDO::FETCH_ASSOC); 
            
            ?>
                <tr>
                    <td><?PHP echo $var_host; ?></td>
                    <td><?PHP echo $var_nombre_bd; ?></td>
                    <td><?PHP echo $var_usuario; ?></td>
                    <td><?PHP echo $var_host_user; ?></td>
                    <td></td>
                    <td></td>
                </tr>

            <?PHP
        }while ($sql_user = $row_sql_user->fetch(PDO::FETCH_ASSOC));
        
    } catch ( PDOException $e ) {
        do {?>
            
                    <tr>
                        <td><?PHP echo $var_host;?></td>
                        <td><?PHP echo $e->getFile(); ?></td>
                        <td><?PHP echo $e->getLine(); ?></td>
                        <td><?PHP echo $e->getMessage(); ?></td>
                        <td><?PHP echo $e->getCode(); ?></td>
                        <td><?PHP echo get_class($e); ?></td>
                    </tr>
		<?PHP } while($e = $e->getPrevious());
    }

}while($row0=$row_bd->fetch(PDO::FETCH_ASSOC))
?>

    </tbody>
</table>

</body>
	
</html>