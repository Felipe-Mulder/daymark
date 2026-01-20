<?php
	if (!defined("ACESSO")) {
		exit;
	}
	require_once "classes/models/database.class.php";
	
	class Login {
		private object $database;
		private string $username;

		public function __construct() {
			$this->database = new Database();
		}

		public function userExists(string $username) {
			$sql = "select username from users where username = ?";
			$this->database->prepare($sql);

			$param = [$username];
			$result = $this->database->execute($param, false, true);

			if (count($result) === 1) {
				$this->username = $username;
				return true;
			}

			return false;
		}

		public function correctPassword(string $password) {
			$sql = "select password_hash from users where username = ?";
			$this->database->prepare($sql);

			$param = [$this->username];
			$password_hash = $this->database->execute($param, false, true)[0]["password_hash"];

			if (password_verify($password, $password_hash)) {
				return true;
			}

			return false;
		}

		public function fetchUserInformation() {
			$sql = "select id, username, registration_date from users where username = ?";
			$this->database->prepare($sql);

			$param = [$this->username];
			return $this->database->execute($param, false, true)[0];
		}
	}
