# 🏨 Sistema de Gestión Hotelera

Sistema completo de gestión para hoteles, hostales y alojamientos. Incluye reservas con doble pago (entrada/salida), gestión de inventario de productos, control de ropería/blancos, y más.

## 📋 Tabla de Contenidos

- [Características](#-características)
- [Requisitos Previos](#-requisitos-previos)
- [Instalación](#-instalación)
- [Configuración](#-configuración)
- [Estructura de Base de Datos](#-estructura-de-base-de-datos)
- [Módulos del Sistema](#-módulos-del-sistema)
- [Uso](#-uso)
- [Notas Importantes](#-notas-importantes)

---

## ✨ Características

### 🛏️ Gestión de Reservas
- ✅ Reservas con validación de capacidad por tipo de cuarto
- ✅ **Sistema de doble pago**: 50% al check-in, 50% al check-out
- ✅ Registro de múltiples huéspedes por reserva
- ✅ Cálculo automático de precios (base + personas adicionales)
- ✅ Estados: pendiente → check-in → check-out

### 🏪 Gestión de Inventario
- ✅ Control de productos para venta (minibar, souvenirs, snacks)
- ✅ Gestión de proveedores
- ✅ Movimientos de inventario (entrada, salida, ajuste, merma)
- ✅ Alertas de stock mínimo
- ✅ Historial completo de movimientos

### 🧺 Gestión de Ropería/Blancos
- ✅ Inventario de artículos (sábanas, toallas, almohadas, cobijas)
- ✅ Asignación automática según tipo de cuarto
- ✅ Control de estados (disponible, en uso, lavandería, dañado)
- ✅ Ciclo de lavandería completo
- ✅ Vida útil y reemplazo programado

### 📊 Reportes y Análisis
- ✅ Ocupación de cuartos
- ✅ Valor de inventario
- ✅ Productos más vendidos
- ✅ Estado de ropería
- ✅ Historial de pagos

---

## 🔧 Requisitos Previos

Asegúrate de tener instalado:

- **PHP** >= 8.3
- **Composer** >= 2.x
- **Node.js** >= 18.x y **npm** >= 9.x
- **MySQL** >= 8.0
- **Git**

### Verificar versiones:

```bash
php -v
composer --version
node -v
npm -v
mysql --version
```

---

## 📦 Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/tu-usuario/sistema-hotelero.git
cd sistema-hotelero
```

### 2. Instalar dependencias de PHP

```bash
composer install
```

### 3. Instalar dependencias de Node.js

```bash
npm install
```

### 4. Configurar archivo de entorno

```bash
cp .env.example .env
```

Edita el archivo `.env` con tus datos:

```env
APP_NAME="Sistema Hotelero"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistema_hotelero
DB_USERNAME=root
DB_PASSWORD=tu_contraseña
```

### 5. Generar key de aplicación

```bash
php artisan key:generate
```

### 6. Crear base de datos

Conecta a MySQL y crea la base de datos:

```bash
mysql -u root -p
```

```sql
CREATE DATABASE sistema_hotelero CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

### 7. Ejecutar migraciones

```bash
php artisan migrate
```

### 8. Ejecutar seeders (datos de prueba)

```bash
php artisan db:seed
```

### 9. Compilar assets (Hope UI)

```bash
npm run dev
```

Para producción:

```bash
npm run build
```

### 10. Iniciar servidor

```bash
php artisan serve
```

Visita: **http://localhost:8000**

---

## ⚙️ Configuración

### Hope UI Free

Hope UI ya está integrado. Los archivos principales están en:

```
resources/
├── views/
│   ├── layouts/
│   │   └── app.blade.php        # Layout principal con Hope UI
│   └── components/               # Componentes de UI
├── js/
│   └── app.js                    # Configuración de JS
└── css/
    └── app.css                   # Estilos personalizados
```

### Configuración de Roles (opcional)

Si necesitas roles de usuario:

```bash
composer require spatie/laravel-permission
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan migrate
```

---

## 🗄️ Estructura de Base de Datos

### Tablas Principales

#### 👥 Gestión de Clientes
- `clientes` - Información de clientes/huéspedes

#### 🏨 Gestión de Alojamiento
- `alojamientos` - Hoteles/propiedades
- `tipos_cuarto` - Tipos de habitaciones (simple, doble, suite, familiar)
- `cuartos` - Habitaciones individuales

#### 📅 Reservas y Pagos
- `reservas` - Reservas de habitaciones
- `huespedes_reserva` - Huéspedes por reserva (múltiples)
- `pagos_reserva` - **Doble pago** (check-in y check-out)

#### 🛒 Inventario de Productos
- `categorias_producto` - Categorías (minibar, souvenirs, etc.)
- `proveedores` - Proveedores de productos
- `productos` - Productos para venta
- `movimientos_inventario` - Historial de movimientos
- `pedidos_productos` - Pedidos de huéspedes
- `detalle_pedido` - Detalle de pedidos

#### 🧺 Ropería/Blancos
- `articulos_roperia` - Artículos (sábanas, toallas, etc.)
- `inventario_roperia` - Stock por alojamiento
- `roperia_requerida` - Cantidad por tipo de cuarto
- `asignacion_roperia` - Artículos asignados a cuartos
- `movimientos_roperia` - Historial de movimientos

### Diagrama ER

Consulta el archivo `database/diagrams/er-diagram.mmd` o visita:
```
docs/database-schema.md
```

---

## 🎯 Módulos del Sistema

### 1. Dashboard Principal
- Vista general de ocupación
- Reservas del día
- Alertas de inventario
- Estado de ropería

### 2. Módulo de Reservas

**Crear Reserva:**
```php
// App\Http\Controllers\ReservaController

public function store(Request $request)
{
    $validated = $request->validate([
        'id_cliente' => 'required|exists:clientes,id_cliente',
        'id_cuarto' => 'required|exists:cuartos,id_cuarto',
        'fecha_checkin' => 'required|date|after:today',
        'fecha_checkout' => 'required|date|after:fecha_checkin',
        'num_personas' => 'required|integer|min:1',
    ]);
    
    // Validar capacidad del cuarto
    $cuarto = Cuarto::with('tipoCuarto')->find($validated['id_cuarto']);
    
    if ($validated['num_personas'] > $cuarto->tipoCuarto->capacidad_maxima) {
        return back()->withErrors(['num_personas' => 'Excede capacidad máxima']);
    }
    
    // Calcular precio
    $dias = Carbon::parse($validated['fecha_checkout'])
                  ->diffInDays($validated['fecha_checkin']);
    
    $precio_base = $dias * $cuarto->precio_base_noche;
    $personas_extra = max(0, $validated['num_personas'] - $cuarto->tipoCuarto->capacidad_minima);
    $precio_extra = $personas_extra * $cuarto->precio_persona_adicional * $dias;
    
    $validated['precio_total_estimado'] = $precio_base + $precio_extra;
    $validated['estado'] = 'pendiente';
    
    $reserva = Reserva::create($validated);
    
    return redirect()->route('reservas.show', $reserva);
}
```

**Check-in (Primer Pago):**
```php
public function checkin(Reserva $reserva)
{
    // Actualizar estado
    $reserva->update(['estado' => 'checkin_realizado']);
    
    // Generar primer pago (50%)
    PagoReserva::create([
        'id_reserva' => $reserva->id_reserva,
        'tipo_pago' => 'checkin',
        'monto' => $reserva->precio_total_estimado * 0.5,
        'porcentaje' => 50,
        'estado' => 'pendiente',
        'fecha_pago' => now(),
    ]);
    
    // Asignar ropería automáticamente
    $this->asignarRoperia($reserva->cuarto, $reserva->num_personas);
    
    return redirect()->route('reservas.show', $reserva);
}
```

**Check-out (Segundo Pago):**
```php
public function checkout(Reserva $reserva)
{
    // Calcular consumos extras
    $total_pedidos = $reserva->pedidosProductos()->sum('total');
    $precio_final = $reserva->precio_total_estimado + $total_pedidos;
    
    $reserva->update([
        'precio_total_final' => $precio_final,
        'estado' => 'checkout_realizado'
    ]);
    
    // Primer pago ya realizado
    $primer_pago = $reserva->pagos()->where('tipo_pago', 'checkin')->first();
    $saldo_pendiente = $precio_final - $primer_pago->monto;
    
    // Generar segundo pago
    PagoReserva::create([
        'id_reserva' => $reserva->id_reserva,
        'tipo_pago' => 'checkout',
        'monto' => $saldo_pendiente,
        'porcentaje' => 50,
        'estado' => 'pendiente',
        'fecha_pago' => now(),
    ]);
    
    // Enviar ropería a lavandería
    $this->enviarRoperiaLavanderia($reserva->cuarto);
    
    return redirect()->route('reservas.show', $reserva);
}
```

### 3. Módulo de Inventario

**Registrar Entrada de Productos:**
```php
public function registrarEntrada(Request $request)
{
    $validated = $request->validate([
        'id_producto' => 'required|exists:productos,id_producto',
        'cantidad' => 'required|integer|min:1',
        'costo_unitario' => 'required|numeric|min:0',
        'motivo' => 'required|string',
    ]);
    
    // Registrar movimiento
    MovimientoInventario::create([
        'id_producto' => $validated['id_producto'],
        'tipo_movimiento' => 'entrada',
        'cantidad' => $validated['cantidad'],
        'costo_unitario' => $validated['costo_unitario'],
        'motivo' => $validated['motivo'],
        'fecha_movimiento' => now(),
    ]);
    
    // Actualizar stock
    $producto = Producto::find($validated['id_producto']);
    $producto->increment('stock_actual', $validated['cantidad']);
    
    return redirect()->back()->with('success', 'Entrada registrada');
}
```

**Alertas de Stock Bajo:**
```php
public function productosStockBajo()
{
    return Producto::whereColumn('stock_actual', '<=', 'stock_minimo')
                   ->where('estado', 'activo')
                   ->get();
}
```

### 4. Módulo de Ropería

**Asignar Ropería a Cuarto:**
```php
private function asignarRoperia(Cuarto $cuarto, int $num_personas)
{
    $requerimientos = RoperiaRequerida::where('id_tipo', $cuarto->id_tipo)->get();
    
    foreach ($requerimientos as $req) {
        $personas_extra = max(0, $num_personas - $cuarto->tipoCuarto->capacidad_minima);
        $cantidad_total = $req->cantidad_base + ($req->cantidad_por_persona * $personas_extra);
        
        // Asignar
        AsignacionRoperia::create([
            'id_cuarto' => $cuarto->id_cuarto,
            'id_articulo' => $req->id_articulo,
            'cantidad_asignada' => $cantidad_total,
            'estado_articulos' => 'bueno',
            'fecha_asignacion' => now(),
        ]);
        
        // Actualizar inventario
        $inventario = InventarioRoperia::where('id_articulo', $req->id_articulo)
                                       ->where('id_alojamiento', $cuarto->id_alojamiento)
                                       ->first();
        
        $inventario->decrement('cantidad_disponible', $cantidad_total);
        $inventario->increment('cantidad_en_uso', $cantidad_total);
        
        // Registrar movimiento
        MovimientoRoperia::create([
            'id_articulo' => $req->id_articulo,
            'id_alojamiento' => $cuarto->id_alojamiento,
            'tipo_movimiento' => 'asignacion',
            'cantidad' => $cantidad_total,
            'fecha_movimiento' => now(),
            'id_cuarto' => $cuarto->id_cuarto,
        ]);
    }
}
```

---

## 🚀 Uso

### Acceso al Sistema

**Usuario por defecto (después de seeders):**
- Email: `admin@hotel.com`
- Password: `password`

### Flujo Típico

1. **Crear Cliente** → `Clientes > Nuevo Cliente`
2. **Verificar Disponibilidad** → `Cuartos > Ver Disponibles`
3. **Crear Reserva** → `Reservas > Nueva Reserva`
4. **Check-in** → Generar primer pago (50%)
5. **Registrar Consumos** → Pedidos de productos durante estadía
6. **Check-out** → Calcular total + generar segundo pago
7. **Procesar Ropería** → Enviar a lavandería

---

## 📝 Notas Importantes

### Validaciones Clave

1. **Número de personas debe estar entre capacidad_minima y capacidad_maxima del tipo de cuarto**
2. **Stock de productos no puede ser negativo**
3. **Ropería disponible debe ser suficiente antes de asignar**
4. **No se puede hacer check-out sin pagar el primer pago**

### Cálculos Automáticos

```php
// Precio total de reserva
$precio_total = ($dias * $precio_base) + 
                ($personas_extra * $precio_persona_adicional * $dias);

// Precio final con consumos
$precio_final = $precio_total_estimado + $total_pedidos;

// Segundo pago
$segundo_pago = $precio_final - $primer_pago;
```

### Triggers Recomendados (SQL)

```sql
-- Actualizar stock automáticamente al crear detalle de pedido
CREATE TRIGGER after_detalle_pedido_insert
AFTER INSERT ON detalle_pedido
FOR EACH ROW
BEGIN
    UPDATE productos 
    SET stock_actual = stock_actual - NEW.cantidad 
    WHERE id_producto = NEW.id_producto;
    
    INSERT INTO movimientos_inventario (
        id_producto, tipo_movimiento, cantidad, id_pedido, fecha_movimiento
    ) VALUES (
        NEW.id_producto, 'salida', NEW.cantidad, NEW.id_pedido, NOW()
    );
END;
```

---

## 🤝 Contribuir

1. Fork el proyecto
2. Crea una rama (`git checkout -b feature/nueva-funcionalidad`)
3. Commit cambios (`git commit -m 'Agregar nueva funcionalidad'`)
4. Push a la rama (`git push origin feature/nueva-funcionalidad`)
5. Abre un Pull Request

---

## 📄 Licencia

Este proyecto está bajo la Licencia MIT.

---

## 📧 Contacto

Para soporte o consultas: `soporte@sistemahotelero.com`

---

## 🔗 Enlaces Útiles

- [Documentación Laravel 12](https://laravel.com/docs/12.x)
- [Hope UI Free Documentation](https://templates.iqonic.design/hope-ui/)
- [MySQL 8.0 Reference](https://dev.mysql.com/doc/refman/8.0/en/)

---

**¡Listo para desarrollar! 🚀**