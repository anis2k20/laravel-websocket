# Laravel WebSocket Pulse Tracker

A Laravel application demonstrating real-time WebSocket communication using Laravel Reverb. The app features a simple pulse tracker that broadcasts server events to connected clients.

## Features

- Real-time WebSocket broadcasting using Laravel Reverb
- Vue.js frontend with Inertia.js
- Server pulse events that update the UI automatically
- Tailwind CSS for styling

## Prerequisites

- PHP 8.4 or higher
- Composer
- Node.js 18+ and npm
- SQLite (or configure another database)

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd websocket
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   The `.env` file should already be configured for local development with:
   - `BROADCAST_CONNECTION=reverb`
   - `REVERB_HOST=localhost`
   - `REVERB_PORT=8080`
   - `REVERB_SCHEME=http`

5. **Database setup**
   ```bash
   php artisan migrate
   ```

## Running the Application

### Start the Laravel development server
```bash
php artisan serve
```
The app will be available at `http://localhost:8000`

### Start the WebSocket server (Laravel Reverb)
```bash
php artisan reverb:start
```
This starts the WebSocket server on `localhost:8080`

### Start the frontend development server
```bash
npm run dev
```
This compiles and serves the Vue.js assets with hot reloading.

## Testing WebSocket Functionality

1. Open your browser and navigate to `http://localhost:8000`
2. You should see the "Server Pulse Tracker" page
3. In a separate terminal, run:
   ```bash
   php artisan send:pulse
   ```
4. The pulse value on the page should update in real-time without refreshing

## Available Commands

- `php artisan send:pulse` - Dispatch a server pulse event
- `php artisan reverb:start` - Start the WebSocket server
- `php artisan reverb:stop` - Stop the WebSocket server
- `php artisan serve` - Start the Laravel development server
- `npm run dev` - Start the Vite development server
- `npm run build` - Build assets for production

## Architecture

### Backend
- **Laravel Framework** - PHP web framework
- **Laravel Reverb** - WebSocket server for real-time broadcasting
- **ServerPulse Event** - Broadcasts pulse updates to the 'pulse-tracker' channel

### Frontend
- **Vue.js 3** - JavaScript framework
- **Inertia.js** - Modern monolith architecture
- **Laravel Echo** - WebSocket client for Vue.js
- **Tailwind CSS** - Utility-first CSS framework

### WebSocket Flow
1. Client connects to WebSocket server via Laravel Echo
2. Server dispatches `ServerPulse` event
3. Event broadcasts to 'pulse-tracker' channel
4. Client receives '.pulse.updated' event and updates UI

## Configuration

### Reverb Configuration
Located in `config/reverb.php` and `.env`:
- Host: `localhost`
- Port: `8080`
- Scheme: `http` (for local development)

### Broadcasting Configuration
Located in `config/broadcasting.php`:
- Default driver: `reverb`
- Uses environment variables for Reverb credentials

## Troubleshooting

### WebSocket Connection Issues
- Ensure Reverb server is running: `php artisan reverb:start`
- Check that `BROADCAST_CONNECTION=reverb` in `.env`
- Verify Reverb environment variables are set correctly
- Check browser console for connection errors

### Port Conflicts
- Reverb uses port 8080 by default
- Laravel dev server uses port 8000
- Ensure these ports are available

### Frontend Build Issues
- Run `npm run dev` for development
- Run `npm run build` for production assets
- Clear browser cache if assets don't update

## Development

### Code Style
- PHP: Follows Laravel conventions and uses Laravel Pint for formatting
- JavaScript/Vue: ESLint and Prettier configured
- Run `vendor/bin/pint --dirty` to format PHP code
- Run `npm run lint` to check JavaScript code

### Testing
- Uses Pest for PHP testing
- Run `php artisan test` to execute tests

## Deployment

For production deployment:
1. Set `REVERB_SCHEME=https` and appropriate host/port
2. Configure proper TLS certificates for Reverb
3. Use a process manager (like Supervisor) to keep Reverb running
4. Build frontend assets: `npm run build`

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).</content>
<parameter name="filePath">/home/user/Downloads/websocket/README.md