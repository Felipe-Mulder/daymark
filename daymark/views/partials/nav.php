<?php
	if (!defined("ACESSO")) {
		exit;
	}
?>

<nav>
	<a href="/">
		<img src="image/logo.png" alt="Logo do website DayMark" width="260" height="66" id="logo">
	</a>
	
	<ul>
		<li>
			<a href="/">
				Página inicial
			</a>
		</li>

		<?php if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"]) : ?>

			<li>
				<a href="/profile">
					Meu perfil
				</a>
			</li>
		
			<li>
				<a href="/logout">
					Sair
				</a>
			</li>

		<?php else : ?>
			<li>
				<a href="/register">
					Criar conta
				</a>
			</li>
		
			<li>
				<a href="/login">
					Entrar
				</a>
			</li>
		<?php endif; ?>
	</ul>
</nav>
