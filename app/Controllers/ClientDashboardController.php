<?php
class ClientDashboardController extends Controller {
    public function index(): void {
        if (!Session::isAuth()) { $this->redirect('/login'); }
        $appointments = (new Appointment())->byUser(Session::get('user_id'));
        $this->view('client/dashboard', [
            'title' => 'Meu painel',
            'appointments' => $appointments,
        ]);
    }
}