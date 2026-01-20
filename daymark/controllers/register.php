<?php
	if (!defined("ACESSO")) {
		exit;
	}

	require_once "classes/controllers/register.controller.php";

	try {
		$register = new RegisterController();

		if ($register->register()) {
			header("location: /login");
			exit;
		}

		if (is_string($register->returnError())) {
			$_SESSION["error_message"] = $register->returnError();
		}
	} catch (Exception $e) {
		$_SESSION["error_message"] = $e->getMessage();
	}
	
	require_once "views/register.view.php";
