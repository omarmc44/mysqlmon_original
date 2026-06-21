<?PHP
require_once("../Cnx/Cnx.php");
require_once("../Definicion/Titulo.php");
require_once("../Definicion/ThemePanel.php");
require_once("../Definicion/Cabecera.php");
require_once("../Definicion/PieJS.php");
require_once("../Definicion/Navbar.php");
require_once("../Definicion/Navside.php");
require_once("../Funciones/Funciones.php");

$var_titulo_barra=titulo_barra;
$var_titulo_sistema=titulo_sistema;
$var_titulo=titulo_reporte_espacio;
$var_titulo_barra_grafico="ESPACIO CONSUMIDO";
$var_titulo_uso_disco="USO DEL DISCO";
$codigo = $_REQUEST['CODIGO'];


$sql = "SELECT i.FECHA
		,	   f.CAPACIDAD
		,	   CONCAT('Día: ',i.DIA,' - ',i.MES_NOMBRE_CORTO) DIA
		FROM fact_espacio f JOIN dim_fecha i ON f.ID_DIM_FECHA = i.ID_DIM_FECHA
							JOIN dim_bd b ON f.ID_DIM_BD= b.ID_DIM_BD		
		WHERE b.ID_BD='$codigo'
		AND f.ID_DIM_FECHA BETWEEN DATE_FORMAT(NOW()- INTERVAL 30 DAY,'%Y%m%d') AND  DATE_FORMAT(NOW(),'%Y%m%d')
		GROUP BY 1,2,i.DIA,i.MES_NOMBRE_CORTO
		ORDER BY 1";
$row_espacio = $cnx->prepare($sql);
$row_espacio->execute();
$row = $row_espacio->fetch(PDO::FETCH_ASSOC);
/*
$sql = "SELECT i.FECHA FECHA
		,	  CONCAT('Día: ',i.DIA,' - ',i.MES_NOMBRE_CORTO) DIA
		,	   f.CAPACIDAD
		FROM FACT_ESPACIO f JOIN DIM_FECHA i ON f.ID_DIM_FECHA = i.ID_DIM_FECHA
							JOIN DIM_BD b ON f.ID_DIM_BD = b.ID_DIM_BD
		WHERE i.ID_DIM_FECHA BETWEEN DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 30 DAY),'%Y%m%d') AND DATE_FORMAT(CURDATE(),'%Y%m%d')
		AND b.ID_BD='$codigo'
		GROUP BY 1,2";
$row_espacio = $cnx->prepare($sql);
$row_espacio->execute();
$row = $row_espacio->fetch(PDO::FETCH_ASSOC);*/
/*
$var_used_size = $row['USED_SIZE'];
$var_used_capacity = $row['CAPACITY'];
$var_mounted=$row['MOUNTED'];
$var_ip=$row['IP'];
$var_nombre_mes = $row['NOMBRE_MES'];*/

$var = "[";
$dataset_fecha ="";
$dataset_hora="";
$dataset_diferencia="";
do{
	$dataset_hora = $dataset_hora."'".$row['DIA']."',";
	$dataset_diferencia = $dataset_diferencia.$row['CAPACIDAD'].",";
}while($row = $row_espacio->fetch(PDO::FETCH_ASSOC));

$aux_fecha = $var.$dataset_fecha."]";
$aux_hora = $var.$dataset_hora."]";
$aux_diferencia= $var.$dataset_diferencia."]";

$cadena_hora = str_replace(",]","]",$aux_hora);
$cadena_capacidad = str_replace(",]","]",$aux_diferencia);

?>

<!-- script GRAFICO DE BARRAS -->
<script>

  var hora = <?PHP echo $cadena_hora; ?>;
  var mes =<?PHP echo "'ULTIMOS 30 DIAS'"; ?>;
  var capacidad = <?PHP echo $cadena_capacidad; ?>;

  var ctx2 = document.getElementById('GraficoBarrasDia');
  var barChart = new Chart(ctx2, {
    type: 'bar',
	
    data: {
      labels: hora,
      datasets: [{
        label: '% Espacio Consumido Por Día',
        data: capacidad,
        backgroundColor: 'rgba('+ app.color.themeRgb +', .2)',
        borderColor: app.color.theme,
        borderWidth: 1.5
      }/*,{
        label: 'New Visitors',
        data: capacidad,
        backgroundColor: 'rgba('+ app.color.gray500Rgb +', .2)',
        borderColor: app.color.gray500,
        borderWidth: 1.5
      }*/]
    },
	options: {
		responsive: true,
		scales: {
			x: {
				display: true,
				title: {
				display: true,
				text: mes,
				//color: '#911',
				font: {
					size: 15,
					weight: 'bold',
					lineHeight: 1.2,
				},
				padding: {top: 20, left: 0, right: 0, bottom: 0}
				}
			}
		}
	}
  });
</script>