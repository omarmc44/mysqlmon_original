<?PHP 
require_once("../../Cnx/Cnx.php");
require_once('../../Definicion/Titulo.php');
require_once('../../Definicion/ThemePanel.php');
require_once('../../Definicion/Cabecera.php');
require_once('../../Definicion/PieJS.php');
require_once('../../Definicion/Navbar.php');
require_once('../../Definicion/Navside.php');
require_once('../../Funciones/Encriptado.php');

$var_titulo=actualizar;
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
<div class="modal-header">
	<h5 class="modal-title"><?PHP echo $var_titulo; ?></h5>
	<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
	<form class="form-horizontal" role="form" action="BDDMLUpdate.php" method="POST">
		<input type="hidden"  id="CODIGO" name="CODIGO" value="<?PHP echo $row['ID_BD']; ?>" ></input>
		<!-- text input -->
		<div class="form-group mb-3">
			<label class="form-label" for="NOMBRE_BD">NOMBRE BD</label>
			<input type="text" class="form-control" id="NOMBRE_BD" name="NOMBRE_BD" value="<?PHP echo $row['NOMBRE_BD']; ?>" placeholder="NOMBRE DE BASE DE DATOS" autocomplete="off" minlength="7" maxlength="15" size="15">
		</div>
		<div class="form-group mb-3">
			<label class="form-label" for="IP">IP</label>
			<input type="text" class="form-control" id="IP" name="IP" value="<?PHP echo $row['IP']; ?>" placeholder="XXX.XXX.XXX.XXX" autocomplete="off" minlength="7" maxlength="15" size="15" pattern="^((\d{1,2}|1\d\d|2[0-4]\d|25[0-5])\.){3}(\d{1,2}|1\d\d|2[0-4]\d|25[0-5])$">
		</div>
		<div class="form-group mb-3">
			<label class="form-label" for="IP">PUERTO</label>
			<input type="text" class="form-control" id="PUERTO" name="PUERTO" placeholder="PUERTO" value="<?PHP echo $row['PUERTO']; ?>" autocomplete="off" maxlength="6" size="15" required>
		</div>
		<div class="form-group mb-3">
			<label class="form-label" for="USER_SO">USUARIO SISTEMA OPERATIVO</label>
			<input type="text" class="form-control" id="USER_SO" name="USER_SO" value="<?PHP echo $row['USER_SO']; ?>" placeholder="USUARIO S.O." autocomplete="off">
		</div>
		<div class="form-group mb-3">
			<label class="form-label" for="PASS_SO">PASSWORD SISTEMA OPERATIVO</label>
			<input type="password" class="form-control" id="PASS_SO" name="PASS_SO" value="<?PHP echo decrypt($row['PASSWORD_SO']); ?>"placeholder="PASSWORD S.O." autocomplete="off" >
		</div>
		<hr class="my-4">
		<div class="form-group mb-3">
			<label class="form-label" for="USER_SO">USUARIO BASE DE DATOS</label>
			<input type="text" class="form-control" id="USER_BD" name="USER_BD" value="<?PHP echo $row['USER_BD']; ?>" placeholder="USUARIO BASE DE DATOS" autocomplete="off" >
		</div>
		<div class="form-group mb-3">
			<label class="form-label" for="PASS_SO">PASSWORD BASE DE DATOS</label>
			<input type="password" class="form-control" id="PASS_BD" name="PASS_BD" value="<?PHP echo decrypt($row['PASSWORD_BD']); ?>" placeholder="PASSWORD BASE DE DATOS" autocomplete="off" >
		</div>
		<div class="form-group mb-3">
			<label class="form-label" for="PATH">PATH</label>
			<input type="text" class="form-control" id="PATH" name="PATH" placeholder="PATH" value="<?PHP echo $row['CADENA']; ?>" autocomplete="off">
		</div>
		<div class="form-group mb-3">
			<label class="form-label" for="PATH">TIPO BASE DE DATOS</label>
			<select class="form-select" id="ID_BD_TIPO" name="ID_BD_TIPO">
				<?PHP 
					$sql1=" SELECT ID_BD_TIPO
							,	   BD_TIPO
							FROM BD_TIPO
							ORDER BY 1";
					$row_sql1 = $cnx->prepare($sql1);
					$row_sql1->execute();
					$row1 = $row_sql1->fetch(PDO::FETCH_ASSOC);
				?>
				<option value="<?PHP echo $row['ID_BD_TIPO'] ?>"><?PHP echo $row['BD_TIPO'] ?></option>
				<?PHP do{?>
					<option value="<?PHP echo $row1['ID_BD_TIPO'] ?>"><?PHP echo $row1['BD_TIPO'] ?></option>
				<?PHP }while($row1 = $row_sql1->fetch(PDO::FETCH_ASSOC))?>
			</select>
		</div>
		<div class="form-group mb-3">
			<label class="form-label" for="PATH">ESTADO MONITOREO</label>
			<select class="form-select" id="ID_ESTADO_MONITOREO" name="ID_ESTADO_MONITOREO">
				<?PHP 
					$sql2=" SELECT ID_ESTADO_MONITOREO
							,	   ESTADO_MONITOREO
							FROM ESTADO_MONITOREO
							ORDER BY 1";
					$row_sql2 = $cnx->prepare($sql2);
					$row_sql2->execute();
					$row2 = $row_sql2->fetch(PDO::FETCH_ASSOC);
				?>
				<option value="<?PHP echo $row['ID_ESTADO_MONITOREO'] ?>"><?PHP echo $row['ESTADO_MONITOREO'] ?></option>
				<?PHP do{?>
					<option value="<?PHP echo $row2['ID_ESTADO_MONITOREO'] ?>"><?PHP echo $row2['ESTADO_MONITOREO'] ?></option>
				<?PHP }while($row2 = $row_sql2->fetch(PDO::FETCH_ASSOC))?>
			</select>
		</div>
		<div class="modal-footer">
			<button type="button" class="btn btn-default" data-bs-dismiss="modal">CERRAR</button>
			<button type="submit" class="btn btn-outline-theme">GUARDAR</button>
		</div>
	</form>
</div>
