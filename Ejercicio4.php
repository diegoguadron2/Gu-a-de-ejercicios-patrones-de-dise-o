<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patrón Strategy - Formatos de Salida</title>
    <link rel="stylesheet" href="./Ejercicio4.css">
</head>

<body>
    <div class="container">
        <h1>Patrón Strategy - Formatos de Salida</h1>

        <form method="POST" action="">
            <div class="form-group">
                <label for="message">Escribe tu mensaje:</label>
                <textarea id="message" name="message" placeholder="Escribe aquí tu mensaje..."><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
            </div>
            <div class="form-group">
                <label for="format">Selecciona el formato de salida:</label>
                <select id="format" name="format">
                    <option value="console">Consola</option>
                    <option value="json">JSON</option>
                    <option value="text">Archivo TXT</option>
                </select>
            </div>
            <button type="submit" name="mostrar">Mostrar Mensaje</button>
        </form>

        <?php
        interface FormatoSalida
        {
            public function mostrar($mensaje);
        }

        class ConsolaSalida implements FormatoSalida
        {
            public function mostrar($mensaje)
            {
                return "<pre>Console: " . htmlspecialchars($mensaje) . "</pre>";
            }
        }

        class JSONSalida implements FormatoSalida
        {
            public function mostrar($mensaje)
            {
                $jsonData = [
                    'mensaje' => $mensaje,
                    'timestamp' => date('Y-m-d H:i:s'),
                    'longitud' => strlen($mensaje)
                ];

                $json = json_encode($jsonData, JSON_PRETTY_PRINT);

                $json = preg_replace('/("(\\\\.|[^"\\\\])*")/', '<span class="json-string">$1</span>', $json);
                $json = preg_replace('/(\: )([0-9]+)/', '$1<span class="json-number">$2</span>', $json);
                $json = preg_replace('/("([^"]+)":)/', '<span class="json-key">$1</span>', $json);

                return "<pre>$json</pre>";
            }
        }

        class TextoSalida implements FormatoSalida
        {
            public function mostrar($mensaje)
            {
                $nombreArchivo = "mensaje_" . date('Y-m-d_His') . ".txt";
                $contenido = "Mensaje: " . $mensaje . "<br>";
                $contenido .= "Fecha: " . date('Y-m-d H:i:s') . "<br>";
                $contenido .= "Longitud: " . strlen($mensaje) . " caracteres<br>";


                return "<pre>Contenido del archivo '$nombreArchivo':<br><br>" . htmlspecialchars($contenido) . "</pre>";
            }
        }

        class MostradorMensajes
        {
            private $formato;

            public function __construct(FormatoSalida $formato)
            {
                $this->formato = $formato;
            }

            public function setFormato(FormatoSalida $formato)
            {
                $this->formato = $formato;
            }

            public function mostrarMensaje($mensaje)
            {
                return $this->formato->mostrar($mensaje);
            }
        }

        if (isset($_POST['mostrar']) && !empty($_POST['message'])) {
            $mensaje = $_POST['message'];
            $formatoSeleccionado = $_POST['format'];

            try {
                switch ($formatoSeleccionado) {
                    case 'console':
                        $estrategia = new ConsolaSalida();
                        break;
                    case 'json':
                        $estrategia = new JSONSalida();
                        break;
                    case 'text':
                        $estrategia = new TextoSalida();
                        break;
                    default:
                        throw new Exception("Formato no válido");
                }

                $mostrador = new MostradorMensajes($estrategia);
                $resultado = $mostrador->mostrarMensaje($mensaje);

                echo '<div class="result">';
                echo '<h3>Resultado en formato ' . strtoupper($formatoSeleccionado) . '</h3>';
                echo $resultado;
                echo '</div>';
            } catch (Exception $e) {
                echo '<div class="result">';
                echo '<p>Error: ' . $e->getMessage() . '</p>';
                echo '</div>';
            }
        } elseif (isset($_POST['mostrar']) && empty($_POST['message'])) {
            echo '<div class="result">';
            echo '<p>Por favor, escribe un mensaje antes de enviar.</p>';
            echo '</div>';
        }
        ?>
    </div>
</body>

</html>