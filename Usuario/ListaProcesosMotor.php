<?PHP 
require_once("../Cnx/Cnx.php");
require_once("../Definicion/Titulo.php");
require_once("../Definicion/ThemePanel.php");
require_once("../Definicion/Cabecera.php");
require_once("../Definicion/PieJS.php");
require_once("../Definicion/Navbar.php");
require_once("../Definicion/Navside.php");
require_once("../Funciones/CortarString.php");

$sql0="SELECT ID_BD
       ,      IP
       ,      PUERTO
       ,      USER_BD
       ,      PASS_BD
       ,      ID_BD_TIPO
       FROM BD
       where IP IN('10.40.20.166','10.40.20.167','10.45.49.220','10.45.49.223','10.45.49.240','10.45.49.100')";
$row_bd = $cnx->prepare($sql0);
$row_bd->execute();
$row0=$row_bd->fetch(PDO::FETCH_ASSOC);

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

/*$sql0="SELECT ID_BD
       ,      IP
       ,      PUERTO
       ,      USER_BD
       ,      PASS_BD
       ,      ID_BD_TIPO
       FROM BD";
$row_bd = $cnx->prepare($sql0);
$row_bd->execute();
$row0=$row_bd->fetch(PDO::FETCH_ASSOC);*/
?>
        
        <table border="1" cellspacing="1" cellpadding="1">
                <thead>
                    <tr>
                        <th>IP BD</th>
                        <th>USUARIO</th>
                        <th>HOST USUARIO</th>
                        <th>GRANTS</th>
                    </tr>
                </thead>
<?PHP
do{
    $var_id_bd=$row0['ID_BD'];
    $var_host=$row0['IP'];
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
        $sql2="SELECT USER, HOST FROM mysql.user WHERE LENGTH(USER)>0";
        $row_sql_user = $cnx_replica->prepare($sql2);
        $row_sql_user->execute();
        $sql_user = $row_sql_user->fetch(PDO::FETCH_ASSOC); 
        do{
            $var_usuario = $sql_user['USER'];
            $var_host_user = $sql_user['HOST'];

             $sql3="SHOW GRANTS FOR '".$var_usuario."'@'".$var_host_user."'";
            $row_sql_user1 = $cnx_replica->prepare($sql3);
            $row_sql_user1->execute();
            $sql_user1 = $row_sql_user1->fetch(PDO::FETCH_ASSOC);
            
            do{
                //echo '<pre>'; print_r($sql_user1); echo '</pre>';
                $string = implode(" ",$sql_user1);
                //print_r ($string);
                /*$sql4="INSERT INTO usuario_permiso( SERVER
                                                  , USER
                                                  , HOST
                                                  , GRANTS)
                                           VALUES ( '$var_host'
                                                  , '$var_x'
                                                  , '$var_y'
                                                  , '$string')";
                $row_bd_insert = $cnx->prepare($sql4);
                $row_bd_insert->execute();*/
                
                //$cadena ="INSERT INTO usuario_permiso( SERVER, USER, HOST, GRANTS)VALUES (";

                //echo $var_host."','".$var_x."','".$var_y."','".$string."');</br>";
               
				//AUXILIAR
                //echo $var_host."|".$var_usuario."|".$var_host_user."|".$string."</br>"; ?>

                
                    <tbody>
                        <tr>
                            <td><?PHP echo $var_host; ?></td>
                            <td><?PHP echo $var_usuario; ?></td>
                            <td><?PHP echo $var_host_user; ?></td>
                            <td><?PHP echo $string; ?></td>
                        </tr>
                    </tbody>

                <?PHP
                //EL MAS COMPLETO
				//echo $var_host."|".$var_usuario."|".$var_host_user."|".str_replace(', ','|',before('TO',str_replace(' ON ','|',$string)))."</br>";
                //BUENO PARA PRESENTAICION O EXPORACION SIN MUCHO ESPACIO
				//echo $var_host."|".$var_usuario."|".$var_host_user."|".before('TO',$string)."</br>";
               
                /* echo $cadena."'".$var_host."','".$var_x."','".$var_y."','".before('TO',$string)."');</br>";
                $row_bd_insert = $cnx->prepare($cadena);
                $row_bd_insert->execute();*/
            }while ($sql_user1 = $row_sql_user1->fetch(PDO::FETCH_ASSOC));

        }while ($sql_user = $row_sql_user->fetch(PDO::FETCH_ASSOC));
        
    } catch ( PDOException $e ) {
        do {?>
                <tbody>
                    <tr>
                        <td><?PHP echo $var_host;?></td>
                        <td></td>
                        <td></td>
                        <td><?PHP echo $e->getFile()." ".get_class($e)." ".$e->getLine()." ".$e->getMessage()." ".$e->getCode() ?></td>
                    </tr>
                </tbody>
		<?PHP } while($e = $e->getPrevious());
    }

}while($row0=$row_bd->fetch(PDO::FETCH_ASSOC))
?>

                </table>  