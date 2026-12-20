# Tenancy 3.10.1 en BASE

La rama dev adopta multi-base por dominio. Central conserva los nombres históricos
de migraciones de usuarios, permisos y errores por compatibilidad con instalaciones
anteriores. El modelo central usa `users` en la conexión central y el guard `central`; el modelo
`App\\Models\\Tenant\\User` usa `users` en la conexión tenant y el guard `tenant`. Las tablas históricas
de negocio ya presentes en una BD central no se borran ni se transfieren
automáticamente. Antes de actualizar una instalación con datos, respaldar y
planificar una importación verificada a un tenant. No usar migrate:fresh ni
rollback sobre esa instalación.

## Entorno de desarrollo nuevo

- APP_URL debe apuntar al dominio central (por ejemplo http://base.test).
- TENANCY_CENTRAL_DOMAIN permite indicar ese hostname explícitamente.
- Los subdominios de tenants deben resolver al mismo servidor.
- CACHE_STORE=redis, SESSION_DRIVER=database; SESSION_DOMAIN no se comparte.
- DB_CONNECTION=mysql y una base central nueva o previamente auditada.
- Configurar Redis y las colas de base de datos central. El worker debe ejecutarse
  en el contexto central; Tenancy restaura el contexto de cada job.
- Verificar que los nombres de base generados con el prefijo tenant no coincidan
  con bases existentes.

Tras comprobar destino y respaldos, aplicar migraciones centrales con
php artisan migrate y crear el administrador central con php artisan central:admin.
El comando solicita contraseña de forma interactiva, sin cuenta predeterminada.
Ingresar en /central/login. Crear un tenant inicial desde el panel. El dominio
se publica después del aprovisionamiento y creación del administrador local.
Las migraciones tenant se ejecutan mediante el pipeline de Tenancy.

En el entorno `local`, el seeder central ejecuta `UserSeeder` después de los
roles y permisos: crea `admin@aprsoft.cl` (SuperAdmin) y `admin.central@aprsoft.cl`
(Admin), solicitando y confirmando sus contraseñas de forma oculta. Las cuentas
existentes, incluso suspendidas, se conservan sin cambiar sus contraseñas ni sus
roles. En otros entornos no se crean estas cuentas automáticamente; usar el comando
interactivo `central:admin` para el alta inicial autorizada.
Los seeders de empresas y tarifas no se ejecutan automáticamente. Registrar los datos reales, catálogos restantes y credenciales
OpenFactura por tenant antes de operar DTE. No compartir credenciales ni ejecutar
pruebas de emisión real sin autorización. Si falla el aprovisionamiento, puede
quedar un registro o BD parcial sin dominio; inspeccionar y respaldar antes de
reintentar o eliminar. Suspender conserva la BD; eliminar definitivamente desde
central requiere tenant suspendido y confirmar su ID (destructivo).

## Transición de guards en instalaciones existentes

Los guards activos son `central` y `tenant`. El middleware `web` se conserva;
`web` y `customer` no son guards activos. La recuperación usa `password_reset_tokens` en la base central y en cada base tenant. Tenancy selecciona el
contexto de autenticación y descarta guards y brokers resueltos previamente.

No ejecutar las migraciones sobre una instalación en uso sin respaldo y ventana
de mantenimiento. Las migraciones nuevas cambian solamente las etiquetas
`guard_name` de `web` a `central` o `tenant` en las bases respectivas, conservando
IDs y tablas de relaciones. Una colisión del mismo nombre en los dos guards
detiene la migración; no se fusionan ni eliminan roles o permisos. Revisar las
asignaciones históricas antes de cualquier reconciliación. Las sesiones previas
requieren iniciar sesión nuevamente por el cambio de nombre del guard; solicitar
un nuevo enlace de recuperación central si había tokens anteriores.

Después de comprobar las bases y aplicar las nuevas migraciones centrales y de
tenants, ejecutar únicamente el seeder central de roles y permisos para registrar
las capacidades utilizadas por las políticas centrales. El rol `SuperAdmin` recibe
las cuatro capacidades centrales vigentes y `Admin` recibe inicialmente solo
`central.tenants.view`. Los permisos personalizados ya existentes no se eliminan
ni se revierten las asignaciones de Admin al repetir el seeder. No utilizar `migrate:fresh`.

## Pruebas

Los tests Feature usan SQLite aislado en archivos temporales y central en memoria;
no apuntan al MySQL real. Requieren pdo_sqlite y PHP compatible con Composer.
Comenzar con php artisan test --filter=TenancyStructureTest y la prueba
TenancyIsolationTest. No ejecutar tests de OpenFactura en vivo sin sandbox y
autorización. Validar en especial login por subdominio, Livewire, recuperación,
roles, permisos, sesiones, PDF, colas y dos tenants con datos distintos.
