# User Online Time: project map

## Meaning

The repository root is the extension folder itself: it is installed as `ext/wolfsblvt/onlinetime`, so phpBB's conventional names must stay where they are. This map owns the layout and entry points.

## Layout

| Path | Holds | Why it is there |
| --- | --- | --- |
| `composer.json`, `ext.php` | Extension metadata and entry class | phpBB finds an extension by these |
| `config/` | Service wiring and table names | Loaded by convention |
| `event/listener.php` | Every phpBB event hook: tracking, profile display, permission, member setting, member deletion | The only place that touches phpBB's request flow |
| `core/` | Recording and reading time (`onlinetime.php`), duration text (`formatter.php`) | Logic kept apart from the event hooks |
| `migrations/` | Two tables, one column on the users table, the view permission | phpBB runs these on enable and on data deletion |
| `language/en/`, `language/de/` | All user-facing text | Loaded by convention |
| `styles/prosilver/template/event/` | Profile line and member setting checkbox | Template event files; the names select where phpBB inserts them |
| `docs/` | Maintainer documentation | Not read by phpBB |

## Entry points

- **Run it:** inside a phpBB 3.3 board; commands are in [AGENTS.md](../AGENTS.md).
- **Start reading here:** `event/listener.php`, then `core/onlinetime.php`.
- **Tests:** none.
