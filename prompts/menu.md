# menu construction

change the menu in header to use Hybrid Navigation Pattern approach:
1. Desktop: Categorized Multi-Column Mega Menu (with a Tabbed Mega Menu option for Program) using overlay positioning (position: fixed or absolute) so opening a menu never pushes page content down.

2. Mobile: Off-Canvas Drawer with Exclusive Accordions so only one section expands at a time inside a scrollable panel.

how to structure each section on Desktop, you can chek in @menu.xlsx file 

### Key UX & Structural Fixes for This Exact Menu
- Prevent vertical page push: Always anchor open mega menus and dropdowns with position: absolute (relative to a non-scrolling header wrapper) or position: fixed below the navbar, paired with max-height: calc(100vh - headerHeight) and overflow-y: auto on smaller viewports.

- Split combined menu items: In Cara Belajar → Keseharian, Berkebun · Bermain peran points to two separate routes (/cara-belajar/berkebun and /bermain-peran). Split them into two separate links so users and screen readers have clear targets.

- Collapse sub-groups on mobile: On mobile screens, render the top bar as a logo + menu button opening a drawer. Inside the drawer, make each top-level item an accordion, and make inner sub-group headers (Perkenalan, Alam & Petualangan, etc.) collapsible or neatly indented so users don't scroll endlessly through 80+ links.

- Add section landing/overview links: Where a parent group has many sub-pages (like Program or Cara Belajar), include a clear overview or hub link at the top of the panel for visitors who want to browse rather than pick a specific sub-page immediately.
