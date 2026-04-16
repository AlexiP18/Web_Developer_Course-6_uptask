# Despliegue en DomCloud (UpTask MVC)

## 1) Subir el proyecto
- Sube este proyecto a tu sitio DomCloud (`public_html`).
- Verifica que `public_html/public/index.php` exista.

## 2) Configuración de Deploy
- En el panel: `Setup -> Deploy`.
- Crea una tarea nueva y pega el contenido de `domcloud.deploy.yml`.

## 3) Variables de entorno recomendadas
Configura estas variables en tu sitio:

- `DB_HOST`
- `DB_USER`
- `DB_PASS`
- `DB_NAME`
- `APP_URL` (ej: `https://tudominio.com`)
- `SMTP_HOST`
- `SMTP_PORT`
- `SMTP_USER`
- `SMTP_PASS`
- `SMTP_SECURE` (`tls` o `ssl`, según tu proveedor)
- `MAIL_FROM_ADDRESS`
- `MAIL_FROM_NAME`

## 4) DNS y SSL
- En DomCloud apunta tu dominio al sitio.
- Activa SSL (el script incluye `ssl`).

## 5) Validación final
- Probar `login`, `crear cuenta`, `crear proyecto`.
- Probar envío de correo de confirmación/recuperación.
