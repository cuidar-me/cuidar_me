<?php
class HomeController extends Controller {
    public function index(): void {
        $this->view('home/index', [
            'title' => 'Cuidar.me — Cuidando da sua saúde mental',
            'config' => $this->config,
        ]);
    }

    public function professionals(): void {
        $this->view('home/professionals', [
            'title' => 'Para Profissionais — Cuidar.me',
            'config' => $this->config,
        ]);
    
}

}