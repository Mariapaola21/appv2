<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="estilos/estiloindex.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<link 
  rel="stylesheet" 
  href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
  integrity="sha256-sA+z0pC6Gf3s7Lr6b+MUB6UtzsSZCkLrjvP3p3Z1EM4="
  crossorigin=""
/>
<style>
  * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      background-color: #f9f9f9;
      color: #333;
    }

    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 40px;
      background-color: white;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .logo {
      font-size: 20px;
      font-weight: bold;
    }

    nav a {
      margin-left: 20px;
      text-decoration: none;
      color: #333;
    }

    .hero {
      background: linear-gradient(to right, #3366cc, #3f87f5);
      color: white;
      padding: 60px 20px;
      text-align: center;
    }

    .hero h1 {
      font-size: 36px;
      margin-bottom: 10px;
    }

    .hero p {
      font-size: 18px;
      margin-bottom: 40px;
    }

    .filters {
      background-color: white;
      padding: 20px;
      margin: -40px auto 40px;
      max-width: 900px;
      display: flex;
      gap: 10px;
      justify-content: center;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .filters select,
    .filters input {
      padding: 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
    }

    .filters button {
      background-color: #3366cc;
      color: white;
      border: none;
      padding: 10px 16px;
      border-radius: 6px;
      cursor: pointer;
    }

    .section-title {
      text-align: center;
      font-size: 28px;
      margin-bottom: 20px;
    }

    .cards {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 20px;
      padding: 0 20px 40px;
    }

    .card {
      background-color: white;
      width: 280px;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }

    .card-content {
      padding: 15px;
    }

    .card h3 {
      font-size: 18px;
      margin-bottom: 5px;
    }

    .card p {
      font-size: 14px;
      margin: 4px 0;
    }

    footer {
      text-align: center;
      padding: 20px;
      font-size: 14px;
      background-color: #fff;
      border-top: 1px solid #e0e0e0;
    }
    #chat-boton {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background:  #3366cc;
    color: white;
    border: none;
    border-radius: 50%;
    width: 60px;
    height: 60px;
    font-size: 28px;
    cursor: pointer;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    z-index: 1000;
}
/* Contenedor del chat oculto inicialmente */
#chat-container {
    position: fixed;
    bottom: 90px;
    right: 20px;
    width: 350px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    display: none;
    flex-direction: column;
    z-index: 999;
}

/* Estilos originales */
body {
    font-family: Arial, sans-serif;
}
#chat-box {
    padding: 10px;
    height: 400px;
    overflow-y: auto;
}
.message {
    margin: 5px 0;
    padding: 8px 12px;
    border-radius: 15px;
    max-width: 80%;
}
.user {
    background: #3366cc;
    color: white;
    align-self: flex-end;
}
.bot {
    background: #e6e6e6;
    color: black;
    align-self: flex-start;
}
#input-area {
    display: flex;
    border-top: 1px solid #ddd;
}
#mensaje {
    flex: 1;
    border: none;
    padding: 10px;
    font-size: 14px;
}
#enviar {
    background: #3366cc;
    color: white;
    border: none;
    padding: 10px 15px;
    cursor: pointer;
}
.navbar {
  background-color: white;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
  padding: 15px 0;
  position: sticky;
  top: 0;
  z-index: 10;
}

