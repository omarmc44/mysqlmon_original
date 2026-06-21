<?PHP
require_once "config.php";

try {
	$cnx = new PDO( DB_DSN, DB_USERNAME, DB_PASSWORD );
	$cnx->setAttribute( PDO::ATTR_PERSISTENT, true );
	$cnx->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION );
} catch ( PDOException $e ) {
	die( "Connection failed: " . $e->getMessage() );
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
?>