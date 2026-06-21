<?PHP 
class ClusterModel extends Cnx
{
	private $cnx;
	private $listado;
	
	function __construct() {
      // print "En el constructor BaseClass\n";
   }
   
	public function ListaReplica()
	{
		$cnx = parent::conectar(); parent::conectarNodo();
		$sql="SELECT MEMBER_HOST
			  ,      MEMBER_PORT
			  , 	 MEMBER_STATE
			  , 	 MEMBER_ROLE 
			  FROM performance_schema.replication_group_members
			  ORDER BY MEMBER_HOST";
		try
		{
			$lista_replica = $cnxNodo->prepare($sql);
			$lista_replica->execute();
			
			while($row_lista = $lista_replica->fetch(PDO::FETCH_ASSOC)) {
                $this->listado[]=$row_lista;
            }
			parent::desconectarNodo($cnxNodo);
            return $this->listado;
		} 
		catch(PDOException $e)
		{
			parent::desconectarNodo($cnxNodo);
			die( "Error Mostrar ListaReplica " . $e->getMessage() ."<br />"); // ."<br />" salto de linea
		}
	}
   public function Insert($page_sumary,$pages,$bytes,$porcentaje)
	{
		try
		{
			$cnx = parent::conectarMysql();
			$sql = "INSERT INTO ram ( FECHA_CONTROL
									, PAGE_SUMARY
									, PAGES
									, BYTES
									, PORCENTAJE)
							 VALUES ( NOW()
									, :page_sumary
									, :pages
									, :bytes
									, :porcentaje
									)";
			$stm = $cnx->prepare($sql);
			$stm->bindValue(':page_sumary',$page_sumary);
			$stm->bindValue(':pages',$pages);
			$stm->bindValue(':bytes',$bytes);
			$stm->bindValue(':porcentaje',$porcentaje);
			
			$insert= $stm->execute();
			//$row = $insert->fetch(PDO::FETCH_ASSOC);
			//$num_rows = $insert->rowCount();
			
			parent::desconectarMysql($cnx);
            return $num_rows;
		} 
		catch(PDOException $e)
		{
			parent::desconectarMysql($cnx);
			die( "Error Mostrar ListaReplica " . $e->getMessage() ."<br />"); // ."<br />" salto de linea
		}
		
	}
	
/*	public function ListaReplica()
	{
		$cnxNodo = parent::conectarNodo();
		$sql="SELECT MEMBER_HOST
			  ,      MEMBER_PORT
			  , 	 MEMBER_STATE
			  , 	 MEMBER_ROLE 
			  FROM performance_schema.replication_group_members
			  ORDER BY MEMBER_HOST";
		try
		{
			$lista_replica = $cnxNodo->prepare($sql);
			$lista_replica->execute();
			
			while($row_lista = $lista_replica->fetch(PDO::FETCH_ASSOC)) {
                $this->listado[]=$row_lista;
            }
			parent::desconectarNodo($cnxNodo);
            return $this->listado;
		} 
		catch(PDOException $e)
		{
			parent::desconectarNodo($cnxNodo);
			die( "Error Mostrar ListaReplica " . $e->getMessage() ."<br />"); // ."<br />" salto de linea
		}
	}
	
	public function ListaFiltroReplica($var_host)
	{
		$cnxNodo = parent::conectarNodo();
		$sql="SELECT MEMBER_HOST
			  ,      MEMBER_PORT
			  , 	 MEMBER_STATE
			  , 	 MEMBER_ROLE 
			  FROM performance_schema.replication_group_members
			  WHERE MEMBER_HOST = '$var_host'";
		try
		{
			$lista_replica = $cnxNodo->prepare($sql);
			$lista_replica->execute();
			$row = $lista_replica->fetch(PDO::FETCH_ASSOC);
			$num_rows = $lista_replica->rowCount();
			
			parent::desconectarNodo($cnxNodo);
            return $num_rows;
		} 
		catch(PDOException $e)
		{
			parent::desconectarNodo($cnxNodo);
			die( "Error Mostrar ListaReplica " . $e->getMessage() ."<br />"); // ."<br />" salto de linea
		}
	}*/
	
	
}
?>