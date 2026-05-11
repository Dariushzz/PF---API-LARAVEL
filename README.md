# PF — API REST de Gestió de Tasques 
## Dariush Lotfi 2n DAW

API REST completa desenvolupada amb **Laravel** i autenticació per token (**Laravel Sanctum**). Permet gestionar usuaris i tasques exclusivament en format JSON, sense cap interfície web.

## Captures
Capturas proyecto final - Dariush.pdf
## Tecnologies

- Laravel 11
- Laravel Sanctum 4.3
- MySQL (XAMPP)
- PHP 8.x

## Instal·lació

```bash
git clone https://github.com/Dariushzz/PF---API-LARAVEL.git
cd PF---API-LARAVEL
composer install
cp .env.example .env
php artisan key:generate
```

Configura la base de dades al `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=api_tasques
DB_USERNAME=root
DB_PASSWORD=
```

```bash
php artisan migrate
php artisan serve
```

## Endpoints

### Autenticació (públics)

| Mètode | Endpoint | Descripció |
|--------|----------|------------|
| POST | `/api/register` | Registre d'usuari |
| POST | `/api/login` | Login — retorna token |

### Protegits (requereixen `Authorization: Bearer TOKEN`)

| Mètode | Endpoint | Descripció |
|--------|----------|------------|
| POST | `/api/logout` | Tanca la sessió |
| GET | `/api/tasks` | Llistar tasques de l'usuari |
| POST | `/api/tasks` | Crear tasca |
| GET | `/api/tasks/{id}` | Veure una tasca |
| PUT | `/api/tasks/{id}` | Actualitzar tasca |
| DELETE | `/api/tasks/{id}` | Eliminar tasca |
| GET | `/api/categories` | Llistar categories |
| POST | `/api/categories` | Crear categoria |
| GET | `/api/categories/{id}` | Veure categoria |
| PUT | `/api/categories/{id}` | Actualitzar categoria |
| DELETE | `/api/categories/{id}` | Eliminar categoria |

## Format de respostes

```json
// Correcte
{ "success": true, "data": {} }

// Error
{ "success": false, "message": "Error" }
```

## Col·lecció Postman

Importa el fitxer `PF-API-LARAVEL.postman_collection.json` a Postman per tenir totes les peticions configurades.
