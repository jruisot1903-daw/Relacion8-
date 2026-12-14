-- Datos de prueba para Relación 9. Ejecutar dentro de la base practica9.
-- Todos los usuarios de prueba usan la contraseña: Practica9!
-- ACLBD valida actualmente las contraseñas con SHA-1.

INSERT INTO acl_roles
    (nombre, perm1, perm2, perm3, perm4, perm5, perm6, perm7, perm8, perm9, perm10)
VALUES
    ('administrador', 1, 1, 1, 0, 0, 0, 0, 0, 0, 0),
    ('consulta',      0, 1, 0, 0, 0, 0, 0, 0, 0, 0),
    ('editor',        0, 1, 1, 0, 0, 0, 0, 0, 0, 0),
    ('sin_acceso',    0, 0, 0, 0, 0, 0, 0, 0, 0, 0)
ON DUPLICATE KEY UPDATE
    perm1=VALUES(perm1), perm2=VALUES(perm2), perm3=VALUES(perm3),
    perm4=VALUES(perm4), perm5=VALUES(perm5), perm6=VALUES(perm6),
    perm7=VALUES(perm7), perm8=VALUES(perm8), perm9=VALUES(perm9),
    perm10=VALUES(perm10);

-- Datos personales de práctica. Los Nick coinciden exactamente con los de ACL.
INSERT INTO usuarios
    (nick, nombre, nif, direccion, poblacion, provincia, cp, fecha_nacimiento, borrado, foto)
VALUES
    ('admin_demo',    'Administradora de prueba', '11111111A', 'Calle Mayor 1',        'Madrid',   'Madrid',    '28001', '1990-01-15', 0, 'SinFoto.png'),
    ('editor_demo',   'Editor de prueba',         '22222222B', 'Avenida del Parque 2', 'Sevilla',  'Sevilla',   '41001', '1995-05-20', 0, 'SinFoto.png'),
    ('consulta_demo', 'Consulta de prueba',       '33333333C', 'Calle del Sol 3',      'Valencia', 'Valencia',  '46001', '1988-09-10', 0, 'SinFoto.png'),
    ('consulta2',     'Otra cuenta de consulta',  '44444444D', 'Plaza Nueva 4',        'Bilbao',   'Bizkaia',   '48001', '2000-12-01', 0, 'SinFoto.png'),
    ('sinpermiso',    'Usuario sin permisos',     '55555555E', 'Calle Norte 5',       'Zaragoza', 'Zaragoza',  '50001', '1999-03-08', 0, 'SinFoto.png'),
    ('borrado_demo',  'Cuenta borrada de prueba', '66666666F', 'Calle Antigua 6',     'Málaga',   'Málaga',    '29001', '1980-07-07', 1, 'SinFoto.png')
ON DUPLICATE KEY UPDATE
    nombre=VALUES(nombre), nif=VALUES(nif), direccion=VALUES(direccion),
    poblacion=VALUES(poblacion), provincia=VALUES(provincia), cp=VALUES(cp),
    fecha_nacimiento=VALUES(fecha_nacimiento), borrado=VALUES(borrado), foto=VALUES(foto);

-- Contraseña de todas las cuentas: Practica9! (SHA-1: 05a1eec678eb016154db70063a2e7ad47fee3b67)
-- El usuario borrado de prueba también queda bloqueado en ACL.
INSERT INTO acl_usuarios (nick, nombre, contrasenia, cod_acl_role, borrado)
VALUES
    ('admin_demo',    'Administradora de prueba', '05a1eec678eb016154db70063a2e7ad47fee3b67', (SELECT cod_acl_role FROM acl_roles WHERE nombre='administrador'), 0),
    ('editor_demo',   'Editor de prueba',         '05a1eec678eb016154db70063a2e7ad47fee3b67', (SELECT cod_acl_role FROM acl_roles WHERE nombre='editor'),        0),
    ('consulta_demo', 'Consulta de prueba',       '05a1eec678eb016154db70063a2e7ad47fee3b67', (SELECT cod_acl_role FROM acl_roles WHERE nombre='consulta'),      0),
    ('consulta2',     'Otra cuenta de consulta',  '05a1eec678eb016154db70063a2e7ad47fee3b67', (SELECT cod_acl_role FROM acl_roles WHERE nombre='consulta'),      0),
    ('sinpermiso',    'Usuario sin permisos',     '05a1eec678eb016154db70063a2e7ad47fee3b67', (SELECT cod_acl_role FROM acl_roles WHERE nombre='sin_acceso'),    0),
    ('borrado_demo',  'Cuenta borrada de prueba', '05a1eec678eb016154db70063a2e7ad47fee3b67', (SELECT cod_acl_role FROM acl_roles WHERE nombre='consulta'),      1)
ON DUPLICATE KEY UPDATE
    nombre=VALUES(nombre), contrasenia=VALUES(contrasenia),
    cod_acl_role=VALUES(cod_acl_role), borrado=VALUES(borrado);
