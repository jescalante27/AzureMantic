# Agenda de Eventos en PHP

Este proyecto es una página web simple desarrollada en PHP 8.3 para agendar eventos. Permite agregar eventos con título y fecha, y muestra la lista de eventos agendados en la misma página.

## Uso

1. Inicia el servidor PHP integrado:
   ```bash
   php -S localhost:8080 -t .
   ```
2. Abre tu navegador y visita [http://localhost:8080](http://localhost:8080)
3. Usa el formulario para agendar nuevos eventos y visualiza la lista de eventos agendados.

## Requisitos
- PHP 8.3 o superior
- Navegador web

## Estructura
- `index.php`: Página principal con el formulario y la lista de eventos

## Notas
- Los eventos se almacenan en la sesión y se perderán al cerrar el navegador o reiniciar el servidor.

---

### Actualizar PHP en Windows

1. Descarga la última versión de PHP desde el sitio oficial: https://windows.php.net/download/
2. Extrae el archivo ZIP en una carpeta de tu preferencia (por ejemplo, `C:\php8.3`)
3. Agrega la ruta de la carpeta a la variable de entorno `PATH`:
   - Abre "Configuración del sistema" > "Variables de entorno"
   - Edita la variable `PATH` y agrega la ruta donde extrajiste PHP
4. Verifica la versión ejecutando en la terminal:
   ```bash
   php -v
   ```
5. Si usas XAMPP/WAMP, descarga la versión compatible y sigue la documentación oficial para actualizar el motor PHP.

Para más detalles, consulta la documentación oficial de PHP para Windows: https://windows.php.net/docs/
