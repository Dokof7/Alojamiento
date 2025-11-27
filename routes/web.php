<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\AlojamientoController;
use App\Http\Controllers\TipoCuartoController;
use App\Http\Controllers\CuartoController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\PagoReservaController;
use App\Http\Controllers\CategoriaProductoController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\PedidoProductoController;
use App\Http\Controllers\ArticuloRoperiaController;
use App\Http\Controllers\InventarioRoperiaController;
use App\Http\Controllers\ReporteController;

// Redirigir a login
Route::get('/', function () {
    return redirect()->route('login');
});

// Rutas de autenticación
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::get('/signin', [LoginController::class, 'showLoginForm'])->name('auth.signin'); // Alias for login
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Rutas de registro
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.post');
Route::get('/signup', [RegisterController::class, 'showRegistrationForm'])->name('auth.signup'); // Alias for register

// Rutas de recuperación de contraseña
Route::get('/recover-password', function () {
    return view('auth.recoverpw');
})->name('auth.recoverpw');

// Rutas de confirmación de email
Route::get('/confirm-mail', function () {
    return view('auth.confirm-mail');
})->name('auth.confirmmail');

// Ruta de lockscreen
Route::get('/lockscreen', function () {
    return view('auth.lockscreen');
})->name('auth.lockscreen');

// Rutas públicas de páginas de error
Route::get('/error-404', function () {
    return view('errors.error404');
})->name('errors.error404');

Route::get('/error-500', function () {
    return view('errors.error500');
})->name('errors.error500');

Route::get('/maintenance', function () {
    return view('errors.maintenance');
})->name('errors.maintenance');

// UI Sheet (público)
Route::get('/uisheet', function () {
    return view('uisheet');
})->name('uisheet');

// Privacy Policy & Terms of Use
Route::get('/privacy-policy', function () {
    return view('privacy-policy');
})->name('pages.privacy-policy');

Route::get('/terms-of-use', function () {
    return view('terms-of-use');
})->name('pages.term-of-use');

// Landing Pages (públicas)
Route::get('/landing-pages', function () {
    return view('landing-pages.pages.index');
})->name('landing-pages.index');

Route::get('/landing-pages/software', function () {
    return view('landing-pages.pages.software-landing-page');
})->name('landing-pages.software');

Route::get('/landing-pages/about', function () {
    return view('landing-pages.pages.about');
})->name('landing-pages.about');

Route::get('/landing-pages/pricing', function () {
    return view('landing-pages.pages.pricing');
})->name('landing-pages.pricing');

Route::get('/landing-pages/contact', function () {
    return view('landing-pages.pages.contact-us');
})->name('landing-pages.contact');

Route::get('/landing-pages/blog', function () {
    return view('landing-pages.pages.blog');
})->name('landing-pages.blog');

Route::get('/landing-pages/blog-detail', function () {
    return view('landing-pages.pages.blog-detail');
})->name('landing-pages.blog-detail');

Route::get('/landing-pages/faq', function () {
    return view('landing-pages.pages.faq');
})->name('landing-pages.faq');

Route::get('/landing-pages/feature', function () {
    return view('landing-pages.pages.feature');
})->name('landing-pages.feature');

// Landing Pages adicionales (redirigen a index por ahora, vistas no creadas)
Route::get('/landing-pages/ecommerce', function () {
    return view('landing-pages.pages.index'); // TODO: crear vista ecommerce
})->name('landing-pages.ecommerce');

Route::get('/landing-pages/saas', function () {
    return view('landing-pages.pages.index'); // TODO: crear vista saas
})->name('landing-pages.saas');

Route::get('/landing-pages/startup', function () {
    return view('landing-pages.pages.index'); // TODO: crear vista startup
})->name('landing-pages.startup');

Route::get('/landing-pages/shop', function () {
    return view('landing-pages.pages.index'); // TODO: crear vista shop
})->name('landing-pages.shop');

