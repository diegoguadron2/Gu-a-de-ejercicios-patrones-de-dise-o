<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patrón Factory</title>
    <link rel="stylesheet" href="./Ejercicio1.css">
</head>

<body>
    <div class="container">
        <h1>Creación de Personajes con Factory</h1>

        <form method="POST" action="">
            <div class="form-group">
                <label for="level">Selecciona el nivel de dificultad:</label>
                <select id="level" name="nivel">
                    <option value="facil">Nivel Fácil</option>
                    <option value="dificil">Nivel Difícil</option>
                </select>
            </div>
            <button type="submit">Crear Personaje</button>
        </form>

        <?php
        interface Personaje
        {
            public function atacar();
            public function obtenerVelocidad();
            public function obtenerTipo();
        }

        class Esqueleto implements Personaje
        {
            public function atacar()
            {
                return "Lanza una flecha ósea";
            }

            public function obtenerVelocidad()
            {
                return 8;
            }

            public function obtenerTipo()
            {
                return "Esqueleto";
            }

            public function obtenerDescripcion()
            {
                return "Es un esqueleto como el de minecraft.";
            }
        }

        class Zombi implements Personaje
        {
            public function atacar()
            {
                return "Muerde con fuerza letal";
            }

            public function obtenerVelocidad()
            {
                return 3;
            }

            public function obtenerTipo()
            {
                return "Zombi";
            }

            public function obtenerDescripcion()
            {
                return "Es un zombi tipo como el de minecraft.";
            }
        }

        class PersonajeFactory
        {
            public static function crearPersonaje($nivel)
            {
                switch ($nivel) {
                    case 'facil':
                        return new Esqueleto();
                    case 'dificil':
                        return new Zombi();
                    default:
                        throw new Exception("Nivel no válido");
                }
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nivel'])) {
            try {
                $personaje = PersonajeFactory::crearPersonaje($_POST['nivel']);
                echo '<div class="result">';
                echo '<h3>Personaje Creado</h3>';
                echo '<p><span>Tipo:</span> ' . $personaje->obtenerTipo() . '</p>';
                echo '<p><span>Ataque:</span> ' . $personaje->atacar() . '</p>';
                echo '<p><span>Velocidad:</span> ' . $personaje->obtenerVelocidad() . '</p>';
                echo '</div>';
            } catch (Exception $e) {
                echo '<div class="result" style="border-left-color: #e74c3c;">';
                echo '<p><span>Error:</span> ' . $e->getMessage() . '</p>';
                echo '</div>';
            }
        }
        ?>
    </div>
</body>

</html>