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
LIMIT 15";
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
echo $dataset_ip = str_replace(",]","]",$aux_ip);
echo $dataset_capacidad = str_replace(",]","]",$aux_capacidad);
echo $dataset_diferencia = str_replace(",]","]",$aux_diferencia);

?>
<!DOCTYPE html>
<!--REFRESCA LA PANTALLA CADA 60 SEGUNDOS equivale a 1 minuto-->
<meta http-equiv="Refresh" content="45" content='no-cache'>
<html lang="es">
	
<!-- <head> Cabecera.php -->
<?PHP Cabeza1($var_titulo_sistema);  ?>
<!-- Fin <head> Cabecera.php --> 
<body>
	<!-- BEGIN #app -->
	<!-- Para colapasar el menu aÃ±adir   app-sidebar-collapsed-->
	<!--<div id="app" class="app app-sidebar-collapsed">-->
	<div id="app" class="app app-content-full-width">
		<!-- BEGIN #header -->
			<?PHP barra1($var_titulo_barra,$var_titulo_sistema,$var_nombre); ?>
		<!-- END #header -->
		
		<!-- BEGIN #sidebar -->
		<?PHP //menu0(); ?>
		<!-- END #sidebar -->
			
		<!-- BEGIN mobile-sidebar-backdrop -->
		<button class="app-sidebar-mobile-backdrop" data-toggle-target=".app" data-toggle-class="app-sidebar-mobile-toggled"></button>
		<!-- END mobile-sidebar-backdrop -->
		
		<!-- BEGIN #content -->
		<div id="content" class="app-content">
			<ul class="breadcrumb">
				<div class="col-sm-8">
					<li class="breadcrumb-item"><a href="../index.php">MENU</a></li>
					<!--<li class="breadcrumb-item active">HOME PAGE</li>-->
				</div>
				<div class="col-sm-4">
					<h1 class="display-5">
						<?PHP // Change the line below to your timezone!
							 date_default_timezone_set('America/La_Paz');
							 echo $timestamp=date("d-m-Y H:i:s") 
						?>
					</h1>
				</div>
			</ul>
			<div class="row">
				<!--<div class="col-sm-9">
					<h1 class="page-header">
						<?PHP // echo $titulo_estado." " ?><small><?PHP echo $titulo_estado_small ?></small>
					</h1>
				</div>-->
				
			</div>
			
			<!-- Start build your page here -->
			<hr class="mb-4" />
			<!-- html -->

            <div class="row">
				<!--<div class="col-sm-12">-->
				<div class="col-xl-6">
					<div class="card">
						<div class="card-body">
							<div class="row">
                                <div id="chart1"></div>
							</div>
							<!--<div class="row">
                                <div id="chart"></div>
							</div>-->
						</div>
						<div class="card-arrow">
							<div class="card-arrow-top-left"></div>
							<div class="card-arrow-top-right"></div>
							<div class="card-arrow-bottom-left"></div>
							<div class="card-arrow-bottom-right"></div>
						</div>
					</div>
				</div>
				<!--<div class="col-sm-3">
					<div class="card">
						<div class="card-body">
                            <h5 class="card-title">CONEXIONES</h5>
                            <table class="table text-nowrap w-100 table-striped table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <td>BD</td>
                                        <td>ACTIVO</td>
                                        <td>INACTIVO</td>
                                        <td>ESTADO</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?PHP //$card->fc_card_data_only($dataset_activo_bigdb,$dataset_inactivo_bigdb,$dataset_evento_bigdb, "BIGDB"); ?>
                                    <?PHP // $card->fc_card_data_only($dataset_activo_fludb  ,$dataset_inactivo_fludb  ,$dataset_evento_fludb  , "BDI"); ?>
                                    <?PHP //$card->fc_card_data_only($dataset_activo_ctl  ,$dataset_inactivo_ctl  ,$dataset_evento_ctl  , "CTL"); ?>
                                    <?PHP //$card->fc_card_data_only($dataset_activo_dlms  ,$dataset_inactivo_dlms  ,$dataset_evento_dlms  , "DLMS"); ?>
                                    <?PHP //$card->fc_card_data_only($dataset_activo_ggdb ,$dataset_inactivo_ggdb ,$dataset_evento_ggdb , "GGDB"); ?>
                                    <?PHP //$card->fc_card_data_only($dataset_activo_grom ,$dataset_inactivo_grom ,$dataset_evento_grom , "GROM"); ?>
                                    <?PHP //$card->fc_card_data_only($dataset_activo_intdb,$dataset_inactivo_intdb,$dataset_evento_intdb, "INTDB"); ?>
                                    <?PHP //$card->fc_card_data_only($dataset_activo_med ,$dataset_inactivo_med ,$dataset_evento_med , "MED"); ?>
                                    <?PHP //$card->fc_card_data_only($dataset_activo_mits ,$dataset_inactivo_mits ,$dataset_evento_mits , "MITS"); ?>
                                    <?PHP //$card->fc_card_data_only($dataset_activo_mreg ,$dataset_inactivo_mreg ,$dataset_evento_mreg , "MREG"); ?>
                                    <?PHP //$card->fc_card_data_only($dataset_activo_odb  ,$dataset_inactivo_odb  ,$dataset_evento_odb  , "ODB"); ?>
                                    <?PHP //$card->fc_card_data_only($dataset_activo_rsys  ,$dataset_inactivo_rsys  ,$dataset_evento_rsys  , "RSYS"); ?>
                                </tbody>
                            </table>
						</div>
						<div class="card-arrow">
							<div class="card-arrow-top-left"></div>
							<div class="card-arrow-top-right"></div>
							<div class="card-arrow-bottom-left"></div>
							<div class="card-arrow-bottom-right"></div>
						</div>
					</div>
				</div> -->
            </div>

		</div>
		<!-- END #content -->
		
		<!-- BEGIN btn-scroll-top -->
		<a href="#" data-toggle="scroll-to-top" class="btn-scroll-top fade"><i class="fa fa-arrow-up"></i></a>
		<!-- END btn-scroll-top -->
		<!-- BEGIN theme-panel -->
		<?PHP //ThemePanel0(); ?>
		<!-- END theme-panel -->
	</div>
	<!-- END #app -->
	<!-- INICIO PieJS.php -->
	<?PHP 
		PieJS1();  
	?>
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


