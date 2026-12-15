# Design System Master File

> **LOGIC:** When building a specific page, first check `design-system/pages/[page-name].md`.
> If that file exists, its rules **override** this Master file.
> If not, strictly follow the rules below.

---

**Project:** Red de Observatorios de Boyaca
**Generated:** 2026-12-15 14:41:14
**Category:** Government Portal / Civic Services
**CSS variables:** `tokens.css` (copia de `website/assets/css/modern/tokens.css`, que es la que usa el sitio).
Token files are master-level only; `--page` overrides do not emit tokens.
**Design Dials:** Density 7/10 (Standard)

---

## Global Rules

### Color Palette (decisión del proyecto · prevalece sobre la sugerencia genérica)

Fuente de verdad en código: `website/assets/css/modern/tokens.css`. Guía visual con contraste medido:
`website/guia-estilo.php` (solo equipo con sesión del CMS).

**Institucionales y de estado**

| Rol | Hex | Variable | Contraste sobre blanco |
|-----|-----|----------|------------------------|
| Azul institucional | `#0e3d7e` | `--rob-azul` | 10,6:1 |
| Azul medio (enlaces, foco) | `#1757ac` | `--rob-azul-medio`, `--c-foco` | 7,0:1 |
| Verde Red (relleno/logo) | `#1f8a4c` | `--rob-verde` | 4,4:1 (no para texto pequeño) |
| Verde Red (texto) | `#187a42` | `--rob-verde-texto` | 5,2:1 |
| Texto | `#1f2a37` | `--c-texto` | 14,5:1 |
| Texto secundario | `#5b6675` | `--c-texto-2` | 5,8:1 |
| Éxito / Alerta / Peligro / Info | `#15803d` / `#b45309` / `#b91c1c` / `#1d4ed8` | `--c-exito` … | ≥ 5:1 (siempre con icono) |

**Por observatorio** (principal ≥ 4,5:1 sirve para texto y botones; el acento es solo relleno; como texto se usa «acento-texto»)

| Observatorio | Principal | Acento (relleno) | Acento como texto |
|---|---|---|---|
| Económico | `#0f3557` (12,6) | `#d8a21d` (2,3) | `#956f14` (4,6) |
| Social | `#5f2a8a` (9,6) | `#d74fa6` (3,8) | `#ce2f95` (4,7) |
| Ambiental | `#1f6b45` (6,5) | `#23a9b8` (2,8) | `#1a7e89` (4,8) |
| CTeI | `#1847b7` (8,0) | `#6d4aff` (5,2) | `#6d4aff` (5,2) |
| Asuntos de Género | `#7d2d91` (7,9) | `#ef6f8f` (2,9) | `#e4194c` (4,6) |
| Turismo | `#0b6e69` (6,1) | `#f2a93b` (2,0) | `#a3660b` (4,7) |

**Pendiente de decisión:** Social y Género son casi el mismo morado (contraste entre sí 1,2:1). Propuesta: Social en
terracota `#b4441c` (5,5:1) con acento `#f0a14a`; Género conserva el violeta.

**Gráficas de tableros** (`website/assets/js/tableros.js`): categórica `#1d6fc2 #f47230 #00b894 #d8a21d #ee7fac #008a17 #6a4ce2 #ec4647`,
validada para daltonismo (ΔE adyacente ≥ 11,6). Los tonos claros no llegan a 3:1, así que toda gráfica lleva etiquetas y vista de tabla.
Boyacá se resalta en `#d8a21d`.

### Typography (decisión del proyecto)

- **Títulos:** Lexend · **Texto:** Source Sans 3 (16 px, interlineado 1,55). Pareja «Corporate Trust» del catálogo, recomendada para gobierno.
- Reemplaza la mezcla anterior (Inter, Roboto, Quicksand, Open Sans, Segoe UI). La sugerencia genérica (Fira Code/Fira Sans) se descartó: es tipografía técnica de código.
- Cargada en `tokens.css`; aplicada en portada, micrositios, tableros y páginas con `include/site-header.php`. Las páginas viejas con `include/header.php` (que además cargan Bootstrap 4 y 5 a la vez) quedan pendientes.

### Spacing Variables

*Density: 7/10 — Standard*

| Token | Value | Usage |
|-------|-------|-------|
| `--space-xs` | `4px` / `0.25rem` | Tight gaps |
| `--space-sm` | `8px` / `0.5rem` | Icon gaps, inline spacing |
| `--space-md` | `16px` / `1rem` | Standard padding |
| `--space-lg` | `24px` / `1.5rem` | Section padding |
| `--space-xl` | `32px` / `2rem` | Large gaps |
| `--space-2xl` | `48px` / `3rem` | Section margins |
| `--space-3xl` | `64px` / `4rem` | Hero padding |

