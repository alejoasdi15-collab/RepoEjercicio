const registrar = document.getElementById("frmRegistrar");
if (registrar) {
    registrar.addEventListener('submit', async function (event) {
        event.preventDefault();
        const datos = new FormData(this);

        try {
            const respuesta = await fetch("../controlador/controlador.php?action=ingresar", {
                method: 'POST',
                body: datos,
            })

            const mensaje = await respuesta.json();

            if (mensaje.estado === 'ok') {
                Swal.fire({
                    title: "Buen trabajo!",
                    text: mensaje.mensaje,
                    icon: "success"
                });
                this.reset();
            } else {
                Swal.fire({
                    title: "Error!",
                    text: mensaje.mensaje,
                    icon: "error"
                });
            }
        } catch (error) {
            Swal.fire({
                title: "Error!",
                text: "Error inesperado " + error.message,
                icon: "error"
            });
        }
        listandoDatos();
    });
}

const actualizar = document.getElementById("frmActualizar");
if (actualizar) {
    actualizar.addEventListener('submit', async function (event) {
        event.preventDefault();
        const datos = new FormData(this);

        try {
            const respuesta = await fetch("../controlador/controlador.php?action=actualizar", {
                method: 'POST',
                body: datos,
            })

            const mensaje = await respuesta.json();

            if (mensaje.estado === 'ok') {
                Swal.fire({
                    title: "Buen trabajo!",
                    text: mensaje.mensaje,
                    icon: "success"
                });
                this.reset();
            } else {
                Swal.fire({
                    title: "Error!",
                    text: mensaje.mensaje,
                    icon: "error"
                });
            }
        } catch (error) {
            Swal.fire({
                title: "Error!",
                text: "Error inesperado " + error.message,
                icon: "error"
            });
        }
        listandoDatos();
    });
}

function asignarEventosEliminar() {
    const eliminar = document.querySelectorAll(".frmEliminar");
    eliminar.forEach(boton => {
        boton.addEventListener('submit', async function (event) {
            event.preventDefault();

            const datos = new FormData(this);

            try {
                const respuesta = await fetch("../controlador/controlador.php?action=eliminar", {
                    method: 'POST',
                    body: datos,
                })

                const mensaje = await respuesta.json();

                if (mensaje.estado === 'ok') {
                    Swal.fire({
                        title: "Buen trabajo!",
                        text: mensaje.mensaje,
                        icon: "success"
                    });
                    this.closest('tr').remove();
                } else {
                    Swal.fire({
                        title: "Error!",
                        text: mensaje.mensaje,
                        icon: "error"
                    });
                }
            } catch (error) {
                Swal.fire({
                    title: "Error!",
                    text: "Hubo un problema al eliminar el dato.",
                    icon: "error"
                });
            }
            listandoDatos();
        });
    });
}

async function listandoDatos() {
    try {
        const response = await fetch('../controlador/controlador.php?action=listar');
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const datos = await response.json();

        const tabla = document.getElementById('clientes');
        tabla.innerHTML = '';

        datos.forEach(cliente => {
            const fila = `
                <tr>
                    <td>${cliente.id}</td>
                    <td>${cliente.documento}</td>
                    <td>${cliente.nombres}</td>
                    <td>${cliente.apellidos}</td>
                    <td>${cliente.sexo}</td>
                    <td>${cliente.correo}</td>
                    <td>${cliente.tel}</td>
                    <td>
                        <form class="frmEliminar" method="POST">
                            <input type="hidden" name="idEliminar" value="${cliente.id}">
                            <input type="submit" value="eliminar">
                        </form>
                        <a href="../controlador/controlador.php?ident=${cliente.id}">
                            <button type="button">Actualizar</button>
                        </a>
                    </td>
                </tr>
            `;
            tabla.innerHTML += fila;
        });
        
        asignarEventosEliminar();
        
    } catch (error) {
        console.error('Error al cargar los datos:', error);
        Swal.fire({
            title: "Error!",
            text: "No se pudieron cargar los datos: " + error.message,
            icon: "error"
        });
    }
}

listandoDatos();