<script>
    var dataset_general=<?PHP echo $dataset_general ?>;

    dataset_general.sort(function(a, b) {
        return parseFloat(b.y) - parseFloat(a.y);
    });

        var options = {
          series: [
          {
            data: dataset_general
          }
        ],
          legend: {
          show: false
        },
        chart: {
          height: 700,
          type: 'treemap',
          selection: {
              enabled: false
            },
			animations:
			{
				enabled:false
			}
        },
        title: {
          text: 'ESPACIO BBDD MySQL'
        },
        dataLabels: {
          enabled: true,
          textAnchor: 'middle',
          style: {
            fontFamily: app.font.family,
			fontWeight: 'bold',
            fontSize: '40px',
            //colors: ['#F44336', '#E91E63', '#9C27B0'],
            colors: ['#ffffff', '#E91E63', '#9C27B0']
          },
          formatter: function(text, op) { //DEVUELVE EL TEXT Y EL VALO EN CADA SEGMENTO (EJM: ODB, 100)
            return [text, op.value]
          },
          //offsetY: -2
        },
        plotOptions: {
          treemap: {
            enableShades: true,
            shadeIntensity: 0.5,
            reverseNegativeShade: true,
            colorScale: {
              ranges: [
                {
                  from: 0.00,
                  to: 90.00,
                  color: '#008000',
                },
                {
                  from: 90.01,
                  to: 94.00,
                  color: '#FEDF00',
                  colors: ['#000000']
                },
                {
                  from: 94.01,
                  to: 100,
                  color: '#FF0000'
                }
              ]
            }
          }
        }
        };

        var chart = new ApexCharts(document.querySelector("#chart"), options);
        chart.render();
      
      
</script>


<script>

var dataset_ip=<?PHP echo $dataset_ip ?>;
var dataset_capacidad=<?PHP echo $dataset_capacidad ?>;
var dataset_diferencia=<?PHP echo $dataset_diferencia ?>;

var options = {
          series: [{ name: 'ESPACIO OCUPADO',data: dataset_capacidad}, {name: 'ESPACIO LIBRE',data: dataset_diferencia}],
          chart: {
          type: 'bar',
          height: 500,
          stacked: true,
          stackType: '100%'
        },
        plotOptions: {
          bar: {
            horizontal: true,
          },
        },
        colors: [app.color.green , app.color.gray],
        stroke: {
          width: 1,
          colors: ['#fff']
        },
        title: {
          text: '100% Stacked Bar'
        },
        xaxis: {
          categories: dataset_ip,
        },
        tooltip: {
          y: {
            formatter: function (val) {
              return val + "K"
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

	<?PHP 
		//$card->fc_js_script($dataset_bigdb,$var_chart_bigdb);
		/*$card->fc_js_script($dataset_bigdb,$var_chart_bigdb);
		$card->fc_js_script($dataset_ctl,$var_chart_ctl);
		$card->fc_js_script($dataset_fludb,$var_chart_fludb);
		$card->fc_js_script($dataset_ggdb,$var_chart_ggdb);
		$card->fc_js_script($dataset_grom,$var_chart_grom);
		$card->fc_js_script($dataset_intdb,$var_chart_intdb);
		$card->fc_js_script($dataset_med,$var_chart_med);
		$card->fc_js_script($dataset_mits,$var_chart_mits);
		$card->fc_js_script($dataset_mreg,$var_chart_mreg);
		$card->fc_js_script($dataset_rsys,$var_chart_rsys);*/
	?>

</body>
</html>
<?PHP } ?>