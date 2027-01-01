<h1 align="center">Code & Lens · Plataforma educativa</h1>

<p align="center">
  Plataforma de cursos, blog y tienda de software de Code & Lens Solutions · Course platform, blog and software store for Code & Lens Solutions
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP_8.2-777BB4?style=for-the-badge&logo=php&logoColor=white" />
  <img src="https://img.shields.io/badge/Laravel_12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" />
  <img src="https://img.shields.io/badge/Tailwind_CSS_4-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" />
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" />
  <img src="https://img.shields.io/badge/Mercado_Pago-00B1EA?style=for-the-badge&logo=mercadopago&logoColor=white" />
  <img src="https://img.shields.io/badge/Auth0-EB5424?style=for-the-badge&logo=auth0&logoColor=white" />
</p>

<p align="center">
  <a href="https://www.claudioparedes.site"><b>🌐 Sitio actual / Current site</b></a> · <a href="#-español">Español</a> · <a href="#-english">English</a>
</p>

<p align="center">
  <img src="docs/portada.png" alt="Portada de la plataforma Code &amp; Lens" width="800" />
</p>

---

## 🇪🇸 Español

### Qué es

La plataforma principal de **Code & Lens Solutions**: un sitio donde se venden y dictan cursos de programación, fotografía y cine, con aula virtual para alumnos y docentes, blog con comunidad y una tienda donde se comercializan las apps de la empresa. La plataforma está en producción con alumnos reales.

> Este repositorio es una versión anterior: el sitio actual corre otro código. La captura es del sitio actual.

### Funcionalidades

**Cursos y aula**
- Catálogo público de cursos y ficha de cada curso.
- Inscripción y pago con **Mercado Pago** (checkout + webhook).
- Clases por curso, entrega de trabajos y **registro de asistencia**.
- Panel del docente: alumnos por curso, estado de cada alumno, gestión de clases.
- "Mi camino": progreso del alumno.

**Comunidad**
- Blog con comentarios y "me gusta" en posts y comentarios.
- Perfiles con avatar (procesado con Intervention Image).

**Tienda de software**
- Catálogo de apps con add-ons opcionales, checkout con Mercado Pago y sección "Mis apps" con lo comprado.

**Administración**
- Dashboard de admin, usuarios, ventas.

**Otros**
- Login propio + **Auth0**, registro y recuperación de contraseña.
- Sitio bilingüe **español / inglés** (cambio de idioma por cookie).
- Tema claro/oscuro.
- Tests con Pest (`php artisan test`) y CI con GitHub Actions (tests y lint).

### Instalación

```bash
git clone https://github.com/ClaudioParedesArbeloDev/platform-laravel-taildwind.git
cd platform-laravel-taildwind
composer install
npm install
cp .env.example .env    # completar base de datos, Mercado Pago y Auth0
php artisan key:generate
php artisan migrate --seed
composer run dev        # servidor, cola, logs y Vite
```

`.env.example` lista las variables necesarias. Las credenciales de Mercado Pago y Auth0 son propias de cada instalación.

---

## 🇬🇧 English

### What it is

The main platform of **Code & Lens Solutions**: a site to sell and teach programming, photography and film courses, with a virtual classroom for students and teachers, a community blog, and a store for the company's own apps. The platform runs in production with real students.

> This repository is an earlier version: the current site runs different code. The screenshot shows the current site.

### Features

- **Courses:** public catalogue, enrolment and payment via **Mercado Pago** (checkout + webhook), classes, homework submission and **attendance tracking**.
- **Teacher panel:** students per course, student status, class management; student progress page.
- **Community blog** with comments and likes; user profiles with avatars.
- **Software store:** apps with optional add-ons, Mercado Pago checkout and a "My apps" library.
- **Admin dashboard:** users and sales.
- **Auth:** email/password + **Auth0**, registration and password reset.
- **Bilingual** Spanish/English UI, light/dark theme, Pest tests and GitHub Actions CI.

### Setup

```bash
composer install && npm install
cp .env.example .env    # fill in database, Mercado Pago and Auth0
php artisan key:generate
php artisan migrate --seed
composer run dev
```

`.env.example` lists the variables you need. Mercado Pago and Auth0 credentials are per installation.

---

<p align="center">
  Hecho por / Built by <a href="https://github.com/ClaudioParedesArbeloDev"><b>Claudio Paredes Arbelo</b></a> · <a href="https://www.claudioparedes.site">Code & Lens Solutions</a>
</p>
