// --- Objetos para la gestión de información (client-side, for display and existing data) ---

// Objeto Proyecto
class Project {
    constructor(id, name, description, imageUrl) {
        this.id = id;
        this.name = name;
        this.description = description;
        this.imageUrl = imageUrl;
    }

    render() {
        const projectDiv = document.createElement('div');
        projectDiv.classList.add('project-item');
        projectDiv.innerHTML = `
            <h3>${this.name}</h3>
            <img src="${this.imageUrl}" alt="${this.name}" style="max-width: 100%; height: auto;">
            <p>${this.description}</p>
        `;
        return projectDiv;
    }
}

// Objeto Evento (for client-side filtering/display of initial data, new events handled by PHP)
class Event {
    constructor(id, name, date, location, description, category) {
        this.id = id;
        this.name = name;
        this.date = new Date(date); // Convert to Date object for easier manipulation
        this.location = location;
        this.description = description;
        this.category = category;
    }

    render() {
        const eventDiv = document.createElement('div');
        eventDiv.classList.add('event-item');
        eventDiv.innerHTML = `
            <h3>${this.name}</h3>
            <p><strong>Fecha:</strong> ${this.date.toLocaleDateString('es-ES', { year: 'numeric', month: 'long', day: 'numeric' })}</p>
            <p><strong>Lugar:</strong> ${this.location}</p>
            <p><strong>Categoría:</strong> ${this.category}</p>
            <p>${this.description}</p>
        `;
        return eventDiv;
    }
}

// Objeto Notificacion
class Notification {
    constructor(id, message, type, date) {
        this.id = id;
        this.message = message;
        this.type = type; // e.g., 'logro', 'campaña', 'progreso_donacion'
        this.date = new Date(date);
    }

    render() {
        const notificationDiv = document.createElement('div');
        notificationDiv.classList.add('notification-item', `notification-${this.type}`);
        let title = '';
        if (this.type === 'logro') {
            title = 'Logro Alcanzado:';
        } else if (this.type === 'campaña') {
            title = 'Campaña en Curso:';
        } else if (this.type === 'progreso_donacion') {
            title = 'Actualización de Donación:';
        }
        notificationDiv.innerHTML = `
            <p><strong>${title}</strong> ${this.message}</p>
            <small>${this.date.toLocaleString('es-ES')}</small>
        `;
        return notificationDiv;
    }
}

// --- Datos de ejemplo (client-side) ---
const projectsData = [
    new Project(1, "Construyendo Futuros", "Un proyecto visionario que busca edificar escuelas y centros comunitarios en las áreas rurales más necesitadas, brindando acceso a educación de calidad y espacios de encuentro para el desarrollo local.", "images/proyecto-escuelas.jpg"),
    new Project(2, "Agua Pura para Todos", "Iniciativa crucial para instalar sistemas de purificación y distribución de agua potable en comunidades desfavorecidas, garantizando la salud y el bienestar de sus habitantes.", "images/proyecto-agua-limpia.jpg"),
    new Project(3, "Sembrando Esperanza", "Programa de apoyo integral a la salud mental, ofreciendo talleres, terapias grupales y recursos educativos para fomentar el bienestar emocional y reducir el estigma asociado.", "images/salud-mental-taller.jpg")
];

let eventsData = [ // This data can be extended or fetched from PHP if needed for filtering
    new Event(1, "Jornada de Limpieza de Playas", "2025-07-15", "Playa del Sol", "Únete a nosotros para una gran jornada de limpieza de nuestras costas, contribuyendo a la conservación del medio ambiente marino.", "Voluntariado"),
    new Event(2, "Cena Benéfica Anual 'Corazones Unidos'", "2025-08-20", "Salón Grand Plaza", "Nuestra gala anual para recaudar fondos vitales para todos nuestros proyectos. Disfruta de una noche de solidaridad y buena compañía.", "Recaudación de Fondos"),
    new Event(3, "Taller Intensivo de Primeros Auxilios", "2025-09-10", "Centro Comunitario 'El Progreso'", "Aprende habilidades esenciales de primeros auxilios que pueden salvar vidas. Impartido por profesionales de la salud.", "Taller"),
    new Event(4, "Conferencia Internacional de Desarrollo Sostenible", "2025-10-05", "Universidad Central", "Un foro para explorar soluciones innovadoras y estrategias para un futuro más sostenible y equitativo en nuestra sociedad.", "Conferencia"),
    new Event(5, "Voluntariado en Refugio de Animales", "2025-07-25", "Refugio 'Patitas Felices'", "Dedica un día a ayudar a cuidar y dar cariño a los animales que esperan un hogar. ¡Su amor te lo agradecerá!", "Voluntariado")
];

