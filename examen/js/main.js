function showLoading() {
    loading.style.display = 'block';
}

function hideLoading() {
    loading.style.display = 'none';
}

function fetchJSON(url, modo = "") {
    showLoading();

    let ventanaModalLabel     = document.getElementById('ventanaModalLabel');
    let contenidoVentanaModal = document.getElementById('contenidoVentanaModal');

    // --- IMPORTANTE ---
    // SIEMPRE enviamos modo=ajax
    // -------------------
    let formData = new FormData();

    if (modo === 'formulario') {
        let formulario = document.getElementById("formGeneral");
        formData = new FormData(formulario);
    }

    // AÑADIR modo=ajax SIEMPRE  
    formData.append('modo', 'ajax');

    fetch(url, {
        method: 'POST',
        body: formData
    })
    .then(async response => {

        // *** Detectar si llegó HTML por error ***
        const text = await response.text();

        try {
            return JSON.parse(text); // Intento convertir a JSON
        } catch (e) {
            // Si falla → NO era JSON → lo mostramos para debug
            throw new Error(
                "El servidor devolvió HTML en lugar de JSON.\n" +
                "Contenido recibido:\n" + text.substring(0, 300)
            );
        }
    })
    .then(data => {

        if (!data.titulo || !data.contenido) {
            throw new Error("Respuesta JSON inválida");
        }

        // Mostrar datos en la ventana modal
        ventanaModalLabel.innerHTML = data.titulo;
        contenidoVentanaModal.innerHTML = data.contenido;
    })
    .catch(error => {
        ventanaModalLabel.innerHTML = 'Error inesperado';
        contenidoVentanaModal.innerHTML =
            `<p style="color:red; white-space:pre-wrap;">${error.message}</p>`;
    })
    .finally(() => {
        hideLoading();
    });
}

function fetchHTML(url,id,modo="") {
    showLoading(); // Mostrar loading


    let formData = '';

    if (modo == 'formulario')
    {
        let formulario = document.getElementById("formGeneral");
        formData = new FormData(formulario);
    }


    fetch(url,{
        method: 'POST'
       ,body: formData
    }).then(response => {
        if (!response.ok) {
            throw new Error(`Error HTTP: ${response.status}`);
        }
        return response.text(); // Convertir respuesta a TEXT
    })
    .then(data => {
        id.innerHTML = data;
    })
    .catch(error => {
        id.innerHTML = `<p style="color: red;">Error insesperado<br />Error:
        ${error.message}</p>`;
    })
    .finally(() => {
        hideLoading(); // Ocultar loading
    });
}


document.querySelector("#idcalendario_curso").addEventListener("change", (evento) => {

    fetchHTML('/calendario/'+ evento.target.value, document.getElementById('place_calendario'));






});