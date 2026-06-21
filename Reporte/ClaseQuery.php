<?PHP 
require_once('../Cnx/Cnx.php');
require_once('../Definicion/Titulo.php');
require_once('../Definicion/ThemePanel.php');
require_once('../Definicion/Cabecera.php');
require_once('../Definicion/PieJS.php');
require_once('../Definicion/Navbar.php');
require_once('../Definicion/Navside.php');

class Query
{
    private $var_recovery_area_usage='V$RECOVERY_AREA_USAGE';
    private $var_session ='V$SESSION';
    private $var_process='V$PROCESS';
    private $var_database='V$DATABASE';

    function fc_recovery_area_usage($cnx)
    {
        
        $sql = "SELECT FECHA_CONTROL
                ,	   ID_BD
                ,	   IP
                ,	   SIZE
                ,	   USED
                ,	   AVAILABLE
                ,	   CAPACITY
                ,	   CAPACIDAD
                ,	   MOUNTED
                ,    CONCAT('{x:''',IP,''',y:',CAPACIDAD,'}') CADENA
                FROM V_ESPACIO";
        $row_espacio = $cnx->prepare($sql);
        $row_espacio->execute();
        $row = $row_espacio->fetch(PDO::FETCH_ASSOC);

        return $row['CAPACIDAD'];
    }
    
    function fc_activo($cnx)
    {
        
        $sql="SELECT COUNT(A.STATUS) CANTIDAD
			FROM ".$this->var_session." A JOIN  ".$this->var_process." B ON A.PADDR = B.ADDR
			WHERE A.SQL_ID !=' ' AND A.SCHEMANAME!='SYS' AND A.STATUS='ACTIVE'";
        
        $row=$cnx->prepare($sql);
        $row->execute();
        $resultado=$row->fetch(PDO::FETCH_ASSOC);

        return $resultado['CANTIDAD'];
    }
    
    function fc_inactivo($cnx)
    {
        
        $sql="SELECT COUNT(A.STATUS) CANTIDAD
			FROM ".$this->var_session." A JOIN  ".$this->var_process." B ON A.PADDR = B.ADDR
			WHERE A.SQL_ID !=' ' AND A.SCHEMANAME!='SYS' AND A.STATUS='INACTIVE'";
        
        $row=$cnx->prepare($sql);
        $row->execute();
        $resultado=$row->fetch(PDO::FETCH_ASSOC);

        return $resultado['CANTIDAD'];
    }
    
    function fc_evento($cnx)
    {
        
        $sql="SELECT  a.event EVENTO
              FROM ".$this->var_session." a, ".$this->var_process." b
              WHERE a.event like'%archiving%'
              and a.paddr = b.addr(+)";
        
        $row=$cnx->prepare($sql);
        $row->execute();
        $resultado=$row->fetch(PDO::FETCH_ASSOC);

        return $resultado['EVENTO'];
    }

    function fc_espacio_oracle($cnx)
    {
        $sql="SELECT (SELECT NAME FROM ".$this->var_database.") NOMBRE_BD
              ,      TO_CHAR(fecha_inicio,'YY') GESTION
              ,      (SUM (GROW_EF)/12) MEGAS_CONSUMIDOS
              FROM SPOTTER.R_LOG_INCREMENTOS 
              WHERE TO_CHAR (fecha_inicio,'YY')>='21'
              GROUP by TO_CHAR (fecha_inicio,'YY')
              ORDER BY TO_CHAR (fecha_inicio,'YY') DESC";
        
        $row=$cnx->prepare($sql);
        $row->execute();
        $resultado=$row->fetch(PDO::FETCH_ASSOC);

        return $resultado['NOMBRE_BD'];   
    }
}
?>