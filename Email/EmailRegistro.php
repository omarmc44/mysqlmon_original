<?PHP 
require_once("../Cnx/Cnx.php");
require_once("../Definicion/Titulo.php");
require_once("../Definicion/ThemePanel.php");
require_once("../Definicion/Cabecera.php");
require_once("../Definicion/PieJS.php");
require_once("../Definicion/Navbar.php");
require_once("../Definicion/Navside.php");

$var_titulo_barra=titulo_barra;
$var_titulo_sistema=titulo_sistema;

?>
<!DOCTYPE html>
<html lang="en">
<!-- <head> Cabecera.php -->
<?PHP Cabeza1($var_titulo);  ?>
<!-- Fin <head> Cabecera.php --> 
<body>
	<!-- BEGIN #app -->
	<div id="app" class="app">
		<!-- BEGIN #header -->
			<?PHP barra1($var_titulo_barra,$var_titulo_sistema); ?>
		<!-- END #header -->
		
		<!-- BEGIN #sidebar -->
		<?PHP menu1(); ?>
		<!-- END #sidebar -->
			
		<!-- BEGIN mobile-sidebar-backdrop -->
		<button class="app-sidebar-mobile-backdrop" data-toggle-target=".app" data-toggle-class="app-sidebar-mobile-toggled"></button>
		<!-- END mobile-sidebar-backdrop -->
		
		<!-- BEGIN #content -->


		<div id="content" class="app-content p-3">

			<div class="card h-100">

			<div class="mailbox">

				<div class="mailbox-toolbar">
					<div class="mailbox-toolbar-item"><span class="mailbox-toolbar-text">New Message</span></div>
					<div class="mailbox-toolbar-item"><a href="#" class="mailbox-toolbar-link active">Send</a></div>
					<div class="mailbox-toolbar-item"><a href="#" class="mailbox-toolbar-link">Attachment</a></div>
					<div class="mailbox-toolbar-item"><a href="email_inbox.html" class="mailbox-toolbar-link">Discard</a></div>
					<div class="mailbox-toolbar-item dropdown">
						<a href="#" class="mailbox-toolbar-link" data-bs-toggle="dropdown"><i class="fa fa-ellipsis-h"></i></a>
						<div class="dropdown-menu ms-n1">
							<a href="#" class="dropdown-item">Save draft</a>
							<a href="#" class="dropdown-item">Show From</a>
							<a href="#" class="dropdown-item">Check names</a>
							<a href="#" class="dropdown-item">Set importance</a>
							<a href="#" class="dropdown-item">Switch to plain text</a>
							<a href="#" class="dropdown-item">Check for accessibility issues</a>
						</div>
					</div>
					<div class="mailbox-toolbar-item ms-auto"><a href="#" class="mailbox-toolbar-link"><i class="fa fa-redo fa-fw fs-12px me-1"></i> Undo</a></div>
					<div class="mailbox-toolbar-item"><a href="email_inbox.html" class="mailbox-toolbar-link"><i class="fa fa-times fa-fw"></i> Cancel</a></div>
				</div>


				<div class="mailbox-body">
					<div class="mailbox-content">

						<div data-scrollbar="true" data-height="100%">
							<div class="mailbox-form">
								<form action="#" method="POST" name="email_form">
									<div class="mailbox-form-header">
										<div class="row mb-2">
											<label class="col-form-label w-100px px-2 fw-500 text-lg-end">To:</label>
											<div class="col-lg">
												<ul id="email-to" class="form-control tagit">
													<li><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="14676164647b6660546771757a607c7179713a777b79">[email&#160;protected]</a></li>
												</ul>
											</div>
										</div>
										<div class="row mb-2">
											<label class="col-form-label w-100px px-2 fw-500 text-lg-end">Cc:</label>
											<div class="col-lg">
												<ul id="email-cc" class="form-control tagit">
												</ul>
											</div>
										</div>
										<div class="row mb-2">
											<label class="col-form-label w-100px px-2 fw-500 text-lg-end">Bcc:</label>
											<div class="col-lg">
												<ul id="email-bcc" class="form-control tagit">
												</ul>
											</div>
										</div>
										<div class="row mb-0">
											<label class="col-form-label w-100px px-2 fw-500 text-lg-end">Subject:</label>
											<div class="col-lg">
												<input type="text" class="form-control" placeholder="Email subject" />
											</div>
										</div>
									</div>
									<textarea name="text" class="summernote form-control" title="Contents"></textarea>
								</form>
							</div>
						</div>

					</div>
				</div>

			</div>


			<div class="card-arrow">
				<div class="card-arrow-top-left"></div>
				<div class="card-arrow-top-right"></div>
				<div class="card-arrow-bottom-left"></div>
				<div class="card-arrow-bottom-right"></div>
			</div>

			</div>

		</div>


		<!-- END #content -->
		
		<!-- BEGIN btn-scroll-top -->
		<a href="#" data-toggle="scroll-to-top" class="btn-scroll-top fade"><i class="fa fa-arrow-up"></i></a>
		<!-- END btn-scroll-top -->
		<!-- BEGIN theme-panel -->
		<?PHP //ThemePanel1(); ?>
		<!-- END theme-panel -->
	</div>
	<!-- END #app -->
	<!-- INICIO PieJS.php -->
	<?PHP PieJS1();  ?>
	<!-- FIN PieJS.php --> 
</body>
</html>
