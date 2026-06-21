<?PHP
require_once("../Cnx/Cnx.php");
require_once("../Definicion/Titulo.php");
require_once("../Definicion/ThemePanel.php");
require_once("../Definicion/Cabecera.php");
require_once("../Definicion/PieJS.php");
require_once("../Definicion/Navbar.php");
require_once("../Definicion/Navside.php");

$sql = "SELECT FECHA_CONTROL
		,	   ID_BD
		,	   IP
		,	   SIZE
		,	   USED
		,	   AVAILABLE
		,	   CAPACITY
		,	   CAPACIDAD
		,	   MOUNTED
		FROM V_ESPACIO";
$row_espacio = $cnx->prepare($sql);
$row_espacio->execute();
$row = $row_espacio->fetch(PDO::FETCH_ASSOC);

?>
		
<div class="table-responsive">
    <table id="datatableDefault" class="table text-nowrap w-100 table-striped table-bordered table-hover dataTables-example">
        <thead>
            <tr>
                <th>FECHA CONTROL</th>
                <th>IP</th>
                <th>SIZE</th>
                <th>USED</th>
                <th>AVAILABLE</th>
                <th>CAPACITY</th>
                <!-- <th>CONEXIONES A BD</th> -->
                <th>ESTADO</th>
                <th>MONTADO:</th>
            </tr>     
        </thead>
        <tbody>
            <?PHP do{?>
                <tr>
                    <td><?PHP echo $row['FECHA_CONTROL'] ; ?></td>
                    <td><a href="RepEspacioDashboard.php?CODIGO=<?PHP echo $row['ID_BD']?>" target="_blank"><?PHP echo $row['IP'] ; ?></a></td>
                    
                    <td><?PHP echo $row['SIZE'] ; ?></td>
                    <td><?PHP echo $row['USED'] ; ?></td>
                    <td><?PHP echo $row['AVAILABLE'] ; ?></td>
                    <td><?PHP echo $row['CAPACITY'] ; ?></td>
                    <td>
                        <?PHP if($row['CAPACIDAD']>=95){?>
                            <div class="alert-danger" align="center">
                                ALERTA
                            </div>
                        <?PHP } else if($row['CAPACIDAD']>=90 && $row['CAPACIDAD']<=94 ){ ?>
                            <div class="alert-warning" align="center">
                                ADVERTENCIA
                            </div>
                        <?PHP } else{ ?>
                            <div class="alert-success" align="center">
                                CORRECTO
                            </div>
                        <?PHP } ?>
                    </td>
                    <!-- <td><?PHP echo $row['CONEXIONES'] ; ?></td> -->
                    <td><?PHP echo $row['MOUNTED'] ; ?></td>
                </tr>
            <?PHP }while($row = $row_espacio->fetch(PDO::FETCH_ASSOC))?> 
        </tbody>
    </table>
</div>
            