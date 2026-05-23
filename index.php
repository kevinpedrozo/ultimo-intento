<?php

// =========================
// 🔵 LÓGICA PHP (BACKEND)
// =========================

$equipos = [

    [
        "nombre" => "Real Madrid",
        "pais" => "España",
        "titulos" => 14,
        "estadio" => "Santiago Bernabéu",
        "color" => "#f1c40f",
        "descripcion" => "El club más ganador de la Champions League."
    ],

    [
        "nombre" => "Barcelona",
        "pais" => "España",
        "titulos" => 5,
        "estadio" => "Camp Nou",
        "color" => "#3498db",
        "descripcion" => "Fútbol ofensivo y estilo único en el mundo."
    ],

    [
        "nombre" => "Manchester City",
        "pais" => "Inglaterra",
        "titulos" => 1,
        "estadio" => "Etihad Stadium",
        "color" => "#5dade2",
        "descripcion" => "Dominador reciente del fútbol europeo."
    ],

    [
        "nombre" => "PSG",
        "pais" => "Francia",
        "titulos" => 0,
        "estadio" => "Parque de los Príncipes",
        "color" => "#2e86c1",
        "descripcion" => "Club lleno de estrellas mundiales."
    ]

];

// Obtener equipo desde URL
$indice = $_GET['equipo'] ?? 0;

// Validación
if ($indice < 0 || $indice >= count($equipos)) {
    $indice = 0;
}

// Equipo seleccionado
$equipo = $equipos[$indice];

?>