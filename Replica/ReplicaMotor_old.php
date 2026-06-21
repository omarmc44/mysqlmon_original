<?PHP 
require_once("../Cnx/Cnx.php");
require_once("../Definicion/Titulo.php");
require_once("../Definicion/ThemePanel.php");
require_once("../Definicion/Cabecera.php");
require_once("../Definicion/PieJS.php");
require_once("../Definicion/Navbar.php");
require_once("../Definicion/Navside.php");

$sql0="SELECT ID_BD
       ,      IP
       ,      USER_BD
       ,      PASS_BD
       ,      ID_BD_TIPO
       FROM BD
       WHERE ID_BD_TIPO=1";
$row_bd = $cnx->prepare($sql0);
$row_bd->execute();
$row0=$row_bd->fetch(PDO::FETCH_ASSOC);

do{
    $var_id_bd=$row0['ID_BD'];
    $var_host=$row0['IP'];
    $var_user=$row0['USER_BD'];
    $var_pass=$row0['PASS_BD'];
    $database="mysql:dbname=mysql;host=".$var_host;
    $username=$var_user;
    $password=$var_pass;

    try {
        $cnx_replica = new PDO( $database, $username, $password );
        $cnx_replica->setAttribute( PDO::ATTR_PERSISTENT, true );
        $cnx_replica->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION );
    } catch ( PDOException $e ) {
        die( "Connection failed: " . $e->getMessage() );
    }

    $sql="SELECT SERVICE_STATE Slave_SQL_Running
        FROM performance_schema.replication_applier_status";
    $row_slave_io = $cnx_replica->prepare($sql);
    $row_slave_io->execute();
    $slave_io = $row_slave_io->fetch(PDO::FETCH_ASSOC);

    $var_slave_sql_running = $slave_io['Slave_SQL_Running'];

    $sql2="SELECT SERVICE_STATE	
            ,	  LAST_ERROR_NUMBER	Last_SQL_Errno
            ,	  LAST_ERROR_MESSAGE	Last_SQL_Error
            ,	  LAST_ERROR_TIMESTAMP Last_SQL_Error_Timestamp
            FROM performance_schema.replication_applier_status_by_coordinator";
    $row_slave_sql_cor = $cnx_replica->prepare($sql2);
    $row_slave_sql_cor->execute();
    $slave_sql_cor = $row_slave_sql_cor->fetch(PDO::FETCH_ASSOC);

    $var_service_state = $slave_sql_cor['SERVICE_STATE'];
    $var_last_sql_errno = $slave_sql_cor['Last_SQL_Errno'];
    $var_last_sql_error = $slave_sql_cor['Last_SQL_Error'];
    $var_last_sql_error_timestamp = $slave_sql_cor['Last_SQL_Error_Timestamp'];

    $sql3="SELECT SERVICE_STATE Slave_IO_Running
            ,      LAST_ERROR_NUMBER Last_IO_Errno
            ,      LAST_ERROR_MESSAGE Last_IO_Error
            ,      LAST_ERROR_TIMESTAMP Last_IO_Error_Timestamp
            FROM performance_schema.replication_connection_status";
    $row_slave_sql = $cnx_replica->prepare($sql3);
    $row_slave_sql->execute();
    $slave_sql = $row_slave_sql->fetch(PDO::FETCH_ASSOC);

    $var_slave_io_running = $slave_sql['Slave_IO_Running'];
    $var_salve_io_errno = $slave_sql['Last_IO_Errno'];
    $var_salve_io_error = $slave_sql['Last_IO_Error'];
    $var_salve_io_error_timestamp = $slave_sql['Last_IO_Error_Timestamp'];

    $sql4="INSERT INTO replica ( FECHA_REGISTRO
                               , SLAVE_SQL_RUNNING
                               , SERVICE_STATE
                               , LAST_SQL_ERRNO
                               , LAST_SQL_ERROR
                               , LAST_SQL_ERROR_TIMESTAMP
                               , SLAVE_IO_RUNNING
                               , LAST_IO_ERRNO
                               , LAST_IO_ERROR
                               , LAST_IO_ERROR_TIMESTAMP
                               , ID_BD)
                            VALUES ( NOW()
                                , '$var_slave_sql_running'
                                , '$var_service_state'
                                , '$var_last_sql_errno'
                                , '$var_last_sql_error'
                                , '$var_last_sql_error_timestamp'
                                , '$var_slave_io_running'
                                , '$var_salve_io_errno'
                                , '$var_salve_io_error'
                                , '$var_salve_io_error_timestamp'
                                , '$var_id_bd')";
    $row_insert = $cnx->prepare($sql4);
    $row_insert->execute();

}while($row0=$row_bd->fetch(PDO::FETCH_ASSOC))
?>