<?PHP 
require_once("../Cnx/Cnx.php");
require_once('../Definicion/Titulo.php');
require_once('../Definicion/ThemePanel.php');
require_once('../Definicion/Cabecera.php');
require_once('../Definicion/PieJS.php');
require_once('../Definicion/Navbar.php');
require_once('../Definicion/Navside.php');

$var_titulo=insertar;
?>
<div class="modal-header">
	<h5 class="modal-title"><?PHP echo $var_titulo; ?></h5>
	<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
	<form class="form-horizontal" role="form" action="RegistroInsert.php">
		<!-- text input -->
		<div class="form-group mb-3">
			<label class="form-label" for="USUARIO">USUARIO</label>
			<input type="text" class="form-control" id="USUARIO" name="USUARIO" placeholder="NOMBRE DE USUARIO" autocomplete="off" size="15">
		</div>
		<div class="form-group mb-3">
			<label class="form-label" for="PASSWORD">IP</label>
			<input type="password" class="form-control" id="PASSWORD" name="PASSWORD" placeholder="PASSWORD" autocomplete="off" size="15" required>
		</div>
		<div class="form-group mb-3">
			<label class="form-label" for="EMAIL">EMAIL</label>
			<input type="email" class="form-control" id="EMAIL" name="EMAIL" placeholder="EMAIL"  autocomplete="off" size="15">
		</div>
		<div class="form-group mb-3">
			<label class="form-label" for="NOMBRE">NOMBRE</label>
			<input type="text" class="form-control" id="NOMBRE" name="NOMBRE" placeholder="NOMBRE"  autocomplete="off" size="15" required>
		</div> 
		<div class="form-group mb-3">
			<label class="form-label" for="APELLIDO">APELLIDO</label>
			<input type="text" class="form-control" id="APELLIDO" name="APELLIDO" placeholder="APELLIDO"  autocomplete="off" size="15" required>
		</div> 
		<div class="form-group mb-3">
			<label class="form-label" for="ID_TIPO_USUARIO">TIPO BASE DE DATOS</label>
			<select class="form-select" id="ID_TIPO_USUARIO" name="ID_TIPO_USUARIO">
				<?PHP 
					$sql1=" SELECT ID_TIPO_USUARIO
							,	   TIPO_USUARIO
							FROM tipo_usuario
							ORDER BY 1";
					$row_sql1 = $cnx->prepare($sql1);
					$row_sql1->execute();
					$row1 = $row_sql1->fetch(PDO::FETCH_ASSOC);
				?>
				<option></option>
				<?PHP do{?>
					<option value="<?PHP echo $row1['ID_TIPO_USUARIO'] ?>"><?PHP echo $row1['TIPO_USUARIO'] ?></option>
				<?PHP }while($row1 = $row_sql1->fetch(PDO::FETCH_ASSOC))?>
			</select>
		</div>
		<div class="form-group mb-3">
			<label class="form-label" for="ID_ESTADO_USUARIO">ESTADO MONITOREO</label>
			<select class="form-select" id="ID_ESTADO_USUARIO" name="ID_ESTADO_USUARIO">
				<?PHP 
					$sql2=" SELECT ID_ESTADO_USUARIO
							,	   ESTADO_USUARIO
							FROM estado_usuario
							ORDER BY 1";
					$row_sql2 = $cnx->prepare($sql2);
					$row_sql2->execute();
					$row2 = $row_sql2->fetch(PDO::FETCH_ASSOC);
				?>
				<option></option>
				<?PHP do{?>
					<option value="<?PHP echo $row2['ID_ESTADO_USUARIO'] ?>"><?PHP echo $row2['ESTADO_USUARIO'] ?></option>
				<?PHP }while($row2 = $row_sql2->fetch(PDO::FETCH_ASSOC))?>
			</select>
		</div>
		<div class="modal-footer">
			<button type="button" class="btn btn-default" data-bs-dismiss="modal">CERRAR</button>
			<button type="submit" class="btn btn-outline-theme">GUARDAR</button>
		</div>
	</form>
</div>