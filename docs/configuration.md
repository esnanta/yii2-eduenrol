# Configuration

Runtime configuration comes from the `.env` file in the project root. `common/env.php` loads it with
`phpdotenv` in immutable mode before Yii boots, so every value is available to the configuration
files in `common/config`, `frontend/config`, `backend/config`, `api/config` and `storage/config`.

Create the file with `make env`, which copies `.env.dist`, then edit it. `.env` is gitignored and
must never be committed. `env()` returns `null` for a missing key unless a default is passed, and
only three call sites pass one: `YII_ENV` falls back to `prod`, `DB_CHARSET` to `utf8mb4` and
`LINK_ASSETS` to `false`.

## Framework

| Variable | Values | Effect |
| --- | --- | --- |
| `YII_DEBUG` | `true`, `false` | Enables the debug toolbar and raises the log trace level to 3 |
| `YII_ENV` | `dev`, `prod` | `dev` enables Gii, appends timestamps to published assets, switches caches to `DummyCache` and sends mail over SMTP. `prod` enables the schema cache, the email log target and `FileCache` |
| `DEBUG_ALLOWED_IPS` | comma-separated list | Client addresses allowed to open Gii and the debug toolbar, see below. Default `127.0.0.1,::1,10.*,172.16.0.0/12,192.168.*` |
| `APP_MAINTENANCE` | `1`, `0` | `1` puts the frontend and the API into maintenance mode |

### Gii and the debug toolbar

Gii needs `YII_ENV=dev`, the debug toolbar needs `YII_DEBUG=true`. Both are also limited by client
address, and `DEBUG_ALLOWED_IPS` is the only list they share. Each entry is an exact address
(`127.0.0.1`, `::1`), a prefix ending in `*` (`10.*`) or a CIDR range (`172.16.0.0/12`). Spaces
around entries and empty entries are ignored.

- The default covers loopback and the private ranges, which includes the Docker networks, so Gii
  and the toolbar open from the host browser on the Docker stack without any change.
- A client outside the list gets a 403 from both.
- A variable that is present but empty allows nobody. Remove the line, or leave it out, to get the
  default list.
- On a shared or public host, set the list to the addresses you actually use, or run with
  `YII_ENV=prod` and `YII_DEBUG=false`.
- Behind a reverse proxy or load balancer on a private network, requests appear to come from the
  proxy's private address, so narrow the list to the addresses you actually use or turn off
  development mode.

On the backend, signing in is required in addition to the address check: the access rules no
longer let guests open the debug routes, so the toolbar does not load on the login page.

## Application

| Variable | Values | Effect |
| --- | --- | --- |
| `LINK_ASSETS` | `true`, `false` | `true` symlinks published assets instead of copying them, which is faster during development. A missing value means `false`; `.env.dist` ships `true` |

## Database

| Variable | Values | Effect |
| --- | --- | --- |
| `DB_DSN` | PDO DSN | Connection string, for example `mysql:host=db;port=3306;dbname=yii2-starter-kit` |
| `DB_USERNAME` | string | Database user |
| `DB_PASSWORD` | string | Database password |
| `DB_TABLE_PREFIX` | string | Prefix applied to every table, empty by default |
| `DB_CHARSET` | string | Connection charset, `utf8mb4` by default |
| `TEST_DB_DSN` | PDO DSN | Database used by the Codeception suites |
| `TEST_DB_USERNAME` | string | Test database user |
| `TEST_DB_PASSWORD` | string | Test database password |

The Docker stack creates the `yii2-starter-kit` database and the `ysk_dbu` user. The test database
is created by the `make test` target.

## URLs

Every application has a host and an optional base path. `common/config/bootstrap.php` joins each
pair into the `@apiUrl`, `@frontendUrl`, `@backendUrl` and `@storageUrl` aliases, and
`common/config/base.php` passes the same pair to the matching `urlManager`.

| Variable | Example | Notes |
| --- | --- | --- |
| `API_HOST_INFO` | `http://api.yii2-starter-kit.localhost` | Scheme and host only |
| `API_BASE_URL` | empty | Path prefix. It is not in `.env.dist`; add it when the API is served from a subdirectory |
| `FRONTEND_HOST_INFO` | `http://yii2-starter-kit.localhost` | Scheme and host only |
| `FRONTEND_BASE_URL` | empty | `/` for a single domain installation |
| `BACKEND_HOST_INFO` | `http://backend.yii2-starter-kit.localhost` | Scheme and host only |
| `BACKEND_BASE_URL` | empty | `/backend/web` for a single domain installation |
| `STORAGE_HOST_INFO` | `http://storage.yii2-starter-kit.localhost` | Scheme and host only |
| `STORAGE_BASE_URL` | empty | `/storage/web` for a single domain installation |

