<?php
	if (!defined("ACESSO")) {
		exit;
	}
?>

<!doctype html>
<html lang="pt-br">
	<head>
		<meta charset="utf-8">
		<title>
			<?= $title; ?>
		</title>

		<meta name="viewport" content="width=device-width, initial-scale=1.0">

		<meta name="author" content="Felipe">

		<link rel="stylesheet" type="text/css" href="style/style.css">
	</head>

	<body>
		<?php
			require_once "nav.php";
			require_once "header.php";
			require_once "error.php";
