<?PHP 
require_once("../../Cnx/Cnx.php");
require_once('../../Definicion/Titulo.php');
require_once('../../Definicion/ThemePanel.php');
require_once('../../Definicion/Cabecera.php');
require_once('../../Definicion/PieJS.php');
require_once('../../Definicion/Navbar.php');
require_once('../../Definicion/Navside.php');

session_start();
$var_username=$_SESSION['SES_USERNAME'];
$var_password=$_SESSION['SES_PASSWORD'] ;
$var_tipo=$_SESSION['SES_TIPO'];
$var_nombre=$_SESSION['SES_NOMBRE'];

if(!isset($var_username) && !isset($var_password) )
{
    header("Location: ../");
}
else
{


$var_titulo_barra=titulo_barra;
$var_titulo_sistema=titulo_sistema;
$sql = "SELECT b.ID_BD
		,      b.IP
		,      b.PUERTO
		,      b.NOMBRE_BD
		,	   b.USER_SO
		,	   b.PASS_SO
		,      t.BD_TIPO
		,      e.ESTADO_MONITOREO
		FROM bd b JOIN bd_tipo t ON b.ID_BD_TIPO = t.ID_BD_TIPO
		          JOIN estado_monitoreo e ON b.ID_ESTADO_MONITOREO = e.ID_ESTADO_MONITOREO
		ORDER BY 1";
$row_espacio = $cnx->prepare($sql);
$row_espacio->execute();
$row = $row_espacio->fetch(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<!-- <head> Cabecera.php -->
<?PHP Cabeza2($var_titulo);  ?>
<!-- Fin <head> Cabecera.php --> 
<body>
	<!-- BEGIN #app -->
	<div id="app" class="app">
		<!-- BEGIN #header -->
			<?PHP barra2($var_titulo_barra,$var_titulo_sistema,$var_nombre); ?>
		<!-- END #header -->
		
		<!-- BEGIN #sidebar -->
		<?PHP menu2(); ?>
		<!-- END #sidebar -->
			
		<!-- BEGIN mobile-sidebar-backdrop -->
		<button class="app-sidebar-mobile-backdrop" data-toggle-target=".app" data-toggle-class="app-sidebar-mobile-toggled"></button>
		<!-- END mobile-sidebar-backdrop -->
		
		<!-- BEGIN #content -->
		<div id="content" class="app-content">
			<!--<ul class="breadcrumb">
				<li class="breadcrumb-item"><a href="#">BREADCRUMB</a></li>
				<li class="breadcrumb-item active">HOME PAGE</li>
			</ul>-->
			
			<h1 class="page-header">REGISTRO</h1>
			<!-- Start build your page here -->
			<hr class="mb-4" />
			<!-- html -->
			
			<!-- modal-lg -->
			<button type="button" class="btn btn-theme btn-sm" data-bs-toggle="modal" data-bs-target="#modalInsert">REGISTAR IP</button>
			<div class="modal fade" id="modalInsert">
				<div class="modal-dialog modal-lg">
					<div class="modal-content">
                    	<?PHP require_once('BDForm.php');?>
					</div>
				</div>
			</div>
			
			<hr class="mb-4" />
			
			<div class="table-responsive">
				<table id="datatableDefault" class="table text-nowrap w-100 table-striped table-bordered table-hover dataTables-example">
						<thead>
							<tr>
								<th>IP</th>
								<th>PUERTO</th>
								<th>NOMBRE BD</th>
								<th>TIPO BD</th>
								<th>BD MONITOREADA</th>
								<th>ACCIONES</th>
							</tr>     
						</thead>
						<tbody>
							<?PHP do{?>
								<tr>
									<td><?PHP echo $row['IP'] ; ?></td>
									<td><?PHP echo $row['PUERTO'] ; ?></td>
									<td><?PHP echo $row['NOMBRE_BD'] ; ?></td>
									<td><?PHP echo $row['BD_TIPO'] ; ?></td>
									<td><?PHP echo $row['ESTADO_MONITOREO'] ; ?></td>
									<td>
										<!-- AQUÍ EL CAMBIO: data-bs-toggle y data-idbd -->
										<a href="#" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#UPDATE" data-idbd="<?php echo $row['ID_BD']; ?>">EDITAR</a>
										<a href="#" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#DELETE" data-idbd="<?php echo $row['ID_BD']; ?>">BORRAR</a>
									</td>
								</tr>
							<?PHP }while($row = $row_espacio->fetch(PDO::FETCH_ASSOC))?> 
						</tbody>
						
						<!-- Definición del Modal (AQUÍ TAMBIÉN HAY CAMBIOS) -->
						<div class="modal fade" id="UPDATE" tabindex="-1" aria-labelledby="updateModalLabel" aria-hidden="true">
							<div class="modal-dialog modal-lg"> <!-- Cambiado a modal-lg para más espacio -->
								<div class="modal-content">
									<!-- El contenido se cargará aquí por AJAX -->
									<div class="modal-body text-center py-5">
										<p>Cargando datos...</p>
										<div class="spinner-border text-primary" role="status">
										<span class="visually-hidden">Loading...</span>
										</div>
									</div>
								</div>
							</div>
						</div>	
						<div class="modal fade" id="DELETE" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
							<div class="modal-dialog modal-lg"> <!-- Cambiado a modal-lg para más espacio -->
								<div class="modal-content">
									<!-- El contenido se cargará aquí por AJAX -->
									<div class="modal-body text-center py-5">
										<p>Cargando datos...</p>
										<div class="spinner-border text-primary" role="status">
										<span class="visually-hidden">Loading...</span>
										</div>
									</div>
								</div>
							</div>
						</div>	
				</table>
			</div>
		</div>
		<!-- END #content -->
		
		<!-- BEGIN btn-scroll-top -->
		<a href="#" data-toggle="scroll-to-top" class="btn-scroll-top fade"><i class="fa fa-arrow-up"></i></a>
		<!-- END btn-scroll-top -->
		<!-- BEGIN theme-panel -->
		<?PHP //ThemePanel2(); ?>
		<!-- END theme-panel -->
	</div>
	<!-- END #app -->
	<!-- INICIO PieJS.php -->
	<?PHP PieJS2();  ?>
	<script>
	document.addEventListener('DOMContentLoaded', function() {
    var updateModal = document.getElementById('UPDATE');
    var deleteModal = document.getElementById('DELETE');
    if (updateModal) {
        updateModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget; // Botón que activó el modal
            var idbd = button.getAttribute('data-idbd'); // Obtiene el ID del atributo data-idbd

            var modalContent = this.querySelector('.modal-content'); // Contenedor donde va el contenido

            // Muestra un mensaje de carga mientras se recuperan los datos
            modalContent.innerHTML = `
                <div class="modal-body text-center py-5">
                    <p>Cargando datos...</p>
                    <div class="spinner-border text-primary" role="status">
                      <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            `;

            // Realiza la petición AJAX para obtener el contenido del formulario
            fetch('BDActualizar.php?CODIGO=' + idbd)
                .then(response => {
                    if (!response.ok) {
                        // Si la respuesta no es OK (ej. 404, 500), lanza un error
                        return response.text().then(text => { throw new Error(text) });
                    }
                    return response.text();
                })
                .then(html => {
                    // Inserta el HTML recibido dentro del .modal-content
                    modalContent.innerHTML = html;
                })
                .catch(error => {
                    // Muestra un mensaje de error si la petición falla
                    console.error('Error al cargar el contenido del modal:', error);
                    modalContent.innerHTML = `
                        <div class="modal-header">
                            <h5 class="modal-title">Error de Carga</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>No se pudo cargar el formulario. Inténtelo de nuevo. Detalles: ${error.message}</p>
                        </div>
                    `;
                });
        });

        // Opcional: limpiar el contenido del modal cuando se cierra
        // para asegurar que siempre se cargue de nuevo y no se quede el último contenido.
        updateModal.addEventListener('hidden.bs.modal', function () {
            var modalContent = this.querySelector('.modal-content');
            modalContent.innerHTML = `
                <div class="modal-body text-center py-5">
                    <p>Cargando datos...</p>
                    <div class="spinner-border text-primary" role="status">
                      <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            `;
        });
    }

	if (deleteModal) {
		deleteModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget; // Botón que activó el modal
            var idbd = button.getAttribute('data-idbd'); // Obtiene el ID del atributo data-idbd

            var modalContent = this.querySelector('.modal-content'); // Contenedor donde va el contenido

            // Muestra un mensaje de carga mientras se recuperan los datos
            modalContent.innerHTML = `
                <div class="modal-body text-center py-5">
                    <p>Cargando datos...</p>
                    <div class="spinner-border text-primary" role="status">
                      <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            `;

            // Realiza la petición AJAX para obtener el contenido del formulario
            fetch('BDBorrar.php?CODIGO=' + idbd)
                .then(response => {
                    if (!response.ok) {
                        // Si la respuesta no es OK (ej. 404, 500), lanza un error
                        return response.text().then(text => { throw new Error(text) });
                    }
                    return response.text();
                })
                .then(html => {
                    // Inserta el HTML recibido dentro del .modal-content
                    modalContent.innerHTML = html;
                })
                .catch(error => {
                    // Muestra un mensaje de error si la petición falla
                    console.error('Error al cargar el contenido del modal:', error);
                    modalContent.innerHTML = `
                        <div class="modal-header">
                            <h5 class="modal-title">Error de Carga</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>No se pudo cargar el formulario. Inténtelo de nuevo. Detalles: ${error.message}</p>
                        </div>
                    `;
                });
        });

        // Opcional: limpiar el contenido del modal cuando se cierra
        // para asegurar que siempre se cargue de nuevo y no se quede el último contenido.
        deleteModal.addEventListener('hidden.bs.modal', function () {
            var modalContent = this.querySelector('.modal-content');
            modalContent.innerHTML = `
                <div class="modal-body text-center py-5">
                    <p>Cargando datos...</p>
                    <div class="spinner-border text-primary" role="status">
                      <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            `;
        });
    }
});

	</script>
	<!-- FIN PieJS.php --> 
</body>
</html>

<?PHP } ?>