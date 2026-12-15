<?php
class SearchController extends Controller {
    public function index(): void {
        $filters = [
            'max_price' => $_GET['min_price'] ?? null,
            'specialty' => $_GET['specialty'] ?? null,
        ];
        $list = (new Psychologist())->all($filters);
        $this->view('search/index', [
            'title' => 'Encontre seu psicólogo',
            'psychologists' => $list,
            'filters' => $filters,
        ]);
    }
}