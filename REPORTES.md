# Reportes del Dashboard

Este documento describe los reportes implementados en el Dashboard de la aplicación.

## Estructura de Reportes

El Dashboard incluye tres secciones principales de reportes:

### 1. Resumen de Estadísticas (Stats Summary)
**Ubicación:** Parte superior del Dashboard  
**Componente:** `StatsSummary.vue`

Muestra 4 tarjetas con métricas clave:
- **Total de Piezas:** Suma total de todas las piezas en todos los proyectos
- **Completadas:** Cantidad de piezas con estado "completado" (incluye porcentaje de completitud)
- **En Proceso:** Cantidad de piezas con estado "en_proceso"
- **Pendientes:** Cantidad de piezas con estado "pendiente"

**Lógica de Negocio:**
- Los datos se calculan en el frontend a partir del `chartData` proporcionado por el backend
- El porcentaje de completitud se calcula como: (Completadas / Total) × 100

---

### 2. Reporte de Piezas Pendientes (A)
**Ubicación:** Columna izquierda de la sección de reportes  
**Componente:** `PendingPiecesReport.vue`  
**Controlador:** `DashboardController::getPendingPiecesReport()`

**Descripción:**
Tabla detallada que agrupa las piezas pendientes por proyecto.

**Información mostrada:**
- Nombre del proyecto
- Badge con cantidad total de piezas pendientes
- Tabla con las siguientes columnas:
  - Pieza (nombre)
  - Bloque (nombre)
  - Código (código del bloque)
  - Peso Teórico (kg)
  - Responsable (usuario asignado o "Sin asignar")

**Lógica de Negocio (Backend):**
```php
// En DashboardController.php
private function getPendingPiecesReport()
{
    // 1. Carga proyectos con bloques y piezas pendientes
    // 2. Filtra solo piezas con estado = 'pendiente'
    // 3. Incluye información del usuario asignado
    // 4. Agrupa por proyecto
    // 5. Excluye proyectos sin piezas pendientes
}
```

**Características:**
- Solo muestra proyectos que tienen piezas pendientes
- Si no hay piezas pendientes, muestra mensaje: "No hay piezas pendientes en este momento"
- El código del bloque se muestra con estilo monoespaciado

---

### 3. Gráfico de Estado por Proyecto (B)
**Ubicación:** Columna derecha de la sección de reportes  
**Componente:** `ProjectChart.vue`  
**Controlador:** `DashboardController::getProjectChartData()`  
**Librería:** Chart.js + vue-chartjs

**Descripción:**
Gráfico de barras agrupadas que compara el estado de las piezas por proyecto.

**Información mostrada:**
- Eje X: Nombres de los proyectos
- Eje Y: Cantidad de piezas
- 3 series de datos (barras):
  - **Pendientes** (rojo): Piezas con estado "pendiente"
  - **En Proceso** (ámbar): Piezas con estado "en_proceso"
  - **Completadas** (verde): Piezas con estado "completado"

**Lógica de Negocio (Backend):**
```php
// En DashboardController.php
private function getProjectChartData()
{
    // 1. Carga proyectos con todos sus bloques y piezas
    // 2. Cuenta piezas por estado (pendiente, en_proceso, completado)
    // 3. Excluye proyectos sin piezas
    // 4. Retorna datos en formato Chart.js:
    //    - labels: nombres de proyectos
    //    - datasets: arrays con cantidades por estado
}
```

**Configuración del Gráfico:**
- Tipo: Barra (Bar Chart)
- Modo: Barras agrupadas (no apiladas)
- Aspect Ratio: 2:1
- Escala Y: Comienza en 0, incrementos de 1 unidad
- Tooltips personalizados: Muestra "X pieza(s)"
- Colores:
  - Pendientes: `rgba(239, 68, 68, 0.8)` (rojo)
  - En Proceso: `rgba(251, 191, 36, 0.8)` (ámbar)
  - Completadas: `rgba(34, 197, 94, 0.8)` (verde)

---

## Flujo de Datos

### Backend (Laravel)
1. **Ruta:** `GET /dashboard` → `DashboardController@index`
2. **Controlador:** Ejecuta 3 consultas:
   - `Project::all()` → Proyectos para el formulario
   - `getPendingPiecesReport()` → Reporte de pendientes
   - `getProjectChartData()` → Datos del gráfico
3. **Respuesta:** Renderiza `Dashboard.vue` con Inertia.js

### Frontend (Vue 3 + TypeScript)
1. **Dashboard.vue:** Recibe los datos como props
2. **Distribución:**
   - `StatsSummary` → Recibe `chartData`
   - `PendingPiecesReport` → Recibe `pendingReport`
   - `ProjectChart` → Recibe `chartData`
   - `PiezaEditForm` → Recibe `projects`

---

## Dependencias

### Backend
- Laravel 11
- Inertia.js (server-side)
- Eloquent ORM

### Frontend
- Vue 3
- TypeScript
- Inertia.js (client-side)
- Chart.js v4
- vue-chartjs v5
- Tailwind CSS
- Componentes UI personalizados (reka-ui)

---

## Instalación

Las dependencias ya están instaladas. Si necesitas reinstalar:

```bash
# Backend
composer install

# Frontend
npm install
npm run build
```

---

## Consideraciones de Rendimiento

### Optimizaciones Implementadas
1. **Eager Loading:** Se usa `with()` para cargar relaciones en una sola consulta
2. **Filtrado en DB:** Las piezas pendientes se filtran en la consulta SQL
3. **Exclusión de vacíos:** Proyectos sin piezas se excluyen antes de enviar al frontend
4. **Cálculos en Backend:** Conteos y agrupaciones se hacen en el servidor

### Escalabilidad
- Si el número de proyectos/piezas crece significativamente, considerar:
  - Paginación en el reporte de pendientes
  - Caché de estadísticas (Redis)
  - Cálculos asíncronos con Jobs/Queues

---

## Mejoras Futuras Sugeridas

1. **Filtros adicionales:**
   - Filtrar por rango de fechas
   - Filtrar por usuario responsable
   - Filtrar por proyecto específico

2. **Exportación de reportes:**
   - PDF
   - Excel
   - CSV

3. **Gráficos adicionales:**
   - Gráfico de pastel (distribución porcentual)
   - Gráfico de línea (progreso temporal)
   - Gráfico de Gantt (timeline de proyectos)

4. **Notificaciones:**
   - Alertas cuando las piezas pendientes superen un umbral
   - Recordatorios para piezas sin responsable asignado

---

## Pruebas

Para probar los reportes con datos de ejemplo:

```bash
php artisan db:seed --class=DatabaseSeeder
```

Esto poblará la base de datos con:
- Proyectos
- Bloques asociados
- Piezas con diferentes estados
- Usuarios asignados

---

## Soporte

Para reportar problemas o sugerir mejoras, contactar al equipo de desarrollo.
