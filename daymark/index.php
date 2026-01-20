<?php
	define("ACESSO", true);
	
	require_once "classes/controllers/router.controller.php";
	
	session_start();

	$router = new Router();

	$router->addFile("/", "controllers/index.php");
	$router->addFile("/register", "controllers/register.php");
	$router->addFile("/login", "controllers/login.php");
	$router->addFile("/logout", "controllers/logout.php");

	$router->route();
