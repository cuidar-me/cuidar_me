<?php
class AdminDashboardController extends Controller {
    public function index(): void {
        if (!Session::isAuth() || !Session::isAdmin()) {
            Session::flash('error', 'Acesso restrito.');
            $this->redirect('/login');
        }
        $this->view('admin/dashboard', [
            'title' => 'Painel Administrativo',
            'stats' => [
                'total_users' => count($_SESSION['users'] ?? []),
                'total_appointments' => count($_SESSION['appointments'] ?? []),
                'total_psychologists' => count((new Psychologist())->all()),
            ],
        ], 'admin');
    }
}