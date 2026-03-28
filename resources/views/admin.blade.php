<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Admin</title>
<style>
body { margin:0; font-family:Arial; background:#0f172a; color:white; }
.navbar { display:flex; justify-content:space-between; background:#020617; padding:15px 30px; }
.logo { color:#22c55e; font-weight:bold; }
.container { display:flex; gap:40px; padding:30px; }
.form-box { background:#1e293b; padding:20px; border-radius:15px; width:300px; }
.form-box input, .form-box button { width:100%; margin-bottom:10px; padding:10px; border-radius:8px; border:none; }
.form-box button { background:#22c55e; color:white; cursor:pointer; }
.mangas { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; flex:1; }
.card { background:#1e293b; border-radius:15px; overflow:hidden; text-align:center; }
.card img { width:100%; height:200px; object-fit:cover; }
.delete-btn { background:#ef4444; border:none; padding:8px; margin:10px; border-radius:8px; color:white; cursor:pointer; }
</style>
</head>

<body>

<div class="navbar">
    <div class="logo">Nipanpan Store</div>
</div>

<div class="container">

<div class="form-box">
<h2>Agregar Manga</h2>
<input type="text" id="nombre" placeholder="Nombre">
<input type="number" id="precio" placeholder="Precio">
<input type="text" id="imagen" placeholder="URL imagen">
<button onclick="agregarManga()">Agregar</button>
</div>

<div class="mangas" id="listaMangas"></div>

</div>

<script>
let mangas = [];

function agregarManga() {
    let nombre = document.getElementById("nombre").value;
    let precio = document.getElementById("precio").value;
    let imagen = document.getElementById("imagen").value;

    if (!nombre || !precio || !imagen) {
        alert("Llena todo");
        return;
    }

    mangas.push({nombre: nombre, precio: precio, imagen: imagen});
    mostrar();
}

function eliminar(i) {
    mangas.splice(i,1);
    mostrar();
}

function mostrar() {
    let lista = document.getElementById("listaMangas");
    lista.innerHTML = "";

    mangas.forEach((m,i)=>{
        lista.innerHTML += `
        <div class="card">
            <img src="${m.imagen}">
            <h3>${m.nombre}</h3>
            <p>$${m.precio}</p>
            <button class="delete-btn" onclick="eliminar(${i})">Eliminar</button>
        </div>`;
    });
}
</script>

</body>
</html>