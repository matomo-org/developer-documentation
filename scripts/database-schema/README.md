# Database schema diagram generator

Regenerates the entity diagrams of the [database schema guide](../../docs/6.x/database-schema.md)
(`app/public/img/<major>.x/matomo-entity-diagram.png`) from a clean installation of Matomo.

```bash
scripts/database-schema/generate-diagram.sh /path/to/matomo-checkout 6
```

The checkout must be on the branch to draw (for example `6.x-dev`), have its composer dependencies installed and a
`config/config.ini.php` whose database credentials can create and drop a scratch database. For a git worktree
without a config of its own, point `MATOMO_CONFIG` at another `config.ini.php`.

What it does:

1. Creates a copy of the checkout's config in a temporary directory that points at a scratch database
   (`matomo_schema_diagram_<major>`) and enables only the plugins Matomo enables by default. The checkout's own
   config and database are not changed.
2. `install_schema.php` creates the core tables, runs the `install()` method of each default plugin, adds the
   dimension columns and creates one pair of archive tables.
3. The tables, columns and indexes are read from `information_schema`, and `render_diagram.py` draws them
   as HTML, which headless Chrome turns into a PNG (trimmed with ImageMagick).
4. The scratch database and the temporary directory are removed.

Requires `php`, the `mysql` client, `python3`, Google Chrome (or `CHROME=/path/to/chrome`) and ImageMagick.
Tables a new version adds appear in an "Other" group until they are assigned to a group in `render_diagram.py`.
