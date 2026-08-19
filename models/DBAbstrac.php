<?php 


	/**
	 * 
	 * En este archivo se creara la conexion a la base de datos
	 *
	 * metodo: funciones o por objetos
	 *  
	 * */


	function dbConnect(){
		return mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
	}


	function dbQuery($query){
		$db = dbConnect();
		$response = mysqli_query($db, $query);
		return mysqli_fetch_all($response);
	}


 ?>