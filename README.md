# Crumb Corner Bakery

Production-ready PHP 8.2 + MySQL web app configured for **Render (Free Tier Docker Web Service)**.

## Important: Free MySQL Database on Render
Render's free tier does **not** include a managed MySQL database. Create a free MySQL database on one of these providers:
- **Aiven for MySQL** (free tier)
- **TiDB Cloud Serverless** (free tier, MySQL-compatible)
- **Clever Cloud** (free MySQL add-on)

Then import your local XAMPP export:
- Full dump (structure + data, **kept local & gitignored**): `database/bakery_db.sql`
- Structure only (safe in Git): `database/schema.sql`

```bash
mysql -h <DB_HOST> -P <DB_PORT> -u <DB_USER> -p --ssl-mode=REQUIRED <DB_NAME> < database/bakery_db.sql
```

## Deploy to Render (Free Tier)
1. Push this repository to GitHub.
2. Go to [Render Dashboard](https://dashboard.render.com/) -> **New** -> **Blueprint** (or **Web Service** using Docker).
3. Select this GitHub repository (Render automatically reads `render.yaml` and `Dockerfile`).
4. Fill in the environment variables (see `.env.example`):
   - `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASS`, `DB_NAME`, `DB_SSL` (`true` for Aiven/TiDB), optional `DB_SSL_CA`
   - `SMTP_USER`, `SMTP_PASS`, `SMTP_FROM` (use a **new** Gmail App Password)
   - Optional: `GOOGLE_MAPS_API_KEY`
5. Deploy. Render checks `/health.php` and serves the app from `/`.

## Notes
- On Render's free tier, the filesystem is ephemeral: existing images in `images/` and `uploads/` are baked into the container, but newly uploaded files won't persist across restarts without external object storage.
- Local XAMPP development continues to work out of the box because `db.php` defaults to `localhost` / `root` / `` / `bakery_db` when `DB_*` env vars are unset.
