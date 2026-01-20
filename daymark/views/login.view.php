<?php
	if (!defined("ACESSO")) {
		exit;
	}

	$title = "DayMark - Login";
	$heading = "Login";

	require_once "partials/head.php";
?>

<main>
	<div class="rl-form">
		<form method="post" action="/login">
			<label for="username">Digite o seu nome de usuário: </label>
			<input type="text" name="username" id="username" placeholder="Nome de usuário..." required>

			<label for="password">Digite a sua senha: </label>
			<input type="password" name="password" id="password" placeholder="Senha..." required>

			<button type="submit">Login</button>
		</form>
	</div>
</main>

<?php require_once "partials/foot.php";
