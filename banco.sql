SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS hamburgueria
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_general_ci;

USE hamburgueria;

DROP TABLE IF EXISTS itens_adicionais;
DROP TABLE IF EXISTS itens_pedido;
DROP TABLE IF EXISTS sabores;
DROP TABLE IF EXISTS pedidos;
DROP TABLE IF EXISTS clientes;
DROP TABLE IF EXISTS produtos;
DROP TABLE IF EXISTS usuarios;

CREATE TABLE clientes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  telefone VARCHAR(20) NOT NULL UNIQUE,
  endereco VARCHAR(200) NOT NULL,
  criado_em DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE produtos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  codigo VARCHAR(30) NOT NULL UNIQUE,
  nome VARCHAR(100) NOT NULL,
  categoria VARCHAR(30) NOT NULL,
  descricao_curta VARCHAR(200) NOT NULL,
  descricao TEXT NOT NULL,
  preco DECIMAL(8,2) NOT NULL,
  imagem VARCHAR(100)
);

CREATE TABLE pedidos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cliente_id INT NOT NULL,
  nome VARCHAR(100) NOT NULL,
  telefone VARCHAR(20) NOT NULL,
  tipo_entrega VARCHAR(20) NOT NULL,
  endereco VARCHAR(200) NOT NULL DEFAULT '',
  complemento VARCHAR(100),
  forma_pagamento VARCHAR(30) NOT NULL,
  troco_para DECIMAL(8,2),
  taxa_entrega DECIMAL(8,2) NOT NULL DEFAULT 0,
  observacoes TEXT,
  total DECIMAL(8,2) NOT NULL,
  status VARCHAR(30) NOT NULL DEFAULT 'Recebido',
  criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (cliente_id) REFERENCES clientes(id)
);

CREATE TABLE itens_pedido (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pedido_id INT NOT NULL,
  produto_id INT NOT NULL,
  quantidade INT NOT NULL,
  preco_unitario DECIMAL(8,2) NOT NULL,
  sabor VARCHAR(50),
  FOREIGN KEY (pedido_id) REFERENCES pedidos(id),
  FOREIGN KEY (produto_id) REFERENCES produtos(id)
);

CREATE TABLE itens_adicionais (
  id INT AUTO_INCREMENT PRIMARY KEY,
  item_id INT NOT NULL,
  produto_id INT NOT NULL,
  preco_unitario DECIMAL(8,2) NOT NULL,
  FOREIGN KEY (item_id) REFERENCES itens_pedido(id),
  FOREIGN KEY (produto_id) REFERENCES produtos(id)
);

CREATE TABLE sabores (
  id INT AUTO_INCREMENT PRIMARY KEY,
  produto_id INT NOT NULL,
  nome VARCHAR(50) NOT NULL,
  FOREIGN KEY (produto_id) REFERENCES produtos(id)
);

INSERT INTO produtos (codigo, nome, categoria, descricao_curta, descricao, preco, imagem) VALUES
('classico', 'Vespa Clássico', 'lanche',
 'Pão brioche, blend 150 g, cheddar, alface e molho da casa.',
 'O clássico da casa. Pão brioche selado na manteiga, blend bovino de 150 g grelhado na brasa, cheddar derretido, alface americana fresquinha e o nosso molho especial, levemente defumado.',
 28.00, 'classico.jpg'),
('bacon', 'Ferrão Bacon', 'lanche',
 'Blend 150 g, cheddar, bacon crocante e cebola caramelizada.',
 'Para quem ama bacon. Blend bovino de 150 g, cheddar cremoso, fatias generosas de bacon crocante e cebola caramelizada no ponto, tudo no pão brioche.',
 32.00, 'bacon.jpg'),
('duplo', 'Colmeia Dupla', 'lanche',
 'Dois blends de 150 g, queijo em dobro e picles.',
 'Fome de vespa? Dois blends de 150 g, queijo cheddar em dobro e picles no pão brioche. São 300 g de carne para matar a fome de verdade.',
 38.00, 'duplo.jpg'),
