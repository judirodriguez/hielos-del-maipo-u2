-- Esquema de la tabla solicitud_pedidos
-- Motor: SQLite 

CREATE TABLE solicitud_pedidos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre VARCHAR(120) NOT NULL,
    contacto VARCHAR(120) NOT NULL,
    formato VARCHAR(60) NOT NULL,
    cantidad INTEGER NOT NULL CHECK (cantidad >= 1),
    sector VARCHAR(80) NOT NULL,
    estado VARCHAR(20) NOT NULL DEFAULT 'pendiente'
        CHECK (estado IN ('pendiente', 'confirmada', 'cancelada')),
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);