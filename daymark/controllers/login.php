<?php
	if (!defined("ACESSO")) {
		exit;
	}

	require_once "classes/controllers/login.controller.php";
	
	try {
		$login = new LoginController();

		if ($login->login() === false) {
			$_SESSION["error_message"] = $login->returnError();
		}	
	} catch (Exception $e) {
		$_SESSION["error_message"] = $e->getMessage();
	}

	require_once "views/login.view.php";