[installation.md](installation.md#single-domain-installation) walks through the single domain
combination.

## Mail

| Variable | Values | Effect |
| --- | --- | --- |
| `MAILER_USE_FILE_TRANSPORT` | `true` or `false` | Save messages as `.eml` in the application's `runtime/mail` directory when enabled |
| `MAILER_DSN` | Symfony transport DSN | Overrides `SMTP_HOST` and `SMTP_PORT`. Use it for authenticated SMTP |
| `SMTP_HOST` | host name | SMTP server when `MAILER_DSN` is empty |
| `SMTP_PORT` | port number | Defaults to `25`. Docker Mailpit uses `1025` |
| `ADMIN_EMAIL` | address | Default sender and recipient of production error notifications |
| `ROBOT_EMAIL` | address | Sender for account email and production error notifications |

For local development without an SMTP server, set `MAILER_USE_FILE_TRANSPORT=true`. Outside
production, leaving the file setting unset and both `MAILER_DSN` and `SMTP_HOST` empty also
selects file transport. Tests always write to files.

For Docker Mailpit, use `SMTP_HOST=mailpit` and `SMTP_PORT=1025` with file transport off and no
DSN. For production, configure SMTP before deploying. Use a DSN such as
`smtp://user:password@smtp.example.com:587` or `smtps://user:password@smtp.example.com:465`
as required by your provider. URL-encode special characters in credentials.
[Symfony Mailer transport setup](https://symfony.com/doc/current/mailer.html#transport-setup)

## OAuth

| Variable | Notes |
| --- | --- |
| `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` | GitHub client, registered in `frontend/config/web.php` |
| `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` | Facebook client. The configuration reads both, but `.env.dist` does not ship them, so add the lines before enabling the client |

## Storage and images

| Variable | Notes |
| --- | --- |
| `GLIDE_SIGN_KEY` | Signing key for Glide image URLs |
| `GLIDE_MAX_IMAGE_SIZE` | Largest image Glide will process, in bytes |

### Uploads

Every upload endpoint checks the file against an allow-list and requires a valid CSRF token. The
lists live in `common\validators\UploadRules`.

| List | Extensions |
| --- | --- |
| Images | `jpg`, `jpeg`, `png`, `gif`, `webp`. Files must also have a matching image MIME type, so a file that is not an image is refused even if its name ends in `.png` |
| Attachments | The image extensions plus `pdf`, `doc`, `docx`, `xls`, `xlsx`, `ppt`, `pptx`, `odt`, `ods`, `odp`, `txt`, `csv`, `zip`. Checked by extension only |

| Route | Used for | List |
| --- | --- | --- |
| `file/storage/upload` | Article attachments | Attachments |
| `file/storage/upload-image` | Article thumbnail, carousel item image | Images |
| `file/storage/upload-imperavi` | Images inserted in the rich-text editor | Images |
| `sign-in/avatar-upload` (backend), `user/default/avatar-upload` (frontend) | Avatars | Images |

The file manager under `file/manager` is rooted at `storage/web/source` and applies the attachment
list as well. It refuses names with an executable extension (`php`, `phtml`, `phar`, `php3` to
`php8`, `pht`, `phps`, `shtml`, `htaccess`) and dot-files, and its `extract` command is disabled.

The upload widgets send the CSRF token themselves: the file-kit widget in the `X-CSRF-Token`
header, the editor through its `uploadImageFields` option. A custom client has to do the same,
otherwise the request is answered with 400.

The web servers also refuse to run scripts under `storage/web`, see
[installation.md](installation.md#web-server-configuration).

## Cookie keys

`FRONTEND_COOKIE_VALIDATION_KEY` and `BACKEND_COOKIE_VALIDATION_KEY` sign the session cookies.
`.env.dist` ships the placeholders `<generated_key>`, and `php console/yii app/setup` replaces them
with random values through the `app/set-keys` action. Run it before the first request, otherwise
the applications answer with a cookie validation error.

## Docker on Windows

`COMPOSE_CONVERT_WINDOWS_PATHS=1` works around volume path conversion in Docker Toolbox. Keep it
when you use that environment.

## Applying changes

`.env` is read on every request, so most changes take effect immediately. Restart the containers
when a change affects a long-running process, for example the queue listener:

```bash
make down
make up
```

If you pointed the application at a new, empty database, create the schema with
`php console/yii app/setup`.
