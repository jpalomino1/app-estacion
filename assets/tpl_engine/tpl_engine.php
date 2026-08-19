<?php 


	function loadTPL($name){
	
		// levanta una vista y la coloca en memoria
		return  file_get_contents('views/'.$name.'.php', "r");
	}

	
	function setVarTPL($var, $value, $tpl){
	// reemplazo de la vista en memoria 
		return str_replace("{".$var."}", $value, $tpl);
	}

	function printTPL($tpl){
	// muestra por var dump
		echo $tpl;
	}


 ?>