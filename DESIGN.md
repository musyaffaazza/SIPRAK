# SIPRAK design direction

## Reading

Reading this as: an internal school PKL operations dashboard for administrators, teachers, and students, in a calm institutional visual language, dial ENERGY 1 / RHYTHM 1 / MOTION 1.

## Identity

SIPRAK should feel dependable, legible, and school-specific. The interface prioritizes the next operational decision over decoration.

## Palette

- Core navy: `#0f2942`, used for primary navigation and high-priority actions.
- Core blue: `#1d516b`, used for active controls and links.
- Neutral surfaces: white, slate-50, slate-100, slate-200, and slate-700.
- Status accents: emerald for approved/success, amber for pending, rose for rejected/error, used with text labels rather than color alone.

## Typography

Plus Jakarta Sans is used because it is already present across the product and keeps dense tables, labels, and forms readable.

## Composition

Pages use a clear content column, a compact role navigation shell, and a single focal action per screen. Tables and forms receive priority over decorative cards.

## Components

- Radius is moderate and consistent: rounded-xl for controls and rounded-2xl for panels.
- Shadows are limited to elevated panels and modals so the page retains a stable surface.
- Status badges communicate real workflow state only.
- Empty, loading, and error states explain the condition and the next action.

## Motion

Motion is limited to hover, focus, and short state transitions. No continuous decorative animation is used.
