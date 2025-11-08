
# 🛒 NEW PC STORE

**NEW PC STORE** es una aplicación web desarrollada en **PHP** con **MySQL**, diseñada como una tienda de tecnología moderna.  
Permite visualizar productos, gestionarlos en un carrito de compras y realizar pedidos con registro real en la base de datos.

---

## 🚀 Características principales

- Catálogo de productos tecnológicos con imágenes y precios.  
- Carrito de compras con modificación de cantidades y eliminación.  
- Formulario de facturación con datos del cliente.  
- Registro real de pedidos en la base de datos MySQL.  
- Interfaz moderna con **Bootstrap 5** y **CSS Premium personalizado**.  
- Sección informativa “Acerca de” con detalles del proyecto.

---

## 🧱 Estructura del proyecto

```
newpcstore/
├─ index.php            # Catálogo principal
├─ carrito.php          # Gestión del carrito
├─ finalizar.php        # Formulario de compra y registro de pedido
├─ about.php            # Página informativa
├─ conexion.php         # Conexión a MySQL
├─ funciones.php        # Funciones y lógica del carrito/pedidos
├─ css/
│   └── style.css       # Estilos premium personalizados
├─ img/                 # Imágenes de productos
└─ sql/
    └── newpcstore_db.sql  # Script de base de datos
```

---

## ⚙️ Requisitos del sistema

- **Servidor local:** XAMPP o WAMP  
- **PHP:** 8.0 o superior  
- **MySQL:** 5.7 o superior  
- **Navegador:** Chrome, Edge o Firefox actualizados

---

## 🗄️ Instalación y configuración

1. Copia la carpeta `newpcstore` dentro de tu directorio de servidor local, por ejemplo:  
   `C:\xampp\htdocs\newpcstore\`

2. Abre **phpMyAdmin** y crea la base de datos:
   ```sql
   CREATE DATABASE newpcstore_db;
   ```

3. Importa el archivo SQL:
   - Ruta: `sql/newpcstore_db.sql`

4. Configura tu conexión (si es necesario) en `conexion.php`.

5. Inicia Apache y MySQL desde XAMPP.

6. Abre el proyecto en tu navegador:
   ```
   http://localhost/newpcstore/
   ```

---

## 🧾 Base de datos

Tablas principales:
- `productos` → Catálogo de productos.  
- `pedidos` → Registro de datos del cliente y pedido.  
- `detalle_pedido` → Detalle de los productos asociados a cada pedido.

---

## 🎨 Créditos de diseño

- **Framework CSS:** Bootstrap 5.3  
- **Tipografía y colores:** `style.css` (premium)  
- **Desarrollado por:** [Tu nombre aquí]  
- **Curso:** Programación Web I — ISIL 2025-20

---

## 📚 Licencia

Este proyecto es de uso educativo. Puede modificarse libremente para fines académicos o de práctica profesional.

---
