# Inventario de productos

Aplicación local para gestionar productos con PHP nativo y Microsoft SQL Server.

## Configurar la base de datos

1. Inicia SQL Server Express y comprueba que tu cuenta de Windows tenga permisos para crear una base de datos local.
2. Desde la raíz del repositorio, ejecuta:

   ```powershell
   sqlcmd -S '.\SQLEXPRESS' -E -C -b -f 65001 -i database/inventory.sql
   ```

   También puedes abrir `database/inventory.sql` en SQL Server Management Studio y ejecutarlo en tu instancia local.
3. Abre `InventarioExamen` y ejecuta `SELECT * FROM dbo.Productos;`. Una instalación nueva contiene cinco productos de ejemplo.

El script carga los datos de ejemplo solo al crear la tabla. Volver a ejecutarlo no reinicia el catálogo ni restaura los productos eliminados. La opción `-C` confía en el certificado de la instancia local de desarrollo; no la uses para un servidor remoto.

## Ejecutar la aplicación

Instala PHP 8.1 o posterior, habilita `pdo_odbc` y `mbstring` e instala Microsoft ODBC Driver 18 para SQL Server según la arquitectura de tu instalación de PHP. La aplicación usa la autenticación integrada de Windows con la cuenta que ejecuta PHP. Si esa cuenta no creó la base de datos, asígnale los permisos `SELECT`, `INSERT`, `UPDATE` y `DELETE` sobre `InventarioExamen.dbo.Productos`.

```powershell
php -S 127.0.0.1:8000 -t public
```

Abre <http://127.0.0.1:8000/>. La aplicación no requiere iniciar sesión y está pensada para uso local. Mantén el servidor de desarrollo en `127.0.0.1` y usa `public/` como raíz web.

Selecciona **Agregar producto** para registrar un artículo. **Editar** abre los datos guardados y **Eliminar** abre una página de confirmación. Si eliges **Cancelar**, el producto no cambia.

| Variable de entorno | Valor predeterminado | Uso |
| --- | --- | --- |
| `INVENTORY_DB_SERVER` | `.\SQLEXPRESS` | Selecciona otra instancia de SQL Server. |
| `INVENTORY_DB_NAME` | `InventarioExamen` | Selecciona una base de inventario ya inicializada. |

Las conexiones están cifradas. Solo se acepta el certificado sin verificar para los nombres de host locales de SQL Server (`.`, `localhost`, `127.0.0.1`).

## Estructura del proyecto

- `public/`: Punto de entrada HTTP y hoja de estilos.
- `controllers/`: Enrutamiento de solicitudes, procesamiento de formularios y selección de vistas.
- `models/`: Datos de productos encapsulados, validación y consultas SQL preparadas.
- `views/`: Plantillas HTML con escape de los datos mostrados.
- `config/`: Conexión a SQL Server.
- `database/`: Script reutilizable para crear el esquema y cargar datos de ejemplo.
