<?php

	function newUser($email, $nombres, $pass){

	    $db = dbConnect();

	    $pass = md5(APP_TOKEN.$pass.APP_NAME);

	    $token = md5(APP_TOKEN.$email.APP_NAME);

	    $token_action = md5(APP_TOKEN.$email.time().APP_NAME);

	    mysqli_query($db,
	        "INSERT INTO `Usuario`
	        (`token`, `email`, `nombres`, `password`, `activo`, `bloqueado`, `recupero`, `token_action`, `add_date`, `update_date`)
	        VALUES
	        ('".$token."', '".$email."', '".$nombres."', '".$pass."', 0, 0, 0, '".$token_action."', NOW(), NOW())"
	    );

	    return $token_action;
	}


	function getUserByEmail($email){

		$usuarios = dbQuery(
			"SELECT * FROM `Usuario`
			WHERE `email` LIKE '".$email."'"
		);

		if(count($usuarios)>0){
			return $usuarios[0];
		}

		return false;
	}


	function getUserById($id){

		$usuarios = dbQuery(
			"SELECT * FROM `Usuario`
			WHERE `id` = ".$id
		);

		if(count($usuarios)>0){
			return $usuarios[0];
		}

		return false;
	}


	function getUserByToken($token){

		$usuarios = dbQuery(
			"SELECT * FROM `Usuario`
			WHERE `token` LIKE '".$token."'"
		);

		if(count($usuarios)>0){
			return $usuarios[0];
		}

		return false;
	}


	function getUserByTokenAction($token_action){

		$usuarios = dbQuery(
			"SELECT * FROM `Usuario`
			WHERE `token_action` LIKE '".$token_action."'"
		);

		if(count($usuarios)>0){
			return $usuarios[0];
		}

		return false;
	}


	function blockUser($id){

	    $db = dbConnect();

	    $token_action = md5(APP_TOKEN.$id.time().APP_NAME);

	    mysqli_query($db,
	        "UPDATE `Usuario`
	        SET `bloqueado` = 1,
	            `token_action` = '".$token_action."',
	            `blocked_date` = NOW(),
	            `update_date` = NOW()
	        WHERE `id` = ".$id
	    );

	    return $token_action;
	}
	function recoveryUser($id){

	    $db = dbConnect();

	    $token_action = md5(APP_TOKEN.$id.time().APP_NAME);

	    mysqli_query($db,
	        "UPDATE `Usuario`
	        SET `recupero` = 1,
	            `token_action` = '".$token_action."',
	            `recover_date` = NOW(),
	            `update_date` = NOW()
	        WHERE `id` = ".$id
	    );

	    return $token_action;
	}
?>
