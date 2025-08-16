<?php
function formatearRut($rut) {
    $rut = preg_replace('/[^kK0-9]/', '', $rut);
    if (strlen($rut) < 2) return $rut;

    $dv = strtoupper(substr($rut, -1));
    $cuerpo = substr($rut, 0, -1);
    $formateado = '';
    $i = 0;

    for ($i = strlen($cuerpo); $i > 0; $i -= 3) {
        $inicio = max(0, $i - 3);
        $parte = substr($cuerpo, $inicio, $i - $inicio);
        $formateado = $parte . ($formateado ? '.' . $formateado : '');
    }

    return $formateado . '-' . $dv;
}

function formatearTelefono($numero) {
    // Elimina cualquier carácter que no sea número
    $numero = preg_replace('/\D/', '', $numero);

    // Si no tiene 9 dígitos, devuélvelo tal cual
    if (strlen($numero) !== 9) {
        return $numero;
    }

    // Separa partes: 9 + 1234 + 5678
    $operador = substr($numero, 0, 1); // 9
    $parte1 = substr($numero, 1, 4);   // 1234
    $parte2 = substr($numero, 5, 4);   // 5678

    return "+56 $operador $parte1 $parte2";
}

