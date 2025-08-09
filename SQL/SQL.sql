CREATE DATABASE `prueba` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

-- 1. Bodegas
CREATE TABLE tbl_bodega (
    bodegaid INT AUTO_INCREMENT PRIMARY KEY,
    bodega VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- 2. Monedas
CREATE TABLE tbl_moneda (
    monedaid INT AUTO_INCREMENT PRIMARY KEY,
    moneda VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

-- 3. Materiales
CREATE TABLE tbl_material (
    materialid INT AUTO_INCREMENT PRIMARY KEY,
    material VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

-- 4. Sucursales
CREATE TABLE tbl_sucursal (
    sucursalid INT AUTO_INCREMENT PRIMARY KEY,
    bodegaid INT NOT NULL,
    sucursal VARCHAR(100) NOT NULL,
    FOREIGN KEY (bodegaid) REFERENCES tbl_bodega(bodegaid) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 5. Productos
CREATE TABLE tbl_producto (
    productoid INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(15) NOT NULL UNIQUE,
    producto VARCHAR(50) NOT NULL,
    bodegaid INT NOT NULL,
    sucursalid INT NOT NULL,
    monedaid INT NOT NULL,
    precio DECIMAL(10,2) NOT NULL CHECK (precio >= 0),
    descripcion TEXT NOT NULL,
    FOREIGN KEY (bodegaid) REFERENCES tbl_bodega(bodegaid),
    FOREIGN KEY (sucursalid) REFERENCES tbl_sucursal(sucursalid),
    FOREIGN KEY (monedaid) REFERENCES tbl_moneda(monedaid),
    CHECK (CHAR_LENGTH(descripcion) BETWEEN 10 AND 1000)
) ENGINE=InnoDB;

-- 6. Producto - Material (relación muchos a muchos)
CREATE TABLE tbl_producto_material (
    productoid INT NOT NULL,
    materialid INT NOT NULL,
    PRIMARY KEY (productoid, materialid),
    FOREIGN KEY (productoid) REFERENCES tbl_producto(productoid) ON DELETE CASCADE,
    FOREIGN KEY (materialid) REFERENCES tbl_material(materialid) ON DELETE CASCADE
) ENGINE=InnoDB;


INSERT INTO tbl_material (material) VALUES('Plástico');
INSERT INTO tbl_material (material) VALUES('Metal');
INSERT INTO tbl_material (material) VALUES('Madera');
INSERT INTO tbl_material (material) VALUES('Vidrio');
INSERT INTO tbl_material (material) VALUES('Textil');

INSERT INTO tbl_bodega (bodega) VALUES('Bodega 1');
INSERT INTO tbl_bodega (bodega) VALUES('Bodega 2');
INSERT INTO tbl_bodega (bodega) VALUES('Bodega 3');

INSERT INTO tbl_moneda (moneda) VALUES('DOLAR');
INSERT INTO tbl_moneda (moneda) VALUES('EURO');

INSERT INTO tbl_sucursal (bodegaid, sucursal) VALUES(1, 'Sucursal 1');
INSERT INTO tbl_sucursal (bodegaid, sucursal) VALUES(1, 'Sucursal 2');
INSERT INTO tbl_sucursal (bodegaid, sucursal) VALUES(1, 'Sucursal 3');
INSERT INTO tbl_sucursal (bodegaid, sucursal) VALUES(2, 'Sucursal 4');
INSERT INTO tbl_sucursal (bodegaid, sucursal) VALUES(2, 'Sucursal 5');
INSERT INTO tbl_sucursal (bodegaid, sucursal) VALUES(3, 'Sucursal 6');