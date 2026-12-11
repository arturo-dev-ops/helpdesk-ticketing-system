# HelpdeskPro.dev — Sistema Profesional de Helpdesk & Ticketing

<p align="center">
  <img src="public/og-image.svg" alt="HelpdeskPro.dev" width="600">
</p>

<p align="center">
  <strong>Sistema completo de gestión de incidencias y soporte técnico para equipos IT y empresas</strong>
</p>

<p align="center">
  <a href="https://github.com/arturo-dev-ops/helpdesk-ticketing-system/actions"><img src="https://github.com/arturo-dev-ops/helpdesk-ticketing-system/workflows/tests/badge.svg" alt="Tests"></a>
  <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Laravel Version"></a>
  <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
  <a href="https://github.com/arturo-dev-ops/helpdesk-ticketing-system/stargazers"><img src="https://img.shields.io/github/stars/arturo-dev-ops/helpdesk-ticketing-system" alt="Stars"></a>
</p>

---

## 🎯 **¿Qué problema resuelve?**

**HelpdeskPro.dev** elimina el caos de gestionar incidencias por email, WhatsApp o hojas de cálculo. Centraliza todo el flujo de soporte técnico en una plataforma profesional, trazable y escalable.

| ❌ **Antes (caos)** | ✅ **Con HelpdeskPro** |
|---------------------|------------------------|
| Tickets perdidos en email/WhatsApp | **Un solo canal** centralizado |
| No hay priorización clara | **4 niveles de prioridad** + SLA visual |
| Nadie sabe quién atiende qué | **Asignación automática/manual** a agentes |
| Sin trazabilidad ni métricas | **Historial completo** + dashboard KPIs |
| Cumplimiento legal improvisado | **Legal listo** (RGPD, LSSI, Cookies) |

---

## 🏢 **¿Para qué empresas aplica?**

| Tipo de empresa | Caso de uso |
|-----------------|-------------|
| **PYMES (10-500 empleados)** | Equipo IT interno gestiona incidencias de empleados |
| **MSP / Proveedores IT** | Soporte multi-cliente con roles agente/admin |
| **Startups tech** | Soporte a clientes + incidencias internas |
| **E-commerce / SaaS** | Tickets de clientes + bugs internos |
| **Administraciones públicas** | Cumplimiento legal (RGPD, LSSI) obligatorio |

---

## ⚡ **Funcionalidades clave**

### 🎫 **Gestión de Tickets completa**
- **CRUD completo**: crear, ver, editar, cerrar, reabrir
- **Estados**: Abierto → En progreso → Pendiente → Cerrado
- **Prioridades**: Crítica 🔴 / Alta 🟠 / Media 🟡 / Baja 🟢
- **Categorías**: Hardware, Software, Red, Accesos, Email, Seguridad, Otro
- **Origen**: Web, Email, Teléfono, Chat
- **Asignación**: Manual o automática a agentes
- **Comentarios**: Públicos (cliente) + Internos (solo agentes)
- **Historial completo**: Auditoría de cada cambio de estado

### 👥 **Roles y permisos**
| Rol | Permisos |
|-----|----------|
| **Admin** | Control total: ver/crear/editar/eliminar TODOS los tickets, gestionar usuarios, métricas |
| **Agente** | Ver todos, crear, editar, cambiar estado, reasignar, comentarios internos |
| **Usuario** | Solo sus tickets: crear, ver, comentar |

### 📊 **Dashboard y métricas**
- Tickets abiertos / en progreso / pendientes / cerrados mes actual
- Accesos rápidos: Nuevo ticket, Mis tickets, Perfil
- Estadísticas en tiempo real

### ⚖️ **Cumplimiento Legal (España/UE) - Listo para producción**
- **Aviso Legal** (LSSI-CE Art. 10)
- **Política de Privacidad** (RGPD Art. 13-14, LOPD-GDD)
- **Política de Cookies** (LSSI Art. 22.2 + RGPD)
- **Banner de consentimiento** implementado
- **Derechos ARCO/POL** (Acceso, Rectificación, Cancelación, Oposición, Portabilidad, Limitación, Olvido)

