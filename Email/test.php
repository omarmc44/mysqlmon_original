<?php
require_once("../Cnx/Cnx.php");
require_once("../Definicion/Titulo.php");
require_once("../Definicion/ThemePanel.php");
require_once("../Definicion/Cabecera.php");
require_once("../Definicion/PieJS.php");
require_once("../Definicion/Navbar.php");
require_once("../Definicion/Navside.php");

$var_titulo_barra=titulo_barra;
$var_titulo_sistema=titulo_sistema;
$var_titulo=titulo_reporte_espacio;

$sql = "SELECT e.FECHA_CONTROL
		,		 b.IP
		,		 e.SIZE
		,		 e.USED
		,		 e.AVAILABLE
		,		 e.CAPACITY
		,		 CONVERT(REPLACE(e.CAPACITY,'%',''),DECIMAL(3,0)) CAPACIDAD
		FROM espacio e JOIN bd b ON e.ID_BD = b.ID_BD
		WHERE e.FECHA_CONTROL IN (SELECT MAX(FECHA_CONTROL) 
								      FROM espacio GROUP BY ID_BD) 
		ORDER BY CAPACIDAD DESC LIMIT 10";
$row_espacio = $cnx->prepare($sql);
$row_espacio->execute();
$row = $row_espacio->fetch(PDO::FETCH_ASSOC);

do{
$cadena.='<tr>';
$cadena.='<td>'.$row['FECHA_CONTROL'].'</td>';
$cadena.='<td>'.$row['IP'].'</td>';
$cadena.='<td>'.$row['SIZE'].'</td>';
$cadena.='<td>'.$row['USED'].'</td>';
$cadena.='<td>'.$row['AVAILABLE'].'</td>';
$cadena.='<td>'.$row['CAPACITY'].'</td>';
$cadena.='</td>';
$cadena.='</tr>';
}while($row = $row_espacio->fetch(PDO::FETCH_ASSOC));
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta name="viewport" content="width=device-width" />
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Alerts e.g. approaching your limit</title>
    <style>
	/* -------------------------------------
    GLOBAL
    A very basic CSS reset
------------------------------------- */
* {
    margin: 0;
    padding: 0;
    font-family: "Helvetica Neue", "Helvetica", Helvetica, Arial, sans-serif;
    box-sizing: border-box;
    font-size: 14px;
}

img {
    max-width: 100%;
}

body {
    -webkit-font-smoothing: antialiased;
    -webkit-text-size-adjust: none;
    width: 100% !important;
    height: 100%;
    line-height: 1.6;
}


table td {
    vertical-align: top;
}

/* -------------------------------------
    BODY & CONTAINER
------------------------------------- */
body {
    background-color: #f6f6f6;
}

.body-wrap {
    background-color: #f6f6f6;
    width: 100%;
}

.container {
    display: block !important;
    max-width: 600px !important;
    margin: 0 auto !important;
    /* makes it centered */
    clear: both !important;
}

.content {
    max-width: 600px;
    margin: 0 auto;
    display: block;
    padding: 20px;
}

/* -------------------------------------
    HEADER, FOOTER, MAIN
------------------------------------- */
.main {
    background: #fff;
    border: 1px solid #e9e9e9;
    border-radius: 3px;
}

.content-wrap {
    padding: 20px;
}

.content-block {
    padding: 0 0 20px;
}

.header {
    width: 100%;
    margin-bottom: 20px;
}

.footer {
    width: 100%;
    clear: both;
    color: #999;
    padding: 20px;
}
.footer a {
    color: #999;
}
.footer p, .footer a, .footer unsubscribe, .footer td {
    font-size: 12px;
}

/* -------------------------------------
    TYPOGRAPHY
------------------------------------- */
h1, h2, h3 {
    font-family: "Helvetica Neue", Helvetica, Arial, "Lucida Grande", sans-serif;
    color: #000;
    margin: 40px 0 0;
    line-height: 1.2;
    font-weight: 400;
}

h1 {
    font-size: 32px;
    font-weight: 500;
}

h2 {
    font-size: 24px;
}

h3 {
    font-size: 18px;
}

h4 {
    font-size: 14px;
    font-weight: 600;
}

p, ul, ol {
    margin-bottom: 10px;
    font-weight: normal;
}
p li, ul li, ol li {
    margin-left: 5px;
    list-style-position: inside;
}

/* -------------------------------------
    OTHER STYLES THAT MIGHT BE USEFUL
------------------------------------- */
.last {
    margin-bottom: 0;
}

.first {
    margin-top: 0;
}

.aligncenter {
    text-align: center;
}

.alignright {
    text-align: right;
}

.alignleft {
    text-align: left;
}

.clear {
    clear: both;
}


/* -------------------------------------
    RESPONSIVE AND MOBILE FRIENDLY STYLES
------------------------------------- */
@media only screen and (max-width: 640px) {
    h1, h2, h3, h4 {
        font-weight: 600 !important;
        margin: 20px 0 5px !important;
    }

    h1 {
        font-size: 22px !important;
    }

    h2 {
        font-size: 18px !important;
    }

    h3 {
        font-size: 16px !important;
    }

    .container {
        width: 100% !important;
    }

    .content, .content-wrap {
        padding: 10px !important;
    }

    .invoice {
        width: 100% !important;
    }
}
	</style>
</head>

<body>
	<table class="table table-striped table-bordered table-hover dataTables-example">
		<thead>
			<tr>
				<th>FECHA CONTROL</th>
				<th>IP</th>
				<th>SIZE</th>
				<th>USED</th>
				<th>AVAILABLE</th>
				<th>CAPACITY</th>
				<th>ESTADO</th>
			</tr>     
		</thead>
		<tbody><?PHP echo $cadena?></tbody>
	</table>
</body>
</html>