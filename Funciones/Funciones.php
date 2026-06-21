<?PHP 
function fecha_dma($amd)
{
    return substr($amd, 8, 2)."-".substr($amd, 5, 2)."-".substr($amd, 0, 4);
}

function fecha_amd($dma)
{
    return substr($dma, 6, 4)."-".substr($dma, 3, 2)."-".substr($dma, 0, 2);
}

function zerofill($num)
{
	$zerofill = 4;
	return str_pad($num, $zerofill, '0', STR_PAD_LEFT);
}
function redondeo($num)
{
	return round($num,2);
}
function fecha_literal($fecha)
{
	 if(date('l',strtotime($fecha)) == "Monday")
	 {
		 echo "LUNES"." , ";
	 }
	 else
	 if(date('l',strtotime($fecha)) == "Tuesday")
	 {
		 echo "MARTES"." , ";
	 }
	 else
	 if(date('l',strtotime($fecha)) == "Wednesday")
	 {
		 echo "MIERCOLES"." , ";
	 }
	 else
	 if(date('l',strtotime($fecha)) == "Thursday")
	 {
		 echo "JUEVES"." , ";
	 }
	 else
	 if(date('l',strtotime($fecha)) == "Friday")
	 {
		 echo "VIERNES"." , ";
	 }
	 else
	 if(date('l',strtotime($fecha)) == "Saturday")
	 {
		 echo "SABADO"." , ";
	 }
	 else
	 if(date('l',strtotime($fecha)) == "Sunday")
	 {
		 echo "DOMINGO"." , ";
	 }
}


///////////////////////////////////////////////////////////////////////////////
/*
 * FUCNIONES PARA EL CALULO DE INTERES
 */
 
/*
 * CUOTA FIJA
 */
function InteresPeriodico($ie,$n)
{
	// CONVIERTE EL INTERES ANUAL AL PERIODO MENSUAL
 	// $ie= INTERES EFECTIVO
	// $n = NRO DE PERIODOS EN MESES
	return (pow(1+($ie/100),1/$n))-1;
}

function CuotaFija($p,$i,$n)
{
	// CALCULO DE CUOTA FIJA
	// $p = PRESTAMO EFECTUADO
 	// $i= INTERES EFECTIVO ANUAL
	// $ip = INTERES PERIODICO (CONVERSION A MESES)
	// $n = NRO DE PERIODOS EN MESES
	$ip=InteresPeriodico($i,$n);
	return $p*(($ip * pow(1+$ip,$n)) /(pow(1+$ip,$n)-1));
}

 
/*
 * SOBRE SALDOS
 */
function InteresSobreSaldos($t)
{
	// CONVIERTE EL INTERES ANUAL AL PERIODO MENSUAL
 	// $t= TASA MENSUAL
	
	return(($t/12)/100);	
}

function SobreSaldos($m,$p)
{
	//$m = MONTO
	//$p = PERIODO
	return ($m/$p); 
}

/*
 * FUNCION RAZON DE CRECIEMIENTO
 */
function RazonCrecimiento(array $datosHistoricos): float {
    $tasas = [];
    for ($i = 1; $i < count($datosHistoricos); $i++) {
        if ($datosHistoricos[$i-1] == 0) {
            // Evitar división por cero
            continue;
        }
        $tasa = ($datosHistoricos[$i] - $datosHistoricos[$i-1]) / $datosHistoricos[$i-1];
        $tasas[] = $tasa;
    }
    if (count($tasas) == 0) {
        return 0;
    }
    return array_sum($tasas) / count($tasas);
}
 
?>