<?php
	if (!defined("ACESSO")) {
		exit;
	}

	$title = "DayMark - Criar conta";
	$heading = "Criar conta";

	require_once "partials/head.php";
?>

<main>
	<div class="rl-form">
		<form method="post" action="/register">
			<label for="username">Digite um nome de usuário: </label>
			<input type="text" name="username" id="username" placeholder="Nome de usuário..." pattern="^[a-zA-z]{3,20}$" required>

			<label for="password">Digite uma senha: </label>
			<input type="password" name="password" id="password" placeholder="Senha..." required>
			<p>
				<small>
					A senha deve ter no máximo 72 bytes.
				</small>
			</p>

			<label for="password_repeat">Digite a senha novamente: </label>
			<input type="password" name="password_repeat" id="password_repeat" placeholder="Senha..." required>

			<button type="submit">Criar conta</button>
		</form>
	</div>
</main>

<?php require_once "partials/foot.php";
