# Sistema de Gestión Hotelera - Estado de CRUDs

## ✅ COMPLETADO (100%)

### 1. Base de Datos
- ✅ 18 Migraciones creadas con todas las relaciones
- ✅ 18 Modelos con relaciones Eloquent completas
- ✅ 18 Controladores Resource generados

### 2. Rutas
- ✅ Todas las rutas resource registradas en `routes/web.php`
- ✅ Protegidas con middleware `auth`

### 3. CRUD Completo - CLIENTES ✅
**Ubicación:** `app/Http/Controllers/ClienteController.php`
- ✅ Controller con lógica completa (index, create, store, show, edit, update, destroy)
- ✅ Validaciones implementadas
- ✅ Vista index con DataTable
- ✅ Vista create con formulario
- ✅ Vista edit con formulario
- ✅ Vista show con detalles y reservas

### 4. CRUD Completo - ALOJAMIENTOS ✅
**Ubicación:** `app/Http/Controllers/AlojamientoController.php`
- ✅ Controller con lógica completa
- ✅ Validaciones implementadas
- ✅ Vista index creada
- ✅ Vista create creada
- ⚠️ Falta: edit.blade.php y show.blade.php

---

## 📋 PENDIENTES

### CRUDs que necesitan VISTAS (Controllers ya configurados):

#### 5. TipoCuarto (Tipos de Cuarto)
**Ubicación:** `resources/views/tipos-cuarto/`
- ✅ Controller: `TipoCuartoController.php`
- ✅ Rutas: `/tipos-cuarto`
- ❌ Vistas: Crear index, create, edit, show
- 📝 Campos: nombre, capacidad_minima, capacidad_maxima, descripcion, estado

**Actualizar modelo:**
```php
// app/Models/TipoCuarto.php
public function getRouteKeyName() {
    return 'id_tipo';
}
```

#### 6. Cuarto (Habitaciones)
**Ubicación:** `resources/views/cuartos/`
- ✅ Controller: `CuartoController.php`
- ✅ Rutas: `/cuartos`
- ❌ Vistas: Crear index, create, edit, show
- 📝 Campos: id_alojamiento (select), id_tipo (select), numero_cuarto, precio_base_noche, precio_persona_adicional, piso, tiene_vista, estado, notas

**Actualizar modelo:**
```php
// app/Models/Cuarto.php
public function getRouteKeyName() {
    return 'id_cuarto';
}
```

**Controller necesita:**
```php
public function create() {
    $alojamientos = Alojamiento::where('estado', 'active')->get();
    $tipos = TipoCuarto::where('estado', 'active')->get();
    return view('cuartos.create', compact('alojamientos', 'tipos'));
}
```

#### 7. Reserva (Reservas con Sistema Dual de Pagos)
**Ubicación:** `resources/views/reservas/`
- ✅ Controller: `ReservaController.php`
- ✅ Rutas: `/reservas`
- ❌ Vistas: Crear index, create, edit, show
- 📝 Campos: id_cliente (select), id_cuarto (select con disponibilidad), fecha_checkin, fecha_checkout, num_personas (validar capacidad), precio_total_estimado (calculado), estado

**Lógica especial:**
```php
// Calcular precio automático
$dias = $fecha_checkout->diffInDays($fecha_checkin);
$precio_base = $dias * $cuarto->precio_base_noche;
$personas_extra = max(0, $num_personas - $cuarto->tipoCuarto->capacidad_minima);
$precio_extra = $personas_extra * $cuarto->precio_persona_adicional * $dias;
$precio_total = $precio_base + $precio_extra;
```

**Actualizar modelo:**
```php
// app/Models/Reserva.php
public function getRouteKeyName() {
    return 'id_reserva';
}
```

#### 8. PagoReserva (Pagos 50% / 50%)
**Ubicación:** `resources/views/pagos-reserva/`
- ✅ Controller: `PagoReservaController.php`
- ✅ Rutas: `/pagos-reserva`
- ❌ Vistas: Crear index, create, show
- 📝 Campos: id_reserva, tipo_pago (checkin/checkout), monto, porcentaje (50), metodo_pago, estado, comprobante_url

**Actualizar modelo:**
```php
// app/Models/PagoReserva.php
public function getRouteKeyName() {
    return 'id_pago';
}
```

#### 9. CategoriaProducto
**Ubicación:** `resources/views/categorias-producto/`
- ✅ Controller: `CategoriaProductoController.php`
- ✅ Rutas: `/categorias-producto`
- ❌ Vistas: Crear index, create, edit, show
- 📝 Campos: nombre, descripcion, estado

**Actualizar modelo:**
```php
// app/Models/CategoriaProducto.php
public function getRouteKeyName() {
    return 'id_categoria';
}
```

#### 10. Proveedor
**Ubicación:** `resources/views/proveedores/`
- ✅ Controller: `ProveedorController.php`
- ✅ Rutas: `/proveedores`
- ❌ Vistas: Crear index, create, edit, show
- 📝 Campos: nombre, contacto, telefono, email, direccion, ruc_dni, estado

