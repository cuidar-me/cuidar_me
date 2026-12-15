<?php
class AuthController extends Controller {
    public function showLogin(): void {
        $this->view('auth/login', ['title' => 'Entrar']);
    }

    public function showRegister(): void {
        $this->view('auth/register', ['title' => 'Criar conta']);
    }

    public function register(): void {
        $name  = $this->post('name');
        $email = $this->post('email');
        $pass  = $this->post('password');
        $conf  = $this->post('password_confirm');

        if (!$name || !$email || !$pass || !$conf) {
            Session::flash('error', 'Preencha todos os campos.');
            $this->redirect('/registro');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::flash('error', 'E-mail inválido.');
            $this->redirect('/registro');
        }
        if ($pass !== $conf) {
            Session::flash('error', 'Senhas não conferem.');
            $this->redirect('/registro');
        }

        $userModel = new User();
        if ($userModel->findByEmail($email)) {
            Session::flash('error', 'E-mail já cadastrado.');
            $this->redirect('/registro');
        }
        $userModel->create($name, $email, $pass);

        // Login automático após cadastro
        $u = $userModel->verify($email, $pass);
        Session::set('user_id', $u['id']);
        Session::set('user_name', $u['name']);
        Session::set('role', $u['role']);
        Session::flash('success', 'Bem-vindo(a), ' . $u['name'] . '!');

        $this->redirect('/painel');
    }

    public function login(): void {
        $email = $this->post('email');
        $pass  = $this->post('password');
        $u = (new User())->verify($email, $pass);
        if (!$u) {
            Session::flash('error', 'Credenciais inválidas.');
            $this->redirect('/login');
        }
        Session::set('user_id', $u['id']);
        Session::set('user_name', $u['name']);
        Session::set('role', $u['role']);
        $this->redirect('/painel');
    }

    public function logout(): void {
        session_destroy();
        $this->redirect('/');
    }
}