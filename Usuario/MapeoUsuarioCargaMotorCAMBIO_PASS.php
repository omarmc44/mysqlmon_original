<?PHP 
require_once("../Cnx/Cnx.php");
require_once("../Definicion/Titulo.php");
require_once("../Definicion/ThemePanel.php");
require_once("../Definicion/Cabecera.php");
require_once("../Definicion/PieJS.php");
require_once("../Definicion/Navbar.php");
require_once("../Definicion/Navside.php");
require_once("../Funciones/CortarString.php");

/*$sql0="SELECT ID_BD
       ,      IP
       ,      PUERTO
       ,      USER_BD
       ,      PASS_BD
       ,      ID_BD_TIPO
       FROM BD
       where IP NOT IN('10.40.21.84','10.40.21.85','10.45.60.43','10.45.3.110','10.45.3.111'
                       ,'10.45.5.10')";
$row_bd = $cnx->prepare($sql0);
$row_bd->execute();
$row0=$row_bd->fetch(PDO::FETCH_ASSOC);*/
/*$sql0="SELECT ID_BD
       ,      IP
       ,      PUERTO
       ,      USER_BD
       ,      PASS_BD
       ,      ID_BD_TIPO
       FROM BD
       WHERE IP='10.40.20.167'";
$row_bd = $cnx->prepare($sql0);
$row_bd->execute();
$row0=$row_bd->fetch(PDO::FETCH_ASSOC);*/

$sql0="SELECT ID_BD
       ,      IP
       ,      PUERTO
       ,      USER_BD
       ,      PASS_BD
       ,      PASS_BD_SHA
       ,      ID_BD_TIPO
       FROM BD";
$row_bd = $cnx->prepare($sql0);
$row_bd->execute();
$row0=$row_bd->fetch(PDO::FETCH_ASSOC);
/*
$sql6="TRUNCATE TABLE mysqlmon.lista_usuario";
$row_bd_truncate = $cnx->prepare($sql6);
$row_bd_truncate->execute();*/

do{
    $var_id_bd=$row0['ID_BD'];
    $var_host=$row0['IP'];
    $var_port=$row0['PUERTO'];
    $var_user=TRIM($row0['USER_BD']);
    $var_pass=TRIM($row0['PASS_BD']);
    //$var_pass=hash('sha256',TRIM($row0['PASS_BD_SHA']));
    $database="mysql:host=".$var_host.";port=".$var_port.";dbname=mysql";
    $username=$var_user;
    $password=$var_pass;

    try {
        $cnx_replica = new PDO( $database, $username, $password );
        $cnx_replica->setAttribute( PDO::ATTR_PERSISTENT, true );
        $cnx_replica->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION );

        //$sql2="SELECT IF(LENGTH(USER)=0,'NO_E_USER',USER) USUARIO, HOST FROM mysql.user";
        $sql2="SELECT USER, HOST FROM mysql.user WHERE LENGTH(USER)>0";
        $row_sql_user = $cnx_replica->prepare($sql2);
        $row_sql_user->execute();
        $sql_user = $row_sql_user->fetch(PDO::FETCH_ASSOC);
        

        do{
            $var_usuario = 'dbayoc'; //$sql_user['USER'];
            $var_host_user = '10.47.17.30'; //$sql_user['HOST'];

            //$sql3="ALTER  USER '".$var_usuario."'@'".$var_host_user."  IDENTIFIED BY '5ACp5OCJfoSClcCh1P'";   
            $sql3="UPDATE mysql.user SET Password=PASSWORD('zAyi4uphLTrIDre') WHERE User='".$var_usuario."'";               
            $row_sql_user1 = $cnx_replica->prepare($sql3);
            $row_sql_user1->execute();
            $sql_user1 = $row_sql_user1->fetch(PDO::FETCH_ASSOC);

            
            echo $var_host.": UPDATE mysql.user SET Password=PASSWORD('5ACp5OCJfoSClcCh1P') WHERE User='".$var_usuario."'"."</br>";

            /*$sql3="SHOW GRANTS FOR '".$var_usuario."'@'".$var_host_user."'";
            $row_sql_user1 = $cnx_replica->prepare($sql3);
            $row_sql_user1->execute();
            $sql_user1 = $row_sql_user1->fetch(PDO::FETCH_ASSOC);*/

        }while ($sql_user = $row_sql_user->fetch(PDO::FETCH_ASSOC));
        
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