<?php
	if (!defined("ACESSO")) {
		exit;
	}

	require_once "includes/isLoggedIn.class.php";
	require_once "classes/controllers/logout.controller.php";
	
	$logged_in = new LoggedIn();
	$logged_in->ensureAuthenticated();

	$logout = new Logout();

	$logout->logout();
