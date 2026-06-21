<?PHP 
include_once('Cnx/config.php');
include_once('Cnx/Cnx.php');
include_once('Lin/Net/SSH2.php');

include_once('Email/Email2.php');

//$num_rows = count($row);

$sql = "SELECT b.ID_BD
        ,      b.NOMBRE_BD
		,	   r.ID_RUTA
	    ,      b.IP
	    ,      r.MOUNTED
		,	   b.PUERTO
	    ,      b.USER_SO
	    ,      b.PASS_SO
	    ,	   b.USER_BD
	    ,	   b.PASS_BD
	    FROM bd b JOIN ruta r ON b.ID_BD = r.ID_BD
        WHERE b.IP NOT IN ('10.112.28.116','10.112.28.117','10.112.28.118','10.40.3.17')
        AND b.ID_ESTADO_MONITOREO=1";
		//WHERE b.IP IN ('10.45.49.220')";
		//WHERE b.ID_ESTADO_MONITOREO=1";
        //AND b.IP IN ('10.40.20.74')";
		//WHERE b.IP NOT IN ('10.40.3.219')";
$row_sql = $cnx->prepare($sql);
$row_sql->execute();
$row = $row_sql->fetch(PDO::FETCH_ASSOC);
?>


<table border="1" cellspacing="1" cellpadding="1">
<thead>
	<tr>
		<th>IP</th>
		<th>DATO 0</th>
		<th>DATO 1</th>
		<th>DATO 2</th>
		<th>DATO 3</th>
		<th>DATO 4</th>
	</tr>
</thead>
<tbody>


<?PHP
    $sql ="TRUNCATE TABLE mysqlmon.bd_espacio_data";
    $st1 = $cnx->prepare($sql);
    $st1->execute();
do{
	$id_bd=$row['ID_BD'];
	$nombre_bd=$row['NOMBRE_BD'];
	$id_ruta=$row['ID_RUTA'];
	$var_ip=$row['IP'];
	$var_path=$row['MOUNTED'];
	$var_puerto=$row['PUERTO'];
	$username=$row['USER_SO'];
	$password=$row['PASS_SO'];
	$username_bd=TRIM($row['USER_BD']);
	$password_bd=TRIM($row['PASS_BD']);
	$database="mysql:host=".$var_ip.";port=".$var_puerto.";dbname=mysql";

    /* CONEXION A LAS BASES DE DATOS */
    try
    {
        $database;
        $username_bd;
        $password_bd;

        $cnx_replica = new PDO( $database, $username_bd, $password_bd );
        $cnx_replica->setAttribute( PDO::ATTR_PERSISTENT, true );
        $cnx_replica->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION );
        
        $sql_control=" SELECT table_schema AS ESQUEMA
        , 		       TABLE_NAME NOMBRE_TABLA
        ,              IFNULL((DATA_LENGTH+INDEX_LENGTH)/1024/1024,0) AS SIZE_MB 
        ,              IFNULL((DATA_LENGTH+INDEX_LENGTH)/1024/1024/1024,0) AS SIZE_GB 
        FROM information_schema.TABLES
        WHERE table_schema NOT IN ('information_schema','mysql','mysql_innodb_cluster_metadata','performance_schema','sys')";
        $row_sql_control = $cnx_replica->prepare($sql_control);
        $row_sql_control->execute();
        $row_control = $row_sql_control->fetch(PDO::FETCH_ASSOC);
        do{

        $var_esquema=$row_control['ESQUEMA'];
        $var_nombre_tabla=$row_control['NOMBRE_TABLA'];
        $var_size_mb=$row_control['SIZE_MB'];
        $var_size_gb=$row_control['SIZE_GB'];
        
        
            $cadena = "INSERT INTO bd_espacio_data( IP
                                                  , NOMBRE_BD
                                                  , ESQUEMA
                                                  , NOMBRE_TABLA
                                                  , SIZE_MB
                                                  , SIZE_GB
                                                  , FECHA_REGISTRO)
                                           VALUES ( '$var_ip'
                                                  , '$nombre_bd'
                                                  , '$var_esquema'
                                                  , '$var_nombre_tabla'
                                                  , '$var_size_mb'
                                                  , '$var_size_gb'
                                                  , NOW())";
            $st = $cnx->prepare($cadena);
            //RESULTADO DEL INSERT
            //echo "</br>".$cadena." ".$var_ip."</br>";
            $st->execute();// PARA VER EL ARMADO DEL INSERT, COMENTAR ESTA LINEA Y DESCOMENTAR LA LINEA //echo "RESULTADO DEL INSERT </br>"  

        }while($row_control = $row_sql_control->fetch(PDO::FETCH_ASSOC));

    }catch ( PDOException $e ) {
        do {?>
            
                    <tr>
                        <td><?PHP echo $var_ip;?></td>
                        <td><?PHP echo $e->getFile(); ?></td>
                        <td><?PHP echo $e->getLine(); ?></td>
                        <td><?PHP echo $e->getMessage(); ?></td>
                        <td><?PHP echo $e->getCode(); ?></td>
                        <td><?PHP echo get_class($e); ?></td>
                    </tr>
        <?PHP } while($e = $e->getPrevious());
    }

    
    
    //CERRAMOS CONEXION
    //$cnx=null;
}while($row = $row_sql->fetch(PDO::FETCH_ASSOC)); ?>
					</tbody>
				</table>
<?PHP

//CERRAMOS CONEXION
$cnx=null;
?>

<!DOCTYPE html>
<!--REFRESCA LA PANTALLA CADA 300 SEGUNDOS equivale a 5 minutos-->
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
</body>
	
</html>
	
