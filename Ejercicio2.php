<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patrón Adapter - Compatibilidad Windows</title>
    <link rel="stylesheet" href="./Ejercicio2.css">
</head>

<body>
    <div class="container">
        <h1>Compatibilidad entre Windows 7 y Windows 10</h1>

        <form method="POST" action="">
            <div class="form-group">
                <label for="fileType">Selecciona el tipo de archivo:</label>
                <select id="fileType" name="fileType">
                    <option value="word">Documento de Word (.doc)</option>
                    <option value="excel">Hoja de Excel (.xls)</option>
                    <option value="powerpoint">Presentación de PowerPoint (.ppt)</option>
                </select>
            </div>
            <div class="form-group">
                <label for="osVersion">Sistema operativo de destino:</label>
                <select id="osVersion" name="osVersion">
                    <option value="win7">Windows 7</option>
                    <option value="win10">Windows 10</option>
                </select>
            </div>
            <button type="submit" name="procesar">Procesar Archivo</button>
        </form>

        <?php
        interface DocumentoWindows10
        {
            public function abrir();
            public function guardar();
            public function cerrar();
        }

        class DocumentoWordWin10 implements DocumentoWindows10
        {
            public function abrir()
            {
                return "Abriendo documento Word en Windows 10 (formato .docx)";
            }

            public function guardar()
            {
                return "Guardando documento Word en Windows 10 (formato .docx)";
            }

            public function cerrar()
            {
                return "Cerrando documento Word en Windows 10";
            }
        }

        interface DocumentoWindows7
        {
            public function abrirDoc();
            public function guardarDoc();
            public function cerrarDoc();
        }

        class DocumentoWordWin7 implements DocumentoWindows7
        {
            public function abrirDoc()
            {
                return "Abriendo documento Word en Windows 7 (formato .doc)";
            }

            public function guardarDoc()
            {
                return "Guardando documento Word en Windows 7 (formato .doc)";
            }

            public function cerrarDoc()
            {
                return "Cerrando documento Word en Windows 7";
            }
        }

        class Windows7Adapter implements DocumentoWindows10
        {
            private $documentoWin7;

            public function __construct(DocumentoWindows7 $documentoWin7)
            {
                $this->documentoWin7 = $documentoWin7;
            }

            public function abrir()
            {
                return $this->documentoWin7->abrirDoc() . " [Adaptado para Windows 10]";
            }

            public function guardar()
            {
                return $this->documentoWin7->guardarDoc() . " [Convertido a formato compatible]";
            }

            public function cerrar()
            {
                return $this->documentoWin7->cerrarDoc() . " [Adaptado para Windows 10]";
            }
        }

        class ProcesadorDocumentos
        {
            public function procesarDocumento(DocumentoWindows10 $documento)
            {
                $resultado = [
                    "apertura" => $documento->abrir(),
                    "guardado" => $documento->guardar(),
                    "cierre" => $documento->cerrar()
                ];

                return $resultado;
            }
        }

        if (isset($_POST['procesar'])) {
            $fileType = $_POST['fileType'];
            $osVersion = $_POST['osVersion'];

            try {
                $procesador = new ProcesadorDocumentos();

                if ($osVersion === 'win10') {
                    switch ($fileType) {
                        case 'word':
                            $documento = new DocumentoWordWin10();
                            break;
                        default:
                            $documento = new DocumentoWordWin10();
                    }

                    $resultado = $procesador->procesarDocumento($documento);
                } else {
                    switch ($fileType) {
                        case 'word':
                            $documentoWin7 = new DocumentoWordWin7();
                            break;
                        default:
                            $documentoWin7 = new DocumentoWordWin7();
                    }

                    $adapter = new Windows7Adapter($documentoWin7);
                    $resultado = $procesador->procesarDocumento($adapter);
                }

                echo '<div class="result">';
                echo '<h3>Resultado del Procesamiento</h3>';
                echo '<p><span class="success">Sistema:</span> ' . ($osVersion === 'win10' ? 'Windows 10' : 'Windows 7') . '</p>';
                echo '<p><span class="success">Tipo de archivo:</span> ' . ucfirst($fileType) . '</p>';
                echo '<p><span class="success">Apertura:</span> ' . $resultado['apertura'] . '</p>';
                echo '<p><span class="success">Guardado:</span> ' . $resultado['guardado'] . '</p>';
                echo '<p><span class="success">Cierre:</span> ' . $resultado['cierre'] . '</p>';
                echo '</div>';
            } catch (Exception $e) {
                echo '<div class="result">';
                echo '<p><span class="error">Error:</span> ' . $e->getMessage() . '</p>';
                echo '</div>';
            }
        }
        ?>

    </div>
</body>

</html>