const notificationsData = [
    new Notification(1, "¡Hemos superado nuestra meta y hemos construido 2 nuevas escuelas este año, impactando a cientos de niños!", "logro", "2025-06-18T10:00:00"),
    new Notification(2, "Nuestra campaña 'Agua Limpia para Todos' ha recaudado CLP$15,000. ¡Estamos a solo CLP$5,000 de nuestro objetivo!", "campaña", "2025-06-20T14:30:00"),
    new Notification(3, "El proyecto 'Sembrando Esperanza' ha brindado apoyo psicológico a más de 500 personas en la comunidad.", "logro", "2025-06-22T09:00:00")
];

// --- Manipulación del DOM y Lógica de Interfaz ---

// Cargar Proyectos
function loadProjects() {
    const projectsContainer = document.getElementById('projects-container');
    projectsContainer.innerHTML = ''; // Limpiar contenido previo
    projectsData.forEach(project => {
        projectsContainer.appendChild(project.render());
    });
}

// Filtrar Eventos
function filterEvents() {
    const searchInput = document.getElementById('event-search-input').value.toLowerCase();
    const categorySelect = document.getElementById('event-category-select').value;
    const resultsContainer = document.getElementById('results-container');
    // Limpiar solo los eventos cargados por JS. Los eventos cargados por PHP se mantienen.
    // Para una solución más robusta, se podría cargar todos los eventos (PHP + JS) en un array JS y luego filtrar.
    resultsContainer.innerHTML = ''; 

    const filtered = eventsData.filter(event => {
        const matchesName = event.name.toLowerCase().includes(searchInput);
        const matchesCategory = categorySelect === "" || event.category === categorySelect;
        return matchesName && matchesCategory;
    });

    if (filtered.length > 0) {
        filtered.forEach(event => {
            resultsContainer.appendChild(event.render());
        });
    } else {
        resultsContainer.innerHTML = '<p>No se encontraron eventos que coincidan con la búsqueda o filtro.</p>';
    }
}

// Ordenar Eventos por Fecha (ascendente)
function sortEventsByDate() {
    const resultsContainer = document.getElementById('results-container');
    resultsContainer.innerHTML = ''; // Limpiar resultados previos

    const sortedEvents = [...eventsData].sort((a, b) => a.date - b.date);

    if (sortedEvents.length > 0) {
        sortedEvents.forEach(event => {
            resultsContainer.appendChild(event.render());
        });
    } else {
        resultsContainer.innerHTML = '<p>No hay eventos para mostrar.</p>';
    }
}

// Cargar Notificaciones
function loadNotifications() {
    const notificationsContainer = document.getElementById('notifications-container');
    notificationsContainer.innerHTML = ''; // Limpiar contenido previo
    const sortedNotifications = [...notificationsData].sort((a, b) => b.date - a.date);
    sortedNotifications.forEach(notification => {
        notificationsContainer.appendChild(notification.render());
    });
}

// Función para añadir notificaciones dinámicamente (útil para futuras notificaciones client-side)
function addNotification(message, type) {
    const newNotificationId = notificationsData.length > 0 ? Math.max(...notificationsData.map(n => n.id)) + 1 : 1;
    const newNotification = new Notification(newNotificationId, message, type, new Date());
    notificationsData.push(newNotification);
    loadNotifications(); 
}

// --- Event Listeners ---
document.addEventListener('DOMContentLoaded', () => {
    loadProjects(); 
    filterEvents(); // Mostrar todos los eventos iniciales al cargar la página (sin filtro inicial)
    loadNotifications(); 

    // Los eventos del formulario de donaciones y registro de eventos son manejados directamente por PHP

    // Opcional: Filtrar eventos en tiempo real al escribir o cambiar la categoría
    document.getElementById('event-search-input').addEventListener('input', filterEvents);
    document.getElementById('event-category-select').addEventListener('change', filterEvents);
});