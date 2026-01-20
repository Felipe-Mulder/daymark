<?php
	class Logout {

		private function unsetCookie() {
			setcookie("PHPSESSID", "", time() - 100, "/");
		}

		private function cleanSession() {
			unset($_SESSION["user"]);
			unset($_SESSION["logged_in"]);
		}

		private function deleteSessFile() {
			session_destroy();
		}

		public function logout() {
			$this->unsetCookie();
			$this->cleanSession();
			$this->deleteSessFile();

			header("location: /");
			exit;
		}	
	}
