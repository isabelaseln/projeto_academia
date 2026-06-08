-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Tempo de geração: 08/06/2026 às 02:30
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `academia`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `aluno_treinos`
--

CREATE TABLE `aluno_treinos` (
  `aluno_id` int(11) NOT NULL,
  `treino_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `aluno_treinos`
--

INSERT INTO `aluno_treinos` (`aluno_id`, `treino_id`) VALUES
(3, 16),
(4, 13),
(12, 13),
(12, 14),
(12, 15),
(12, 16);

-- --------------------------------------------------------

--
-- Estrutura para tabela `exercicios`
--

CREATE TABLE `exercicios` (
  `id` int(11) NOT NULL,
  `nome` varchar(35) DEFAULT NULL,
  `descricao` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `exercicios`
--

INSERT INTO `exercicios` (`id`, `nome`, `descricao`) VALUES
(1, 'Supino Reto', 'Exercício para peito'),
(2, 'Agachamento', 'Exercício para pernas'),
(3, 'Puxada Frontal', 'Exercício para costas'),
(4, 'Rosca Direta', 'Exercício para bíceps'),
(5, 'Tríceps Pulley', 'Exercício para tríceps'),
(6, 'Leg Press', 'Treino de Perna'),
(7, 'Extensora', 'Treino de Perna'),
(8, 'Mesa Flexora', 'Treino de Perna'),
(9, 'Abdominal Reto', 'Treino de Abdômen'),
(10, 'Prancha', 'Treino de Abdômen'),
(11, 'Corda', 'Treino de Cardio'),
(12, 'Corrida Esteira', 'Treino de Cardio'),
(17, 'Escada', 'Treino de Resistência'),
(19, 'Burpees', 'Treino de Treino de Resistência'),
(20, 'Flexão', 'Braço');

-- --------------------------------------------------------

--
-- Estrutura para tabela `treinos`
--

CREATE TABLE `treinos` (
  `id` int(11) NOT NULL,
  `dia_semana` varchar(255) DEFAULT NULL,
  `descricao` text DEFAULT NULL,
  `professor_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `treinos`
--

INSERT INTO `treinos` (`id`, `dia_semana`, `descricao`, `professor_id`) VALUES
(13, 'Segunda-Feira', 'Treino de Superiores', 10),
(14, 'Terça-Feira', 'Treino de Abdômen', 10),
(15, 'Quarta-Feira', 'Treino de Resistência', 10),
(16, 'Quinta-Feira', 'Treino de Inferiores', 10),
(19, 'Sexta-Feira', 'Treino de Braço', 10);

-- --------------------------------------------------------

--
-- Estrutura para tabela `treino_exercicios`
--

CREATE TABLE `treino_exercicios` (
  `treino_id` int(11) NOT NULL,
  `exercicio_id` int(11) NOT NULL,
  `series` int(11) DEFAULT NULL,
  `repeticoes` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `treino_exercicios`
--

INSERT INTO `treino_exercicios` (`treino_id`, `exercicio_id`, `series`, `repeticoes`) VALUES
(13, 1, 4, 10),
(13, 3, 3, 20),
(13, 20, 3, 10),
(14, 9, 4, 30),
(14, 10, 3, 15),
(15, 12, 5, 10),
(15, 17, 2, 30),
(15, 19, 3, 20),
(16, 2, 5, 12),
(16, 7, 3, 15),
(19, 5, 2, 15);

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `senha` varchar(255) DEFAULT NULL,
  `tipo` enum('admin','aluno') NOT NULL DEFAULT 'aluno'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `tipo`) VALUES
(1, 'Maria', 'maria@gmail.com', '$2y$10$NewWCzmMVLKk6jjZubbuVOLL2FK5VdB77.vMeUWnWboEJj7wRuKZS', 'aluno'),
(2, 'Ricardo', 'ricardo@gmail.com', '$2y$10$5hKJMZdRfPfV48kOmSxU2OesZ3jwaCg0eI/kzeVCMlAbTFxzhjBD6', 'aluno'),
(3, 'Gabriela Nascimento', 'gabriela@007', '$2y$10$DbppEHhcwMiJIFqZtv5UNOG9DoSBEKSmsj4IZi586LmB9SYdCwPZy', 'aluno'),
(4, 'Isabela', 'isabela@gmail.com', '$2y$10$KHCSJzkawk5crS3zFxeHfeGWwwLjJdmI6FK/ADktLRI1VZAIGv5jy', 'aluno'),
(9, 'Gabriela Nascimento', 'gabriela2@007', '$2y$10$5rG9QVRefV7LuJWN2HwlpeK9DmcRA07z8Gbh.idXHiG0hfhv9y7E.', 'aluno'),
(10, 'João', 'joao@gmail.com', '$2y$10$MUeQV2N26xrmhJ5S0RJLEeku6sbfDpydasInUh7na7mw/1uqdw.ma', 'admin'),
(11, 'bianca', 'bianca@123', '$2y$10$qNqmIvE9yM06YIFQiloXWeccj7dypru/fxFweR7rfYg9MSbk/ItMy', 'aluno'),
(12, 'Valentina', 'valentina@gmail.com', '$2y$10$4GAvMWFiCt5ILtc9qTdSfODuiWTQr0dhN1KQmUvEnEts76H0UugaK', 'aluno'),
(13, 'Mateus', 'mateus@gmail.com', '$2y$10$12gaoNrhdPnwcIl5vfWZdOE1Rs8.FNjpwlJDrWjjdhS6R.JO4mwYC', 'aluno');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `aluno_treinos`
--
ALTER TABLE `aluno_treinos`
  ADD PRIMARY KEY (`aluno_id`,`treino_id`),
  ADD KEY `aluno_treinos_ibfk_1` (`treino_id`);

--
-- Índices de tabela `exercicios`
--
ALTER TABLE `exercicios`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `treinos`
--
ALTER TABLE `treinos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `professor_id` (`professor_id`);

--
-- Índices de tabela `treino_exercicios`
--
ALTER TABLE `treino_exercicios`
  ADD PRIMARY KEY (`treino_id`,`exercicio_id`),
  ADD KEY `exercicio_id` (`exercicio_id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `exercicios`
--
ALTER TABLE `exercicios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de tabela `treinos`
--
ALTER TABLE `treinos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `aluno_treinos`
--
ALTER TABLE `aluno_treinos`
  ADD CONSTRAINT `aluno_treinos_ibfk_1` FOREIGN KEY (`treino_id`) REFERENCES `treinos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `aluno_treinos_ibfk_2` FOREIGN KEY (`treino_id`) REFERENCES `treinos` (`id`);

--
-- Restrições para tabelas `treinos`
--
ALTER TABLE `treinos`
  ADD CONSTRAINT `treinos_ibfk_1` FOREIGN KEY (`professor_id`) REFERENCES `usuarios` (`id`);

--
-- Restrições para tabelas `treino_exercicios`
--
ALTER TABLE `treino_exercicios`
  ADD CONSTRAINT `treino_exercicios_ibfk_1` FOREIGN KEY (`treino_id`) REFERENCES `treinos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `treino_exercicios_ibfk_2` FOREIGN KEY (`exercicio_id`) REFERENCES `exercicios` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
