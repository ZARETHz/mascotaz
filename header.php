<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="./public/bootstrap5/bootstrap.min.css">
    <link rel="stylesheet" href="./public/fontawesome-free-6.1.1-web/css/all.css">
    <link rel="stylesheet" href="./public/css/estilo.css">
    <title>CRUD de Mascotas</title>

    <style>
/*
 * ==============================
 * 1. VARIABLES NEÓN
 * ==============================
 */
:root {
    --neon-green: #39FF14; /* Verde Lima Neón */
    --neon-cyan: #00FFFF;  /* Cian Eléctrico Neón */
    --background-dark: #1e1e1e; /* Fondo Oscuro Minimalista */
    --text-light: #f0f0f0;      /* Texto Claro */
    --card-bg-light: #2c2c2c;  /* Fondo de Tarjeta más claro */
}

/*
 * ==============================
 * 2. ESTILOS BASE Y TIPOGRAFÍA
 * ==============================
 */
body {
    background: var(--background-dark);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: var(--text-light);
}

.container {
    margin-top: 50px;
    padding: 20px;
}

h2 {
    font-weight: 300; /* Minimalista: Fuente más delgada */
    letter-spacing: 2px;
    margin-bottom: 30px;
    color: var(--neon-cyan); /* Títulos en color neón */
    text-align: center;
    /* Efecto de brillo sutil en el texto */
    text-shadow: 0 0 5px rgba(0, 255, 255, 0.5); 
}

/*
 * ==============================
 * 3. BOTÓN AGREGAR (Add-btn)
 * ==============================
 */
.add-btn {
    margin-bottom: 40px;
    background: var(--neon-green);
    border: 1px solid var(--neon-green);
    color: var(--background-dark); /* Texto oscuro sobre neón */
    font-weight: 700;
    padding: 10px 25px;
    border-radius: 5px; /* Bordes más rectos */
    transition: all 0.2s ease-in-out;
    /* Sombra de caja neón para destacar */
    box-shadow: 0 0 10px rgba(57, 255, 20, 0.8);
}

.add-btn:hover {
    background: var(--background-dark);
    color: var(--neon-green);
    transform: scale(1.05); /* Ligeramente más grande */
    box-shadow: 0 0 20px rgba(57, 255, 20, 1);
}

/*
 * ==============================
 * 4. TARJETAS DE MASCOTAS
 * ==============================
 */
.mascota-grid {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
}

.card-mascota {
    width: 280px; /* Un poco más compactas */
    border-radius: 8px;
    padding: 15px;
    margin: 15px;
    background-color: var(--card-bg-light) !important; /* Fondo de tarjeta oscuro */
    border: 1px solid var(--neon-cyan); /* Borde minimalista neón */
    transition: all 0.3s;
}

.card-mascota:hover {
    transform: translateY(-8px);
    box-shadow: 0 0 25px rgba(0, 255, 255, 0.6); /* Brillo al pasar el mouse */
}

.card-header {
    font-weight: 600;
    font-size: 1.1rem;
    background-color: rgba(0,0,0,0.5) !important;
    color: var(--neon-green);
    border-radius: 5px 5px 0 0;
}

.card-body p {
    color: var(--text-light);
    margin: 8px 0;
    font-size: 0.9rem;
}

.card-body strong {
    color: var(--neon-cyan); /* Etiquetas de datos en neón */
    font-weight: 400;
}


/*
 * ==============================
 * 5. BOTONES DE ACCIÓN EN TARJETAS
 * ==============================
 */
.btn-card {
    margin: 5px;
    border-radius: 5px;
    font-size: 0.8rem;
    transition: all 0.2s;
}

/* Botón Editar (Warning -> Cian) */
.btn-warning { 
    background-color: transparent;
    border: 1px solid var(--neon-cyan);
    color: var(--neon-cyan);
}

.btn-warning:hover {
    background-color: var(--neon-cyan);
    color: var(--background-dark);
    box-shadow: 0 0 15px rgba(0, 255, 255, 0.7);
}

/* Botón Eliminar (Danger -> Verde) */
.btn-danger {
    background-color: transparent;
    border: 1px solid var(--neon-green);
    color: var(--neon-green);
}

.btn-danger:hover {
    background-color: var(--neon-green);
    color: var(--background-dark);
    box-shadow: 0 0 15px rgba(57, 255, 20, 0.7);
}


/*
 * ==============================
 * 6. ESTILOS PARA FORMULARIOS (Agregar/Actualizar/Eliminar)
 * ==============================
 */
.card { /* Estilo general para las tarjetas de formulario */
    background-color: var(--card-bg-light) !important;
    border: 1px solid var(--neon-cyan);
}

.form-control {
    background-color: var(--background-dark);
    border: 1px solid var(--neon-cyan);
    color: var(--text-light);
    margin-bottom: 15px;
    transition: border-color 0.2s;
}

.form-control:focus {
    background-color: var(--background-dark);
    border-color: var(--neon-green);
    box-shadow: 0 0 8px rgba(57, 255, 20, 0.5);
    color: var(--text-light);
}

label {
    color: var(--neon-cyan);
    font-weight: 300;
}

/* Botones Primarios de Formulario */
.btn-primary { 
    background-color: var(--neon-green);
    border: none;
    color: var(--background-dark);
}

.btn-primary:hover {
    background-color: var(--background-dark);
    color: var(--neon-green);
    box-shadow: 0 0 15px rgba(57, 255, 20, 0.7);
    transform: translateY(-2px);
}
    </style>
</head>
<body>