// Rutas protegidas por autenticación
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboards.dashboard');
    })->name('dashboard');

    // User Settings
    Route::get('/user-privacy-setting', function () {
        return view('auth.user-privacy-setting');
    })->name('auth.userprivacysetting');

    // Menu Styles
    Route::get('/menu-style/horizontal', function () {
        return view('menu-style.horizontal');
    })->name('menu-style.horizontal');

    Route::get('/menu-style/dual-horizontal', function () {
        return view('menu-style.dual-horizontal');
    })->name('menu-style.dualhorizontal');

    Route::get('/menu-style/dual-compact', function () {
        return view('menu-style.dual-compact');
    })->name('menu-style.dualcompact');

    Route::get('/menu-style/boxed', function () {
        return view('menu-style.boxed');
    })->name('menu-style.boxed');

    Route::get('/menu-style/boxed-fancy', function () {
        return view('menu-style.boxed-fancy');
    })->name('menu-style.boxedfancy');

    // Special Pages
    Route::get('/special-pages/billing', function () {
        return view('special-pages.billing');
    })->name('special-pages.billing');

    Route::get('/special-pages/calender', function () {
        return view('special-pages.calender');
    })->name('special-pages.calender');

    Route::get('/special-pages/kanban', function () {
        return view('special-pages.kanban');
    })->name('special-pages.kanban');

    Route::get('/special-pages/pricing', function () {
        return view('special-pages.pricing');
    })->name('special-pages.pricing');

    Route::get('/special-pages/rtl-support', function () {
        return view('special-pages.rtl-support');
    })->name('special-pages.rtlsupport');

    Route::get('/special-pages/timeline', function () {
        return view('special-pages.timeline');
    })->name('special-pages.timeline');

    // Widgets
    Route::get('/widget/basic', function () {
        return view('widget.widget-basic');
    })->name('widget.widgetbasic');

    Route::get('/widget/card', function () {
        return view('widget.widget-card');
    })->name('widget.widgetcard');

    Route::get('/widget/chart', function () {
        return view('widget.widget-chart');
    })->name('widget.widgetchart');

    // Forms
    Route::get('/forms/element', function () {
        return view('forms.element');
    })->name('forms.element');

    Route::get('/forms/wizard', function () {
        return view('forms.wizard');
    })->name('forms.wizard');

    Route::get('/forms/validation', function () {
        return view('forms.validation');
    })->name('forms.validation');

    // Tables
    Route::get('/table/bootstrap-table', function () {
        return view('table.bootstraptable');
    })->name('table.bootstraptable');

    Route::get('/table/datatable', function () {
        return view('table.datatable');
    })->name('table.datatable');

    // Icons
    Route::get('/icons/solid', function () {
        return view('icons.solid');
    })->name('icons.solid');

    Route::get('/icons/outline', function () {
        return view('icons.outline');
    })->name('icons.outline');

    Route::get('/icons/dualtone', function () {
        return view('icons.dualtone');
    })->name('icons.dualtone');

    // Maps
    Route::get('/maps/google', function () {
        return view('maps.google');
    })->name('maps.google');

    Route::get('/maps/vector', function () {
        return view('maps.vector');
    })->name('maps.vector');

    // Users
    Route::get('/users', function () {
        return view('users.list');
    })->name('users.index');

    Route::get('/users/create', function () {
        return view('users.form');
    })->name('users.create');

    Route::get('/users/{id}', function ($id) {
        return view('users.profile');
    })->name('users.show');

    // Role & Permissions
    Route::get('/role-permission', function () {
        return view('role-permission.permissions');
    })->name('role.permission.list');

    Route::get('/role/create', function () {
        return view('role-permission.form-role');
    })->name('role.create');

    // CRUD Clientes
    Route::resource('clientes', ClienteController::class);

    // CRUD Alojamientos
    Route::resource('alojamientos', AlojamientoController::class);

    // CRUD Tipos de Cuarto
    Route::resource('tipos-cuarto', TipoCuartoController::class);

    // CRUD Cuartos
    Route::resource('cuartos', CuartoController::class);

    // CRUD Reservas
    Route::resource('reservas', ReservaController::class);

    // CRUD Pagos de Reserva
    Route::resource('pagos-reserva', PagoReservaController::class);

    // CRUD Categorías de Producto
    Route::resource('categorias-producto', CategoriaProductoController::class);

    // CRUD Proveedores
    Route::resource('proveedores', ProveedorController::class);

    // CRUD Productos
    Route::resource('productos', ProductoController::class);

    // CRUD Pedidos de Productos
    Route::resource('pedidos-productos', PedidoProductoController::class);

    // CRUD Artículos de Ropería
    Route::resource('articulos-roperia', ArticuloRoperiaController::class);

    // CRUD Inventario de Ropería
    Route::resource('inventario-roperia', InventarioRoperiaController::class);

    // Reportes
    Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
    Route::get('/reportes/ocupacion', [ReporteController::class, 'ocupacion'])->name('reportes.ocupacion');
    Route::get('/reportes/ingresos', [ReporteController::class, 'ingresos'])->name('reportes.ingresos');
    Route::get('/reportes/reservas', [ReporteController::class, 'reservas'])->name('reportes.reservas');
    Route::get('/reportes/clientes', [ReporteController::class, 'clientes'])->name('reportes.clientes');
    Route::get('/reportes/inventario', [ReporteController::class, 'inventario'])->name('reportes.inventario');
});

