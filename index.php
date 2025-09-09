<?php
// PHP SCRIPT START

// Activity 2: Define the Event class in PHP
class EventPHP {
    public $name;
    public $date;
    public $time;
    public $location;
    public $description;
    public $category;

    public function __construct($name, $date, $time, $location, $description, $category) {
        $this->name = $name;
        $this->date = $date;
        $this->time = $time;
        $this->location = $location;
        $this->description = $description;
        $this->category = $category;
    }

    // Método para mostrar los detalles del evento
    public function displayEvent() {
        return "<h3>" . htmlspecialchars($this->name) . "</h3>" .
               "<p><strong>Fecha:</strong> " . htmlspecialchars($this->date) . "</p>" .
               "<p><strong>Hora:</strong> " . htmlspecialchars($this->time) . "</p>" .
               "<p><strong>Lugar:</strong> " . htmlspecialchars($this->location) . "</p>" .
               "<p><strong>Categoría:</strong> " . htmlspecialchars($this->category) . "</p>" .
               "<p>" . htmlspecialchars($this->description) . "</p>";
    }
}

// Almacenamiento de datos simulado (en una aplicación real, esto sería una base de datos)
session_start(); // Iniciar sesión para almacenar datos entre solicitudes

if (!isset($_SESSION['donations'])) {
    $_SESSION['donations'] = [];
}
if (!isset($_SESSION['totalDonated'])) {
    $_SESSION['totalDonated'] = 0;
}
if (!isset($_SESSION['registeredEvents'])) {
    $_SESSION['registeredEvents'] = [];
}

$donation_message = '';
$event_registration_message = '';

// Activity 1: Simular Proceso de Donación en Línea
function simulateDonation($donorName, $amount) {
    if ($amount > 0) {
        // En un escenario real, aquí se integraría con una pasarela de pago.
        // Para simulación, solo se almacena el dato en la sesión.
        $donation_id = count($_SESSION['donations']) > 0 ? max(array_column($_SESSION['donations'], 'id')) + 1 : 1;
        $_SESSION['donations'][] = [
            'id' => $donation_id,
            'donorName' => $donorName,
            'amount' => $amount,
            'date' => date("Y-m-d H:i:s")
        ];
        $_SESSION['totalDonated'] += $amount;
        return "¡Gracias, " . htmlspecialchars($donorName) . ", por tu generosa donación de CLP$" . number_format($amount, 0, ',', '.') . "! Tu contribución es muy valiosa.";
    } else {
        return "Por favor, ingresa un monto válido para la donación.";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['donate_submit'])) {
    $donorName = filter_input(INPUT_POST, 'donor_name', FILTER_SANITIZE_STRING);
    $donationAmount = filter_input(INPUT_POST, 'donation_amount', FILTER_VALIDATE_FLOAT);

    if ($donorName && $donationAmount !== false && $donationAmount > 0) {
        $donation_message = simulateDonation($donorName, $donationAmount);
    } else {
        $donation_message = "Por favor, ingresa un nombre y un monto válido para la donación.";
    }
}

