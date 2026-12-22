USE master;
GO
IF DB_ID(N'InventarioExamen') IS NULL
    CREATE DATABASE InventarioExamen;
GO
USE InventarioExamen;
GO
SET XACT_ABORT ON;

IF OBJECT_ID(N'dbo.Productos', N'U') IS NULL
BEGIN
    BEGIN TRANSACTION;

    CREATE TABLE dbo.Productos (
        Id INT IDENTITY(1,1) CONSTRAINT PK_Productos PRIMARY KEY,
        Nombre NVARCHAR(100) NOT NULL,
        Descripcion NVARCHAR(255) NULL,
        Precio DECIMAL(10,2) NOT NULL CONSTRAINT CK_Productos_Precio CHECK (Precio >= 0),
        Stock INT NOT NULL CONSTRAINT DF_Productos_Stock DEFAULT 0
            CONSTRAINT CK_Productos_Stock CHECK (Stock >= 0),
        FechaRegistro DATETIME NOT NULL CONSTRAINT DF_Productos_FechaRegistro DEFAULT GETDATE()
    );

    INSERT dbo.Productos (Nombre, Descripcion, Precio, Stock)
    VALUES (N'Cuaderno A5', N'Cuadrícula de 80 hojas', 4.50, 35),
           (N'Bolígrafo negro', N'Punta fina de 0,5 mm', 1.25, 120),
           (N'Carpeta A4', N'Cartón reciclado con elástico', 3.80, 18),
           (N'Etiquetas adhesivas', N'Paquete de 100 unidades', 2.90, 52),
           (N'Cinta de embalaje', N'Rollo transparente de 50 metros', 5.60, 0);

    COMMIT TRANSACTION;
END;
GO