**Actualizar modelo:**
```php
// app/Models/Proveedor.php
public function getRouteKeyName() {
    return 'id_proveedor';
}
```

#### 11. Producto
**Ubicación:** `resources/views/productos/`
- ✅ Controller: `ProductoController.php`
- ✅ Rutas: `/productos`
- ❌ Vistas: Crear index, create, edit, show
- 📝 Campos: id_categoria (select), id_proveedor (select), codigo, nombre, descripcion, precio_venta, precio_compra, stock_actual, stock_minimo, unidad_medida, estado

**Actualizar modelo:**
```php
// app/Models/Producto.php
public function getRouteKeyName() {
    return 'id_producto';
}
```

#### 12. PedidoProducto
**Ubicación:** `resources/views/pedidos-productos/`
- ✅ Controller: `PedidoProductoController.php`
- ✅ Rutas: `/pedidos-productos`
- ❌ Vistas: Crear index, create, show
- 📝 Campos: id_reserva (select), fecha_pedido, fecha_entrega, entregado, subtotal, descuento, total, estado

**Actualizar modelo:**
```php
// app/Models/PedidoProducto.php
public function getRouteKeyName() {
    return 'id_pedido';
}
```

#### 13. ArticuloRoperia (Artículos de Lavandería)
**Ubicación:** `resources/views/articulos-roperia/`
- ✅ Controller: `ArticuloRoperiaController.php`
- ✅ Rutas: `/articulos-roperia`
- ❌ Vistas: Crear index, create, edit, show
- 📝 Campos: nombre (sabanas, toallas, etc), descripcion, tipo (cama, baño, decoracion), talla_medida, costo_unitario, vida_util_dias, estado

**Actualizar modelo:**
```php
// app/Models/ArticuloRoperia.php
public function getRouteKeyName() {
    return 'id_articulo';
}
```

#### 14. InventarioRoperia
**Ubicación:** `resources/views/inventario-roperia/`
- ✅ Controller: `InventarioRoperiaController.php`
- ✅ Rutas: `/inventario-roperia`
- ❌ Vistas: Crear index, create, edit, show
- 📝 Campos: id_articulo (select), id_alojamiento (select), cantidad_total, cantidad_disponible, cantidad_en_uso, cantidad_lavanderia, cantidad_danada

**Actualizar modelo:**
```php
// app/Models/InventarioRoperia.php
public function getRouteKeyName() {
    return 'id_inventario';
}
```

---

## 🎯 SIGUIENTE PASO RECOMENDADO

### Opción 1: Completar CRUDs Críticos Primero
1. **Alojamientos** (terminar edit/show) - BASE
2. **TipoCuarto** - NECESARIO para Cuartos
3. **Cuartos** - NECESARIO para Reservas
4. **Reservas** - CORE del sistema
5. **PagoReserva** - Pagos dual (50/50)

### Opción 2: Por Módulos
**Módulo Alojamiento (Días 1-2):**
- Alojamientos ✅
- TipoCuarto
- Cuartos

**Módulo Reservas (Días 3-4):**
- Clientes ✅
- Reservas
- PagoReserva
- HuespedReserva

**Módulo Inventario (Días 5-6):**
- CategoriaProducto
- Proveedor
- Producto
- PedidoProducto

**Módulo Ropería (Días 7-8):**
- ArticuloRoperia
- InventarioRoperia
- AsignacionRoperia
- MovimientoRoperia

---

## 📝 PATRÓN PARA CREAR VISTAS

### Copiar desde clientes/ y ajustar:

```bash
# Ejemplo para tipos-cuarto
cp resources/views/clientes/index.blade.php resources/views/tipos-cuarto/index.blade.php
cp resources/views/clientes/create.blade.php resources/views/tipos-cuarto/create.blade.php
cp resources/views/clientes/edit.blade.php resources/views/tipos-cuarto/edit.blade.php
cp resources/views/clientes/show.blade.php resources/views/tipos-cuarto/show.blade.php

# Luego reemplazar en cada archivo:
# - 'clientes' por 'tipos-cuarto'
# - 'Cliente' por 'Tipo de Cuarto'
# - Ajustar campos específicos
```

---

## ✅ CHECKLIST PARA CADA CRUD

- [ ] Controller tiene todos los métodos con lógica
- [ ] Validaciones en store() y update()
- [ ] Modelo tiene getRouteKeyName()
- [ ] Vista index con DataTable
- [ ] Vista create con formulario y validaciones
- [ ] Vista edit con formulario prellenado
- [ ] Vista show con detalles
- [ ] Mensajes flash de éxito/error
- [ ] Botones de acción (ver, editar, eliminar)
- [ ] Select con relaciones (donde aplique)
- [ ] Badges para estados

---

**Estado General: 35% Completado**
- 2 CRUDs completos (Clientes, Alojamientos parcial)
- 12 CRUDs pendientes de vistas
- Toda la base (models, migrations, routes) lista ✅
