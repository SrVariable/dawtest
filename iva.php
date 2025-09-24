<?php

// Crea un fichero con una función que calcule el importe con IVA de una cantidad pasada. Por defecto el porcentaje de IVA será del 21%, pero se le pueden pasar otros valores de IVA. Dentro del fichero debéis crear también un método que aplique un incremento del 10% a un importe pasado y que devuelve el cálculo con el parámetro pasado.

function calcularIVA(float $cantidad, float $tasaIVA = 0.21) {
	return $cantidad * $tasaIVA;
}

?>
