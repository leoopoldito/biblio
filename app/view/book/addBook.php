<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Libro</title>
    <link rel="stylesheet" href="/Proyecto-mvccopy/public/css/bootstrap.css">
</head>
<body>
<div class="container">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <h2 class="mt-4">Agregar Nuevo Libro</h2>
            <p>Complete el formulario para agregar un nuevo libro a la colección.</p>

            <div class="card card-body bg-light mt-4">

                <form method="post" action="/Proyecto-mvccopy/book/store">

                    <div class="mb-3">
                        <label for="id" class="form-label">ID</label>
                        <input type="number" class="form-control" id="id" name="id">
                    </div>

                    <div class="mb-3">
                        <label for="titulo" class="form-label">Título</label>
                        <input type="text" class="form-control" id="titulo" name="titulo" required>
                    </div>

                    <div class="mb-3">
                        <label for="autor" class="form-label">Autor</label>
                        <input type="text" class="form-control" id="autor" name="autor" required>
                    </div>

                    <div class="mb-3">
                        <label for="anho" class="form-label">Año</label>
                        <input type="number" class="form-control" id="anho" name="anho" required>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="/Proyecto-mvccopy/book/index" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Guardar Libro</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>