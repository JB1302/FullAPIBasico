const url = "https://api.dictionaryapi.dev/api/v2/entries/en/"

async function pullDeDatos() {

  // Obtener la palabra del input
  const input = document.getElementById("wordToSearch");
  const palabra = input.value;

  if (palabra != ""){
        input.style.borderColor = "lightgray";

    try {


    //Llamar a la api
    const resp = await fetch(url + palabra)

    //Convertir la respuesta a json
    const data = await resp.json();

    //Datos ya cortados
    const word = data[0].word
    const type = data[0].meanings[0].partOfSpeech;
    const definition = data[0].meanings[0].definitions[0].definition
    const audio = data[0].phonetics[0].audio


    //Imprimir la data

    //Palabra en si
    document.getElementById("word").innerHTML = "<b>Palabra:</b> " + word;

    //Tipo
    document.getElementById("type").innerHTML = "<b>Tipo:</b> " + type;

    //Definicion
    document.getElementById("definition").innerHTML = "<b>Definicion:</b> " + definition;

    //Sacar el Audio
    document.getElementById("audio").innerHTML = `<b>Audio:</b> <br> <audio controls src="${audio}"></audio>`;

  } catch (err) {
    console.error(err);
  }

  }else{
    input.style.borderColor = "red";
        //Palabra en si
    document.getElementById("word").innerHTML = "";

    //Tipo
    document.getElementById("type").innerHTML = "";

    //Definicion
    document.getElementById("definition").innerHTML = "";

    //Sacar el Audio
    document.getElementById("audio").innerHTML = "";

  }
}

async function guardarEnBD() {

  const input = document.getElementById("wordToSearch");
  const palabra = input.value.trim();

  if (!palabra) {
    input.style.borderColor = "red";
    return;
  }

  input.style.borderColor = "lightgray";

  try {
    const respAPI = await fetch(url + palabra);
    const dataAPI = await respAPI.json();

    const word = dataAPI[0].word;
    const type = dataAPI[0].meanings[0].partOfSpeech;
    const definition = dataAPI[0].meanings[0].definitions[0].definition;
    const audio = dataAPI[0].phonetics[0]?.audio || "";

    const formData = new FormData();
    formData.append("palabra", word);
    formData.append("tipo", type);
    formData.append("definicion", definition);
    formData.append("audio", audio);

    const respBD = await fetch("../controller/diccionario.php", {
      method: "POST",
      body: formData
    });

    const resultado = await respBD.text();
    console.log(resultado);
    alert(resultado);

  } catch (err) {
    console.error(err);
  }
}
