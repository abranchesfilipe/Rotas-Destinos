DROP TABLE IF EXISTS reservas;
DROP TABLE IF EXISTS destinos;
DROP TABLE IF EXISTS utilizadores;

CREATE TABLE utilizadores (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL,
    tipo TEXT NOT NULL DEFAULT 'cliente' -- 'cliente' ou 'admin'
);

CREATE TABLE destinos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    titulo TEXT NOT NULL,
    subtitulo TEXT NOT NULL,
    duracao TEXT NOT NULL,
    preco REAL NOT NULL,
    descricao TEXT NOT NULL
);

CREATE TABLE reservas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    utilizador_id INTEGER NOT NULL,
    destino_id INTEGER NOT NULL,
    nome_cliente TEXT NOT NULL,
    email_cliente TEXT NOT NULL,
    telefone TEXT NOT NULL,
    data_partida TEXT NOT NULL,
    num_pessoas INTEGER NOT NULL,
    preco_total REAL NOT NULL,
    observacoes TEXT,
    estado TEXT NOT NULL DEFAULT 'Pendente',
    FOREIGN KEY (utilizador_id) REFERENCES utilizadores(id),
    FOREIGN KEY (destino_id) REFERENCES destinos(id)
);