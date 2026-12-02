const API_URL = "http://192.168.1.145:8000";

const lista = document.getElementById("lista-tareas");
const formulario = document.getElementById("form-tarea");
const mensaje = document.getElementById("mensaje");
const selectAsignatura = document.getElementById("asignatura");

async function cargarTareas(){
    const respuesta = await fetch(API_URL + "/tareas.php");
    const tareas = await respuesta.json();

    lista.innerHTML = "";

    for (const tarea of tareas){
        const elemento = document.createElement("li");
        elemento.className = "tarea";

        const casilla = document.createElement("input");
        casilla.type = "checkbox";
        casilla.className = "tarea-casilla";
        casilla.checked = tarea.hecha == 1; 

        casilla.addEventListener("change", function (){
            actualizarTarea(tarea.id, casilla.checked);
        });

        const texto = document.createElement("span");
        texto.className = "tarea-texto";
        texto.textContent = tarea.titulo;

        const fecha = document.createElement("span");
        fecha.className = "tarea-fecha";
        fecha.textContent = tarea.fecha;

        const contenido = document.createElement("div");
        contenido.className = "tarea-contenido",
        contenido.appendChild(texto);
        contenido.appendChild(fecha);

        if (tarea.asignatura) {
            const etiqueta = document.createElement("span");
            etiqueta.className = "tarea-asignatura";
            etiqueta.textContent = tarea.asignatura;
            etiqueta.style.backgroundColor = tarea.color;
            contenido.appendChild(etiqueta);
        }

        const boton = document.createElement("button");
        boton.className = "tarea-borrar";
        boton.textContent = "Borrar";

        boton.addEventListener("click", function (){
            if (confirm("¿seguro que quieres borrar esta tarea?")){
                borrarTarea(tarea.id);
            }
        
        });

        elemento.appendChild(casilla);
        elemento.appendChild(contenido);
        elemento.appendChild(boton);
        lista.appendChild(elemento);

    }
}

async function cargarAsignaturas() {
    const respuesta = await fetch(API_URL + "/asignaturas.php");
    const asignaturas = await respuesta.json();

    for(const asignatura of asignaturas){
        const opcion = document.createElement("option");
        opcion.value = asignatura.id;
        opcion.textContent = asignatura.nombre;
        selectAsignatura.appendChild(opcion); 
    }
    
}



async function actualizarTarea(id, hecha) {
    await fetch(API_URL + "/actualizar_tarea.php", {
        method: "PUT",
        headers: {"content-type": "application/json" },
        body: JSON.stringify({id:id, hecha:hecha})
    });

    mensaje.textContent = hecha ? "Tarea marcada como hecha" : "Tarea pendiente";
}

async function borrarTarea(id){
    await fetch(API_URL + "/borrar_tarea.php", {
        method: "DELETE",
        headers:{ "Content-Type": "application/json" },
        body: JSON.stringify({id: id})

        });

        mensaje.textContent = "Tarea borrada";
        cargarTareas();
}

formulario.addEventListener("submit", async function (evento) {
    evento.preventDefault();

    const nuevaTarea = {
        titulo: document.getElementById("titulo").value,
        fecha: document.getElementById("fecha").value,
        descripcion: document.getElementById("descripcion").value,
        asignatura_id: selectAsignatura.value

    };

    const respuesta = await fetch(API_URL + "/crear_tarea.php",{
        method: "POST",
        headers: { "content-Type": "application/json" },
        body: JSON.stringify(nuevaTarea)
    });

    if (respuesta.ok){
        mensaje.textContent = "tarea añadida";
        formulario.reset();
        cargarTareas();
    }else{
        const error = await  respuesta.json();
        mensaje.textContent = "Error: " + error.error;
    }
    
});

cargarAsignaturas();
cargarTareas();