<?PHP 
require_once("../../Cnx/Cnx.php");
require_once('../../Definicion/Titulo.php');
require_once('../../Definicion/ThemePanel.php');
require_once('../../Definicion/Cabecera.php');
require_once('../../Definicion/PieJS.php');
require_once('../../Definicion/Navbar.php');
require_once('../../Definicion/Navside.php');

$var_titulo=insertar;
?>
<div class="modal-header">
	<h5 class="modal-title"><?PHP echo $var_titulo; ?></h5>
	<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
	<form class="form-horizontal" role="form" action="BDDMLInsert.php">
		<!-- text input -->
		<div class="form-group mb-3">
			<label class="form-label" for="NOMBRE_BD">NOMBRE BD</label>
			<input type="text" class="form-control" id="NOMBRE_BD" name="NOMBRE_BD" placeholder="NOMBRE DE BASE DE DATOS" autocomplete="off" size="15">
		</div>
		<div class="form-group mb-3">
			<label class="form-label" for="IP">IP</label>
			<input type="text" class="form-control" id="IP" name="IP" placeholder="XXX.XXX.XXX.XXX" autocomplete="off" minlength="7" maxlength="15" size="15" pattern="^((\d{1,2}|1\d\d|2[0-4]\d|25[0-5])\.){3}(\d{1,2}|1\d\d|2[0-4]\d|25[0-5])$" required>
		</div>
		<div class="form-group mb-3">
			<label class="form-label" for="IP">PUERTO</label>
			<input type="text" class="form-control" id="PUERTO" name="PUERTO" placeholder="PUERTO"  autocomplete="off" maxlength="6" size="15" required>
		</div>
		<div class="form-group mb-3">
			<label class="form-label" for="USER_SO">USUARIO SISTEMA OPERATIVO</label>
			<input type="text" class="form-control" id="USER_SO" name="USER_SO" placeholder="USUARIO SISTEMA OPERATIVO" autocomplete="off"required>
		</div>
		<div class="form-group mb-3">
			<label class="form-label" for="PASS_SO">PASSWORD SISTEMA OPERATIVO</label>
			<input type="password" class="form-control" id="PASS_SO" name="PASS_SO" placeholder="PASSWORD SISTEMA OPERATIVO" autocomplete="off" required>
		</div>
		<hr class="my-4">
		<div class="form-group mb-3">
			<label class="form-label" for="USER_BD">USUARIO BASE DE DATOS</label>
			<input type="text" class="form-control" id="USER_BD" name="USER_BD" placeholder="USUARIO BASE DE DATOS" autocomplete="off"required>
		</div>
		<div class="form-group mb-3">
			<label class="form-label" for="PASS_BD">PASSWORD BASE DE DATOS</label>
			<input type="password" class="form-control" id="PASS_BD" name="PASS_BD" placeholder="PASSWORD BASE DE DATOS" autocomplete="off" required>
		</div>
		<div class="form-group mb-3">
			<label class="form-label" for="PATH">PATH</label>
			<input type="text" class="form-control" id="PATH" name="PATH" placeholder="PATH" autocomplete="off"required>
		</div>
		<div class="form-group mb-3">
			<label class="form-label" for="ID_BD_TIPO">TIPO BASE DE DATOS</label>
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
				<option></option>
				<?PHP do{?>
					<option value="<?PHP echo $row1['ID_BD_TIPO'] ?>"><?PHP echo $row1['BD_TIPO'] ?></option>
				<?PHP }while($row1 = $row_sql1->fetch(PDO::FETCH_ASSOC))?>
			</select>
		</div>
		<div class="form-group mb-3">
			<label class="form-label" for="ID_ESTADO_MONITOREO">ESTADO MONITOREO</label>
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
				<option></option>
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