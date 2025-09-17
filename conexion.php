<?PHP
function conectate(){

		$serverName = "WILMARALASTRE"; //serverName\instanceName
		$connectionInfo = array( "Database"		=>"REPORTEWEB",
								 "UID"	   		=>"sa",
								 "PWD"	   		=>"qwerty77",
								 "CharacterSet" =>"UTF-8"
								 );
		$conn = sqlsrv_connect( $serverName, $connectionInfo);
	
		if( $conn  == false) {
			 echo "Conexión no se pudo establecer.<br />";
			 die( print_r( sqlsrv_errors(), true));
		}else{
			return $conn;
		}
}
?>