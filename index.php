<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversor y Calculadora de Bases Numéricas</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
        <h1>Conversor y Calculadora de Bases Numéricas</h1>
        
        <div class="nav-tabs">
            <button id="btn-conversor" class="tab-btn active">Conversor</button>
            <button id="btn-calculadora" class="tab-btn">Calculadora</button>
        </div>
        
        <?php
        require_once 'Converter.php';
        require_once 'Calculadora.php';
        
        $numero = '';
        $baseOrigen = 10;
        $resultados = [];
        $error = '';
        
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $numero = $_POST["numero"] ?? '';
            $baseOrigen = (int)($_POST["baseOrigen"] ?? 10);
            
            if (empty($numero)) {
                $error = "Por favor, ingrese un número.";
            } else {
                try {
                    $conversor = new Converter($numero, $baseOrigen);
                    
                    $resultados = [
                        'decimal' => $conversor->toDecimal(),
                        'binario' => $conversor->toBinary(),
                        'octal' => $conversor->toOctal(),
                        'hexadecimal' => $conversor->toHexadecimal()
                    ];
                } catch (Exception $e) {
                    $error = $e->getMessage();
                }
            }
        }
        ?>
        
        <div id="conversor-section" class="section">
            <h2>Conversor de Bases Numéricas</h2>
            <p>Convierte números decimales a otras bases numéricas.</p>
            

            <form onsubmit="return convertirBase();">
            <div class="form-group">
                <label for="numero">Número decimal a convertir:</label>
                <input type="text" id="numero" name="numero" placeholder="Ingrese un número decimal" required>
            </div>
            
            <div class="form-group">
                <label for="baseDestino">Convertir a:</label>
                <select id="baseDestino" name="baseDestino">
                    <option value="2">Binario</option>
                    <option value="8">Octal</option>
                    <option value="10">Decimal</option>
                    <option value="16">Hexadecimal</option>
                </select>
            </div>
            
            <div class="form-group">
                <button type="submit">Convertir</button>
            </div>
        </form>
        
        
        <div id="error" class="error" style="display: none;"></div>
        
        
        <div id="resultadoContainer" class="results" style="display: none;">
            <h2>Resultado:</h2>
            <table>
                <tr>
                    <th>Base Destino</th>
                    <th>Resultado</th>
                </tr>
                <tr>
                    <td id="baseDestinoText"></td>
                    <td id="resultado"></td>
                </tr>
            </table>
        </div>
        </div>
        

        <div id="calculadora-section" class="section" style="display: none;">
            <h2>Calculadora de Bases Numéricas</h2>
            <p>Realiza operaciones matemáticas entre números de diferentes bases.</p>
            
            <?php
            $num1 = '';
            $base1 = 10;
            $num2 = '';
            $base2 = 10;
            $operacion = '';
            $resultadosCalc = [];
            $errorCalc = '';
            
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['calcular'])) {
                $num1 = $_POST['num1'] ?? '';
                $base1 = (int)($_POST['base1'] ?? 10);
                $num2 = $_POST['num2'] ?? '';
                $base2 = (int)($_POST['base2'] ?? 10);
                $operacion = $_POST['operacion'] ?? '';
                
                if (empty($num1) || empty($num2)) {
                    $errorCalc = "Por favor, complete todos los campos.";
                } else {
                    try {
                        $calculadora = new Calculadora();
                        
                        switch ($operacion) {
                            case 'suma':
                                $resultadosCalc = $calculadora->sumar($num1, $base1, $num2, $base2);
                                break;
                            case 'resta':
                                $resultadosCalc = $calculadora->restar($num1, $base1, $num2, $base2);
                                break;
                            case 'multiplicacion':
                                $resultadosCalc = $calculadora->multiplicar($num1, $base1, $num2, $base2);
                                break;
                            case 'division':
                                $resultadosCalc = $calculadora->dividir($num1, $base1, $num2, $base2);
                                break;
                            default:
                                $errorCalc = "Por favor, seleccione una operación.";
                        }
                    } catch (Exception $e) {
                        $errorCalc = $e->getMessage();
                    }
                }
            }
            ?>
            
            <form method="post" action="#calculadora-section">
                <div class="form-group">
                    <label for="num1">Primer número:</label>
                    <input type="text" name="num1" id="num1" value="<?php echo htmlspecialchars($num1); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="base1">Base del primer número:</label>
                    <select name="base1" id="base1">
                        <option value="2" <?php echo ($base1 === 2) ? 'selected' : ''; ?>>Binario (Base 2)</option>
                        <option value="8" <?php echo ($base1 === 8) ? 'selected' : ''; ?>>Octal (Base 8)</option>
                        <option value="10" <?php echo ($base1 === 10) ? 'selected' : ''; ?>>Decimal (Base 10)</option>
                        <option value="16" <?php echo ($base1 === 16) ? 'selected' : ''; ?>>Hexadecimal (Base 16)</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Operación:</label>
                    <div class="radio-group">
                        <label>
                            <input type="radio" name="operacion" value="suma" <?php echo ($operacion === 'suma') ? 'checked' : ''; ?> required>
                            Suma
                        </label>
                        <label>
                            <input type="radio" name="operacion" value="resta" <?php echo ($operacion === 'resta') ? 'checked' : ''; ?>>
                            Resta
                        </label>
                        <label>
                            <input type="radio" name="operacion" value="multiplicacion" <?php echo ($operacion === 'multiplicacion') ? 'checked' : ''; ?>>
                            Multiplicación
                        </label>
                        <label>
                            <input type="radio" name="operacion" value="division" <?php echo ($operacion === 'division') ? 'checked' : ''; ?>>
                            División
                        </label>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="num2">Segundo número:</label>
                    <input type="text" name="num2" id="num2" value="<?php echo htmlspecialchars($num2); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="base2">Base del segundo número:</label>
                    <select name="base2" id="base2">
                        <option value="2" <?php echo ($base2 === 2) ? 'selected' : ''; ?>>Binario (Base 2)</option>
                        <option value="8" <?php echo ($base2 === 8) ? 'selected' : ''; ?>>Octal (Base 8)</option>
                        <option value="10" <?php echo ($base2 === 10) ? 'selected' : ''; ?>>Decimal (Base 10)</option>
                        <option value="16" <?php echo ($base2 === 16) ? 'selected' : ''; ?>>Hexadecimal (Base 16)</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <button type="submit" name="calcular">Calcular</button>
                </div>
            </form>
            
            <?php if (!empty($errorCalc)): ?>
            <div class="error">
                <?php echo $errorCalc; ?>
            </div>
            <?php endif; ?>
            
            <?php if (!empty($resultadosCalc)): ?>
            <div class="results">
                <h3>Resultado:</h3>
                <table>
                    <tr>
                        <th>Base</th>
                        <th>Valor</th>
                    </tr>
                    <tr>
                        <td>Decimal</td>
                        <td><?php echo $resultadosCalc['decimal']; ?></td>
                    </tr>
                    <tr>
                        <td>Binario</td>
                        <td><?php echo $resultadosCalc['binario']; ?></td>
                    </tr>
                    <tr>
                        <td>Octal</td>
                        <td><?php echo $resultadosCalc['octal']; ?></td>
                    </tr>
                    <tr>
                        <td>Hexadecimal</td>
                        <td><?php echo $resultadosCalc['hexadecimal']; ?></td>
                    </tr>
                </table>
            </div>
            <?php endif; ?>
        </div>
        
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const btnConversor = document.getElementById('btn-conversor');
                const btnCalculadora = document.getElementById('btn-calculadora');
                const conversorSection = document.getElementById('conversor-section');
                const calculadoraSection = document.getElementById('calculadora-section');
                
                if (btnConversor && btnCalculadora && conversorSection && calculadoraSection) {
                    btnConversor.addEventListener('click', function() {
                        conversorSection.style.display = 'block';
                        calculadoraSection.style.display = 'none';
                        btnConversor.classList.add('active');
                        btnCalculadora.classList.remove('active');
                    });
                    
                    btnCalculadora.addEventListener('click', function() {
                        conversorSection.style.display = 'none';
                        calculadoraSection.style.display = 'block';
                        btnCalculadora.classList.add('active');
                        btnConversor.classList.remove('active');
                    });
                    
                    <?php if (!empty($resultadosCalc) || !empty($errorCalc)): ?>
                    btnCalculadora.click();
                    <?php endif; ?>
                } else {
                    console.error('No se pudieron encontrar todos los elementos necesarios para la navegación');
                }
            });
        </script>
    <script src="JS/app.js"></script>
</body>
</html>