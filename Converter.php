<?php
class Converter {
    private $numero;
    private $baseOrigen;
    private $valorDecimal;
    
    public function __construct($numero, $baseOrigen) {
        $this->numero = strtoupper(trim($numero));
        $this->baseOrigen = $baseOrigen;
        
        if (!in_array($baseOrigen, [2, 8, 10, 16])) {
            throw new Exception("Base de origen no válida. Use 2, 8, 10 o 16.");
        }
        
        if (!$this->validarNumero()) {
            throw new Exception("El número ingresado no es válido para la base $baseOrigen.");
        }
        
        $this->valorDecimal = $this->convertirADecimal();
    }
    

    private function validarNumero() {
        switch ($this->baseOrigen) {
            case 2: // Binario
                return preg_match('/^[01]+$/', $this->numero);
            case 8: // Octal
                return preg_match('/^[0-7]+$/', $this->numero);
            case 10: // Decimal
                return preg_match('/^\d+$/', $this->numero);
            case 16: // Hexadecimal
                return preg_match('/^[0-9A-F]+$/i', $this->numero);
            default:
                return false;
        }
    }
    

    private function convertirADecimal() {
        if ($this->baseOrigen == 10) {
            return $this->numero;
        }
        
        $decimal = 0;
        $digitos = str_split(strtoupper($this->numero));
        $longitud = count($digitos);
        
        for ($i = 0; $i < $longitud; $i++) {
            $valor = $this->valorDigito($digitos[$i]);
            $decimal += $valor * pow($this->baseOrigen, $longitud - $i - 1);
        }
        
        return (string)$decimal;
    }
    

    private function valorDigito($digito) {
        if (is_numeric($digito)) {
            return (int)$digito;
        }
        
        // Para dígitos hexadecimales A-F
        return ord(strtoupper($digito)) - ord('A') + 10;
    }
    

    private function decimalABase($base) {
        $decimal = (int)$this->valorDecimal;
        if ($decimal === 0) {
            return '0';
        }
        
        $resultado = '';
        while ($decimal > 0) {
            $residuo = $decimal % $base;
            
            if ($residuo < 10) {
                $resultado = $residuo . $resultado;
            } else {
                // Para bases > 10, usar letras A-F para dígitos > 9
                $resultado = chr($residuo - 10 + ord('A')) . $resultado;
            }
            
            $decimal = (int)($decimal / $base);
        }
        
        return $resultado;
    }
    

    public function toDecimal() {
        return $this->valorDecimal;
    }
    

    public function toBinary() {
        return $this->decimalABase(2);
    }
    

    public function toOctal() {
        return $this->decimalABase(8);
    }
    

    public function toHexadecimal() {
        return $this->decimalABase(16);
    }
}