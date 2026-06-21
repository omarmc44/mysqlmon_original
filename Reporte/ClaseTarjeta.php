<?PHP 

class Tarjeta
{   
    function fc_card_data_only($activo,$inactivo,$archive,$bd)
    { ?>
         <tr> 
            <td><?PHP echo $bd; ?></td>  
            <?PHP if ($inactivo >200) { ?>
                <td><h4><?PHP echo $activo?></h4></td> 
                <td><h4><div class="alert-warning" align="center"><h4><?PHP echo $inactivo ?></h4></div></td>
            <?PHP } else if ($activo >50){ ?>
                <td><h4><div class="alert-warning" align="center"><h4><?PHP echo $activo ?></h4></div></td>
                <td><h4><?PHP echo $inactivo ?></h4></td>
            <?PHP } else if ($activo >50 && $inactivo >200){ ?>
                <td><h4><div class="alert-warning" align="center"><h4><?PHP echo $activo ?></h4></div></td>
                <td><h4><div class="alert-warning" align="center"><h4><?PHP echo $activo ?></h4></div></td>
            <?PHP } else { ?>
                <td><h4><?PHP echo $activo ?></h4></td>
                <td><h4><?PHP echo $inactivo ?></h4></td>
            <?PHP } ?>
            <td>
                <?PHP if($archive==""||$archive==null){ ?>
                    <div class="alert-success" align="center">
                        OK
                    </div>
                <?PHP }else{ ?>
                    <div><h4><div class="alert-danger" align="center">
                        NOK
                    </h4></div>
                <?PHP } ?>
            </td>
         </tr>
<?PHP
    }

    function fc_card_TEST($chart,$activo,$inactivo,$archive,$titulo)
    { ?>
        <div class="col-sm">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <!--<div class="col-3">
                            <i class="fa fa-database fa-5x"></i>
                        </div>-->
                        <div class="col-12"align="center">
                            <h4 class="card-title"><?PHP echo $titulo ?></h4>
                        </div>
                        <div class="row">
                            <div class="col-12"align="center">
                                <div id="<?PHP echo $chart ?>"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6"align="left">
                                <!-- html -->
								<?PHP if ($inactivo >200) { ?>
									<h4><?PHP echo "Ac = ".$activo?></h4> || <h4><div class="alert alert-warning p-0" role="alert"><?PHP echo "In = ".$inactivo ?></div></h4>
								<?PHP } else if ($activo >50){ ?>
									<h4><div class="col-3 alert alert-warning p-0" role="alert"><?PHP echo "Ac = ".$activo?></div></h4> || <h4><?PHP echo "In = ".$inactivo ?></h4>
								<?PHP } else if ($activo >50 && $inactivo >200){ ?>
									<h4><div class="col-3 alert alert-warning p-0" role="alert"><?PHP echo "Ac = ".$activo." || In = ".$inactivo ?></div></h4>
								<?PHP } else { ?>
									<h4><?PHP echo "Ac = ".$activo." || In = ".$inactivo ?></h4>
								<?PHP } ?>
                            </div>
                            <div class="col-6"align="center">
                                <!-- html -->
                                <?PHP if($archive==""||$archive==null){ ?>
                                    <!--<div class="alert alert-success" role="alert">-->
                                    <h4><div class="alert alert-success p-0" role="alert">
                                        <h4 class="alert-heading"><strong>OK</strong></h4>
                                    </div></h4>
                                <?PHP }else{ ?>
                                    
                                    <h4><div class="alert alert-danger p-1" role="alert">
                                        <h4 class="alert-heading"><strong>NOK</strong></h4>
                                    </div></h4>
                                <?PHP } ?>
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
<?PHP
    }

    

    function fc_card($chart,$activo,$inactivo,$archive,$titulo)
    { ?>
        <div class="col-sm-3"> <!-- ESTA ES LA DIFERENCIA CON LA FUNCION fc_card_TEST . EL AUMENTAR UN NUMERO HACE QUE card SE QUEDE FIJA EN UN TAMAÑO -->
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <!--<div class="col-3">
                            <i class="fa fa-database fa-5x"></i>
                        </div>-->
                        <div class="col-12"align="center">
                            <h4 class="card-title"><?PHP echo $titulo ?></h4>
                        </div>
                        <div class="row">
                            <div class="col-12"align="center">
                                <div id="<?PHP echo $chart ?>"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6"align="left">
                                <!-- html -->
								<?PHP if ($inactivo >200) { ?>
									<h4><?PHP echo "Ac = ".$activo?></h4> || <h4><div class="alert alert-warning p-0" role="alert"><?PHP echo "In = ".$inactivo ?></div></h4>
								<?PHP } else if ($activo >50){ ?>
									<h4><div class="col-3 alert alert-warning p-0" role="alert"><?PHP echo "Ac = ".$activo?></div></h4> || <h4><?PHP echo "In = ".$inactivo ?></h4>
								<?PHP } else if ($activo >50 && $inactivo >200){ ?>
									<h4><div class="col-3 alert alert-warning p-0" role="alert"><?PHP echo "Ac = ".$activo." || In = ".$inactivo ?></div></h4>
								<?PHP } else { ?>
									<h4><?PHP echo "Ac = ".$activo." || In = ".$inactivo ?></h4>
								<?PHP } ?>
                            </div>
                            <div class="col-6"align="center">
                                <!-- html -->
                                <?PHP if($archive==""||$archive==null){ ?>
                                    <!--<div class="alert alert-success" role="alert">-->
                                    <h4><div class="alert alert-success p-0" role="alert">
                                        <h4 class="alert-heading"><strong>OK</strong></h4>
                                    </div></h4>
                                <?PHP }else{ ?>
                                    
                                    <h4><div class="alert alert-danger p-1" role="alert">
                                        <h4 class="alert-heading"><strong>NOK</strong></h4>
                                    </div></h4>
                                <?PHP } ?>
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
<?PHP
    }

    function fc_js_script($porcentaje,$char)
    { ?>
        <script>
            var porcentaje=<?PHP echo $porcentaje ?>

            var options = {
                colors: [
                    function({ value, porcentaje, w }) {
                        if (value <= 65) {
                            return '#60B044' //'#02DFDE'
                        } else
                        if (value > 65 && value < 76) {
                            return '#F6C600' //'#02DFDE'
                        }else {
                            return '#DC143C'
                        }
                    }
                ],
            series: porcentaje,
            chart: {
            type: 'radialBar',
            offsetY: -20,
            sparkline: {
                enabled: true
            }
            },
            plotOptions: {
            radialBar: {
                startAngle: -90,
                endAngle: 90,
                track: {
                background: "#e7e7e7",
                strokeWidth: '97%',
                margin: 5, // margin is in pixels
                dropShadow: {
                    enabled: true,
                    top: 2,
                    left: 0,
                    color: '#999',
                    opacity: 1,
                    blur: 2
                }
                },
                dataLabels: {
                name: {
                    show: false
                },
                value: {
                    offsetY: -2,
                    color: '#FFF',
                    fontSize: '36px'
                }
                }
            }
            },
            grid: {
            padding: {
                top: -10
            }
            },
            fill: {
            type: 'gradient',
            gradient: {
                shade: 'light',
                shadeIntensity: 0.4,
                inverseColors: false,
                opacityFrom: 1,
                opacityTo: 1,
                stops: [0, 50, 53, 91]
            },
            },
            labels: ['Average Results'],
            };

            var chart = new ApexCharts(document.querySelector("#<?PHP echo $char ?>"), options);
            chart.render();
        </script>
<?PHP    
    }

    

}
?>