function convertirBase() {
            const numero = document.getElementById('numero').value;
            const baseDestino = parseInt(document.getElementById('baseDestino').value);
            
            if (!numero) {
                mostrarError("Por favor, ingrese un número.");
                return false;
            }
            
            try {
                if (!validarNumeroDecimal(numero)) {
                    mostrarError("El número ingresado no es un decimal válido.");
                    return false;
                }
                
                let decimal = parseInt(numero);
                let resultado = "";
                
                if (baseDestino === 10) {
                    resultado = decimal.toString();
                } else {
                    resultado = decimal.toString(baseDestino).toUpperCase();
                }
                
                document.getElementById('resultado').textContent = resultado;
                document.getElementById('resultadoContainer').style.display = 'block';
                document.getElementById('error').style.display = 'none';
            } catch (e) {
                mostrarError("Error en la conversión: " + e.message);
                return false;
            }
            
            return false;
        }
        
        function validarNumeroDecimal(numero) {
            return /^\d+$/.test(numero);
        }
        
        function mostrarError(mensaje) {
            const errorDiv = document.getElementById('error');
            errorDiv.textContent = mensaje;
            errorDiv.style.display = 'block';
        }

document.getElementById('baseDestino').addEventListener('change', function() {
                const baseDestino = this.value;
                let baseText = "";
                
                switch (parseInt(baseDestino)) {
                    case 2:
                        baseText = "Binario (Base 2)";
                        break;
                    case 8:
                        baseText = "Octal (Base 8)";
                        break;
                    case 10:
                        baseText = "Decimal (Base 10)";
                        break;
                    case 16:
                        baseText = "Hexadecimal (Base 16)";
                        break;
                }
                
                document.getElementById('baseDestinoText').textContent = baseText;
            });
            
            document.getElementById('baseDestinoText').textContent = "Decimal (Base 10)";
            