.nav-container {
  width: 90%;
  max-width: 1100px;
  margin: 0 auto;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.nav-links {
  list-style: none;
  display: flex;
  gap: 25px;
  margin: 0;
  padding: 0;
}

.nav-links a {
  text-decoration: none;
  color: #333;
  font-weight: 500;
  transition: color 0.3s;
}

.nav-links a:hover {
  color: #1e63d5;
}

.nav-links .active {
  color: #1e63d5;
  font-weight: 600;
}
dark body {
        background-color: #151e31ff; 
        color: white;
      }

      .dark header {
        background-color: #1f2937; 
        color: white;
      }

      .dark .presentacion {
        background-color: #374151; 
        color: white;
      }

      .dark .descripcion {
        color: #e5e7eb;
      }

      .dark button {
        background-color: #4b5563;
        color: white;
      }

</style>

  <title>Eventos Culturales</title>
 
</head>
<body>

  <header>
    <div class="logo">🎭ViveFest</div>
    <nav>
<a href="{{ route('login') }}">Iniciar sesión</a>
      <a href="registro.html">Registrarse</a>
      <a href="contactos.html">Contacto</a>
    </nav>
    <button id="toggleTheme" class="button2">
       ☾ modo oscuro
      </button>
    </div>
  </header>

  <section class="hero">
    <h1>Explora los eventos culturales del país</h1>
    <p>Descubre actividades artísticas, musicales y patrimoniales cerca de ti</p>
  </section>

  <div class="filters">
    <select>
      <option>Departamento</option>
      <option>Amazonas</option>
      <option>Antioquia</option>
      <option>Arauca</option>
      <option>Atlántico</option>
      <option>Bolívar</option>
      <option>Boyacá</option>
      <option>Caldas</option>
      <option>Caquetá</option>
      <option>Casanare</option>
      <option>Cauca</option>
      <option>Cesar</option>
      <option>Chocó</option>
      <option>Córdoba</option>
      <option>Cundinamarca</option>
      <option>Guainía</option>
      <option>Guaviare</option>
      <option>Huila</option>
      <option>La Guajira</option>
      <option>Magdalena</option>
      <option>Meta</option>
      <option>Nariño</option>
      <option>Norte de Santander</option>
      <option>Putumayo</option>
      <option>Quindío</option>
      <option>Risaralda</option>
      <option>San Andrés y Providencia</option>
      <option>Santander</option>
      <option>Sucre</option>
      <option>Tolima</option>
      <option>Valle del Cauca</option>
      <option>Vaupés</option>
      <option>Vichada</option>
    </select>
    <select>
      <option>Municipio</option>
      <option> Leticia</option>
      <option>Medellín</option>
      <option>Arauca</option>
      <option>Barranquilla</option>
      <option>Cartagena</option>
      <option>Tunja</option>
      <option>Manizales</option>
      <option>Florencia</option>
      <option>Yopal</option>
      <option>Popayán</option>
      <option>Valledupar</option>
      <option>Quibdó</option>
      <option>Montería</option>
      <option>Bogotá</option>
      <option>Puerto Inírida</option>
      <option>San José del Guaviare</option>
      <option>Neiva</option>
      <option>Riohacha</option>
      <option>Santa Marta</option>
      <option>Villavicencio</option>
      <option> Pasto</option>
      <option>Cúcuta</option>
      <option>Mocoa</option>
      <option>Armenia></option>
      <option>Pereira</option>
      <option> San Andrés</option>
      <option>Bucaramanga</option>
       <option>Sincelejo</option>
       <option>Ibagué</option>
        <option> Cali</option>
        <option>Mitú</option>
       <option>Puerto Carreño</option>
    </select>
    <input type="date" />
    <button>Buscar eventos</button>
  </div>

  <h2 class="section-title">Eventos disponibles</h2>

  <div class="cards">
    <div class="card">
      <img src="imagenes/llamerada.jpg" alt="Festival de Música Andina" />
      <div class="card-content">
        <h3>Festival de Música Andina</h3>
        <p>Tunja, Boyacá</p>
        <p>12 Nov 2025</p>
        <p>Celebre la música tradicional con artistas de toda Colombia.</p>
      </div>
    </div>

    <div class="card">
      <img src="imagenes/Maravillarte-la-mejor-exposicion-de-arte-moderno.jpg" alt="Exposición de Arte Moderno" />
      <div class="card-content">
        <h3>Exposición de Arte Moderno</h3>
        <p>Bogotá, Cundinamarca</p>
        <p>20 Nov 2025</p>
        <p>Una experiencia visual única con artistas emergentes.</p>
      </div>
    </div>

    <div class="card">
      <img src="imagenes/7_9.jpg" alt="Festival de Danza Folclórica" />
      <div class="card-content">
        <h3>Festival de Danza Folclórica</h3>
        <p>Cali, Valle del Cauca</p>
        <p>5 Dic 2023</p>
        <p>Disfruta de las expresiones artísticas más auténticas del país.</p>
      </div>
    </div>
  </div>
  
<script>
  document.getElementById('toggleTheme').addEventListener('click', function () {
    document.documentElement.classList.toggle('dark');
  });
  </script>



  <footer>
    © 2025 Portal de Eventos Culturales de Colombia
  </footer>

</body>
</html>
