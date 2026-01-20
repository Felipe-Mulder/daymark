<?php
	if (!defined("ACESSO")) {
		exit();
	}
	
	class Router {
		private string $file;
		private array $files;

		public function addFile(string $key, string $value) {
			$this->files[$key] = $value;
		}

		public function getRequestedFile() {
			$this->file = parse_url($_SERVER["REQUEST_URI"])["path"];
		}

		public function getFile() {
			if (array_key_exists($this->file, $this->files)) {
				require_once $this->files[$this->file];
				exit("");
			}

			$this->notFound();
		}

		private function notFound() {
			http_response_code(404);
			exit("");
		}

		public function route() {
			$this->getRequestedFile();
			$this->getFile();
		}
	}
