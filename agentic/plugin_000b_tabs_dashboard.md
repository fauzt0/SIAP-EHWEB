# PLUGIN-000b — Tabs de offcanvas y `dashboard.widgets`

> **Tipo:** extensión del **núcleo ERP** (no es un plugin de negocio).  
> **Prerrequisito:** PLUGIN-000 cerrado.  
> **No incluye:** PLUGIN-001…006, ni cablear `supplier.show.tabs` / `catalog.product.show.tabs` / `worker.show.tabs`.  
> **Norma:** `DOCUMENTACION_TECNICA.md` §1–§21, `plugin_000` §0b, `ARQUITECTURA_PLUGIN_SYSTEM.md` §6.

## 1. Qué es y qué no es

PLUGIN-000 es el motor (mercado, `sys_*`, `PluginManager`, hooks núcleo).  
PLUGIN-000b cierra **dos puntos de extensión de UI** que 001 (servidores en ficha cliente) y 006 (widgets / fichas) necesitan:

| Pieza | Estado antes de 000b | Objetivo 000b |
|-------|----------------------|---------------|
| `crm.client.show.tabs`, `sales.order.show.tabs`, `sales.quote.show.tabs` | Cableados en `ClientCommerceBridge`; la UI los pinta como alertas sueltas | Contrato de slot + **pestañas Bootstrap** en el offcanvas |
| `dashboard.widgets` | Reservado, sin dispatch; `/nat` casi vacío | Collect + render en `Dashboards/home.php` |
| Hooks de proveedor / catálogo / RH | Reservados | **Fuera de alcance** |

## 2. Contrato de un tab (`*.show.tabs`)

`PluginHookRegistry::addAction` + `doActionCollect`. El callback **debe devolver una lista** de slots (array de arrays). Un slot:

| Campo | Obligatorio | Reglas |
|-------|-------------|--------|
| `id` | sí | `^[a-zA-Z][a-zA-Z0-9_-]{0,63}$`, único en ese offcanvas |
| `title` | sí | Texto; el ERP lo escapa en el botón |
| `html` | sí | HTML del plugin (instalado por admin). Sin Lucide (§12) |
| `icon` | no | Solo `fa-…` (FontAwesome). Se renderiza `fas fa-fw {icon}` |
| `order` | no | Entero, default 10. Menor = más a la izquierda |
| `permission` | no | Si el usuario no `can()`, el slot se omite |

Normalización: `App\Libraries\PluginSystem\PluginSlotCollector`. Ítems inválidos se descartan (no tumbar el ERP).

JS: `erpPluginTabs(nav, content, tabs, prefix)` en `tools.js`. El ERP no evalúa scripts de tabs al insertar más allá de `innerHTML` del pane.

CSRF (§2.D): el JSON de `show_ajax` es **GET**; no quema token. Mutaciones dentro del HTML del plugin siguen POST + header.

## 3. Contrato de un widget (`dashboard.widgets`)

Mismos campos que el tab, más:

| Campo | Default | Reglas |
|-------|---------|--------|
| `col` | 6 | Solo `3`, `4`, `6` o `12` (columnas Bootstrap) |

Dispatch: `Dashboard\Home::index` → `PluginSlotCollector::widgets($user)` → vista `Dashboards/home.php` (`<main class="content">`, breadcrumb §13).

Lecturas del widget: HTML de servidor o GET AJAX. **Prohibido POST al pintar `/nat`.**

## 4. Checklist de implementación

- [x] Spec (este archivo)
- [x] `PluginSlotCollector` + `wiredHooks()` incluye `dashboard.widgets`
- [x] `ClientCommerceBridge` usa el collector
- [x] Offcanvas CRM: pestañas reales (no alertas en “Datos”)
- [x] Offcanvas pedido / cotización: pestaña “Detalle” + pestañas de plugin
- [x] Dashboard `/nat` renderiza widgets
- [x] Demo notas-internas: notas fijadas vía `dashboard.widgets` (quita el prepend DOM)
- [x] Docs §6, `plugin_000` §0b, `avance.md`, `TODO.md`, specs 001/006
- [x] `DOCUMENTACION_TECNICA.md` §14 (párrafo de slots)
- [x] Smoke `tests/smoke_plugin_000b.php` + doctor

## 5. Fuera de 000b

Caché de listado de plugins, ZIP, `min_erp_version`, `supplier.show.tabs`, `catalog.product.show.tabs`, `worker.show.tabs`, `sidebar.render`, `layout.head`.