### 🌐 **SEO y PWA - Profesional**
- **sitemap.xml** dinámico
- **robots.txt** optimizado
- **Open Graph / Twitter Cards** en cada página
- **Canonical URLs** automáticas
- **PWA manifest.json** (instalable en móvil/escritorio)
- **Favicons** SVG + PNG (16, 32, 180, 192, 512)
- **404 personalizada** con código 404 real

### ♿ **Accesibilidad y UX**
- **WCAG 2.1 AA**: Contraste, foco visible, semántica HTML5
- **Dark mode** nativo (preferencia sistema + toggle)
- **Responsive**: 320px / 390px / 768px / 1024px+
- **Animaciones sutiles**: fade-in, slide-up, pulse-soft
- **WhasApp flotante** contacto directo

---

## 🛠 **Stack técnico**

| Capa | Tecnología |
|------|------------|
| **Backend** | Laravel 11 (PHP 8.3+) |
| **Frontend** | Tailwind CSS v4 (custom theme) + Alpine.js |
| **Base de datos** | SQLite (dev) / MySQL/PostgreSQL (prod) |
| **Auth** | Laravel Breeze + Roles personalizados |
| **Build** | Vite 6 + PostCSS + Image Optimizer |
| **Testing** | Pest / PHPUnit |

---

## 🚀 **Instalación rápida**

```bash
# 1. Clonar
git clone https://github.com/arturo-dev-ops/helpdesk-ticketing-system.git
cd helpdesk-ticketing-system

# 2. Dependencias
composer install
npm install

# 3. Configuración
cp .env.example .env
php artisan key:generate

# 4. Base de datos
php artisan migrate
php artisan db:seed

# 5. Build assets
npm run build

# 6. Servidor
php artisan serve
```

**Acceso demo:**
| Rol | Email | Password |
|-----|-------|----------|
| Admin | admin@helpdeskpro.dev | password |
| Agente | agente@helpdeskpro.dev | password |
| Usuario | usuario@helpdeskpro.dev | password |

---

## 📁 **Estructura del proyecto**

```
app/
├── Http/Controllers/       # TicketController, CommentController, Sitemap, Robots
├── Http/Middleware/        # ForceHttps (HSTS, CSP, X-Frame)
├── Models/                 # Ticket, Comment, User (roles)
├── Policies/               # TicketPolicy (autorización granular)
├── Console/Commands/       # BackupDatabase (BD + archivos)
└── Providers/              # AuthServiceProvider

resources/
├── views/
│   ├── tickets/            # index, create, edit, show
│   ├── profile/            # Breeze profile (edit, password, delete)
│   ├── legal/              # aviso, privacidad, cookies
│   ├── components/         # input, label, button, badge, modal
│   └── layouts/            # app, guest, navigation
└── css/app.css             # Tailwind v4 @theme customizado

database/migrations/
├── create_tickets_table
├── add_role_to_users
└── create_comments_table
```

---

## 📦 **Backup automático**

```bash
# Backup completo (BD + archivos .env, storage, public)
php artisan backup:database

# Con compresión gzip
php artisan backup:database --compress

# Ruta personalizada
php artisan backup:database --path=/ruta/backups
```

> Mantiene últimos 30 días, limpia automáticamente.

---

## 🧪 **Testing**

```bash
# Tests unitarios + feature
php artisan test

# Solo feature
php artisan test --filter=Feature
```

---

## 📄 **Licencia**

MIT License - Ver [LICENSE](LICENSE)

---

## 👨‍💻 **Autor**

**Arturo Jiménez Aparicio**  
📧 arturojimenezaparicio@gmail.com  
📞 +34 674 99 86 17  
🐙 [github.com/arturo-dev-ops](https://github.com/arturo-dev-ops)

---

## ⭐ **¿Te ayuda? Dale una estrella**

Si este proyecto te ahorra tiempo, ¡dale ⭐ en GitHub!

---

> **HelpdeskPro.dev** — *Deja de perder tickets, empieza a resolverlos.*