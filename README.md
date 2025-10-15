# 🧩 CRUD Laravel + React

Proyecto full-stack que integra **Laravel 11** como backend y **React (con Vite y TailwindCSS)** como frontend.  
Permite realizar operaciones CRUD (crear, leer, actualizar y eliminar) de manera moderna, rápida y escalable.

---

## 🚀 Tecnologías Utilizadas

### 🖥️ Backend
- [Laravel 11](https://laravel.com/)
- [MySQL](https://www.mysql.com/)
- [Eloquent ORM](https://laravel.com/docs/eloquent)
- [Laravel Vite Plugin](https://laravel.com/docs/vite)

### 💡 Frontend
- [React 18+](https://react.dev/)
- [Vite 6.2.4](https://vitejs.dev/)
- [TailwindCSS 4.0.0](https://tailwindcss.com/)
- [Bootstrap 5.3.6](https://getbootstrap.com/)
- [React Router DOM 7.5.3](https://reactrouter.com/)
- [Axios 1.9.0](https://axios-http.com/)
- [Toastr 2.1.4](https://codeseven.github.io/toastr/)

---

## 📁 Estructura del Proyecto

```

Crud-Laravel-React/
├── app/                # Lógica del backend (controladores, modelos, etc.)
├── bootstrap/
├── config/
├── database/           # Migraciones y seeders
├── public/
├── resources/
│   ├── js/             # Código React (frontend)
│   │   ├── components/
│   │   ├── pages/
│   │   └── main.jsx
│   └── views/          # Vistas Blade si se usan
├── routes/
│   └── api.php         # Rutas del backend (API REST)
├── .env                # Variables de entorno
├── package.json        # Configuración de frontend
├── vite.config.js      # Configuración de Vite
└── README.md

````

---

## ⚙️ Instalación

### 1️⃣ Clonar el repositorio
```bash
git clone https://github.com/AR00212/Crud-Laravel-React.git
cd Crud-Laravel-React
````

---

### 2️⃣ Configurar el backend (Laravel)

Instala las dependencias de Laravel:

```bash
composer install
```

Copia el archivo de entorno y configura la base de datos:

```bash
cp .env.example .env
```

Edita las variables en `.env`:

```env
APP_NAME=CrudLaravelReact
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=crud_laravel_react
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_contraseña
```

Genera la clave de la aplicación:

```bash
php artisan key:generate
```

Ejecuta las migraciones:

```bash
php artisan migrate
```

Levanta el servidor backend:

```bash
php artisan serve
```

Por defecto estará en:
👉 `http://127.0.0.1:8000`

---

### 3️⃣ Configurar el frontend (React)

Instala las dependencias del frontend:

```bash
npm install
```

Ejecuta el servidor de desarrollo:

```bash
npm run dev
```

El frontend se servirá normalmente en:
👉 `http://localhost:5173`

---

### 4️⃣ Ejecución conjunta (opcional)

Puedes levantar **Laravel y React al mismo tiempo** con:

```bash
npx concurrently "php artisan serve" "npm run dev"
```

---

## 🔑 Variables Importantes

| Variable      | Descripción                      |
| ------------- | -------------------------------- |
| `APP_URL`     | URL del backend Laravel          |
| `DB_DATABASE` | Nombre de la base de datos MySQL |
| `DB_USERNAME` | Usuario de MySQL                 |
| `DB_PASSWORD` | Contraseña de MySQL              |

---

## 👤 Usuario de prueba

| Campo           | Valor                                         |
| --------------- | --------------------------------------------- |
| **Usuario:**    | [admin@example.com](mailto:admin@example.com) |
| **Contraseña:** | admin123                                      |

> ⚠️ Cambia estos valores en `database/seeders` según tus necesidades.

---

## 🧠 Características

* CRUD completo con API RESTful.
* Integración fluida entre Laravel y React con Vite.
* Diseño responsivo con TailwindCSS y Bootstrap.
* Alertas visuales con Toastr.
* Enrutamiento dinámico con React Router DOM.
* Comunicación segura mediante Axios.

---

## 🧰 Scripts útiles

```bash
# Iniciar entorno de desarrollo React
npm run dev

# Compilar para producción
npm run build

# Ejecutar ambos (Laravel + React)
npx concurrently "php artisan serve" "npm run dev"
```

---

## 🧑‍💻 Desarrollado por

**👨‍💻 Ariel P.Q**
💼 Proyecto académico — *CRUD Full Stack con Laravel y React*
📅 Octubre 2025
📍 Bolivia 🇧🇴

---

## 📄 Licencia

Este proyecto está bajo la licencia **MIT**, lo que significa que puedes usarlo, modificarlo y distribuirlo libremente.

---

> 💬 Si algo no funciona al iniciar el proyecto, asegúrate de que tu base de datos MySQL esté activa y que las versiones de PHP, Node.js y Composer sean compatibles con Laravel 11 y React 18.

---
