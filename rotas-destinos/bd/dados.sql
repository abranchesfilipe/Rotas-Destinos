INSERT INTO destinos (titulo, subtitulo, duracao, preco, descricao) VALUES (
    'Açores - São Miguel',
    'Portugal · Natureza e Lagoas Vulcânicas',
    '5 Dias / 4 Noites',
    899,
    'Descubra a ilha verde, entre lagoas vulcânicas, águas termais nas Furnas, paisagens deslumbrantes e experiências autênticas.'
);

-- A palavra-passe encriptada abaixo corresponde a: password
INSERT INTO utilizadores (nome, email, password, tipo) VALUES
('Filipe Abranches', 'cliente@rotas.pt', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cliente'),
('Administrador', 'admin@rotas.pt', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

INSERT INTO reservas (utilizador_id, destino_id, nome_cliente, email_cliente, telefone, data_partida, num_pessoas, preco_total, observacoes, estado) VALUES (
    1,
    1,
    'Filipe Abranches',
    'cliente@rotas.pt',
    '912345678',
    '2027-06-15',
    2,
    1798,
    'Preferência por quarto com vista mar.',
    'Pendente'
);