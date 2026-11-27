DROP DATABASE IF EXISTS filmbox_db;
CREATE DATABASE filmbox_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE filmbox_db;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'espectador') NOT NULL DEFAULT 'espectador',
    fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE generos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(60) NOT NULL UNIQUE
);

CREATE TABLE peliculas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_genero INT NOT NULL,
    titulo VARCHAR(150) NOT NULL,
    director VARCHAR(100) NOT NULL,
    duracion_min INT NOT NULL,
    fecha_estreno DATE NOT NULL,
    sinopsis TEXT NOT NULL,
    FOREIGN KEY (id_genero) REFERENCES generos(id) ON DELETE RESTRICT
);

CREATE TABLE listas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    nombre_lista VARCHAR(100) NOT NULL,
    descripcion TEXT,
    es_publica TINYINT(1) NOT NULL DEFAULT 1,
    fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id) ON DELETE CASCADE
);

CREATE TABLE lista_peliculas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_lista INT NOT NULL,
    id_pelicula INT NOT NULL,
    fecha_anadida DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_lista_pelicula (id_lista, id_pelicula),
    FOREIGN KEY (id_lista) REFERENCES listas(id) ON DELETE CASCADE,
    FOREIGN KEY (id_pelicula) REFERENCES peliculas(id) ON DELETE RESTRICT
);

CREATE TABLE criticas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_pelicula INT NOT NULL,
    puntuacion DECIMAL(3,1) NOT NULL,
    comentario TEXT NOT NULL,
    fecha_critica DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_usuario_pelicula (id_usuario, id_pelicula),
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (id_pelicula) REFERENCES peliculas(id) ON DELETE RESTRICT
);

-- Contrasena de ejemplo para ambos: 123456
INSERT INTO usuarios (nombre, email, password, rol) VALUES
('Admin FilmBox', 'admin@filmbox.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Ana Espectadora', 'ana@filmbox.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'espectador');

INSERT INTO generos (nombre) VALUES
('Ciencia Ficcion'),
('Drama'),
('Thriller');

INSERT INTO peliculas (id_genero, titulo, director, duracion_min, fecha_estreno, sinopsis) VALUES
(1, 'Interestelar', 'Christopher Nolan', 169, '2014-11-07', 'Un grupo de exploradores viaja a traves de un agujero de gusano en el espacio.'),
(2, 'La Sociedad de la Nieve', 'J. A. Bayona', 144, '2023-12-15', 'Supervivientes de un accidente aereo en los Andes luchan por seguir vivos.'),
(3, 'Parasitos', 'Bong Joon-ho', 132, '2019-10-25', 'Una familia pobre se infiltra en la casa de una familia adinerada.');

INSERT INTO listas (id_usuario, nombre_lista, descripcion, es_publica) VALUES
(2, 'Favoritas para el finde', 'Peliculas muy recomendables para ver tranquilos.', 1),
(1, 'Imprescindibles del catalogo', 'Seleccion destacada del administrador.', 1);

INSERT INTO lista_peliculas (id_lista, id_pelicula) VALUES
(1, 1),
(1, 2),
(2, 3);

INSERT INTO criticas (id_usuario, id_pelicula, puntuacion, comentario) VALUES
(2, 1, 9.5, 'Increible banda sonora y mucha emocion.'),
(2, 2, 9.0, 'Muy dura y bien rodada.');