# 🧾 Caja de Ventas — Fórmulas Químicas

Sistema de punto de venta diseñado para la empresa Formulas Quimicas, donde los productos no tienen código de barras y el registro de inventario se gestiona por separado.

---

## 🖥️ Pantalla Principal

La interfaz está pensada para ser rápida y visual:

- **Vista de compra activa** — muestra en tiempo real los productos que se están comprando en la transacción actual
- **Sección de favoritos** — productos marcados como favoritos para acceso rápido sin necesidad de buscarlos
- **Buscador de productos** — búsqueda por nombre ya que los productos no tienen código de barras
- **Agregar productos y precios** — gestión del catálogo de productos directamente desde el sistema

---

## 📋 Módulos

| Módulo | Descripción |
|--------|-------------|
| **Caja / Venta** | Pantalla principal de cobro con productos activos en la transacción |
| **Favoritos** | Acceso rápido a productos de alta rotación |
| **Buscador** | Localización de productos por nombre |
| **Historial de Ventas** | Registro completo de todas las transacciones realizadas |
| **Gestión de Productos** | Alta de productos con nombre y precio |

---

## ⚙️ Tecnologías

- **Backend:** PHP · Laravel
- **Base de datos:** MySQL
- **Frontend:** Blade Templates · CSS · JavaScript
- **Entorno local:** XAMPP

---

## 🚀 Instalación local

```bash
git clone https://github.com/yodanichang29-commits/caja-ventas-fq.git
cd caja-ventas-fq
composer install
cp .env.example .env
php artisan key:generate
# Configurar DB en .env
php artisan migrate
php artisan serve
```

---

## 👨‍💻 Desarrollador

**Martin Daniel Chang Aguilera**  
Estudiante de Informática Administrativa — UNAH  
📧 martindanchang@gmail.com
