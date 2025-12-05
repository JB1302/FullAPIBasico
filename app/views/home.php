<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tarea #4 - Ambiente Web</title>


  <!-- Llamar al javaScript -->
  <script src="../js/scripts.js"></script>

  <!--Boostrap-->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
    crossorigin="anonymous">

  <!-- llamar a los estilos -->
  <link rel="stylesheet" href="../static/styles/styles.css">
</head>

<body>

  <nav class="navbar navbar-expand-lg shadow-sm">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="#">
        <i class="fa-solid fa-store fs-3 me-2"></i>Diccionario
      </a>

    </div>
  </nav>

  <main>

    <div>
      <form class="row g-3">
        <div class="col-6">
          <input type="text" class="form-control" id="wordToSearch" placeholder="Cual buscamos hoy?">
        </div>
        <div class="col-3">
          <button type="button" id="botonBuscar" class="btn btn-primary w-100" onclick="pullDeDatos()">Buscar</button>
        </div>
        <div class="col-3">
          <button type="button" id="guardarDatos" class="btn btn-secondary w-100" onclick="guardarEnBD()">Guardar</button>
        </div>
      </form>

    </div>
    <bR>
    <ul>
      <li id="word"></li>
      <li id="type"></li>
      <li id="definition"></li>
      <li id="audio"></li>
    </ul>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>