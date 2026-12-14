DROP DATABASE IF EXISTS gestor_tareas;
CREATE DATABASE gestor_tareas;
USE gestor_tareas;


CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    rol VARCHAR(20) NOT NULL
);


CREATE TABLE proyectos (
    id_proyecto INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    id_usuario INT,

    FOREIGN KEY (id_usuario)
    REFERENCES usuarios(id_usuario)
);

CREATE TABLE tareas (
    id_tarea INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    descripcion TEXT,
    estado VARCHAR(30),
    prioridad VARCHAR(30),
    id_proyecto INT,
    id_usuario INT,

    FOREIGN KEY (id_proyecto)
    REFERENCES proyectos(id_proyecto),

    FOREIGN KEY (id_usuario)
    REFERENCES usuarios(id_usuario)
);

CREATE TABLE comentarios (
    id_comentario INT AUTO_INCREMENT PRIMARY KEY,
    comentario TEXT,
    id_tarea INT,
    id_usuario INT,

    FOREIGN KEY (id_tarea)
    REFERENCES tareas(id_tarea),

    FOREIGN KEY (id_usuario)
    REFERENCES usuarios(id_usuario)
);

INSERT INTO usuarios (nombre,email,password,rol) VALUES
('Admin','admin@test.com','1234','coordinador'),
('Juan','juan@test.com','1234','miembro'),
('Marta','marta@test.com','1234','miembro'),
('Pedro','pedro@test.com','1234','miembro'),
('Laura','laura@test.com','1234','miembro');

INSERT INTO proyectos (nombre,descripcion,id_usuario) VALUES
('Pagina Web','Desarrollo web corporativa',1),
('ERP','Sistema de gestion interna',1),
('Tienda Online','Comercio electronico',1);

INSERT INTO tareas (titulo,descripcion,estado,prioridad,id_proyecto,id_usuario) VALUES
('Login','Implementar login','Pendiente','Alta',1,2),
('Registro','Implementar registro','En progreso','Alta',1,3),
('CRUD Usuarios','Gestion usuarios','Pendiente','Media',2,4),
('CRUD Proyectos','Gestion proyectos','Completada','Alta',2,5),
('Comentarios','Sistema comentarios','Pendiente','Baja',3,2);

INSERT INTO comentarios (comentario,id_tarea,id_usuario) VALUES
('Trabajo iniciado',1,2),
('Pendiente de revisar',2,3),
('Funciona correctamente',3,4),
('Tarea terminada',4,5),
('Faltan pruebas',5,2);