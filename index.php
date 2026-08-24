<?php 


	/**
	 * 
	 * El index trabaja como un router de controladores
	 * 
	 * 
	 * */

	session_start();

	// cargo las credenciales de acceso 
	require_once 'config.php';
	// cargo la conexion a l base de datos
	require_once 'models/DBAbstrac.php';
	// carga el motor de plantillas
	require_once 'assets/tpl_engine/tpl_engine.php';


	/**
	 * 
	 * Router
	 * 
	 * */

	// variable de entrada por defecto es landing
	$slug = "landing";

	// si existe por get slug
	if(isset($_GET['slug'])){
		// capturo slug por GET
		$slug = $_GET['slug'];
	}

	if(!file_exists('controllers/'.$slug.'Controller.php')){
		$slug = "error404";
	}


	/***
	 * 
	 * firewall para bloquear accesos
	 * 
	 * */

	if(isset($_SESSION['id_usuario'])){
	   if($slug!="profile" && $slug!="panel" && $slug!="detalle" && $slug!="logout" && $slug!="blocked" && $slug!="reset" && $slug!="administrator" && $slug!="map"){
	        $slug="panel";
	    }
	}

	// carga el controlador correspondiente en slug
	require_once 'controllers/'.$slug.'Controller.php';



 ?>