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

include_once('../Cnx/config.php');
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


require_once('ClaseQuery.php');
require_once('ClaseTarjeta.php');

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



/////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////

$var_titulo_barra=titulo_barra;
$var_titulo_sistema=titulo_sistema;
$var_titulo=titulo_reporte_espacio;


$sql4 = "SELECT ID_BD
		 ,		 IP
		 FROM bd
WHERE ID_ESTADO_MONITOREO=1";
$row_espacio4 = $cnx->prepare($sql4);
$row_espacio4->execute();
$row4 = $row_espacio4->fetch(PDO::FETCH_ASSOC);

do{
	$sql2 = "SELECT DATE(c.FECHA_CONTROL) FECHA
	,      TIME_FORMAT(c.FECHA_CONTROL,'%H:%i') TIEMPO
	,		b.IP
	,		round(AVG(c.CNX_PORCENTAJE),2) CNX_PORCENTAJE
	FROM motor_cnx c JOIN ruta r ON c.ID_RUTA =r.ID_RUTA
					JOIN bd b ON r.ID_BD =b.ID_BD
	WHERE b.IP=:ip
	AND c.FECHA_CONTROL>= DATE_SUB(NOW(),INTERVAL 30 MINUTE)
	AND c.NRO_LOTE < (SELECT MAX(NRO_LOTE) FROM lote)
	GROUP BY 1,2,3
	ORDER BY 1,2";
	$row_cantidad_cnx = $cnx->prepare($sql2);
	$row_cantidad_cnx->bindParam(":ip", $row4['IP'], PDO::PARAM_STR_CHAR);
	$row_cantidad_cnx->execute();
	$row_conexion = $row_cantidad_cnx->fetch(PDO::FETCH_ASSOC);

	$var = "[";
	$dataset_fecha ="";
	$dataset_hora="";
	$dataset_ip="{name: '".$row4['IP']."', data: [";
	while($row_conexion = $row_cantidad_cnx->fetch(PDO::FETCH_ASSOC)){
		$dataset_hora = $dataset_hora."'".$row_conexion['TIEMPO']."',";
		$dataset_ip = $dataset_ip.$row_conexion['CNX_PORCENTAJE'].",";
		
	}
	$aux_fecha = $var.$dataset_fecha."]";
	$aux_hora = $var.$dataset_hora."]";
	$dataset_ip= $dataset_ip."},";

	$cadena_aux_ip = str_replace(",}","]}",$dataset_ip);
	$cadena_cantidad = $cadena_cantidad.$cadena_aux_ip;

}while($row4 = $row_espacio4->fetch(PDO::FETCH_ASSOC));

    $cadena_cantidad = "[".substr($cadena_cantidad, 0, -1)."]";
	
	$cadena_hora = str_replace(",]","]",$aux_hora);

	$sql1 = "SELECT FECHA_CONTROL
	,	   ID_BD
	,	   IP
	,	   SIZE
	,	   USED
	,	   AVAILABLE
	,	   CAPACITY
	,	   CAPACIDAD
	,	   MOUNTED
	FROM V_ESPACIO";
$row_espacio1 = $cnx->prepare($sql1);
$row_espacio1->execute();
$row1 = $row_espacio1->fetch(PDO::FETCH_ASSOC);




$var_lote=$row2['NRO_LOTE'];
?>

<!DOCTYPE html>
<meta http-equiv="refresh" content="60">
<meta http-equiv='cache-control' content='no-cache'>
<html lang="es">
<!--REFRESCA LA PANTALLA CADA 60 SEGUNDOS equivale a 1 minuto
<meta http-equiv="Refresh" content="60">-->
	
