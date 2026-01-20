<?php
	if (!defined("ACESSO")) {
		exit;
	}
	
	require_once "classes/models/login.class.php";

	class LoginController {
		private string $error;
		private object $model;

		private string $username;
		private string $password;

		public function __construct() {
			$this->model = new Login();
		}
		
		private function isPost() {
			if ($_SERVER["REQUEST_METHOD"] === "POST") {
				return true;
			}

			return false;
		}

		private function notEmpty(string ...$keys) {
			foreach ($keys as $key) {
				if (!empty($_POST[$key])) {
					continue;
				}

				return false;
			}

			return true;
		}

		private function setAttributeValue(string $attribute, string $value) {
			$this->$attribute = $value;
		}

		public function returnError() {
			return $this->error;
		}

		public function login() {
			if (!$this->isPost()) {
				return;
			}

			if (!$this->notEmpty("username", "password")) {
				$this->error = "Preencha todos os campos antes de enviar o formulário.";
				return false;
			}

			$this->setAttributeValue("username", $_POST["username"]);
			$this->setAttributeValue("password", $_POST["password"]);

			//verificar se o usuário existe
			if (!$this->model->userExists($this->username)) {
				$this->error = "Usuário não existe.";
				return false;
			}
			
			//verificar se a senha está correta usando a função password_verify()
			if (!$this->model->correctPassword($this->password)) {
				$this->error = "Senha incorreta.";
				return false;
			}
			
			//regenerar o id de sessão
			if (!session_regenerate_id(true)) {
				$this->error = "Falha ao regenerar sua sessão.";
				return false;
			}
			
			//buscar os valores necessários e atribuir eles à variável de sessão ($_SESSION)
			$userInformation = $this->model->fetchUserInformation();

			$_SESSION["user"]["id"] = $userInformation["id"];
			$_SESSION["user"]["username"] = htmlspecialchars($userInformation["username"]);
			$_SESSION["user"]["registration_date"] = date("d/m/y", strtotime($userInformation["registration_date"]));
			$_SESSION["logged_in"] = true;

			header("location: /");
			exit;
		}
	}
