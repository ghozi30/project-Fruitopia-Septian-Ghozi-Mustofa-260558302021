---
name: ui-ux-pro-max
description: Advanced UI/UX design system, modern Tailwind CSS styling, micro-interactions, responsive layouts, and component architecture
---

# UI/UX Pro Max Skill

A comprehensive guide and reference system for engineering world-class, human-centered, and aesthetically exceptional user interfaces and digital experiences.

---

## 1. Core Design Philosophy & Visual Excellence

- **Intentional Aesthetics**: Avoid bland, generic templates. Every view must feel deliberate, refined, and responsive.
- **Harmonious Palettes**:
  - Base: High-contrast neutrals (`slate-900`/`zinc-950` darks, crisp whites, soft subtle borders `zinc-200/80` or `slate-800/80`).
  - Accents: Vibrant, modern primary tones (e.g., emerald, indigo, violet, rose, amber) used purposefully for CTA dominance and status clarity.
  - Semantic status indicators: Emerald for success/verified, Amber for caution/pending, Rose for destructive/error, Sky for informative updates.
- **Surface Elevation & Glassmorphism**:
  - Use subtle backdrop blurs: `backdrop-blur-md bg-white/80 dark:bg-zinc-900/80`.
  - Layered shadows: `shadow-sm`, `shadow-md`, and ambient glow highlights (`ring-1 ring-black/5 dark:ring-white/10`).
  - Rounded geometry: Modern radii (`rounded-2xl`, `rounded-xl`, `rounded-full` for badges/avatars).

---

## 2. Typography & Spatial Rhythm

- **Scale & Hierarchy**:
  - `Display / Hero`: `text-4xl sm:text-5xl font-extrabold tracking-tight`
  - `H1 / Section Titles`: `text-2xl sm:text-3xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50`
  - `H2 / Card Headers`: `text-lg font-semibold text-zinc-800 dark:text-zinc-100`
  - `Body`: `text-sm sm:text-base leading-relaxed text-zinc-600 dark:text-zinc-300`
  - `Muted / Metadata`: `text-xs font-medium text-zinc-400 dark:text-zinc-500 uppercase tracking-wider`
- **Spatial Consistency**:
  - Strict 4px/8px grid cadence (`gap-4`, `p-6`, `space-y-6`).
  - Responsive padding: `px-4 sm:px-6 lg:px-8` on containers to ensure fluid viewport transitions.

---

## 3. Micro-Interactions & Transitions

- **Tactile Feedback**:
  - Buttons & Interactive Elements: `transition-all duration-200 ease-out hover:scale-[1.02] active:scale-[0.98]`.
  - Focus Rings: Clear, accessible rings with offset (`focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-indigo-500`).
  - Hover states on cards: `hover:shadow-lg hover:border-zinc-300 dark:hover:border-zinc-700 transition-all duration-300`.
- **Delightful Polish**:
  - Tooltips, badge pulses (`relative flex h-2 w-2`, `animate-ping`), and smooth disclosure accordions.

---

## 4. State Management (Loading, Empty, & Errors)

- **Loading States**:
  - Use skeleton loaders matching the exact shape of incoming content with `animate-pulse` over generic spinning rings.
  - For asynchronous actions, provide immediate optimistic indicators or disabled button states with embedded mini spinners.
- **Empty States**:
  - Never leave a blank container. Include a tasteful icon/illustration, descriptive header, empathetic subtitle, and a primary CTA.
- **Form Feedback**:
  - Inline real-time validation messages below inputs with clear iconography and accessible `aria-invalid` bindings.

---

## 5. Laravel, Livewire & Blade Integration

- **Livewire Directives**:
  - `wire:loading` and `wire:target` for target-specific loaders and state locking.
  - `wire:loading.attr="disabled"` on submission buttons to prevent duplicate triggers.
  - Use Alpine.js (`x-data`, `x-cloak`, `x-transition`) for client-side dropdowns, modals, and tooltips to avoid unnecessary server round-trips.
- **Blade Component Architecture**:
  - Break repeated UI elements into encapsulated Blade/Volt components (`<x-button>`, `<x-card>`, `<x-badge>`, `<x-input>`).
  - Provide sensible defaults with configurable slots and props for maximum maintainability.
- **Accessibility (a11y)**:
  - Contrast compliance (WCAG AA minimum).
  - Explicit keyboard navigation tab stops and semantic ARIA attributes.
