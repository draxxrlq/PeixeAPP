-- Script para criar o banco, tabela de vendas e tabela de usuários

CREATE DATABASE IF NOT EXISTS peixes_parintins
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE peixes_parintins;

CREATE TABLE IF NOT EXISTS vendas_peixe (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cliente VARCHAR(120) NOT NULL,
  telefone VARCHAR(40),
  especie VARCHAR(60) NOT NULL,
  peso DECIMAL(10,2) NOT NULL,
  preco_kg DECIMAL(10,2) NOT NULL,
  desconto DECIMAL(10,2) NOT NULL DEFAULT 0,
  total_final DECIMAL(10,2) NOT NULL,
  data_venda DATE NOT NULL,
  pagamento VARCHAR(30) NOT NULL,
  observacoes TEXT,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(120) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
