CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    birth_date DATE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'A'
);

CREATE TABLE clients (
    id SERIAL PRIMARY KEY,
    fantasy_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    cpf_cnpj VARCHAR(20),       
    phone VARCHAR(20),
    status VARCHAR(50) NOT NULL DEFAULT 'A'
);

CREATE TABLE access_profile (
    id SERIAL PRIMARY KEY,
    type VARCHAR(255) NOT NULL
);

CREATE TABLE users_access_profile (
    id SERIAL PRIMARY KEY,
    id_user_fk INTEGER NOT NULL,
    id_access_profile_fk INTEGER NOT NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'A',
    FOREIGN KEY (id_user_fk) REFERENCES users(id),
    FOREIGN KEY (id_access_profile_fk) REFERENCES access_profile(id)
);

INSERT INTO users (name, birth_date, email, password, status) VALUES (
    'Admin',
    '1994-01-01',
    'admin@email.com',
    '$2y$10$KX.i8z712znv/BEXtFkyaOeP3YxjORy0OVsCHc3R/ZYGElsurYREO', -- senha: 123456   
    'A' 
), 
(
    'Editor',
    '2004-01-01',
    'editor@email.com',
    '$2y$10$KX.i8z712znv/BEXtFkyaOeP3YxjORy0OVsCHc3R/ZYGElsurYREO', -- senha: 123456
    'A'
);

INSERT INTO clients (fantasy_name, email, cpf_cnpj, phone, status) VALUES (
    'Casa da Ração',
    'cliente@email.com',
    '12.345.678/0001-90',
    '(11) 98765-4321',
    'A'
);

INSERT INTO access_profile (id, type) VALUES 
(1, 'admin'),
(2, 'editor');

COMMENT ON COLUMN access_profile.type IS 'Admin - Acesso total, Editor - Acesso limitado';

INSERT INTO users_access_profile (id_user_fk, id_access_profile_fk) VALUES 
(1, 1),
(2, 2);