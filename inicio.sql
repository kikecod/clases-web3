CREATE TABLE estudiante (
    registro_universitario int PRIMARY KEY,
    ci int,
    nombre varchar(50),
    apellido varchar(50),
    telefono int,
    direccion text,
    carrera varchar(50)
)

INSERT INTO estudiante (registro_universitario, ci, nombre, apellido, telefono, direccion, carrera) VALUES 
(1845678, 10900346, 'Enrique', 'Fernandez', 61129360, 'Calle 18 Calacoto', 'Informatica' )

INSERT INTO estudiante (registro_universitario, ci, nombre, apellido, telefono, direccion, carrera) VALUES 
(1845679, 10900347, 'Maria', 'Gomez', 61129361, 'Calle 19 Calacoto', 'Informatica' )


SELECT *
FROM estudiante

UPDATE estudiante
SET telefono = 71545789
WHERE registro_universitario = 1845678

DELETE FROM estudiante
WHERE registro_universitario = 1845678