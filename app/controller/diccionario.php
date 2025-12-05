<?php
require_once "../config/database.php";

$word       = $_POST["palabra"] ?? null;
$type       = $_POST["tipo"] ?? null;
$definition = $_POST["definicion"] ?? null;
$audio      = $_POST["audio"] ?? null;

if (!$word || !$type || !$definition) {
    die("Faltan datos obligatorios");
}

try {
    $db = Database::get();

    $stmt = $db->prepare("INSERT INTO Diccionario (Palabra, Tipo, Definicion, Audio) VALUES (?,?,?,?)");
    $stmt->execute([$word, $type, $definition, $audio]);

    echo "Guardado correctamente";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
