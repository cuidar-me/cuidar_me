<?php
class PsychologistController extends Controller {
    public function show(string $id): void {
        $p = (new Psychologist())->find((int)$id);
        if (!$p) { http_response_code(404); die('Psicólogo não encontrado'); }
        $this->view('psychologist/show', ['title' => $p['name'], 'psychologist' => $p]);
    }
}