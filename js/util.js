function getDataJson(urlIn, dataIn = {}, debug = "NO") {
  return new Promise((resolve, reject) => {
    if (debug === "SI") {
      console.log("Enviando petición FETCH:");
      console.log("URL:", urlIn);
      console.log("Datos:", dataIn);
    }
    fetch(urlIn, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(dataIn)
    })
      .then(response => {
        if (!response.ok) {
          throw new Error(`Error HTTP: ${response.status}`);
        }
        return response.text(); 
      })
      .then(text => {
        if (!text) {
          throw new Error("Respuesta vacía del servidor.");
        }
        try {
          const data = JSON.parse(text);
          resolve(data);
        } catch (e) {
          console.error("Error parseando JSON:", e);
          console.log("Respuesta cruda del servidor:", text);
          reject(e);
        }
      })

  });
}


