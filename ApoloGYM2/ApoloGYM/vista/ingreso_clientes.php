<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <title>Ingreso de Clientes</title>
</head>

<body>
    <header>
        <div class="logo">
            <h2>Apologym</h2>
        </div>
        <nav>
            <a href="#inicio">Inicio</a>
            <a href="#ingreso">Ingreso y Actualizacion</a>
            <a href="#rutinas">Rutinas</a>
            <a href="#contacto">Contacto</a>
        </nav>
    </header>
    <main>


        <section id="inicio" class="verUsuarios">

            <table border="1">
                <thead>
                    <tr>
                    <th>ID</th>
                    <th>DOCUMENTO</th>
                    <th>NOMBRE</th>
                    <th>APELLIDO</th>
                    <th>GENERO</th>
                    <th>CORREO</th>
                    <th>TELEFONO</th>
                    <th>ACCIONES</th>
                    </tr>
                </thead>
                <tbody id="clientes">
                    <!-- Aquí van los datos -->
                </tbody>
            </table>
            <!-- <table>
                <tr>
                    <th>ID</th>
                    <th>DOCUMENTO</th>
                    <th>NOMBRE</th>
                    <th>APELLIDO</th>
                    <th>GENERO</th>
                    <th>CORREO</th>
                    <th>TELEFONO</th>
                    <th>ACCIONES</th>
                </tr>
                <?php
                foreach ($datos as $usuarios):
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($usuarios['id']) ?></td>
                        <td><?php echo htmlspecialchars($usuarios['documento']) ?></td>
                        <td><?php echo htmlspecialchars($usuarios['nombres']) ?></td>
                        <td><?php echo htmlspecialchars($usuarios['apellidos']) ?></td>
                        <td><?php echo htmlspecialchars($usuarios['sexo']) ?></td>
                        <td><?php echo htmlspecialchars($usuarios['correo']) ?></td>
                        <td><?php echo htmlspecialchars($usuarios['tel']) ?></td>
                        <td>
                            <form class="frmEliminar" method="POST">
                                <input type="hidden" name="id" value="<?= $usuarios['id'] ?>">
                                <input type="submit" value="eliminar">
                            </form>
                            <a href="../controlador/controlador.php?ident=<?= $usuarios['id'] ?>"> <button id="actualizar">Actualizar</button></a>
                        </td>
                    </tr>

                <?php
                endforeach;
                ?>
            </table> -->
        </section>
        <section id="ingreso" class="ingresoActualizacion">
            <div class="ingresoCliente">
                <h2>Ingreso</h2>
                <form class="frmRegistrar" id="frmRegistrar" method="POST">
                    Documento: <input type="text" name="documento"><br>
                    Nombre: <input type="text" name="nombre"><br>
                    Apellido: <input type="text" name="apellido"><br>
                    Género: <input type="text" name="sexo"><br>
                    Correo: <input type="email" name="correo"><br>
                    Teléfono: <input type="tel" name="telefono"><br>
                    <input type="submit" value="Enviar" id="btnRegistrar">
                </form>
            </div>

            <?php if (isset($datos_persona)): ?>
                <div class="frmActualizar">
                    <h2>Actualizar</h2>
                    <form class="registro" id="frmActualizar" method="POST">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($datos_persona['id']) ?>">
                        DOCUMENTO: <input type="text" placeholder="Documento" name="documento" value="<?php echo htmlspecialchars($datos_persona['documento']) ?>">
                        NOMBRES: <input type="text" placeholder="Nombres" name="nombre" value="<?php echo htmlspecialchars($datos_persona['nombres']) ?>">
                        APELLIDOS: <input type="text" placeholder="Apellidos" name="apellido" value="<?php echo htmlspecialchars($datos_persona['apellidos']) ?>">
                        GENERO: <input type="text" placeholder="Genero" name="sexo" value="<?php echo htmlspecialchars($datos_persona['sexo']) ?>">
                        CORREO: <input type="text" placeholder="Correo" name="correo" value="<?php echo htmlspecialchars($datos_persona['correo']) ?>">
                        TELEFONO: <input type="text" placeholder="Telefono" name="tel" value="<?php echo htmlspecialchars($datos_persona['tel']) ?>"> <br>
                        <input type="submit" value="Actualizar">
                    </form>
                </div>
            <?php endif ?>
        </section>

        <section id="rutinas" class="rutinas">

            <div>
                <button id="pecho">
                    <h2>Pecho</h2>
                </button>
            </div>
            <div>
                <button id="espalda">
                    <h2>Espalda</h2>
                </button>
            </div>
            <div>
                <button id="triceps">
                    <h2>Triceps</h2>
                </button>
            </div>
            <div>
                <button id="biceps">
                    <h2>Biceps</h2>
                </button>
            </div>
            <div>
                <button id="pantorrilla">
                    <h2>Pantorrila</h2>
                </button>
            </div>
            <div>
                <button id="cuadriceps">
                    <h2>Cuadriceps</h2>
                </button>
            </div>
            <div>
                <button id="gluteo">
                    <h2>Gluteo</h2>
                </button>
            </div>
            <div>
                <button id="abs">
                    <h2>ABS</h2>
                </button>
            </div>

        </section>
    </main>


    <script src="../js/ajax.js"></script>
    <script src="../js/generalidades.js"></script>
    <!-- LIBRERIA -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>