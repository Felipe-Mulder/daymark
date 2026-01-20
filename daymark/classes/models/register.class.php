<?php
	if (!defined("ACESSO")) {
		exit;
	}
	
	require_once "database.class.php";
	
	class Register {
		private object $database;
		private string $username;
		private string $password_hash;

		public function __construct() {
			$this->database = new Database();
		}
		
		public function usernameAvailable(string $username) {
			$sql = "select username from users where username = ?";
			$this->database->prepare($sql);

			$param = [$username];
			$result = $this->database->execute($param, false, true);

			if (count($result) > 0) {
				return false;
			}

			$this->username = $username;
			return true;
		}

		public function passwordHash(string $password) {
			$this->password_hash = password_hash($password, PASSWORD_DEFAULT);
		}

		public function insertUser() {
			//id, username, password_hash, registration_date

			$sql = "insert into users (username, password_hash) values (?, ?)";
			$this->database->prepare($sql);

			$param = [$this->username, $this->password_hash];
			$this->database->execute($param, true);

			if ($this->database->returnAffectedRows() === 1) {
				return true;
			}

			return false;
		}
	}
