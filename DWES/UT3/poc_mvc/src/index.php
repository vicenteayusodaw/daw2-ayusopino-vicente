<?php
/**
 * @file
 * Punto de Entrada único - Front Controller
 * 
 * Biblioteca de utilidades para operaciones matemáticas básicas.
 *
 * Esta clase proporciona métodos estáticos para realizar cálculos
 * comunes como sumas y divisiones seguras.
 *
 * @author Vicente Ayuso Pino <vayusop01@educarex.es>
 * @copyright 2026 Vicente Ayuso Pino
 * @version 1.0.0
 * @package App\Utils
 * @license GPL-3.0-or-later
 */
class CalculadoraMatematica 
{
    /**
     * Suma dos números enteros o flotantes.
     *
     * @param int|float $a El primer número a sumar.
     * @param int|float $b El segundo número a sumar.
     * 
     * @return int|float El resultado de la suma de ambos números.
     */
    public function sumar(int|float $a, int|float $b): int|float
    {
        return $a + $b;
    }

    /**
     * Divide el numerador entre el denominador.
     *
     * @param float $numerador El número que será dividido.
     * @param float $denominador El número que divide (no puede ser cero).
     * 
     * @throws \InvalidArgumentException Si el denominador es igual a cero.
     * 
     * @return float El cociente de la división.
     */
    public function dividir(float $numerador, float $denominador): float
    {
        if ($denominador === 0.0) {
            throw new \InvalidArgumentException('El denominador no puede ser cero.');
        }

        return $numerador / $denominador;
    }
}