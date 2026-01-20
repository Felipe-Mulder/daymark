<?php
	if (!defined("ACESSO")) {
		exit;
	}

	class LoggedIn {
		private function isLoggedIn() {
			if (isset($_SESSION["user"]) && $_SESSION["logged_in"] === true) {
				return true;
			}

			return false;
		}

		private function redirect() {
			header("location: /login");
			exit;
		}

		public function ensureAuthenticated() {
			if (!$this->isLoggedIn()) {
				$this->redirect();
			}			
		}
	}
