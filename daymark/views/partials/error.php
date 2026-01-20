<?php
	if (!defined("ACESSO")) {
		exit;
	}

	if (isset($_SESSION["error_message"])) : ?>
		<div class="error_message">
			<p>
				<?= $_SESSION["error_message"]; ?>
				<?php unset($_SESSION["error_message"]); ?>
			</p>
		</div>
	<?php endif; ?>
