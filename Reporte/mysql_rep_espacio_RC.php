<?PHP 
require_once('../Cnx/Cnx.php');
require_once('../Definicion/Titulo.php');
require_once('../Definicion/ThemePanel.php');
require_once('../Definicion/Cabecera.php');
require_once('../Definicion/PieJS.php');
require_once('../Definicion/Navbar.php');
require_once('../Definicion/Navside.php');
require_once('../Definicion/UrlRouter.php');
require_once('../Funciones/Router.php');

require_once('ClaseQuery.php');
require_once('ClaseTarjeta.php');

$var_titulo_barra=titulo_barra;
$var_titulo_sistema=titulo_sistema;
$var_titulo=titulo_reporte_espacio;

$sql = "SELECT FECHA_CONTROL
,	   ID_BD
,	   IP
,	   SIZE
,	   USED
,	   AVAILABLE
,	   CAPACITY
,	   CAPACIDAD
,	   100-CAPACIDAD DIFERENCIA
,	   MOUNTED
,    CONCAT('''',IP,'''') CADENA_IP
,    CONCAT('{x:''',IP,''',y:',CAPACIDAD,'}') CADENA
,    CONCAT('{name:''',IP,''',data:[',CAPACIDAD,',',100-CAPACIDAD,']}') CADENA2
FROM V_ESPACIO
LIMIT 10";
$row_espacio = $cnx->prepare($sql);
$row_espacio->execute();
$row = $row_espacio->fetch(PDO::FETCH_ASSOC);

$var = "[";
$dataset_cadena="";
$dataset_ip="";
$dataset_capacidad="";
$dataset_diferencia="";
do{
	$dataset_cadena = $dataset_cadena.$row['CADENA'].",";

    $dataset_ip = $dataset_ip.$row['CADENA_IP'].",";
	$dataset_capacidad = $dataset_capacidad.$row['CAPACIDAD'].",";
	$dataset_diferencia = $dataset_diferencia.$row['DIFERENCIA'].",";
}while($row = $row_espacio->fetch(PDO::FETCH_ASSOC));

$aux_diferencia= $var.$dataset_cadena."]";

$aux_ip= $var.$dataset_ip."]";
$aux_capacidad= $var.$dataset_capacidad."]";
$aux_diferencia= $var.$dataset_diferencia."]";

$dataset_general = str_replace(",]","]",$aux_diferencia);
$dataset_ip = str_replace(",]","]",$aux_ip);
$dataset_capacidad = str_replace(",]","]",$aux_capacidad);
$dataset_diferencia = str_replace(",]","]",$aux_diferencia);

?>

<!-- BEGIN col-6 -->
<div class="col-xl-6">
    <!-- BEGIN card -->
    <div class="card mb-3">
        <!-- BEGIN card-body -->
        <div class="card-body">
            <!-- BEGIN title -->
            <div class="d-flex fw-bold small mb-3">
                <span class="flex-grow-1">SERVER STATS</span>
                <a href="#" data-toggle="card-expand" class="text-inverse text-opacity-50 text-decoration-none"><i class="bi bi-fullscreen"></i></a>
            </div>
            <!-- END title -->
            <!-- BEGIN chart -->
            <div class="row mb-6">
                <div id="chart1"></div>
            </div>
            <!-- END chart -->
        </div>
        <!-- END card-body -->
        
        <!-- BEGIN card-arrow -->
        <div class="card-arrow">
            <div class="card-arrow-top-left"></div>
            <div class="card-arrow-top-right"></div>
            <div class="card-arrow-bottom-left"></div>
            <div class="card-arrow-bottom-right"></div>
        </div>
        <!-- END card-arrow -->
    </div>
    <!-- END card -->
</div>
<!-- END col-6 -->

