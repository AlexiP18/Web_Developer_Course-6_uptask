# Despliegue en DomCloud (UpTask MVC)

## 1) Subir el proyecto
- Sube este proyecto a tu sitio DomCloud (`public_html`).
- Verifica que `public_html/public/index.php` exista.

## 2) Configuración de Deploy
- En el panel: `Setup -> Deploy`.
- Crea una tarea nueva y pega el contenido de `domcloud.deploy.yml`.
- Si ya clonaste el proyecto desde URL Git, puedes usar `domcloud.deploy.git.yml` para actualizar con `git pull`.
- No uses `cd public_html` en comandos: DomCloud ya ejecuta deploy dentro del repo clonado.

## 3) Configurar `.env` en el servidor
Para PHP en DomCloud, lo más práctico es usar un archivo `.env` en `public_html`:

```bash
cp .env.example .env
nano .env
```

Valores mínimos para iniciar:

- `APP_URL=https://tu-dominio`
- `DB_HOST=localhost`
- `DB_PORT=3306`
- `DB_NAME=second_hand_quantity_goz_db` (o el nombre real creado por DomCloud)
- `DB_USER=<usuario_mysql>`
- `DB_PASS=<password_mysql>`
- `SMTP_HOST=smtp.sendgrid.net`
- `SMTP_PORT=587`
- `SMTP_USER=apikey`
- `SMTP_PASS=<SENDGRID_API_KEY>`
- `SMTP_SECURE=tls`
- `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME`

No subas `.env` al repositorio. Solo sube `.env.example`.
En SendGrid, `MAIL_FROM_ADDRESS` debe estar verificado (Single Sender o Domain Authentication).

## 4) DNS y SSL
- En DomCloud apunta tu dominio al sitio.
- Activa SSL (el script incluye `ssl`).

## 5) Validación final
- Probar `login`, `crear cuenta`, `crear proyecto`.
- Probar envío de correo de confirmación/recuperación.

## 6) Flujo recomendado con Git
- Realiza cambios en local.
- Ejecuta `git push` a tu rama principal.
- En DomCloud corre la tarea con `domcloud.deploy.git.yml` para traer cambios y reinstalar dependencias.
