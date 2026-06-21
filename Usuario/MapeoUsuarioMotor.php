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
       ,      PUERTO
       ,      USER_BD
       ,      PASS_BD
       ,      ID_BD_TIPO
       FROM BD";
$row_bd = $cnx->prepare($sql0);
$row_bd->execute();
$row0=$row_bd->fetch(PDO::FETCH_ASSOC);

do{
    $var_id_bd=$row0['ID_BD'];
    $var_host=$row0['IP'];
    $var_port=$row0['PUERTO'];
    $var_user=TRIM($row0['USER_BD']);
    $var_pass=TRIM($row0['PASS_BD']);
    $database="mysql:port:".$var_port."dbname=mysql;host=".$var_host;
    $username=$var_user;
    $password=$var_pass;

    try {
        $cnx_replica = new PDO( $database, $username, $password );
        $cnx_replica->setAttribute( PDO::ATTR_PERSISTENT, true );
        $cnx_replica->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION );

        $sql2='SELECT @@version VERSION';
        $row_sql_ver = $cnx_replica->prepare($sql2);
        $row_sql_ver->execute();
        $sql_ver = $row_sql_ver->fetch(PDO::FETCH_ASSOC);
        $var_version=$sql_ver['VERSION'];

        $sql="INSERT INTO TAB_TEMP( IP
                                  , VERSION) 
                           VALUES('$var_host'
                                 ,'$var_version')";
        $row_insert = $cnx->prepare($sql);
        $row_insert->execute();

    } catch ( PDOException $e ) {
        do {?>
            
            <table>
                <tbody>
                    <tr>
                        <td><?PHP echo $var_host;?></td>
                        <td><?PHP echo $e->getFile(); ?></td>
                        <td><?PHP echo $e->getLine(); ?></td>
                        <td><?PHP echo $e->getMessage(); ?></td>
                        <td><?PHP echo $e->getCode(); ?></td>
                        <td><?PHP echo get_class($e); ?></td>
                    </tr>
                </tbody>
            </table>
		<?PHP } while($e = $e->getPrevious());
    }

}while($row0=$row_bd->fetch(PDO::FETCH_ASSOC))
?>