<?PHP 

/*function Interes($var_interes,$var_tn,$n)
{
	$tn = $var_tn;
	//QUINCENA
	if($var_interes == 1)
	{
		$var= $n*15;
		return $te = (pow((1+$tn),1/$var)-1);
	}
	
	//MENSUALIDAD
	if($var_interes == 2)
	{
		$var= $n*30;
		return $te = (pow((1+$tn),1/$var)-1);
	}
		
	//BIMESTRAL
	if($var_interes == 3)
	{
		$var= $n*60;
		return $te = (pow((1+$tn),1/$var)-1);
	}
		
	//TRIMESTRAL
	if($var_interes == 4)
	{
		$var= $n*90;
		return $te = (pow((1+$tn),1/$var)-1);
	}
		
	//CUATRIMESTRAL
	if($var_interes == 5)
	{
		$var= $n*120;
		return $te = (pow((1+$tn),1/$var)-1);
	}
		
	//SEMESTRAL
	if($var_interes == 6)
	{
		$var= $n*180;
		return $te = (pow((1+$tn),1/$var)-1);
	}
		
	//ANUAL
	if($var_interes == 7)
	{
		$var= $n*360;
		$te = (pow((1+$tn),1/$var)-1);
	}
		
}*/

function Amortizacion()
{
/* 
VARIBLES
========	
$VP = MONTO PRESTAMO
$n = PLAZO(TIEMPO)
$i = TASA DE INTERES
$A = AMOTRIZACION (ANUALIDAD O TIEMPO DE PAGO DE TODO EL PRESTAMO)
*/

echo " vp= ".$VP = 100;
echo " n= ".$n = 1/365;
echo " i= ".$i = 10/100;
	
	
/*//QUINCENA
if($var_interes == 1)
{
	$var= $n*15;
	return	$A = ($VP * $i) / (1-pow(1+$i,-$n));
}

//MENSUALIDAD
if($var_interes == 2)
{
	$var= $n*30;
	return	$A = ($VP * $i) / (1-pow(1+$i,-$n));
}

//BIMESTRAL
if($var_interes == 3)
{
	$var= $n*60;
	return	$A = ($VP * $i) / (1-pow(1+$i,-$n));
}

//TRIMESTRAL
if($var_interes == 4)
{
	$var= $n*90;
	return	$A = ($VP * $i) / (1-pow(1+$i,-$n));
}

//CUATRIMESTRAL
if($var_interes == 5)
{
	$var= $n*120;
	return	$A = ($VP * $i) / (1-pow(1+$i,-$n));
}

//SEMESTRAL
if($var_interes == 6)
{
	$var= $n*180;
	return	$A = ($VP * $i) / (1-pow(1+$i,-$n));
}

//ANUAL
if($var_interes == 7)
{*/
	//$var= $n*360;
	return	$A = ($VP * $i) / (1-pow(1+$i,-$n));
//}	
	

}
?>