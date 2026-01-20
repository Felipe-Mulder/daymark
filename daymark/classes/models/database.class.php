<?php
	if (!defined("ACESSO")) {
		exit;
	}
	
	class Database {
		private object $pdo;
		private object $statement;
		private int $affected_rows;
		private string $error_message;

		public function __construct() {
			try {
				require_once "config.php";
				
				$this->pdo = new PDO($dsn, $db_username, $db_password);
			} catch (PDOException $e) {
				//Construir mensagem amigável com base nas informações contidas no objeto referenciado por $e
				//Lançar uma exceção com a mensagem amigável

				$this->friendlyMessage($e);
				$this->throwException();
			}
		}

		public function prepare(string $sql) {
			try {
				$this->statement = $this->pdo->prepare($sql);
			} catch (PDOException $e) {
				$this->friendlyMessage($e);
				$this->throwException();
			}
		}

		public function execute(array $param = [], bool $count_row = false, bool $return_result = false) {
			try {
				$this->statement->execute($param);

				if ($count_row) {
					$this->affected_rows = $this->statement->rowCount();
				}

				if ($return_result) {
					return $this->statement->fetchAll(PDO::FETCH_ASSOC);
				}

				return true;
				
			} catch (PDOException $e) {
				$this->friendlyMessage($e);
				$this->throwException();
			}
		}

		public function returnAffectedRows() {
			return $this->affected_rows;
		}

		private function friendlyMessage(object $e) {
			$error_code = $e->getCode();

			switch ($error_code) {
				case "08001":
					$this->error_message = "Falha ao criar uma conexão com o banco de dados.";
					break;
				case "23000":
					$this->error_message = "Esse valor já existe no banco de dados.";
					break;
				case "42S02":
					$this->error_message = "A tabela não existe no banco de dados.";
					break;
				case "42000":
					$this->error_message = "Erro na sintaxe da query ou falta de permissão para realizar a operação.";
					break;
				case "22001":
					$this->error_message = "String muito longa para a coluna.";
					break;
				case "1049":
					$this->error_message = "Banco de dados inexistente.";
					break;
				case "1054":
					$this->error_message = "Coluna desconhecida. Erro na sintaxe?";
					break;
				default:
					$this->error_message = "Ocorreu um erro com o banco de dados.";	
			}
		}

		private function throwException() {
			throw new Exception($this->error_message);
		}
	}
