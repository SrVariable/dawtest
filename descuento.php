<?php
// Crear un php que contenga una función que aplique un descuento según el importe de compra pasado. 
//    a) Para compras hasta 100€ no hay descuento.
//    b) Compras de 100€ a 499,99€, descuento del 10%.
//    c) Compras mayores o iguales a 500€, descuento del 15%.

function aplicarDescuento(float $importe): float {
	$descuento = 0;
	if ($importe >= 500) {
		$descuento = 0.15;
	} else if ($importe >= 100) {
		$descuento = 0.1;
	}

	return $importe * $descuento;
}

?>
