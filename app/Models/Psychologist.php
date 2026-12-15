<?php
class Psychologist extends Model {
    /** Mock de dados — em produção: SELECT com JOINs */
    public function all(array $filters = []): array {
        $all = [
            ['id'=>1,'name'=>'Psicóloga Ana Souza','specialty'=>'Ansiedade e Depressão','price'=>180,'crp'=>'06/12345','rating'=>4.9,'bio'=>'Psicóloga clínica com foco em TCC...','photo'=>'assets/img/random-person(0)woman.jpeg'],
            ['id'=>2,'name'=>'Psicólogo Bruno Lima','specialty'=>'Terapia de Casal','price'=>220,'crp'=>'06/54321','rating'=>4.8,'bio'=>'Especialista em relacionamentos...','photo'=>'assets/img/random-person(2).jpeg'],
            ['id'=>3,'name'=>'Psicóloga Camila Reis','specialty'=>'Infanto-Juvenil','price'=>160,'crp'=>'06/98765','rating'=>5.0,'bio'=>'Atendimento lúdico para crianças...','photo'=>'assets/img/random-person(1)woman.jpeg'],
            ['id'=>4,'name'=>'Psicólogo Felipe Carvalho','specialty'=>'Psicologia Clínica','price'=>200,'crp'=>'06/00001','rating'=>5.0,'bio'=>'Idealizador da Cuidar.me. +10 anos de experiência clínica...','photo'=>'assets/img/img_Felipe_Carvalho.jpg'],
            ['id'=>5,'name'=>'Psicóloga Mariana Alves','specialty'=>'Transtornos Alimentares','price'=>250,'crp'=>'06/11223','rating'=>4.7,'bio'=>'Abordagem humanista focada na relação corpo e mente...','photo'=>'assets/img/random-person(4)woman.jpeg'],
            ['id'=>6,'name'=>'Psicólogo Rodrigo Nogueira','specialty'=>'Burnout e Estresse','price'=>190,'crp'=>'06/44556','rating'=>4.9,'bio'=>'Focado em saúde mental corporativa e esgotamento profissional...','photo'=>'assets/img/random-person(3).jpeg'],
            ['id'=>7,'name'=>'Psicóloga Beatriz Fonseca','specialty'=>'Luto e Perdas','price'=>210,'crp'=>'06/77889','rating'=>5.0,'bio'=>'Especialista em processos de luto e transições de vida...','photo'=>'assets/img/random-person(8)woman.jpeg'],
            ['id'=>8,'name'=>'Psicólogo Thiago Martins','specialty'=>'Dependência Química','price'=>230,'crp'=>'06/33445','rating'=>4.6,'bio'=>'Atuação com dependentes químicos e familiares...','photo'=>'assets/img/random-person(5).jpeg'],
            ['id'=>9,'name'=>'Psicóloga Juliana Prado','specialty'=>'Autoestima e Ansiedade','price'=>170,'crp'=>'06/55667','rating'=>4.8,'bio'=>'Terapia Cognitivo-Comportamental focada em autoconhecimento...','photo'=>'assets/img/random-person(10)woman.jpeg'],
            ['id'=>10,'name'=>'Psicólogo Lucas Fernandes','specialty'=>'Fobias e Pânico','price'=>200,'crp'=>'06/66778','rating'=>4.9,'bio'=>'Intervenção rápida para crises de pânico e transtornos de ansiedade...','photo'=>'assets/img/random-person(6).jpeg'],
            ['id'=>11,'name'=>'Psicóloga Patricia Rocha','specialty'=>'Depressão Pós-Parto','price'=>240,'crp'=>'06/88776','rating'=>4.9,'bio'=>'Apoio especializado para mães no puerpério e maternidade real...','photo'=>'assets/img/random-person(11)woman.jpeg'],
            ['id'=>12,'name'=>'Psicólogo André Santos','specialty'=>'Saúde do Homem','price'=>180,'crp'=>'06/99887','rating'=>4.5,'bio'=>'Espaço de escuta acolhedora para questões masculinas e masculinidade...','photo'=>'assets/img/random-person(7).jpeg'],
            ['id'=>13,'name'=>'Psicóloga Fernanda Costa','specialty'=>'TDAH Adulto','price'=>260,'crp'=>'06/77665','rating'=>5.0,'bio'=>'Foco em organização, rotina e manejo de sintomas do TDAH em adultos...','photo'=>'assets/img/random-person(18)woman.jpeg'],
            ['id'=>14,'name'=>'Psicólogo Gabriel Rocha','specialty'=>'Terapia do Esquema','price'=>220,'crp'=>'06/55443','rating'=>4.8,'bio'=>'Ajuda a ressignificar padrões de comportamento repetitivos e traumas...','photo'=>'assets/img/random-person(12).jpeg'],
            ['id'=>15,'name'=>'Psicóloga Helena Martins','specialty'=>'Saúde Mental na Terceira Idade','price'=>200,'crp'=>'06/33221','rating'=>4.9,'bio'=>'Acolhimento para idosos e seus familiares, focando em qualidade de vida...','photo'=>'assets/img/random-person(19)woman.jpeg'],
            ['id'=>16,'name'=>'Psicólogo Igor Ferreira','specialty'=>'Terapia de Casal e Família','price'=>280,'crp'=>'06/11009','rating'=>4.7,'bio'=>'Mediação de conflitos e construção de relacionamentos mais saudáveis...','photo'=>'assets/img/random-person(13).jpeg'],
            ['id'=>17,'name'=>'Psicóloga Jéssica Oliveira','specialty'=>'Estresse e Ansiedade Social','price'=>190,'crp'=>'06/22334','rating'=>4.8,'bio'=>'Trabalho com exposição gradual e habilidades sociais para timidez...','photo'=>'assets/img/random-person(20)woman.jpeg'],
            ['id'=>18,'name'=>'Psicólogo Kevin Almeida','specialty'=>'Comunidade LGBTQIAP+','price'=>210,'crp'=>'06/44556','rating'=>5.0,'bio'=>'Terapia afirmativa e acolhedora para a comunidade e questões de identidade...','photo'=>'assets/img/random-person(14).jpeg'],
            ['id'=>19,'name'=>'Psicóloga Larissa Barbosa','specialty'=>'Psicologia do Esporte','price'=>250,'crp'=>'06/66778','rating'=>4.9,'bio'=>'Foco no desempenho, pressão psicológica e saúde mental de atletas...','photo'=>'assets/img/random-person(21)woman.jpeg'],
            ['id'=>20,'name'=>'Psicólogo Marcelo Pires','specialty'=>'Adolescentes e Jovens','price'=>170,'crp'=>'06/88990','rating'=>4.8,'bio'=>'Linguagem acessível para ajudar jovens a lidar com pressões e descobertas...','photo'=>'assets/img/random-person(15).jpeg'],
            ['id'=>21,'name'=>'Psicóloga Natália Ribeiro','specialty'=>'Compulsão Alimentar','price'=>230,'crp'=>'06/99112','rating'=>4.7,'bio'=>'Abordagem integrativa para a relação com a comida e imagem corporal...','photo'=>'assets/img/random-person(22)woman.jpeg'],
            ['id'=>22,'name'=>'Psicólogo Otávio Nunes','specialty'=>'Ansiedade Generalizada','price'=>180,'crp'=>'06/11334','rating'=>4.6,'bio'=>'Foco em mindfulness e técnicas de relaxamento para crises de ansiedade...','photo'=>'assets/img/random-person(16).jpeg'],
            ['id'=>23,'name'=>'Psicóloga Paula Fernandes','specialty'=>'Borderline e Regulação Emocional','price'=>290,'crp'=>'06/22556','rating'=>5.0,'bio'=>'Acolhimento intensivo para manejo de emoções e relações interpessoais...','photo'=>'assets/img/random-person(23)woman.jpeg'],
            ['id'=>24,'name'=>'Psicólogo Rafael Teixeira','specialty'=>'Carreira e Transição Profissional','price'=>210,'crp'=>'06/33778','rating'=>4.8,'bio'=>'Apoio na busca de propósito, transição de carreira e realização profissional...','photo'=>'assets/img/random-person(17).jpeg'],
        ];
        if (!empty($filters['max_price'])) {
            $all = array_filter($all, fn($p) => $p['price'] <= (int)$filters['max_price']);
        }
        if (!empty($filters['specialty'])) {
            $all = array_filter($all, fn($p) => stripos($p['specialty'], $filters['specialty']) !== false);
        }
        return array_values($all);
    }

    public function find(int $id): ?array {
        foreach ($this->all() as $p) { if ($p['id'] === $id) return $p; }
        return null;
    }
}