// Activity 4: Manejar la Recuperación de Datos del Formulario de Registro de Eventos
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register_event_submit'])) {
    $eventName = filter_input(INPUT_POST, 'event_name', FILTER_SANITIZE_STRING);
    $eventDate = filter_input(INPUT_POST, 'event_date', FILTER_SANITIZE_STRING);
    $eventTime = filter_input(INPUT_POST, 'event_time', FILTER_SANITIZE_STRING);
    $eventLocation = filter_input(INPUT_POST, 'event_location', FILTER_SANITIZE_STRING);
    $eventDescription = filter_input(INPUT_POST, 'event_description', FILTER_SANITIZE_STRING);
    $eventCategory = filter_input(INPUT_POST, 'event_category', FILTER_SANITIZE_STRING);

    if ($eventName && $eventDate && $eventTime && $eventLocation && $eventDescription && $eventCategory) {
        $newEvent = new EventPHP($eventName, $eventDate, $eventTime, $eventLocation, $eventDescription, $eventCategory);
        $_SESSION['registeredEvents'][] = [
            'id' => count($_SESSION['registeredEvents']) > 0 ? max(array_column($_SESSION['registeredEvents'], 'id')) + 1 : 1,
            'name' => $newEvent->name,
            'date' => $newEvent->date,
            'time' => $newEvent->time,
            'location' => $newEvent->location,
            'description' => $newEvent->description,
            'category' => $newEvent->category
        ];
        $event_registration_message = "¡El evento '" . htmlspecialchars($newEvent->name) . "' ha sido registrado exitosamente!";
    } else {
        $event_registration_message = "Por favor, completa todos los campos para registrar el evento.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Organización de Apoyo Social</title>
</head>
<body>
    <header>
        <h1>Organización de Apoyo Social</h1>
        <nav>
            <ul>
                <li><a href="#proyectos">Proyectos</a></li>
                <li><a href="#eventos">Eventos</a></li>
                <li><a href="#donaciones">Donaciones</a></li>
                <li><a href="#registro-eventos">Registrar Evento</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section id="proyectos">
            <h2>Nuestros Proyectos</h2>
            <div id="projects-container">
                </div>
        </section>

        <section id="eventos">
            <h2>Próximos Eventos</h2>
            <div class="search-container">
                <input type="text" id="event-search-input" placeholder="Buscar evento por nombre...">
                <select id="event-category-select">
                    <option value="">Todas las categorías</option>
                    <option value="Voluntariado">Voluntariado</option>
                    <option value="Recaudación de Fondos">Recaudación de Fondos</option>
                    <option value="Conferencia">Conferencia</option>
                    <option value="Taller">Taller</option>
                </select>
                <button onclick="filterEvents()">Filtrar</button>
                <button onclick="sortEventsByDate()">Ordenar por Fecha</button>
            </div>
            <div id="results-container">
                <?php
                // Mostrar los eventos registrados dinámicamente
                if (!empty($_SESSION['registeredEvents'])) {
                    echo "<h3>Eventos Registrados Recientemente:</h3>";
                    foreach (array_reverse($_SESSION['registeredEvents']) as $event) { // Mostrar los más recientes primero
                        echo "<div class='event-item'>";
                        echo "<h3>" . htmlspecialchars($event['name']) . "</h3>";
                        echo "<p><strong>Fecha:</strong> " . htmlspecialchars($event['date']) . "</p>";
                        echo "<p><strong>Hora:</strong> " . htmlspecialchars($event['time']) . "</p>";
                        echo "<p><strong>Lugar:</strong> " . htmlspecialchars($event['location']) . "</p>";
                        echo "<p><strong>Categoría:</strong> " . htmlspecialchars($event['category']) . "</p>";
                        echo "<p>" . htmlspecialchars($event['description']) . "</p>";
                        echo "</div>";
                    }
                }
                ?>
            </div>
        </section>

        <section id="donaciones">
            <h2>Realiza una Donación</h2>
            <?php if ($donation_message): ?>
                <div class="message <?php echo strpos($donation_message, 'Gracias') !== false ? 'success' : 'error'; ?>">
                    <p><?php echo $donation_message; ?></p>
                </div>
            <?php endif; ?>
            <form id="donation-form" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <label for="donor-name">Nombre:</label>
                <input type="text" id="donor-name" name="donor_name" required><br><br>
                <label for="donation-amount">Monto:</label>
                <input type="number" id="donation-amount" name="donation_amount" min="1" required><br><br>
                <button type="submit" name="donate_submit">Donar Ahora</button>
            </form>
            <div id="total-donations">
                <h3>Total Recaudado: CLP$<span id="total-amount"><?php echo number_format($_SESSION['totalDonated'], 0, ',', '.'); ?></span></h3>
            </div>
            <h3>Donaciones recientes:</h3>
            <ul id="recent-donations-list">
                <?php
                if (!empty($_SESSION['donations'])) {
                    $recent_donations = array_slice(array_reverse($_SESSION['donations']), 0, 5);
                    foreach ($recent_donations as $donation) {
                        echo "<li>" . htmlspecialchars($donation['donorName']) . " donó CLP$" . number_format($donation['amount'], 0, ',', '.') . " el " . date("d-m-Y", strtotime($donation['date'])) . "</li>";
                    }
                } else {
                    echo "<li>Aún no hay donaciones. ¡Sé el primero!</li>";
                }
                ?>
            </ul>
        </section>

        <section id="registro-eventos">
            <h2>Registro de Nuevo Evento</h2>
            <?php if ($event_registration_message): ?>
                <div class="message <?php echo strpos($event_registration_message, 'exitosamente') !== false ? 'success' : 'error'; ?>">
                    <p><?php echo $event_registration_message; ?></p>
                </div>
            <?php endif; ?>
            <form id="event-registration-form" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <label for="event-name">Nombre del Evento:</label>
                <input type="text" id="event-name" name="event_name" required><br><br>

                <label for="event-date">Fecha:</label>
                <input type="date" id="event-date" name="event_date" required><br><br>

                <label for="event-time">Hora:</label>
                <input type="time" id="event-time" name="event_time" required><br><br>

                <label for="event-location">Lugar:</label>
                <input type="text" id="event-location" name="event_location" required><br><br>

                <label for="event-description">Descripción:</label>
                <textarea id="event-description" name="event_description" rows="4" required></textarea><br><br>

                <label for="event-category-reg">Categoría:</label>
                <select id="event-category-reg" name="event_category" required>
                    <option value="">Selecciona una categoría</option>
                    <option value="Voluntariado">Voluntariado</option>
                    <option value="Recaudación de Fondos">Recaudación de Fondos</option>
                    <option value="Conferencia">Conferencia</option>
                    <option value="Taller">Taller</option>
                </select><br><br>

                <button type="submit" name="register_event_submit">Registrar Evento</button>
            </form>
        </section>

        <aside id="notifications">
            <h2>Notificaciones</h2>
            <div id="notifications-container">
                </div>
        </aside>
    </main>

    <script src="script.js"></script>
    <style>
        /* Estilos básicos para mensajes de PHP */
        .message {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-weight: bold;
        }
        .message.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</body>
</html>