('frango', 'Vespa Crocante', 'lanche',
 'Filé de frango empanado crocante com maionese de ervas.',
 'Filé de frango empanado na hora, sequinho e crocante por fora e suculento por dentro, com maionese de ervas da casa no pão brioche.',
 26.00, 'frango.jpg'),
('veggie', 'Vespa Verde', 'lanche',
 'Hambúrguer de grão-de-bico, tomate, alface e molho da casa.',
 'Opção sem carne e cheia de sabor. Hambúrguer artesanal de grão-de-bico temperado, tomate, alface e molho da casa no pão brioche.',
 27.00, 'veggie.jpg'),
('batata', 'Batata frita', 'acompanhamento',
 'Porção individual, crocante, com sal e páprica.',
 'Porção individual de batatas cortadas na casa, fritas até ficarem douradas e crocantes, finalizadas com sal e páprica.',
 12.00, 'batata.jpg'),
('refri', 'Refrigerante lata', 'bebida',
 '350 ml. Cola, guaraná ou laranja.',
 'Lata de 350 ml bem gelada. Escolha o sabor: cola, guaraná ou laranja.',
 7.00, 'refri.jpg'),
('suco', 'Suco natural', 'bebida',
 '500 ml. Laranja, limão ou maracujá.',
 'Copo de 500 ml feito na hora com fruta de verdade. Escolha o sabor: laranja, limão ou maracujá.',
 9.00, 'suco.jpg'),
('agua', 'Água mineral', 'bebida',
 '500 ml, com ou sem gás.',
 'Garrafa de 500 ml. Escolha com ou sem gás.',
 4.00, 'agua.jpg'),
('brownie', 'Brownie com sorvete', 'sobremesa',
 'Brownie de chocolate quentinho com uma bola de creme.',
 'Brownie de chocolate meio amargo servido quentinho, com uma bola de sorvete de creme e calda de chocolate por cima.',
 15.00, 'brownie.jpg'),
('milkshake', 'Milkshake', 'sobremesa',
 '400 ml. Morango, chocolate ou baunilha.',
 'Copo de 400 ml, cremoso, com chantilly e calda. Escolha o sabor: morango, chocolate ou baunilha.',
 16.00, 'milkshake.jpg'),
('bacon_extra', 'Bacon extra', 'adicional',
 'Porção extra de bacon crocante.',
 'Porção extra de bacon crocante para colocar no seu lanche.',
 5.00, NULL),
('queijo_extra', 'Queijo extra', 'adicional',
 'Fatia extra de cheddar.',
 'Fatia extra de cheddar derretido.',
 4.00, NULL),
('ovo', 'Ovo', 'adicional',
 'Ovo frito na chapa.',
 'Ovo frito na chapa, com a gema mole.',
 3.00, NULL);

CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL,
  criado_em DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO usuarios (nome, email, senha) VALUES
('Administrador', 'admin@kidvespa.com', '$2y$10$LwZMWkJY6XPvMNhG1vyzweyaHe9EmsqcCp6bvBElMqvuOlKpe/qSu');

INSERT INTO sabores (produto_id, nome)
SELECT id, 'Cola' FROM produtos WHERE codigo = 'refri' UNION ALL
SELECT id, 'Guaraná' FROM produtos WHERE codigo = 'refri' UNION ALL
SELECT id, 'Laranja' FROM produtos WHERE codigo = 'refri' UNION ALL
SELECT id, 'Laranja' FROM produtos WHERE codigo = 'suco' UNION ALL
SELECT id, 'Limão' FROM produtos WHERE codigo = 'suco' UNION ALL
SELECT id, 'Maracujá' FROM produtos WHERE codigo = 'suco' UNION ALL
SELECT id, 'Sem gás' FROM produtos WHERE codigo = 'agua' UNION ALL
SELECT id, 'Com gás' FROM produtos WHERE codigo = 'agua' UNION ALL
SELECT id, 'Morango' FROM produtos WHERE codigo = 'milkshake' UNION ALL
SELECT id, 'Chocolate' FROM produtos WHERE codigo = 'milkshake' UNION ALL
SELECT id, 'Baunilha' FROM produtos WHERE codigo = 'milkshake';
