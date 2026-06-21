<?PHP 
include_once('../Cnx/config.php');
include_once('../Cnx/Cnx.php');
include_once('../Lin/Net/SSH2.php');
include_once('../Math/BigInteger.php');
include_once('../Crypt/Random.php');
include_once('../Crypt/Hash.php');
include_once('../Crypt/Base.php');
include_once('../Crypt/RC4.php');
include_once('../Crypt/Rijndael.php');
include_once('../Crypt/Twofish.php');
include_once('../Crypt/Blowfish.php');
include_once('../Crypt/TripleDES.php');

//include_once('../Email/Email2.php');

//$num_rows = count($row);

$sql = "SELECT date(TIMESTAMP)  FECHA
        ,      COUNT(*) CANTIDAD
        FROM control.vapi_payment_transaction
        GROUP BY 1
        ORDER BY 1 DESC LIMIT 7;";
$row_sql = $cnx->prepare($sql);
$row_sql->execute();
$row = $row_sql->fetch(PDO::FETCH_ASSOC);

$var_lote=$row2['NRO_LOTE'];
?>

<table border="1" cellspacing="1" cellpadding="1">
    <thead>
        <tr>
            <th>FECHA</th>
            <th>CANTIDAD</th>
        </tr>     
    </thead>
    <tbody>
        <?PHP do{?>
            <tr>
                <td><?PHP echo $row['FECHA'] ; ?></td>
                <td><?PHP echo $row['CANTIDAD'] ; ?></td>
            </tr>
        <?PHP }while($row = $row_sql->fetch(PDO::FETCH_ASSOC))?> 
    </tbody>
</table>

<!DOCTYPE html>
<!--REFRESCA LA PANTALLA CADA 300 SEGUNDOS equivale a 5 minutos-->
<meta http-equiv="refresh" content="30">
<meta http-equiv='cache-control' content='no-cache'>
<html>
<!-- <head> Cabecera.php -->
<?PHP //Cabeza1($var_titulo); ?>
<?PHP 
	date_default_timezone_set('America/La_Paz');
	echo "MOTOR MYSQLMON HORA ".date("Y-m-d H:i:s");
	// flush the buffer
	flush();
?>
<!-- Fin <head> Cabecera.php -->

<body>
</body>
	
</html>
	