### Shadow Depths

| Level | Value | Usage |
|-------|-------|-------|
| `--shadow-sm` | `0 1px 2px rgba(0,0,0,0.05)` | Subtle lift |
| `--shadow-md` | `0 4px 6px rgba(0,0,0,0.1)` | Cards, buttons |
| `--shadow-lg` | `0 10px 15px rgba(0,0,0,0.1)` | Modals, dropdowns |
| `--shadow-xl` | `0 20px 25px rgba(0,0,0,0.15)` | Hero images, featured cards |

---

## Component Specs

### Buttons

```css
/* Primary Button */
.btn-primary {
  background: #16A34A;
  color: #000000;
  padding: 12px 24px;
  border-radius: 8px;
  font-weight: 600;
  transition: all 200ms ease;
  cursor: pointer;
}

.btn-primary:hover {
  opacity: 0.9;
  transform: translateY(-1px);
}

/* Secondary Button */
.btn-secondary {
  background: transparent;
  color: #1E40AF;
  border: 2px solid #1E40AF;
  padding: 12px 24px;
  border-radius: 8px;
  font-weight: 600;
  transition: all 200ms ease;
  cursor: pointer;
}
```

### Cards

```css
.card {
  background: #EFF6FF;
  border-radius: 12px;
  padding: 24px;
  box-shadow: var(--shadow-md);
  transition: all 200ms ease;
  cursor: pointer;
}

.card:hover {
  box-shadow: var(--shadow-lg);
  transform: translateY(-2px);
}
```

### Inputs

```css
.input {
  padding: 12px 16px;
  border: 1px solid #E2E8F0;
  border-radius: 8px;
  font-size: 16px;
  transition: border-color 200ms ease;
}

.input:focus {
  border-color: #1E40AF;
  outline: none;
  box-shadow: 0 0 0 3px #1E40AF20;
}
```

### Modals

```css
.modal-overlay {
  background: rgba(0, 0, 0, 0.5);
  backdrop-filter: blur(4px);
}

.modal {
  background: white;
  border-radius: 16px;
  padding: 32px;
  box-shadow: var(--shadow-xl);
  max-width: 500px;
  width: 90%;
}
```

---

## Style Guidelines

**Style:** Accessible & Ethical

**Keywords:** Accessible, inclusive interface, high contrast, large text (16px+), keyboard navigation, screen reader friendly, accessibility standards aware, focus state, semantic

**Best For:** Government, healthcare, education, inclusive products, large audience, legal compliance, public

**Key Effects:** Clear focus rings (3-4px), ARIA labels, skip links, responsive design, reduced motion, 44x44px touch targets

### Page Pattern

**Pattern Name:** Portal público de datos (adaptado de «Enterprise Gateway»)

- **Recorrido:** elegir observatorio → micrositio → tablero de datos / hoja de vida / descarga. Búsqueda global siempre visible.
- **Acciones:** «Explorar los observatorios» (principal), «Abrir el tablero completo» y «Datos abiertos (API)» (secundarias). No hay «contactar ventas».
- **Carruseles y video:** controles con teclado, pausa al enfocar y estado estático con «reducir movimiento».
- **Cada indicador:** Boyacá frente al nivel nacional, con la medida escrita en la nota de la gráfica.

---

## Anti-Patterns (Do NOT Use)

- ❌ Ornate design
- ❌ low contrast
- ❌ motion effects
- ❌ AI purple/pink gradients

### Additional Forbidden Patterns

- ❌ **Emojis as icons** — Use SVG icons (Heroicons, Lucide, Simple Icons)
- ❌ **Missing cursor:pointer** — All clickable elements must have cursor:pointer
- ❌ **Layout-shifting hovers** — Avoid scale transforms that shift layout
- ❌ **Low contrast text** — Maintain 4.5:1 minimum contrast ratio
- ❌ **Instant state changes** — Always use transitions (150-300ms)
- ❌ **Invisible focus states** — Focus states must be visible for a11y

---

## Pre-Delivery Checklist

Before delivering any UI code, verify:

- [ ] No emojis used as icons (use SVG instead)
- [ ] All icons from consistent icon set (Heroicons/Lucide)
- [ ] `cursor-pointer` on all clickable elements
- [ ] Hover states with smooth transitions (150-300ms)
- [ ] Light mode: text contrast 4.5:1 minimum
- [ ] Focus states visible for keyboard navigation
- [ ] `prefers-reduced-motion` respected
- [ ] Responsive: 375px, 768px, 1024px, 1440px
- [ ] No content hidden behind fixed navbars
- [ ] No horizontal scroll on mobile
