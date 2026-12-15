<?php
class BookingController extends Controller {
    public function create(string $id): void {
        // Regra do prompt: agendar exige cadastro simples
        if (!Session::isAuth()) {
            Session::flash('error', 'Cadastre-se para agendar sua consulta.');
            $this->redirect('/registro');
        }
        $p = (new Psychologist())->find((int)$id);
        if (!$p) { http_response_code(404); die('Psicólogo não encontrado'); }
        $this->view('booking/create', ['title' => 'Agendar consulta', 'psychologist' => $p]);
    }

    public function store(string $id): void {
        if (!Session::isAuth()) { $this->redirect('/registro'); }
        $date = $this->post('date');
        $time = $this->post('time');
        if (!$date || !$time) {
            Session::flash('error', 'Selecione data e horário.');
            $this->redirect('/agendar/' . $id);
        }
        (new Appointment())->create(Session::get('user_id'), (int)$id, $date, $time);
        Session::flash('success', 'Consulta solicitada com sucesso!');
        $this->redirect('/painel');
    }
}