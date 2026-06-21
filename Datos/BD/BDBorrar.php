<?PHP 
require_once("../../Cnx/Cnx.php");
require_once('../../Definicion/Titulo.php');
require_once('../../Definicion/ThemePanel.php');
require_once('../../Definicion/Cabecera.php');
require_once('../../Definicion/PieJS.php');
require_once('../../Definicion/Navbar.php');
require_once('../../Definicion/Navside.php');
require_once('../../Funciones/Encriptado.php');

$var_titulo=borrar;
$codigo=$_REQUEST['CODIGO'];

$sql = "SELECT b.ID_BD
		,	   b.IP
		, 	   b.NOMBRE_BD
		, 	   b.USER_SO
		, 	   b.PASS_SO
		,      b.USER_BD
		, 	   b.PASS_BD
		, 	   b.PUERTO
		, 	   b.CADENA
		, 	   b.ID_BD_TIPO
		, 	   b.ID_ESTADO_MONITOREO
		, 	   b.PASSWORD_SO
		, 	   b.PASSWORD_BD
		,      t.BD_TIPO
		,      e.ESTADO_MONITOREO
		FROM bd b JOIN bd_tipo t ON b.ID_BD_TIPO = t.ID_BD_TIPO
		          JOIN estado_monitoreo e ON b.ID_ESTADO_MONITOREO = e.ID_ESTADO_MONITOREO
		WHERE b.ID_BD='$codigo'";
$row_espacio = $cnx->prepare($sql);
$row_espacio->execute();
$row = $row_espacio->fetch(PDO::FETCH_ASSOC);

?>
<div class="modal-header" bg-theme border-theme bg-opacity-25 mb-3>
	<h5 class="modal-title"><?PHP echo $var_titulo; ?></h5>
	<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
	<form class="form-horizontal" role="form" action="BDDMLDelete.php" method="POST">
        <input type="hidden" name="CODIGO" value="<?PHP echo $codigo; ?>" />
            <div class="modal-body">
            <p class="alert alert-danger">ESTA SEGURO QUE QUIERE BORRAR ESTE REGISTRO?</p>
        </div>
        <div class="modal-footer">
            <button class="btn  btn-danger" id="submit">BORRAR</button>
            <a href="BDTabla.php" class="btn btn-default" data-dismiss="modal" onclick="history.go(0)">CERRAR</a>
        </div>
	</form>
</div>
