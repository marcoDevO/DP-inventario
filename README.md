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
