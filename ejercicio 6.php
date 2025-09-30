<?php
function saludo () {
echo "Presente comandante <br>";
}
function disparar ($arma) {
echo "Hola Soy Edson y soy del rango cadete, listo para la batalla con mi $arma <br>";
}
function sumar ($a, $b) {
return $a + $b;
}
saludo ();
disparar ("M4A1");
echo "Tengo "  . sumar(4,1);
echo " cartuchos y " . sumar(15,5);
echo " en el cartucho";
?>