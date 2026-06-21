<?php
require_once('Cabecera.php');

function correo_prueba()
{
    $to = 'omiranda@servicioshola.com'; // note the comma
    // Subject
    $subject = 'PRUEBA DE CONEXION MYSQL omiranda@servicioshola.com';
    $message = $msg;
    // To send HTML mail, the Content-type header must be set
    $headers[] = 'MIME-Version: 1.0';
    $headers[] = 'Content-type: text/html; charset=iso-8859-1';

    // Additional headers
    //$headers[] = 'To: Mary <mary@example.com>, Kelly <kelly@example.com>';
    $headers[] = 'From: Omar Humberto Miranda Cossio (omiranda@servicioshola.com)';
    //$headers[] = 'Cc: birthdayarchive@example.com';
    //$headers[] = 'Bcc: birthdaycheck@example.com';

    // Mail it
    mail($to, $subject, $message, implode("\r\n", $headers));
    //echo "<h3>No se ha podido conectar PHP - MySQL, verifique sus datos.</h3><hr><br>";
}

function correo_grafico()
{	
	$to = 'omiranda@servicioshola.com'; // note the comma
    //$to = 'Db.Admin@nuevatel.com'; // note the comma
    // Subject
    $subject = 'PRUEBA CORREO GRAFICO';
    //$message = $msg;
	$message=<<<EOF




<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta name="viewport" content="width=device-width" />
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Billing e.g. invoices and receipts</title>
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

/* Let's make sure all tables have defaults */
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
    LINKS & BUTTONS
------------------------------------- */
a {
    color: #1ab394;
    text-decoration: underline;
}

.btn-primary {
    text-decoration: none;
    color: #FFF;
    background-color: #1ab394;
    border: solid #1ab394;
    border-width: 5px 10px;
    line-height: 2;
    font-weight: bold;
    text-align: center;
    cursor: pointer;
    display: inline-block;
    border-radius: 5px;
    text-transform: capitalize;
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
    ALERTS
    Change the class depending on warning email, good email or bad email
------------------------------------- */
.alert {
    font-size: 16px;
    color: #fff;
    font-weight: 500;
    padding: 20px;
    text-align: center;
    border-radius: 3px 3px 0 0;
}
.alert a {
    color: #fff;
    text-decoration: none;
    font-weight: 500;
    font-size: 16px;
}
.alert.alert-warning {
    background: #f8ac59;
}
.alert.alert-bad {
    background: #ed5565;
}
.alert.alert-good {
    background: #1ab394;
}

/* -------------------------------------
    INVOICE
    Styles for the billing table
------------------------------------- */
.invoice {
    margin: 40px auto;
    text-align: left;
    width: 80%;
}
.invoice td {
    padding: 5px 0;
}
.invoice .invoice-items {
    width: 100%;
}
.invoice .invoice-items td {
    border-top: #eee 1px solid;
}
.invoice .invoice-items .total td {
    border-top: 2px solid #333;
    border-bottom: 2px solid #333;
    font-weight: 700;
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
<h1>CORROE DE PRUEBA</h1>
<table class="body-wrap">
    <tr>
        <td></td>
        <td class="container" width="600">
            <div class="content">
                <table class="main" width="100%" cellpadding="0" cellspacing="0">
                    <tr>
                        <td class="content-wrap">
                            <table  cellpadding="0" cellspacing="0">
                                <tr>
                                    <td>
                                        <img class="img-fluid" src="img/header.jpg"/>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="content-block">
                                        <h3>Welcom in basic email template</h3>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="content-block">
                                        Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries.
                                    </td>
                                </tr>
                                <tr>
                                    <td class="content-block">
                                        We may need to send you critical information about our service and it is important that we have an accurate email address.
                                    </td>
                                </tr>
                                <tr>
                                    <td class="content-block aligncenter">
                                        <a href="#" class="btn-primary">Confirm email address</a>
                                    </td>
                                </tr>
                              </table>
                        </td>
                    </tr>
                </table>
                <div class="footer">
                    <table width="100%">
                        <tr>
                            <td class="aligncenter content-block">Follow <a href="#">@Company</a> on Twitter.</td>
                        </tr>
                    </table>
                </div></div>
        </td>
        <td></td>
    </tr>
</table>


</body>
</html>

EOF;

echo $message;
    // To send HTML mail, the Content-type header must be set
    $headers[] = 'MIME-Version: 1.0';
    $headers[] = 'Content-type: text/html; charset=iso-8859-1';
    // Additional headers
    //$headers[] = 'To: Mary <mary@example.com>, Kelly <kelly@example.com>';
    //$headers[] = 'Cc: birthdayarchive@example.com';
    //$headers[] = 'Bcc: birthdaycheck@example.com';
    $headers[] = 'From: Omar Humberto Miranda Cossio (omiranda@servicioshola.com)';
	
    // Mail it
    mail($to, $subject, $message, implode("\r\n", $headers));
    //echo "<h3>No se ha podido conectar PHP - MySQL, verifique sus datos.</h3><hr><br>";
}



function correo_usuario($user_id,$username,$creacion,$status,$profile,$lock,$exp)
{
    //$to = 'omiranda@servicioshola.com'; // note the comma
    $to = 'Db.Admin@nuevatel.com'; // note the comma
    // Subject
    $subject = 'CREACION DE USUARIO EN BD-ODB';
    //$message = $msg;
//$message ='CREACION DE USUARIO';
$message.='<html><style>';
$message.='#control td, #control th {';
$message.='  border-collapse: collapse;';
$message.='  border: 1px solid #ddd;';
$message.='  padding: 5px;';
$message.='}';
$message.='#control th {';
$message.='  padding-top: 10px;';
$message.='  padding-bottom: 10px;';
$message.='  text-align: center;';
$message.='  background-color: #4CAF50;';
$message.='  font-family: Arial, Helvetica, sans-serif;';
$message.='  font-size: 13px;';
$message.='  color: white;';
$message.='}';
$message.='#control tr, #control td, h4{';
$message.='  padding-top: 10px;';
$message.='  padding-bottom: 10px;';
$message.='  text-align: left;';
$message.='  font-family: Arial, Helvetica, sans-serif;';
$message.='  font-size: 13px;';
$message.='  color: black;';
$message.='}';
$message.='<style><body>';
$message.='<div class="ibox float-e-margins">';
$message.='		<div class="ibox-content">';
$message.='     	<div class="table-responsive">';
$message.='     	<h4>CREACION DE USUARIO EN BD-ODB</h4>';
$message.='         	<table id="control">';
$message.='             	<thead>';
$message.='                  	<tr>';
$message.='                     	<th>USER ID</th>';
$message.='                         <th>USERNAME</th>';
$message.='                         <th>FECHA CREACION</th>';
$message.='                         <th>STATUS</th>';
$message.='                         <th>PROFILE</th>';
$message.='                         <th>FECHA BLOQUEO</th>';
$message.='                         <th>FECHA EXP</th>';
$message.='                    	</tr>';
$message.='                 </thead>';
$message.='                 <tbody>';
$message.='                 	<tr>';
$message.='                     	<td>'.$user_id.'</td>';
$message.='                         <td>'.$username.'</td>';
$message.='                         <td>'.$creacion.'</td>';
$message.='                         <td>'.$status.'</td>';
$message.='                         <td>'.$profile.'</td>';
$message.='                         <td>'.$lock.'</td>';
$message.='                         <td>'.$exp.'</td>';
$message.='                    </tr>';
$message.='               	</tbody>';
$message.='            </table>';
$message.='		</div>';
$message.='</div>';
$message.='</body></html>';
    // To send HTML mail, the Content-type header must be set
    $headers[] = 'MIME-Version: 1.0';
    $headers[] = 'Content-type: text/html; charset=iso-8859-1';

    // Additional headers
    //$headers[] = 'To: Mary <mary@example.com>, Kelly <kelly@example.com>';
    $headers[] = 'From: Omar Humberto Miranda Cossio (omiranda@servicioshola.com)';
    //$headers[] = 'Cc: birthdayarchive@example.com';
    //$headers[] = 'Bcc: birthdaycheck@example.com';

    // Mail it
    mail($to, $subject, $message, implode("\r\n", $headers));
    //echo "<h3>No se ha podido conectar PHP - MySQL, verifique sus datos.</h3><hr><br>";
}
