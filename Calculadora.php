<?php
class Calculadora {
    /**
     * Realiza la suma de dos números 
     * @param string $num1 Primer número
     * @param int $base1 Base del primer número
     * @param string $num2 Segundo número
     * @param int $base2 Base del segundo número
     * @return array Resultado 
     */
    
    public function sumar($num1, $base1, $num2, $base2) {
        $decimal1 = $this->convertirADecimal($num1, $base1);
        $decimal2 = $this->convertirADecimal($num2, $base2);
        
        $resultado = $decimal1 + $decimal2;
        
        return $this->resultadoEnTodasLasBases($resultado);
    }
    
    /**
     * Realiza la resta de dos números en sus respectivas bases
     * @param string $num1 Primer número
     * @param int $base1 Base del primer número
     * @param string $num2 Segundo número
     * @param int $base2 Base del segundo número
     * @return array Resultado en todas las bases (2, 8, 10, 16)
     */
    public function restar($num1, $base1, $num2, $base2) {

        $decimal1 = $this->convertirADecimal($num1, $base1);
        $decimal2 = $this->convertirADecimal($num2, $base2);
        
        $resultado = $decimal1 - $decimal2;
        
        return $this->resultadoEnTodasLasBases($resultado);
    }
    
    /**
     * Realiza la multiplicación de dos números en sus respectivas bases
     * @param string $num1 Primer número
     * @param int $base1 Base del primer número
     * @param string $num2 Segundo número
     * @param int $base2 Base del segundo número
     * @return array Resultado en todas las bases (2, 8, 10, 16)
     */
    public function multiplicar($num1, $base1, $num2, $base2) {
        $decimal1 = $this->convertirADecimal($num1, $base1);
        $decimal2 = $this->convertirADecimal($num2, $base2);
        
        $resultado = $decimal1 * $decimal2;
        
        return $this->resultadoEnTodasLasBases($resultado);
    }
    
    /**
     * Realiza la división de dos números
     * @param string $num1 Primer número
     * @param int $base1 Base del primer número
     * @param string $num2 Segundo número
     * @param int $base2 Base del segundo número
     * @return array Resultado en todas las bases (2, 8, 10, 16)
     * @throws Exception Si se intenta dividir por cero
     */
    
    public function dividir($num1, $base1, $num2, $base2) {

        $decimal1 = $this->convertirADecimal($num1, $base1);
        $decimal2 = $this->convertirADecimal($num2, $base2);
        
        if ($decimal2 == 0) {
            throw new Exception("Error: No se puede dividir por cero.");
        }
        
        $resultado = $decimal1 / $decimal2;
        
        return $this->resultadoEnTodasLasBases($resultado);
    }
    
    /**
     * Convierte un número de cualquier base a decimal
     * @param string $numero El número a convertir
     * @param int $base La base del número (2, 8, 10, 16)
     * @return float El número en base decimal
     */
    private function convertirADecimal($numero, $base) {
        if ($base == 10) {
            return floatval($numero);
        }
        
        return floatval(base_convert($numero, $base, 10));
    }
    
    /**
     * Convierte un número decimal a todas las bases soportadas
     * @param float $decimal El número decimal a convertir
     * @return array El número convertido a todas las bases
     */
    private function resultadoEnTodasLasBases($decimal) {
        $esNegativo = $decimal < 0;
        $absDecimal = abs($decimal);
        
        $parteEntera = floor($absDecimal);
        $parteDecimal = $absDecimal - $parteEntera;
        
        $binario = decbin($parteEntera);
        $octal = decoct($parteEntera);
        $hexadecimal = dechex($parteEntera);
        
        if ($esNegativo) {
            $decimal = -$decimal;
            $binario = '-' . $binario;
            $octal = '-' . $octal;
            $hexadecimal = '-' . $hexadecimal;
        }
        
        $decimalStr = $parteDecimal > 0 ? number_format($decimal, 4, '.', '') : (string)$decimal;
        
        return [
            'decimal' => $decimalStr,
            'binario' => $binario,
            'octal' => $octal,
            'hexadecimal' => strtoupper($hexadecimal)
        ];
    }
}