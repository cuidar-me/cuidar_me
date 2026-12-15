<?php $base = $config['base_url']; ?>

<!-- Hero para Profissionais -->
<section class="hero" style="background: var(--primary);">
  <div class="hero-inner">
    <span style="font-weight: 600; letter-spacing: 1px; font-size: 0.9rem;">PARA PSICÓLOGOS</span>
    <h1>Faça a diferença na vida das pessoas sem sair de casa.</h1>
    <p>Junte-se à Cuidar.me, gerencie sua agenda, receba pacientes e foque no que realmente importa: o cuidado.</p>
    <a href="<?= $base ?>/registro" class="btn btn-white btn-lg">Quero ser um profissional parceiro</a>
  </div>
</section>

<!-- Vantagens -->
<section class="section fade-up" style="padding: 5rem 20px; max-width: 1200px; margin: 0 auto;">
  <h2 style="text-align: center; margin-bottom: 3rem; font-size: 2rem;">Por que fazer parte da Cuidar.me?</h2>

  <div class="how-grid">
    <!-- Agenda -->
    <div class="form-card benefit-card">
      <div class="icon-circle" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
             stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg">
          <rect x="3" y="5" width="18" height="16" rx="2"/>
          <path d="M3 10h18"/>
          <path d="M8 3v4M16 3v4"/>
        </svg>
      </div>
      <h3>Agenda Inteligente</h3>
      <p style="color: var(--text-muted);">Nós cuidamos da sua agenda. Você define os horários e o sistema faz o resto.</p>
    </div>

    <!-- Recebimento -->
    <div class="form-card benefit-card">
      <div class="icon-circle" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
             stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg">
          <circle cx="12" cy="12" r="9"/>
          <path d="M12 7v10M9.5 9.5c0-1 1-1.8 2.5-1.8s2.5.8 2.5 1.8-1 1.7-2.5 2-2.5 1-2.5 2 1 1.8 2.5 1.8 2.5-.8 2.5-1.8"/>
        </svg>
      </div>
      <h3>Recebimento Garantido</h3>
      <p style="color: var(--text-muted);">O paciente paga pela plataforma e você recebe direto na sua conta de forma segura.</p>
    </div>

    <!-- Alcance -->
    <div class="form-card benefit-card">
      <div class="icon-circle" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
             stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg">
          <circle cx="12" cy="12" r="9"/>
          <path d="M3 12h18"/>
          <path d="M12 3c2.5 2.5 3.8 5.7 3.8 9s-1.3 6.5-3.8 9c-2.5-2.5-3.8-5.7-3.8-9S9.5 5.5 12 3z"/>
        </svg>
      </div>
      <h3>Alcance Nacional</h3>
      <p style="color: var(--text-muted);">Atenda pacientes de todo o Brasil através do nosso consultório virtual integrado.</p>
    </div>
  </div>
</section>

<!-- Depoimento / Autoridade -->
<section class="fade-up" style="background: var(--surface); padding: 4rem 20px; border-top: 1px solid var(--border);">
  <div class="testimonial">
    <img class="testimonial-photo"
         src="<?= $base ?>/assets/img/img_Felipe_Carvalho.jpg"
         alt="Felipe Carvalho, psicólogo idealizador da Cuidar.me"
         width="72" height="72"
         loading="lazy" decoding="async">
    <div class="testimonial-quote">
      <p>"A plataforma foi idealizada para dar suporte e autonomia ao profissional de psicologia. Queremos que você foque no paciente, e nós na tecnologia."</p>
      <strong>— Felipe Carvalho, Psicólogo e Idealizador</strong>
    </div>
  </div>
</section>