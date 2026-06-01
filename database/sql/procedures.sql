DROP PROCEDURE IF EXISTS sp_historial_libro_por_isbn;
DROP PROCEDURE IF EXISTS sp_historial_usuario_por_matricula;

DELIMITER $$

CREATE PROCEDURE sp_historial_libro_por_isbn(IN p_isbn VARCHAR(50))
BEGIN
    SELECT 
        l.libro_id,
        l.titulo,
        l.autor,
        l.editora,
        l.genero,
        l.isbn,
        u.usuario_id,
        u.nombre,
        u.apellidos,
        u.email,
        u.matricula,
        COUNT(p.historial_id) AS veces_prestado
    FROM prestamos p
    INNER JOIN libros l ON l.libro_id = p.libro_id
    INNER JOIN usuario_bibliotecas u ON u.usuario_id = p.usuario_id
    WHERE l.isbn COLLATE utf8mb4_unicode_ci = p_isbn COLLATE utf8mb4_unicode_ci
    GROUP BY 
        l.libro_id,
        l.titulo,
        l.autor,
        l.editora,
        l.genero,
        l.isbn,
        u.usuario_id,
        u.nombre,
        u.apellidos,
        u.email,
        u.matricula
    ORDER BY veces_prestado DESC, u.nombre ASC;
END $$

CREATE PROCEDURE sp_historial_usuario_por_matricula(IN p_matricula VARCHAR(50))
BEGIN
    SELECT 
        u.usuario_id,
        u.nombre,
        u.apellidos,
        u.email,
        u.genero,
        u.matricula,
        l.libro_id,
        l.titulo,
        l.autor,
        l.editora,
        l.genero AS genero_libro,
        l.isbn,
        p.prestamo,
        p.devolucion
    FROM prestamos p
    INNER JOIN usuario_bibliotecas u ON u.usuario_id = p.usuario_id
    INNER JOIN libros l ON l.libro_id = p.libro_id
    WHERE u.matricula COLLATE utf8mb4_unicode_ci = p_matricula COLLATE utf8mb4_unicode_ci
    ORDER BY p.prestamo DESC, l.titulo ASC;
END $$

DELIMITER ;