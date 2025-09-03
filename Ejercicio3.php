<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patrón Decorator - Armas de Personajes</title>
    <link rel="stylesheet" href="./Ejercicio3.css">
</head>

<body>
    <div class="container">
        <h1>Personalización de Armas con Decorator</h1>

        <form method="POST" action="">
            <div class="form-group">
                <label for="character">Selecciona un personaje:</label>
                <select id="character" name="character">
                    <option value="warrior">Guerrero</option>
                    <option value="archer">Arquero</option>
                </select>
            </div>
            <div class="form-group">
                <label for="weapons">Selecciona armas (Se pueden varias manteniendo Ctrl):</label>
                <select id="weapons" name="weapons[]" multiple size="4">
                    <option value="sword">Espada (+10 daño)</option>
                    <option value="shield">Escudo (+5 defensa, -1 velocidad)</option>
                    <option value="bow">Arco (+8 daño a distancia)</option>
                    <option value="magic">Magia (+15 daño mágico, +2 velocidad)</option>
                </select>
            </div>
            <button type="submit" name="equipar">Equipar Armas</button>
        </form>

        <?php
        interface Personaje
        {
            public function atacar();
            public function obtenerVelocidad();
            public function obtenerDescripcion();
        }

        class Guerrero implements Personaje
        {
            public function atacar()
            {
                return "Ataque básico con espada";
            }

            public function obtenerVelocidad()
            {
                return 5;
            }

            public function obtenerDescripcion()
            {
                return "Guerrero";
            }

            public function obtenerTipo()
            {
                return "Peleador";
            }
        }

        class Arquero implements Personaje
        {
            public function atacar()
            {
                return "Disparo básico con arco";
            }

            public function obtenerVelocidad()
            {
                return 7;
            }

            public function obtenerDescripcion()
            {
                return "Arquero";
            }

            public function obtenerTipo()
            {
                return "Peleador";
            }
        }

        abstract class ArmaDecorator implements Personaje
        {
            protected $personaje;

            public function __construct(Personaje $personaje)
            {
                $this->personaje = $personaje;
            }

            public function atacar()
            {
                return $this->personaje->atacar();
            }

            public function obtenerVelocidad()
            {
                return $this->personaje->obtenerVelocidad();
            }

            public function obtenerDescripcion()
            {
                return $this->personaje->obtenerDescripcion();
            }
        }

        class EspadaDecorator extends ArmaDecorator
        {
            public function atacar()
            {
                return $this->personaje->atacar() . " + Espada afilada";
            }

            public function obtenerVelocidad()
            {
                return $this->personaje->obtenerVelocidad();
            }

            public function obtenerDescripcion()
            {
                return $this->personaje->obtenerDescripcion() . " con Espada";
            }

            public function obtenerTipo()
            {
                return "Fisico";
            }
        }

        class EscudoDecorator extends ArmaDecorator
        {
            public function atacar()
            {
                return $this->personaje->atacar() . " + Defensa con escudo";
            }

            public function obtenerVelocidad()
            {
                return $this->personaje->obtenerVelocidad() - 1;
            }

            public function obtenerDescripcion()
            {
                return $this->personaje->obtenerDescripcion() . " con Escudo";
            }

            public function obtenerTipo()
            {
                return "Fisico";
            }
        }

        class ArcoDecorator extends ArmaDecorator
        {
            public function atacar()
            {
                return $this->personaje->atacar() . " + Disparo de arco preciso";
            }

            public function obtenerVelocidad()
            {
                return $this->personaje->obtenerVelocidad();
            }

            public function obtenerDescripcion()
            {
                return $this->personaje->obtenerDescripcion() . " con Arco";
            }

            public function obtenerTipo()
            {
                return "Distancia";
            }
        }

        class MagiaDecorator extends ArmaDecorator
        {
            public function atacar()
            {
                return $this->personaje->atacar() . " + Hechizo mágico";
            }

            public function obtenerVelocidad()
            {
                return $this->personaje->obtenerVelocidad() + 2;
            }

            public function obtenerDescripcion()
            {
                return $this->personaje->obtenerDescripcion() . " con Magia";
            }

            public function obtenerTipo()
            {
                return "Distancia";
            }
        }

        if (isset($_POST['equipar'])) {
            $characterType = $_POST['character'];
            $selectedWeapons = isset($_POST['weapons']) ? $_POST['weapons'] : [];

            try {
                if ($characterType === 'warrior') {
                    $character = new Guerrero();
                } else {
                    $character = new Arquero();
                }

                foreach ($selectedWeapons as $weapon) {
                    switch ($weapon) {
                        case 'sword':
                            $character = new EspadaDecorator($character);
                            break;
                        case 'shield':
                            $character = new EscudoDecorator($character);
                            break;
                        case 'bow':
                            $character = new ArcoDecorator($character);
                            break;
                        case 'magic':
                            $character = new MagiaDecorator($character);
                            break;
                    }
                }

                echo '<div class="result">';
                echo '<h3>Personaje Equipado</h3>';
                echo '<p><span class="character-info">Personaje:</span> ' . $character->obtenerDescripcion() . '</p>';
                echo '<p><span class="damage-info">Ataque:</span> ' . $character->atacar() . '</p>';
                echo '<p><span class="speed-info">Velocidad:</span> ' . $character->obtenerVelocidad() . '</p>';

                if (empty($selectedWeapons)) {
                    echo '<p><span class="weapon-info">Sin armas equipadas</span></p>';
                } else {
                    echo '<p><span class="weapon-info">Armas equipadas:</span> ' . count($selectedWeapons) . '</p>';
                }

                echo '</div>';
            } catch (Exception $e) {
                echo '<div class="result">';
                echo '<p>Error: ' . $e->getMessage() . '</p>';
                echo '</div>';
            }
        }
        ?>
    </div>
</body>

</html>