<!-- <head> Cabecera.php -->
<?PHP Cabeza1($var_titulo);  ?>
<!-- Fin <head> Cabecera.php -->
<body>
	<!-- BEGIN #app -->
	<!-- Para colapasar el menu añadir   app-sidebar-collapsed-->
	<div id="app" class="app app-sidebar-collapsed">
		<!-- BEGIN #header -->
			<?PHP //barra1($var_titulo_barra,$var_titulo_sistema); ?>
		<!-- END #header -->
		
		<!-- BEGIN #sidebar -->
		<?PHP //menu1(); ?>
		<!-- END #sidebar -->
			
		<!-- BEGIN mobile-sidebar-backdrop -->
		<button class="app-sidebar-mobile-backdrop" data-toggle-target=".app" data-toggle-class="app-sidebar-mobile-toggled"></button>
		<!-- END mobile-sidebar-backdrop -->
		
		<!-- BEGIN #content -->
		<div id="content" class="app-content">
			<!-- BEGIN row -->
			<div class="row">				
				<!-- BEGIN col-6 -->
				<?PHP require_once('mysql_rep_espacio.php'); ?>
				<!-- END col-6 -->

				
				<!-- BEGIN col-6 -->
				<div class="col-xl-6">
					<!-- BEGIN card -->
					<div class="card mb-3">
						<!-- BEGIN card-body -->
						<div class="card-body">
							<!-- BEGIN title -->
							<div class="d-flex fw-bold small mb-3">
								<span class="flex-grow-1">TRAFFIC ANALYTICS</span>
								<a href="#" data-toggle="card-expand" class="text-inverse text-opacity-50 text-decoration-none"><i class="bi bi-fullscreen"></i></a>
							</div>
							<!-- END title -->
							<!-- BEGIN chart -->
							<div class="row mb-6">
								<div id="apexLineChart"></div>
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
				
				<!-- BEGIN col-6 -->


				<div class="col-xl-12">
					<!-- BEGIN card -->
					<div class="card mb-3">
						<!-- BEGIN card-body -->
						<div class="card-body">
							<!-- BEGIN title -->
							<div class="d-flex fw-bold small mb-3">
								<span class="flex-grow-1">TOP PRODUCTS</span>
								<a href="#" data-toggle="card-expand" class="text-inverse text-opacity-50 text-decoration-none"><i class="bi bi-fullscreen"></i></a>
							</div>
							<!-- END title -->
							<!-- BEGIN table -->
								<?PHP require_once('mysql_ReplicaMotor.php'); ?>
							<!-- END table -->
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
			</div>
			<!-- END row -->
		</div>
		<!-- END #content -->
		
		<!-- BEGIN theme-panel -->
		<?PHP //ThemePanel1(); ?>
		<!-- END theme-panel -->
		<!-- BEGIN btn-scroll-top -->
		<a href="#" data-toggle="scroll-to-top" class="btn-scroll-top fade"><i class="fa fa-arrow-up"></i></a>
		<!-- END btn-scroll-top -->
	</div>
	<!-- END #app -->
	<!-- INICIO PieJS.php -->
	<?PHP PieJS1();  ?>
	<!-- FIN PieJS.php --> 

		
	<!-- script -->
	<script>

	Apex = {
			title: {
				style: {
					fontSize:  '16px',
					fontWeight:  'bold',
					fontFamily:  app.font.family,
					color:  app.color.white
				},
			},
			legend: {
				fontFamily: app.font.family,
				labels: {
					colors: app.color.white
				}
			},
			tooltip: {
				style: {
				fontSize: '12px',
				fontFamily: app.font.family
			}
			},
			grid: {
				borderColor: 'rgba('+ app.color.whiteRgb + ', .25)',
			},
			dataLabels: {
				style: {
					fontSize: '12px',
					fontFamily: app.font.family,
					fontWeight: 'bold',
					colors: undefined
			}
			},
			xaxis: {
				axisBorder: {
					show: true,
					color: 'rgba('+ app.color.whiteRgb + ', .25)',
					height: 1,
					width: '100%',
					offsetX: 0,
					offsetY: -1
				},
				axisTicks: {
					show: true,
					borderType: 'solid',
					color: 'rgba('+ app.color.whiteRgb + ', .25)',
					height: 6,
					offsetX: 0,
					offsetY: 0
				},
			labels: {
					style: {
						colors: app.color.white,
						fontSize: '12px',
						fontFamily: app.font.family,
						fontWeight: app.font.weight,
						cssClass: 'apexcharts-xaxis-label',
					}
				},
			title: {
					style: {
						fontSize:  '16px',
						//fontWeight:  'bold',
						fontFamily:  app.font.family,
						color:  app.color.white
					},
			}
			},
			yaxis: {
			labels: {
					style: {
						colors: app.color.white,
						fontSize: '12px',
						fontFamily: app.font.family,
						fontWeight: app.font.weight,
						cssClass: 'apexcharts-xaxis-label',
					}
				},
			title: {
				style: {
					fontSize:  '16px',
					//fontWeight:  'bold',
					fontFamily:  app.font.family,
					color:  app.color.white
				},
			}
			}
		};
	/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	///////********************************************************************************************************//////////
	/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	</script>


