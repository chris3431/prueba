
function buscar_sucursal(bodegaid) {
    getDataJson("servicio/servicioFormulario.php", { acc: "GETSUCURSALESBYBODEGA", bodegaid: bodegaid })
        .then(response => {
            const selectSucursal = document.getElementById("sucursal");
            selectSucursal.innerHTML = "<option value=''></option>";
            response.forEach(s => {
                const option = document.createElement("option");
                option.value = s.sucursalid;
                option.textContent = s.sucursal;
                selectSucursal.appendChild(option);
            });
        })
        .catch(error => {
            document.getElementById("sucursal").innerHTML = "<option value=''></option>";
        });
}

function limpiarFormulario(formId) {
    const form = document.getElementById(formId);
    if (!form) return;

    form.querySelectorAll('input[type="text"], input[type="password"], input[type="email"], input[type="number"], input[type="url"], input[type="tel"], input[type="search"], input[type="date"]').forEach(input => {
        input.value = '';
    });

    form.querySelectorAll('textarea').forEach(textarea => {
        textarea.value = '';
    });

    form.querySelectorAll('select').forEach(select => {
        select.selectedIndex = 0;
    });

    form.querySelectorAll('input[type="checkbox"], input[type="radio"]').forEach(input => {
        input.checked = false;
    });

    document.getElementById("sucursal").innerHTML = "<option value=''></option>";

}

document.getElementById("formulario").addEventListener("submit", function (e) {
    e.preventDefault();

    if (isValidFormulario()) {
        document.getElementById("cargando").style.display = "block";
        const formData = new FormData(this);
        let datos = {};

        formData.forEach((value, key) => {
            if (key.endsWith("[]")) {
                let cleanKey = key.replace("[]", "");
                if (!datos[cleanKey]) {
                    datos[cleanKey] = [];
                }
                datos[cleanKey].push(value);
            } else {
                datos[key] = value;
            }
        });

        datos.acc = "GUARDARPRODUCTO";

        getDataJson("servicio/servicioFormulario.php", datos, "NO")
            .then(response => {
                console.log("Respuesta del servidor:", response);

                if (response.success) {
                    limpiarFormulario('formulario');
                    document.getElementById("cargando").style.display = "none";
                    alert("Producto guardado correctamente");
                } else {
                    document.getElementById("cargando").style.display = "none";
                    alert(response.error || "Error al guardar el producto");
                }
            })
    }

});

function isValidFormulario() {
    const codigo = document.getElementById("codigo").value.trim();
    const nombre = document.getElementById("nombre").value.trim();
    const bodega = document.getElementById("bodega").value.trim();
    const sucursal = document.getElementById("sucursal").value.trim();
    const moneda = document.getElementById("moneda").value.trim();
    const precio = document.getElementById("precio").value.trim();
    const descripcion = document.getElementById("descripcion").value.trim();

    const materiales = Array.from(document.querySelectorAll('input[name="material[]"]:checked'));

    if (!codigo) {
        alert("El código del producto no puede estar en blanco.");
        return false;
    }
    const codigoRegex = /^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{5,15}$/;
    if (!codigoRegex.test(codigo)) {
        alert("El código del producto debe contener letras y números, y tener entre 5 y 15 caracteres.");
        return false;
    }

    if (!nombre) {
        alert("El nombre del producto no puede estar en blanco.");
        return false;
    }
    if (nombre.length < 2 || nombre.length > 50) {
        alert("El nombre del producto debe tener entre 2 y 50 caracteres.");
        return false;
    }

    if (!precio) {
        alert("El precio del producto no puede estar en blanco.");
        return false;
    }
    const precioRegex = /^\d+(\.\d{1,2})?$/;
    if (precio.length > 10) {
        alert("El precio del producto no puede tener más de 12 caracteres.");
        return false;
    }

    if (!precioRegex.test(precio) || Number(precio) <= 0) {
        alert("El precio del producto debe ser un número positivo con hasta dos decimales.");
        return false;
    }

    if (materiales.length < 2) {
        alert("Debe seleccionar al menos dos materiales para el producto.");
        return false;
    }

    if (!bodega) {
        alert("Debe seleccionar una bodega.");
        return false;
    }

    if (!sucursal) {
        alert("Debe seleccionar una sucursal para la bodega seleccionada.");
        return false;
    }

    if (!moneda) {
        alert("Debe seleccionar una moneda para el producto.");
        return false;
    }

    if (!descripcion) {
        alert("La descripción del producto no puede estar en blanco.");
        return false;
    }
    if (descripcion.length < 10 || descripcion.length > 1000) {
        alert("La descripción del producto debe tener entre 10 y 1000 caracteres.");
        return false;
    }

    return true;
}

function convertir_comas(input) {
    input.value = input.value.replace(/,/g, '.');
}
