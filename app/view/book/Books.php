<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Libros</title>
    <link rel="stylesheet" href="/Proyecto-mvccopy/public/css/bootstrap.css">
</head>
<body>
<div class="container">
    <div class="row">
        <div class="col-md-10 mx-auto">

            <div class="d-flex justify-content-between align-items-center my-4">
                <h1>Biblioteca Virtual</h1>

                <a href="/Proyecto-mvccopy/book/add" class="btn btn-primary">
                    Agregar Libro
                </a>
            </div>

            <table class="table table-bordered table-striped">
                <thead class="thead-dark">
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Autor</th>
                    <th>Año</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach($libros as $libro): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($libro['id']); ?></td>
                        <td><?php echo htmlspecialchars($libro['titulo']); ?></td>
                        <td><?php echo htmlspecialchars($libro['autor']); ?></td>
                        <td><?php echo htmlspecialchars($libro['anho']); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

        </div>
    </div>
</div>
</body>
</html>