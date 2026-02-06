<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ubicaciones y Redes Sociales</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      padding: 40px 20px;
    }

    .main-container {
      max-width: 1200px;
      margin: 0 auto;
    }

    h1 {
      text-align: center;
      color: white;
      margin-bottom: 40px;
      font-size: 2.5em;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }

    /* Estilos para Redes Sociales */
    .social-section {
      background: white;
      border-radius: 20px;
      padding: 40px;
      margin-bottom: 30px;
      box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    }

    .section-title {
      color: #333;
      margin-bottom: 10px;
      font-size: 1.8em;
      text-align: center;
    }

    .section-subtitle {
      text-align: center;
      color: #666;
      margin-bottom: 30px;
      font-size: 1em;
    }

    .social-links {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 15px;
      max-width: 800px;
      margin: 0 auto;
    }

    .social-button {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 16px 24px;
      border-radius: 12px;
      text-decoration: none;
      color: white;
      font-weight: 600;
      font-size: 1.1em;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
      position: relative;
      overflow: hidden;
    }

    .social-button:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 20px rgba(0,0,0,0.3);
    }

    .social-button::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: rgba(255,255,255,0.1);
      transition: left 0.3s;
    }

    .social-button:hover::before {
      left: 100%;
    }

    .social-icon {
      font-size: 24px;
      margin-right: 15px;
    }

    .facebook {
      background: linear-gradient(135deg, #1877F2 0%, #0c5fcd 100%);
    }

    .youtube {
      background: linear-gradient(135deg, #FF0000 0%, #cc0000 100%);
    }

    .instagram {
      background: linear-gradient(135deg, #833AB4 0%, #FD1D1D 50%, #F77737 100%);
    }

    .website {
      background: linear-gradient(135deg, #00c853 0%, #009624 100%);
    }

    /* Estilos para Ubicaciones */
    .locations-section {
      background: white;
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    }

    .ubicacion-card {
      background: #f8f9fa;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      margin-bottom: 20px;
      padding: 20px;
      transition: transform 0.2s;
    }

    .ubicacion-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .ubicacion-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 15px;
      cursor: pointer;
      flex-wrap: wrap;
      gap: 10px;
    }

    .ubicacion-info h3 {
      margin: 0 0 5px 0;
      color: #2c3e50;
      font-size: 1.4em;
    }

    .ubicacion-info p {
      margin: 0;
      color: #666;
      font-size: 0.9em;
    }

    .toggle-btn {
      background: #667eea;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 8px;
      cursor: pointer;
      font-size: 0.9em;
      font-weight: 600;
      transition: all 0.3s;
    }

    .toggle-btn:hover {
      background: #5568d3;
      transform: scale(1.05);
    }

    .mapa-container {
      display: none;
      margin-top: 15px;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .mapa-container.active {
      display: block;
      animation: slideDown 0.3s ease-out;
    }

    @keyframes slideDown {
      from {
        opacity: 0;
        transform: translateY(-10px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .mapa-container iframe {
      width: 100%;
      height: 400px;
      border: 0;
    }

    .coordenadas {
      background: white;
      padding: 12px;
      border-radius: 8px;
      margin-top: 10px;
      font-size: 0.85em;
      color: #555;
      border-left: 4px solid #667eea;
    }

    /* Animaciones de entrada */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .social-section, .locations-section {
      animation: fadeInUp 0.6s ease-out;
    }

    .social-button {
      animation: fadeInUp 0.6s ease-out backwards;
    }

    .social-button:nth-child(1) { animation-delay: 0.1s; }
    .social-button:nth-child(2) { animation-delay: 0.2s; }
    .social-button:nth-child(3) { animation-delay: 0.3s; }
    .social-button:nth-child(4) { animation-delay: 0.4s; }

    /* Responsive */
    @media (max-width: 768px) {
      body {
        padding: 20px 10px;
      }

      h1 {
        font-size: 1.8em;
        margin-bottom: 30px;
      }

      .social-section, .locations-section {
        padding: 25px 20px;
      }

      .section-title {
        font-size: 1.5em;
      }

      .social-links {
        grid-template-columns: 1fr;
      }

      .social-button {
        font-size: 1em;
        padding: 14px 20px;
      }

      .ubicacion-header {
        flex-direction: column;
        align-items: flex-start;
      }

      .toggle-btn {
        width: 100%;
      }

      .mapa-container iframe {
        height: 300px;
      }
    }
  </style>
</head>
<body>

  <div class="main-container">
    
    <h1>🌟 Bienvenido</h1>

    <!-- SECCIÓN DE REDES SOCIALES -->
    <div class="social-section">
      <h2 class="section-title">🔗 Redes Sociales</h2>
      <p class="section-subtitle">Conéctate conmigo en las siguientes plataformas</p>

      <div class="social-links">
        
        <!-- Facebook -->
        <a href="https://www.facebook.com/miguel.penaduenas" target="_blank" class="social-button facebook">
          <span class="social-icon">f</span>
          <span>Facebook</span>
        </a>

        <!-- YouTube -->
        <a href="https://www.youtube.com/watch?v=5NHgoRQDUH0&t=356s" target="_blank" class="social-button youtube">
          <span class="social-icon">▶</span>
          <span>YouTube</span>
        </a>

        <!-- Instagram -->
        <a href="https://www.instagram.com/miikii.miguel?igsh=ZWM2czJ3bnZnemgz" target="_blank" class="social-button instagram">
          <span class="social-icon">📷</span>
          <span>Instagram</span>
        </a>

        <!-- Sitio Web -->
        <a href="https://www.elhuequito.mx/?fbclid=IwVERTSAPy8kNleHRuA2FlbQIxMABzcnRjBmFwcF9pZAwzNTA2ODU1MzE3MjgAAR6RhIsZn6N5TZkiom0Hd_6yMgQubmdRMGJhmmk1IlIl-uNybzYAjf0IpYAAGw_aem_Z3GWVO4PIPPht-YNG3hnKQ&sfnsn=scwspwa" target="_blank" class="social-button website">
          <span class="social-icon">🌐</span>
          <span>El Huequito</span>
        </a>

      </div>
    </div>

    <!-- SECCIÓN DE UBICACIONES -->
    <div class="locations-section">
      <h2 class="section-title">📍 Nuestras Ubicaciones</h2>
      <p class="section-subtitle">Encuéntranos en los siguientes puntos</p>

      <!-- Ubicación 1 -->
      <div class="ubicacion-card">
        <div class="ubicacion-header" onclick="toggleMapa('mapa1')">
          <div class="ubicacion-info">
            <h3>Miscelánea Caro ("El Señor De La Tienda")</h3>
            <p>📍 Ubicación principal</p>
          </div>
          <button class="toggle-btn" id="btn-mapa1">Ver Mapa</button>
        </div>
        <div class="coordenadas">
          <strong>📊 Coordenadas:</strong> 19.404931, -99.535708
        </div>
        <div class="mapa-container" id="mapa1">
          <iframe
            loading="lazy"
            allowfullscreen
            referrerpolicy="no-referrer-when-downgrade"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3763.172964010121!2d-99.53570882508765!3d19.404931341564563!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d20b5a6e5a90d5%3A0x9529e16c6f0f18ab!2sMiscel%C3%A1nea%20Caro%20(%22El%20Se%C3%B1or%20De%20La%20Tienda%22)!5e0!3m2!1ses!2smx!4v1769461647631!5m2!1ses!2smx">
          </iframe>
        </div>
      </div>

      <!-- Ubicación 2 -->
      <div class="ubicacion-card">
        <div class="ubicacion-header" onclick="toggleMapa('mapa2')">
          <div class="ubicacion-info">
            <h3>Sucursal Centro</h3>
            <p>📍 Ciudad de México</p>
          </div>
          <button class="toggle-btn" id="btn-mapa2">Ver Mapa</button>
        </div>
        <div class="coordenadas">
          <strong>📊 Coordenadas:</strong> 19.4326, -99.1332
        </div>
        <div class="mapa-container" id="mapa2">
          <iframe
            loading="lazy"
            allowfullscreen
            referrerpolicy="no-referrer-when-downgrade"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3762.6177!2d-99.1332!3d19.4326!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d1ff35f5bd1563%3A0x6c366f0e2de02ff7!2sZ%C3%B3calo%2C%20Ciudad%20de%20M%C3%A9xico!5e0!3m2!1ses!2smx!4v1234567890!5m2!1ses!2smx">
          </iframe>
        </div>
      </div>

      <!-- Ubicación 3 -->
      <div class="ubicacion-card">
        <div class="ubicacion-header" onclick="toggleMapa('mapa3')">
          <div class="ubicacion-info">
            <h3>Sucursal Norte</h3>
            <p>📍 Zona Metropolitana</p>
          </div>
          <button class="toggle-btn" id="btn-mapa3">Ver Mapa</button>
        </div>
        <div class="coordenadas">
          <strong>📊 Coordenadas:</strong> 19.4969, -99.1271
        </div>
        <div class="mapa-container" id="mapa3">
          <iframe
            loading="lazy"
            allowfullscreen
            referrerpolicy="no-referrer-when-downgrade"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3761.0!2d-99.1271!3d19.4969!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d1f8f5f3f3f3f3%3A0x1234567890!2sBasilica%20de%20Guadalupe!5e0!3m2!1ses!2smx!4v1234567890!5m2!1ses!2smx">
          </iframe>
        </div>
      </div>

    </div>

  </div>

  <script>
    function toggleMapa(mapaId) {
      const mapa = document.getElementById(mapaId);
      const btn = document.getElementById('btn-' + mapaId);
      
      if (mapa.classList.contains('active')) {
        mapa.classList.remove('active');
        btn.textContent = 'Ver Mapa';
      } else {
        mapa.classList.add('active');
        btn.textContent = 'Ocultar Mapa';
      }
    }
  </script>

</body>
</html>