<!-- BEGIN BAR CHART -->
<script>

	var dataset_ip=<?PHP echo $dataset_ip ?>;
	var dataset_capacidad=<?PHP echo $dataset_capacidad ?>;
	var dataset_diferencia=<?PHP echo $dataset_diferencia ?>;

	var options = {
          series: [{ name: 'ESPACIO OCUPADO',data: dataset_capacidad}, {name: 'ESPACIO LIBRE',data: dataset_diferencia}],
          chart: {
          type: 'bar',
          height: 600,
          stacked: true,
          stackType: '100%'
        },
        plotOptions: {
          bar: {
            horizontal: true,
          },
        },
        colors: [app.color.green , app.color.gray],
		dataLabels: {
                style: {
                    colors: ["#fff"]
                }
        },
        /*title: {
          text: '100% Stacked Bar'
        },*/
        xaxis: {
          categories: dataset_ip,
        },
        tooltip: {
          y: {
            formatter: function (val) {
              return val + "%"
            }
          }
        },
        fill: {
          opacity: 1
        
        },
        legend: {
          position: 'top',
          horizontalAlign: 'left',
          offsetX: 40
        }
        };

    var chart = new ApexCharts(document.querySelector("#chart1"), options);
	chart.render();    
</script>
<!-- END BAR CHART -->

<!-- END LINE CHART -->
<script>
var hora = <?PHP echo $cadena_hora; ?>;
//var dataset_capacidad123 = [{name: 'A', data: [1,2,3]},{name: 'B', data: [3,4,5,6]},{name: 'C', data: [5,6,7,8,9,10]}];
var cadena_cantidad = <?PHP echo $cadena_cantidad; ?>;
//var total_cnx = <?PHP //echo $var_total_conexiones?>;
//var total_general = <?PHP //echo (100 - $var_total_conexiones)?>; /* ESTA VARIABLE EQUIVALE AL 100 %*/

  var apexLineChartOptions = {
    chart: {
		animations: { enabled: false }, // ESTA LINEA NO GENERA ANIMACION
      height: 600,
      width: '100%',
			type: 'line',
			shadow: {
				enabled: true,
				color: 'rgba('+ app.color.whiteRgb + ', .5)',
				top: 18,
				left: 7,
				blur: 10,
				opacity: 1
			},
			toolbar: {
				show: false
			}
    },
    title: {
			text: 'CANTIDAD TOTAL DE CONEXIONES',
			align: 'center',
			color: app.color.white
    },
    colors: ['#2C93fA', '#6DDA26', '#54BE7A', '#ED1E63', '#F89800', '#F4FE7A', '#B9AA63', '#DF9812', '#B9AF63', '#DF9843',
			 '#2E39fA', '#6626DA', '#546EA7', '#E93E63', '#FF9873', '#A46C7A', '#B91E63', '#DF9800', '#BF9B63', '#D9C843'],
    dataLabels: {
      //enabled: true, //REPRESENTACION NUEMRICA EN LAS LINEAS
      background: {
        enabled: true,
        foreColor: app.color.white,
        padding: 4,
        borderRadius: 2,
        borderWidth: 0,
        borderColor: app.color.white,
        opacity: 0.9,
        dropShadow: {
          enabled: false,
          top: 1,
          left: 1,
          blur: 1,
          color: '#000',
          opacity: 0.45
        }
      },
    },
    stroke: {
      curve: 'smooth',
      width: 3
    },
    grid: {
      row: {
        colors: ['rgba('+ app.color.whiteRgb +', .25)', 'transparent'], // takes an array which will be repeated on columns
        opacity: 0.5
      }
    },
    series: cadena_cantidad,
    markers: {
      size: 4 //MUESTRA PUNTOS EN LAS CURVAS ASOCIADO A LOS VALORES 
    },
    xaxis: {
      categories: hora,
      title: {
        text: "HORA"
      },
    },
    yaxis: {
      min: 0,
      max: 100,
      title: {
        text: "CANTIDAD DE CONEXIONES"
      },
    },
    legend: {
      show: true,
      position: 'top',
      offsetY: -15,
      horizontalAlign: 'center',
      floating: true
    }
  };

  var apexLineChart = new ApexCharts(document.querySelector('#apexLineChart'),apexLineChartOptions);
  apexLineChart.render();
</script>
<!-- END LINE CHART -->
</body>
</html>

<?PHP 
} ?>