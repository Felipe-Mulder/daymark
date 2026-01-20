<?php
	if (!defined("ACESSO")) {
		exit;
	}
	
	require_once "classes/models/register.class.php";
	
	class RegisterController {
		private string $username;
		private string $password;
		private string $password_repeat;
		private ?string $error = null;
		private object $model;

		public function __construct() {
			$this->model = new Register();		
		}
		
		private function isPost() {
			if ($_SERVER["REQUEST_METHOD"] === "POST") {
				return true;
			}

			return false;
		}

		private function notEmpty(string ...$keys) {
			foreach ($keys as $key) {
				if (empty($_POST[$key])) {
					return false;
				}
			}

			return true;
		}

		private function setAttributeValue(string $attribute, string $value) {
			$this->$attribute = $value;
		}

		private function validUsername() {
			$regex = "/^[a-z]{3,20}$/i";
			$result = preg_match($regex, $this->username);

			if ($result > 0) {
				return true;
			}

			return false;
		}

		private function validPassword() {
			$same_password = $this->password === $this->password_repeat;
			$password_max_byte = strlen($this->password) < 72;

			if ($same_password && $password_max_byte) {
				return true;
			}

			return false;
		}

		public function returnError() {
			return $this->error;
		}

		public function register() {
			if (!$this->isPost()) {
				return;
			}

			//Se o código abaixo for executado é porque o REQUEST METHOD enviado pelo usuário é POST

			if (!$this->notEmpty("username", "password", "password_repeat")) { //Verifica se valores foram enviados no formulário
				$this->error = "Preencha todos os campos antes de enviar o formulário.";
				return false;
			}

			$this->setAttributeValue("username", $_POST["username"]);
			$this->setAttributeValue("password", $_POST["password"]);
			$this->setAttributeValue("password_repeat", $_POST["password_repeat"]);

			if (!$this->validUsername()) {
				$this->error = "Nome de usuário inválido. Siga o padrão definido.";
				return false;
			}

			if (!$this->validPassword()) {
				$this->error = "Senha inválida. As senhas não são iguais ou elas ultrapassam 72 bytes.";
				return false;
			}

			if (!$this->model->usernameAvailable($this->username)) {
				$this->error = "Nome de usuário não está disponível.";
				return false;
			}

			$this->model->passwordHash($this->password);

			if (!$this->model->insertUser()) {
				$this->error = "Não foi possível criar a conta."; //verificar em quais situações isso poderia acontecer ou se não aconteceria tendo em vista que boa parte dos possíveis erros são exceções que serão capturadas por outro script. De qualquer forma, vale a pena estudar o código.

				return false;
			}

			return true;
		}
	}
