<?php

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../models/Usuario.php';

class LoginController {
    private $model;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->model = new Usuario();
    }

    // Exibe a tela de login
    public function index() {
        if (!empty($_SESSION['usuario_id'])) {
            header('Location: /ProjetoModelo/index.php?controller=painel&action=index');
            exit;
        }

        $viewPath = __DIR__ . '/../views/login/index.php';
        if (!file_exists($viewPath)) {
            die('View de login não encontrada em: ' . $viewPath);
        }

        require_once $viewPath;
    }

    // Processa o formulário de login
    public function logar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $login = trim($_POST['login'] ?? '');
            $senha = $_POST['senha'] ?? '';

            $db = Database::getConnection();
            $stmt = $db->prepare('SELECT * FROM tbl_usuario WHERE login = :login LIMIT 1');
            $stmt->execute(['login' => $login]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($usuario && password_verify($senha, $usuario['senha'])) {
                session_regenerate_id(true);
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nome'] = $usuario['nome'];
                $_SESSION['usuario_perfil'] = $usuario['perfil'];

                header('Location: /ProjetoModelo/index.php?controller=painel&action=index');
                exit;
            }

            $erro = 'Login ou senha incorretos!';
            $erroLogin = $erro;
            require_once __DIR__ . '/../views/login/index.php';
            return;
        }

        $this->index();
    }

    // Encerra a sessão do usuário
    public function sair() {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
        header('Location: /ProjetoModelo/index.php?controller=login&action=index');
        exit;
    }
}



/*<?php
require_once __DIR__ . '/../models/Usuario.php';

class LoginController {
    private $model;

    public function __construct() {
        // Se a sessão não estiver ativa, inicia
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->model = new Usuario();
    }

    // Exibe a tela de login
    public function index() {
        // Se já estiver logado, manda direto para a página principal
        if (isset($_SESSION['usuario_id'])) {
            header('Location: index.php?controller=painel&action=index');
            exit;
        }
        require_once __DIR__ . '/../views/login/index.php';
    }

    // Processa o formulário de login
    public function logar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $login = $_POST['login'];
            $senha = $_POST['senha'];

            // Como nosso Model não tem busca por coluna específica customizada,
            // podemos usar a conexão PDO diretamente para essa validação rápida
            $db = Database::getConnection();
            $stmt = $db->prepare("SELECT * FROM tbl_usuario WHERE login = :login");
            $stmt->execute(['login' => $login]);
            $usuario = $stmt->fetch();

            // Verifica se o usuário existe e se a senha bate
            if ($usuario && password_verify($senha, $usuario['senha'])) {
                // Cria as variáveis de sessão
                $_SESSION['usuario_id']    = $usuario['id'];
                $_SESSION['usuario_nome']  = $usuario['nome'];
                $_SESSION['usuario_perfil']= $usuario['perfil'];

                header('Location: index.php?controller=painel&action=index');
                exit;
            } else {
                $erro = "Login ou senha incorretos!";
                require_once __DIR__ . '/../views/login/index.php';
            }
        }
    }

    // Desloga do sistema
    public function sair() {
        session_destroy();
        header('Location: index.php?controller=login&action=index');
        exit;
    }
} */