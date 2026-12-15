<?php $base = $config['base_url']; ?>

<!-- Hero Section -->
<section class="hero">
  <!-- 3. Linha contínua sutil em SVG atravessando o fundo teal -->
  <div class="hero-line" aria-hidden="true">
    <svg viewBox="0 0 1200 400" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M -50 320 C 200 120, 420 380, 650 200 S 1050 60, 1260 260"
            stroke="#FFFFFF" stroke-width="3" fill="none" stroke-linecap="round"/>
      <path d="M -50 360 C 250 180, 480 420, 720 240 S 1100 120, 1260 300"
            stroke="#FFFFFF" stroke-width="2" fill="none" stroke-linecap="round" opacity="0.6"/>
    </svg>
  </div>

  <div class="hero-inner">
    <span style="font-weight: 600; letter-spacing: 1px; font-size: 0.9rem;">TERAPIA ONLINE</span>
    <h1>Seu psicólogo a qualquer hora, em qualquer lugar.</h1>
    <p>Encontre profissionais verificados e cuide da sua saúde mental com quem entende.</p>
    <a href="<?= $base ?>/busca" class="btn btn-white btn-lg">Escolher meu psicólogo</a>
  </div>

  <!-- 3. Divisória em onda entre o hero e a próxima seção -->
  <div class="hero-wave" aria-hidden="true">
    <svg viewBox="0 0 1440 60" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0,30 C240,60 480,0 720,30 C960,60 1200,0 1440,30 L1440,60 L0,60 Z"
            fill="currentColor"/>
    </svg>
  </div>
</section>

<!-- Como Funciona -->
<section class="section fade-up" style="padding: 5rem 20px; background: var(--surface);">
  <div style="max-width: 1200px; margin: 0 auto; text-align: center;">
    <h2 style="font-size: 2rem; margin-bottom: 3rem; color: var(--text);">Como funciona a Cuidar.me</h2>

    <div class="how-grid">
      <!-- Passo 1: busca -->
      <div class="how-item">
        <div class="icon-circle" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
               stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg">
            <circle cx="11" cy="11" r="7"/>
            <path d="M20 20l-3.5-3.5"/>
          </svg>
        </div>
        <span class="how-step">PASSO 1</span>
        <h3 style="font-size: 1.2rem; margin-bottom: 0.5rem;">Encontre seu profissional</h3>
        <p style="color: var(--text-muted); font-size: 0.95rem;">Use nossos filtros para achar o especialista ideal para o que você está sentindo.</p>
      </div>

      <!-- Passo 2: calendário -->
      <div class="how-item">
        <div class="icon-circle" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
               stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg">
            <rect x="3" y="5" width="18" height="16" rx="2"/>
            <path d="M3 10h18"/>
            <path d="M8 3v4M16 3v4"/>
          </svg>
        </div>
        <span class="how-step">PASSO 2</span>
        <h3 style="font-size: 1.2rem; margin-bottom: 0.5rem;">Escolha o horário</h3>
        <p style="color: var(--text-muted); font-size: 0.95rem;">Veja a agenda em tempo real e agende sua consulta direto pela plataforma.</p>
      </div>

      <!-- Passo 3: vídeo -->
      <div class="how-item">
        <div class="icon-circle" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
               stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg">
            <rect x="2.5" y="6" width="13" height="12" rx="2"/>
            <path d="M15.5 10.5l6-3.5v10l-6-3.5z"/>
          </svg>
        </div>
        <span class="how-step">PASSO 3</span>
        <h3 style="font-size: 1.2rem; margin-bottom: 0.5rem;">Conecte-se</h3>
        <p style="color: var(--text-muted); font-size: 0.95rem;">Faça sua sessão de qualquer dispositivo, no conforto e segurança da sua casa ou presencialmente.</p>
      </div>
    </div>
  </div>
</section>

<!-- Sobre a Empresa -->
<section id="sobre" class="section fade-up" style="padding: 5rem 20px; text-align: center; max-width: 800px; margin: 0 auto;">
  <!-- 1 + 2. Foto do Felipe -->
  <div class="about-photo-wrap">
    <span class="about-photo-blob" aria-hidden="true"></span>
    <span class="about-photo-ring" aria-hidden="true"></span>
    <img class="about-photo"
         src="<?= $base ?>/assets/img/img_Felipe_Carvalho.jpg"
         alt="Felipe Carvalho, psicólogo idealizador da Cuidar.me"
         width="240" height="240"
         loading="lazy" decoding="async">
  </div>
  <p class="about-caption">Felipe Carvalho · Psicólogo · CRP 06/00001</p>

  <h2 style="font-size: 2rem; margin: 1.5rem 0; color: var(--text);">Impactamos vidas através do cuidado.</h2>
  <p style="font-size: 1.1rem; color: var(--text-muted); line-height: 1.8;">
    Idealizada por <strong>Felipe Carvalho</strong>, Psicólogo com mais de 10 anos de experiência clínica, a Cuidar.me nasceu para descomplicar o acesso à saúde mental.
    Unimos tecnologia e acolhimento para transformar a forma como as pessoas buscam terapia.
  </p>
</section>

<!-- FAQ -->
<section class="section fade-up" style="padding: 4rem 20px; background: var(--surface-alt);">
  <div style="max-width: 800px; margin: 0 auto;">
    <h2 style="font-size: 2rem; margin-bottom: 2rem; text-align: center;">Dúvidas Frequentes</h2>

    <div style="background: var(--surface); padding: 1.5rem; border-radius: 8px; margin-bottom: 1rem;">
      <h4 style="font-size: 1.1rem; margin-bottom: 0.5rem;">Como funciona a primeira sessão?</h4>
      <p style="color: var(--text-muted);">A primeira sessão é um espaço de acolhimento e escuta. Você vai conhecer seu psicólogo e alinhar os objetivos do tratamento.</p>
    </div>

    <div style="background: var(--surface); padding: 1.5rem; border-radius: 8px; margin-bottom: 1rem;">
      <h4 style="font-size: 1.1rem; margin-bottom: 0.5rem;">Os psicólogos são verificados?</h4>
      <p style="color: var(--text-muted);">Sim! Todos os profissionais da plataforma passam por uma rigorosa verificação de CRP e formação acadêmica.</p>
    </div>

    <div style="background: var(--surface); padding: 1.5rem; border-radius: 8px; margin-bottom: 1rem;">
      <h4 style="font-size: 1.1rem; margin-bottom: 0.5rem;">Meus dados estão seguros?</h4>
      <p style="color: var(--text-muted);">Absolutamente. Seguimos os mais rígidos protocolos de segurança e sigilo profissional, em conformidade com a LGPD e o Código de Ética da Psicologia.</p>
    </div>
  </div>
</section>