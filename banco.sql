CREATE DATABASE IF NOT EXISTS cardapio_restaurante
    CHARACTER SET utf8
    COLLATE utf8_general_ci;

USE cardapio_restaurante;

CREATE TABLE IF NOT EXISTS pratos (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nome        VARCHAR(100) NOT NULL,
    descricao   VARCHAR(255),
    categoria   VARCHAR(50),
    preco       DECIMAL(8,2) NOT NULL,
    disponivel  TINYINT(1) DEFAULT 1,
    criado_em   DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO pratos (nome, descricao, categoria, preco, disponivel) VALUES
('Frango Grelhado',     'Frango grelhado com legumes e arroz',        'Pratos Principais', 32.90, 1),
('Picanha na Brasa',    'Picanha com farofa, arroz e vinagrete',       'Pratos Principais', 59.90, 1),
('Salada Caesar',       'Alface, croutons, parmesão e molho caesar',  'Entradas',          18.90, 1),
('Bruschetta',          'Pão torrado com tomate, manjericão e azeite', 'Entradas',          14.90, 1),
('Suco de Laranja',     'Suco natural 400ml',                         'Bebidas',            9.90, 1),
('Refrigerante',        'Lata 350ml',                                 'Bebidas',            6.90, 1),
('Pudim de Leite',      'Pudim caseiro com calda de caramelo',        'Sobremesas',        12.90, 1),
('Petit Gateau',        'Bolinho quente com sorvete de baunilha',     'Sobremesas',        19.90, 1),
('Massa ao Molho Rosê', 'Penne com molho rosê e frango desfiado',     'Pratos Principais', 38.90, 0);
