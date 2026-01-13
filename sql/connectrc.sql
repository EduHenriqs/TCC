-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 03/12/2025 às 21:16
-- Versão do servidor: 10.4.28-MariaDB
-- Versão do PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `connectrc`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `ano_rotario`
--

CREATE TABLE `ano_rotario` (
  `id` int(11) NOT NULL,
  `ano` varchar(250) NOT NULL,
  `lema` varchar(250) NOT NULL,
  `valor_mensalidade` decimal(11,0) NOT NULL,
  `calendario_ano` varchar(250) DEFAULT NULL,
  `ativo` enum('s','n') NOT NULL DEFAULT 'n',
  `ativo_flag` tinyint(4) GENERATED ALWAYS AS (case when `ativo` = 's' then 1 end) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `ano_rotario`
--

INSERT INTO `ano_rotario` (`id`, `ano`, `lema`, `valor_mensalidade`, `calendario_ano`, `ativo`) VALUES
(1, 'Ano Rotário 2025-26', 'Unidos para fazer o bem', 35, '12e0d9a3d0205e01af63d07a69ec2d62c9571a4bbc6035e1331248ec2477450c@group.calendar.google.com', 's');

-- --------------------------------------------------------

--
-- Estrutura para tabela `cargo`
--

CREATE TABLE `cargo` (
  `id` int(11) NOT NULL,
  `cargo` varchar(250) NOT NULL,
  `ativo` enum('s','n') NOT NULL DEFAULT 's',
  `multiusuario` enum('s','n') NOT NULL DEFAULT 'n'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `cargo`
--

INSERT INTO `cargo` (`id`, `cargo`, `ativo`, `multiusuario`) VALUES
(1, 'Presidente', 's', 'n'),
(2, 'Orientador', 's', 's');

-- --------------------------------------------------------

--
-- Estrutura para tabela `cargo_pessoa`
--

CREATE TABLE `cargo_pessoa` (
  `id` int(11) NOT NULL,
  `id_pessoa` int(11) NOT NULL,
  `id_cargo` int(11) NOT NULL,
  `ativo` enum('s','n') NOT NULL DEFAULT 'n'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `cargo_pessoa`
--

INSERT INTO `cargo_pessoa` (`id`, `id_pessoa`, `id_cargo`, `ativo`) VALUES
(1, 1, 1, 's'),
(2, 2, 2, 's');

-- --------------------------------------------------------

--
-- Estrutura para tabela `datas_comemorativas`
--

CREATE TABLE `datas_comemorativas` (
  `id` int(11) NOT NULL,
  `data` date NOT NULL,
  `descricao` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `datas_comemorativas`
--

INSERT INTO `datas_comemorativas` (`id`, `data`, `descricao`) VALUES
(1, '2025-07-01', 'Início do Ano Rotário'),
(2, '2025-07-02', 'Dia do Hospital'),
(3, '2025-07-03', 'Dia Internacional das Cooperativas'),
(4, '2025-07-04', 'Independência dos Estados Unidos'),
(5, '2025-07-05', 'Dia da Fundação do Exército da Salvação'),
(6, '2025-07-06', 'Dia da Criação do IBGE'),
(7, '2025-07-07', 'Dia Mundial do Chocolate'),
(8, '2025-07-08', 'Dia do Panificador'),
(9, '2025-07-09', 'Dia da Revolução e do Soldado Constitucionalista'),
(10, '2025-07-10', 'Dia da Pizza'),
(11, '2025-07-11', 'Dia Mundial da População'),
(12, '2025-07-12', 'Dia do Engenheiro Florestal'),
(13, '2025-07-13', 'Dia Mundial do Rock'),
(14, '2025-07-14', 'Dia da Liberdade de Pensamento'),
(15, '2025-07-15', 'Dia Nacional dos Clubes'),
(16, '2025-07-16', 'Dia do Comerciante'),
(17, '2025-07-17', 'Dia de Proteção às Florestas'),
(18, '2025-07-18', 'Dia Internacional de Nelson Mandela'),
(19, '2025-07-19', 'Dia da Caridade'),
(20, '2025-07-20', 'Dia do Amigo e Internacional da Amizade / Dia da 1ª Viagem à Lua'),
(21, '2025-07-21', 'Dia dos Mortos da Marinha'),
(22, '2025-07-22', 'Dia do Cantor Lírico'),
(23, '2025-07-23', 'Dia do Guarda Rodoviário'),
(24, '2025-07-25', 'Dia do Colono e do Motorista'),
(25, '2025-07-26', 'Dia dos Avós'),
(26, '2025-07-27', 'Dia do Motociclista'),
(27, '2025-07-28', 'Dia do Agricultor'),
(28, '2025-07-29', 'Dia da Identificação'),
(29, '2025-07-30', 'Dia Mundial Contra o Tráfico de Pessoas'),
(30, '2025-07-31', 'Dia da Campanha do Quilo'),
(31, '2025-08-01', 'Dia Nacional do Selo'),
(32, '2025-08-02', 'Dia do Início da Semana da Cultura Nordestina'),
(33, '2025-08-03', 'Dia do Capoeirista'),
(34, '2025-08-04', 'Dia da Campanha Educativa de Combate ao Câncer'),
(35, '2025-08-05', 'Dia Nacional da Saúde'),
(36, '2025-08-06', 'Dia Nacional dos Profissionais da Educação'),
(37, '2025-08-07', 'Dia Nacional do Documentário Brasileiro'),
(38, '2025-08-08', 'Dia do Pároco'),
(39, '2025-08-09', 'Dia Internacional dos Povos Indígenas'),
(40, '2025-08-10', 'Dia Internacional do Biodiesel'),
(41, '2025-08-11', 'Dia do Estudante'),
(42, '2025-08-12', 'Dia Internacional da Juventude'),
(43, '2025-08-13', 'Dia dos Pais'),
(44, '2025-08-14', 'Dia do Cardiologista'),
(45, '2025-08-15', 'Dia dos Solteiros'),
(46, '2025-08-16', 'Dia do Filósofo'),
(47, '2025-08-17', 'Dia do Patrimônio Histórico Nacional'),
(48, '2025-08-18', 'Dia do Estagiário'),
(49, '2025-08-19', 'Dia Mundial da Fotografia'),
(50, '2025-08-20', 'Dia dos Maçons'),
(51, '2025-08-21', 'Dia Internacional de Lembrança e Tributo às Vítimas de Terrorismo'),
(52, '2025-08-22', 'Dia do Folclore'),
(53, '2025-08-23', 'Dia Internacional em Memória do Tráfico de Escravos e a sua Abolição'),
(54, '2025-08-24', 'Dia da Infância'),
(55, '2025-08-25', 'Dia do Soldado'),
(56, '2025-08-26', 'Dia Internacional da Igualdade da Mulher'),
(57, '2025-08-27', 'Dia do Corretor de Imóveis'),
(58, '2025-08-28', 'Dia dos Bancários'),
(59, '2025-08-29', 'Dia Nacional do Combate ao Fumo'),
(60, '2025-08-30', 'Dia Internacional das Vítimas de Desaparecimentos Forçados'),
(61, '2025-08-31', 'Dia da Nutricionista'),
(62, '2025-09-01', 'Início da Semana da Pátria'),
(63, '2025-09-02', 'Dia do Repórter Fotográfico'),
(64, '2025-09-03', 'Dia do Biólogo'),
(65, '2025-09-04', 'Dia da Lei Eusébio de Queirós'),
(66, '2025-09-05', 'Dia Internacional da Caridade'),
(67, '2025-09-06', 'Dia do Alfaiate / Oficialização da Letra do Hino Nacional'),
(68, '2025-09-07', 'Independência do Brasil'),
(69, '2025-09-08', 'Dia Internacional da Alfabetização'),
(70, '2025-09-09', 'Dia do Administrador'),
(71, '2025-09-10', 'Dia Mundial de Prevenção do Suicídio'),
(72, '2025-09-11', 'Sancionada a Lei de Defesa do Direito do Consumidor'),
(73, '2025-09-12', 'Dia do Operador de Rastreamento'),
(74, '2025-09-13', 'Dia do Programador'),
(75, '2025-09-14', 'Dia da Cruz'),
(76, '2025-09-15', 'Dia do Cliente'),
(77, '2025-09-16', 'Dia Internacional para a Preservação da Camada de Ozônio'),
(78, '2025-09-17', 'Dia da Compreensão Mundial'),
(79, '2025-09-18', 'Dia dos Símbolos Nacionais'),
(80, '2025-09-19', 'Dia do Teatro'),
(81, '2025-09-20', 'Dia do Gaúcho'),
(82, '2025-09-21', 'Dia Internacional da Paz'),
(83, '2025-09-22', 'Início da Primavera'),
(84, '2025-09-23', 'Dia Mundial das Línguas Gestuais'),
(85, '2025-09-24', 'Dia do Mototaxista'),
(86, '2025-09-25', 'Dia Nacional do Trânsito'),
(87, '2025-09-26', 'Dia Internacional para a Eliminação Total das Armas Nucleares'),
(88, '2025-09-27', 'Dia Mundial do Turismo'),
(89, '2025-09-28', 'Dia Internacional do Acesso Universal à Informação'),
(90, '2025-09-29', 'Dia do Petróleo'),
(91, '2025-09-30', 'Dia da Secretária'),
(92, '2025-10-01', 'Dia Nacional do Vereador'),
(93, '2025-10-02', 'Dia Internacional da Não Violência'),
(94, '2025-10-03', 'Dia Mundial do Dentista'),
(95, '2025-10-04', 'Dia Mundial dos Animais'),
(96, '2025-10-05', 'Dia Mundial dos Professores'),
(97, '2025-10-06', 'Dia do Tecnólogo'),
(98, '2025-10-07', 'Dia Mundial do Habitat'),
(99, '2025-10-08', 'Dia do Nordestino'),
(100, '2025-10-09', 'Dia Mundial dos Correios'),
(101, '2025-10-10', 'Dia Mundial da Saúde Mental'),
(102, '2025-10-11', 'Dia Internacional da Menina'),
(103, '2025-10-12', 'Dia da Criança'),
(104, '2025-10-13', 'Dia Internacional para a Redução de Desastres Naturais'),
(105, '2025-10-14', 'Dia Nacional da Pecuária'),
(106, '2025-10-15', 'Dia Internacional da Mulher Rural / Dia do Professor'),
(107, '2025-10-16', 'Dia Mundial da Alimentação'),
(108, '2025-10-17', 'Dia Internacional para a Erradicação da Pobreza'),
(109, '2025-10-18', 'Dia do Médico'),
(110, '2025-10-19', 'Dia do Profissional da Informática'),
(111, '2025-10-20', 'Dia Mundial das Estatística'),
(112, '2025-10-21', 'Dia Nacional do Economista Doméstico'),
(113, '2025-10-22', 'Dia Internacional da Consciência da Gagueira'),
(114, '2025-10-23', 'Dia da Força Aérea Brasileira'),
(115, '2025-10-24', 'Dia das Nações Unidas / Dia Mundial de Combate à poliomielite'),
(116, '2025-10-25', 'Dia da Democracia'),
(117, '2025-10-26', 'Dia da Cruz Vermelha'),
(118, '2025-10-27', 'Dia Mundial do Patrimônio Audiovisual'),
(119, '2025-10-28', 'Dia do Funcionário Público'),
(120, '2025-10-29', 'Dia Nacional do Livro'),
(121, '2025-10-30', 'Dia do Comerciário'),
(122, '2025-10-31', 'Dia Mundial das Cidades'),
(123, '2025-11-01', 'Dia Mundial do Veganismo'),
(124, '2025-11-02', 'Dia de Finados'),
(125, '2025-11-03', 'Instituição do Direito e Voto da Mulher'),
(126, '2025-11-04', 'Dia do Inventor'),
(127, '2025-11-05', 'Dia do Cinema Brasileiro'),
(128, '2025-11-06', 'Dia Mundial do Interact'),
(129, '2025-11-07', 'Dia do Radialista'),
(130, '2025-11-08', 'Dia Mundial do Urbanismo'),
(131, '2025-11-09', 'Dia Mundial da Liberdade'),
(132, '2025-11-10', 'Dia do Trigo'),
(133, '2025-11-12', 'Dia do Supermercado'),
(134, '2025-11-13', 'Dia Mundial da Gentileza'),
(135, '2025-11-14', 'Dia Mundial do Combate a Diabetes'),
(136, '2025-11-16', 'Semana da Música'),
(137, '2025-11-17', 'Dia da Criatividade'),
(138, '2025-11-18', 'Dia do Conselho Tutelar'),
(139, '2025-11-19', 'Dia Internacional do Homem'),
(140, '2025-11-20', 'Dia Nacional da Consciência Negra'),
(141, '2025-11-21', 'Dia Mundial da Televisão'),
(142, '2025-11-22', 'Dia do Músico'),
(143, '2025-11-23', 'Dia Mundial de Ação de Graças'),
(144, '2025-11-24', 'Dia do Quadro Auxiliar de Oficiais'),
(145, '2025-11-25', 'Dia Nacional do Doador de Sangue'),
(146, '2025-11-26', 'Dia Interamericano do Ministério Público'),
(147, '2025-11-27', 'Dia do Técnico da Segurança do Trabalho'),
(148, '2025-11-28', 'Dia do Soldado Desconhecido'),
(149, '2025-11-29', 'Dia Internacional de Solidariedade com o Povo Palestino'),
(150, '2025-11-30', 'Dia do Estatuto da Terra'),
(151, '2025-12-01', 'Dia Internacional da Luta contra a AIDS'),
(152, '2025-12-02', 'Dia Internacional para a Abolição da Escravatura'),
(153, '2025-12-03', 'Dia Internacional do Portador de Deficiência'),
(154, '2025-12-04', 'Dia da Propaganda'),
(155, '2025-12-05', 'Dia Internacional dos Voluntários para o Desenvolvimento Econômico e Social'),
(156, '2025-12-06', 'Dia da Extensão Rural no Brasil'),
(157, '2025-12-07', 'Dia Internacional da Aviação Civil'),
(158, '2025-12-08', 'Doa da Família'),
(159, '2025-12-09', 'Dia Internacional contra a Corrupção'),
(160, '2025-12-10', 'Declaração Universal dos Direitos Humanos'),
(161, '2025-12-11', 'Dia do Engenheiro'),
(162, '2025-12-12', 'Dia Mundial da Cobertura Universal de Saúde'),
(163, '2025-12-13', 'Dia do Cego'),
(164, '2025-12-14', 'Dia Nacional do Ministério Público'),
(165, '2025-12-15', 'Dia do Arquiteto'),
(166, '2025-12-16', 'Dia do Reservista'),
(167, '2025-12-17', 'Dia do Pastor Presbiteriano'),
(168, '2025-12-18', 'Dia Internacional dos Migrantes'),
(169, '2025-12-19', 'Dia Estadual da Poesia'),
(170, '2025-12-20', 'Dia do Mecânico'),
(171, '2025-12-21', 'Início do Verão'),
(172, '2025-12-23', 'Dia do Vizinho'),
(173, '2025-12-24', 'Dia do órfão'),
(174, '2025-12-25', 'Natal'),
(175, '2025-12-26', 'Dia da Lembrança'),
(176, '2025-12-27', 'Criado o Departamento de Imprensa e Propaganda'),
(177, '2025-12-28', 'Dia do Salva-vidas'),
(178, '2025-12-30', 'Criação do Vale do Aço'),
(179, '2025-12-31', 'Reveillon'),
(180, '2025-01-01', 'Dia Mundial da Paz'),
(181, '2025-01-02', 'Dia Mundial dos Introvertidos'),
(182, '2025-01-03', 'Dia do Juiz de Menores'),
(183, '2025-01-04', 'Dia Mundial do Braile'),
(184, '2025-01-05', 'Criação da 1ª Tipografia no Brasil'),
(185, '2025-01-06', 'Dia da Gratidão'),
(186, '2025-01-07', 'Dia da Liberdade de Cultos'),
(187, '2025-01-08', 'Dia do Fotógrafo'),
(188, '2025-01-09', 'Dia do Astronauta'),
(189, '2025-01-10', 'Festa de São Gonçalo do Amarante'),
(190, '2025-01-11', 'Dia Internacional do Obrigado'),
(191, '2025-01-12', 'Dia do Empresário Contábil'),
(192, '2025-01-13', 'Dia Internacional do Leonismo'),
(193, '2025-01-14', 'Dia Internacional da Pipa'),
(194, '2025-01-15', 'Dia Mundial do Compositor'),
(195, '2025-01-16', 'Dia dos Cortadores de Cana-de-açúcar'),
(196, '2025-01-17', 'Dia dos Tribunais de Contas do Brasil'),
(197, '2025-01-18', 'Dia de Santo Irmão Jaime Hilário'),
(198, '2025-01-19', 'Dia Internacional do Queijo Quark'),
(199, '2025-01-20', 'Dia do Farmacêutico'),
(200, '2025-01-21', 'Dia Internacional do Moletom'),
(201, '2025-01-22', 'Dia de Santo André'),
(202, '2025-01-23', 'Dia Internacional da Medicina Integrativa'),
(203, '2025-01-24', 'Dia Internacional da Educação'),
(204, '2025-01-25', 'Criação dos Correios e Telégrafos no Brasil'),
(205, '2025-01-26', 'Dia da Gula'),
(206, '2025-01-27', 'Dia Internacional em Memória às Vítimas do Holocausto'),
(207, '2025-01-28', 'Dia Internacional da Privacidade de Dados'),
(208, '2025-01-29', 'Dia Internacional do Hanseniano'),
(209, '2025-01-30', 'Dia da Saudade'),
(210, '2025-01-31', 'Dia do Lançamento do 1º Satélite'),
(211, '2025-02-01', 'Dia do Publicitário'),
(212, '2025-02-02', 'Dia do Agente Fiscal'),
(213, '2025-02-03', 'Dia da Navegação no Rio São Franscisco'),
(214, '2025-02-04', 'Dia Mundial contra o Câncer'),
(215, '2025-02-05', 'Dia do Datiloscopista'),
(216, '2025-02-06', 'Dia Internacional da Internet Segura'),
(217, '2025-02-07', 'Dia do Gráfico'),
(218, '2025-02-08', 'Dia do Quadro do Magistério do Exército'),
(219, '2025-02-10', 'Dia do Atleta Profissional'),
(220, '2025-02-11', 'Dia Mundial do Enfermo'),
(221, '2025-02-12', 'Dia de Darwin'),
(222, '2025-02-13', 'Dia Mundial do Rádio / Carnaval'),
(223, '2025-02-14', 'Dia Internacional da Doação de Livros / Quarta-feira de Cinzas'),
(224, '2025-02-15', 'Dia Internacional de Luta contra o Câncer na Infância'),
(225, '2025-02-16', 'Dia do Repórter'),
(226, '2025-02-17', 'Dia do Aniversário da Casa do Marinheiro'),
(227, '2025-02-18', 'Dia Nacional de Combate ao Alcoolismo'),
(228, '2025-02-19', 'Dia do Esportista'),
(229, '2025-02-20', 'Dia Mundial da Justiça Social'),
(230, '2025-02-21', 'Dia Internacional da Língua Materna'),
(231, '2025-02-22', 'Dia do Auxiliar de Serviços Gerais'),
(232, '2025-02-23', 'Dia Mundial do Rotary'),
(233, '2025-02-24', 'Promulgação da 1ª Constituição Republicana'),
(234, '2025-02-25', 'Dia da Criação do Ministério das Comunicações'),
(235, '2025-02-26', 'Dia do Comediante'),
(236, '2025-02-27', 'Dia Nacional do Livro Didático'),
(237, '2025-02-28', 'Dia da Ressaca'),
(238, '2025-03-01', 'Dia Internacional da Proteção Civil'),
(239, '2025-03-02', 'Dia Nacional do Turismo'),
(240, '2025-03-03', 'Dia Mundial da Vida Selvagem'),
(241, '2025-03-04', 'Dia Mundial da Oração'),
(242, '2025-03-05', 'Dia do Filatelista Brasileiro'),
(243, '2025-03-06', 'Dia Internacional do Optometrista'),
(244, '2025-03-07', 'Dia dos Fuzileiros Navais'),
(245, '2025-03-08', 'Dia Internacional da Mulher'),
(246, '2025-03-09', 'Dia Internacional do DJ'),
(247, '2025-03-10', 'Dia Internacional da Gaita de Foles'),
(248, '2025-03-11', 'Dia Internacional do Encanamento'),
(249, '2025-03-12', 'Dia do Bibliotecário'),
(250, '2025-03-13', 'Dia Mundial do Rotaract'),
(251, '2025-03-14', 'Dia do Vendedor de Livros'),
(252, '2025-03-15', 'Dia Mundial do Consumidor'),
(253, '2025-03-16', 'Dia Nacional de Conscientização sobre as Mudanças Climáticas'),
(254, '2025-03-18', 'Dia Nacional da Imigração Judaica'),
(255, '2025-03-19', 'Dia do Carpinteiro e Marceneiro'),
(256, '2025-03-20', 'Dia Internacional da Felicidade e Início do Outono'),
(257, '2025-03-21', 'Dia Internacional Contra a Discriminação Racial'),
(258, '2025-03-22', 'Dia Mundial da Água'),
(259, '2025-03-23', 'Dia Mundial da Meteorologia'),
(260, '2025-03-24', 'Dia Mundial da Tuberculose'),
(261, '2025-03-25', 'Dia Internacional em Memória das Vítimas da Escravatura e do Comércio Transatlântico de Escravos'),
(262, '2025-03-26', 'Dia do Cacau'),
(263, '2025-03-27', 'Dia do Circo'),
(264, '2025-03-28', 'Dia do Diagramador'),
(265, '2025-03-29', 'Sexta-feira Santa'),
(266, '2025-03-30', 'Dia Mundial da Juventude'),
(267, '2025-03-31', 'Páscoa'),
(268, '2025-04-01', 'Dia da Abolição da escravatura dos Índios e Dia da Mentira'),
(269, '2025-04-02', 'Dia Mundial de Conscientização do Autismo'),
(270, '2025-04-03', 'Dia do Desporto Comunitário'),
(271, '2025-04-04', 'Dia Nacional do Parkinsoniano'),
(272, '2025-04-05', 'Dia das Telecomunicações'),
(273, '2025-04-06', 'Dia Nacional de Mobilização pela Promoção da Saúde e Qualidade de Vida'),
(274, '2025-04-07', 'Dia Mundial da Saúde'),
(275, '2025-04-08', 'Dia Mundial do Combate ao Câncer'),
(276, '2025-04-09', 'Dia Nacional do Aço'),
(277, '2025-04-10', 'Dia da Engenharia'),
(278, '2025-04-11', 'Dia do Infectologista'),
(279, '2025-04-12', 'Dia do Obstetra'),
(280, '2025-04-13', 'Dia do Hino Nacional'),
(281, '2025-04-14', 'Dia Pan-Americano'),
(282, '2025-04-15', 'Dia Mundial do Desenhista'),
(283, '2025-04-16', 'Dia da Voz'),
(284, '2025-04-17', 'Dia Internacional de Luta dos Trabalhadores do Campo'),
(285, '2025-04-18', 'Dia de Monteiro Lobato'),
(286, '2025-04-19', 'Dia do Exército Brasileiro'),
(287, '2025-04-20', 'Dia do Diplomata'),
(288, '2025-04-21', 'Tiradentes'),
(289, '2025-04-22', 'Descobrimento do Brasil'),
(290, '2025-04-23', 'Dia Mundial do Escoteiro'),
(291, '2025-04-24', 'Dia Internacional do jovem trabalhador'),
(292, '2025-04-25', 'Dia Mundial da Malária'),
(293, '2025-04-26', 'Dia Internacional em Memória do Desastre de Chernobyl'),
(294, '2025-04-27', 'Dia do Sacerdote'),
(295, '2025-04-28', 'Dia Mundial da Segurança e Saúde no Trabalho'),
(296, '2025-04-29', 'Dia Internacional da Dança'),
(297, '2025-04-30', 'Dia Internacional do Jazz'),
(298, '2025-05-01', 'Dia Mundial do Trabalho'),
(299, '2025-05-02', 'Dia Nacional do Ex-combatente'),
(300, '2025-05-03', 'Dia Mundial da Liberdade de Imprensa'),
(301, '2025-05-04', 'Dia do Calculista Estrutural'),
(302, '2025-05-05', 'Dia Nacional do Expedicionário'),
(303, '2025-05-06', 'Dia do Cartógrafo'),
(304, '2025-05-07', 'Dia do Oftalmologista'),
(305, '2025-05-08', 'Dia do Profissional de Marketing'),
(306, '2025-05-09', 'Dia da Europa'),
(307, '2025-05-10', 'Dia da Cavalaria'),
(308, '2025-05-11', 'Dia Mundial das Aves Migratórias'),
(309, '2025-05-12', 'Dia das Mães'),
(310, '2025-05-13', 'Abolição da Escravatura'),
(311, '2025-05-14', 'Dia Continental do Seguro'),
(312, '2025-05-15', 'Dia Internacional das Famílias'),
(313, '2025-05-16', 'Dia Internacional da Luz'),
(314, '2025-05-17', 'Dia Internacional contra a Homofobia'),
(315, '2025-05-18', 'Dia Internacional dos Museus'),
(316, '2025-05-19', 'Dia Nacional de Combate à Cefalia'),
(317, '2025-05-20', 'Dia Mundial da Abelha'),
(318, '2025-05-21', 'Dia Mundial da Diversidade Cultural para o Diálogo e o Desenvolvimento'),
(319, '2025-05-22', 'Dia Internacional da Biodiversidade'),
(320, '2025-05-23', 'Dia da Juventude Constitucionalista'),
(321, '2025-05-24', 'Dia do Telegrafista'),
(322, '2025-05-25', 'Dia da Indústria'),
(323, '2025-05-26', 'Dia Nacional do Bombeiro'),
(324, '2025-05-27', 'Dia do Profissional Liberal'),
(325, '2025-05-28', 'Dia Mundial do Hambúrguer'),
(326, '2025-05-29', 'Dia do Geógrafo'),
(327, '2025-05-30', 'Dia das Bandeiras /Corpus Christi'),
(328, '2025-05-31', 'Dia Mundial das Comunicações Sociais'),
(329, '2025-06-01', 'Dia da Imprensa'),
(330, '2025-06-03', 'Dia Mundial da Bicicleta'),
(331, '2025-06-04', 'Dia Mundial das Crianças Vítimas de Agressão'),
(332, '2025-06-05', 'Dia Mundial do Meio Ambiente'),
(333, '2025-06-06', 'Dia de São Marcelino Champagnat (Fundador da Congregação dos Irmãos Maristas)'),
(334, '2025-06-07', 'Dia Mundial da Segurança Alimentar'),
(335, '2025-06-08', 'Dia Mundial dos Oceanos'),
(336, '2025-06-09', 'Dia do Tenista'),
(337, '2025-06-10', 'Dia da Língua Portuguesa'),
(338, '2025-06-11', 'Dia da Marinha Brasileira'),
(339, '2025-06-12', 'Dia dos Namorados / Dia Mundial Contra o Trabalho Infantil'),
(340, '2025-06-13', 'Dia do Turista'),
(341, '2025-06-14', 'Dia Mundial do Doador de Sangue'),
(342, '2025-06-15', 'Dia Mundial de Conscientização da Violência contra a Pessoa Idosa'),
(343, '2025-06-16', 'Dia da Criança Africana'),
(344, '2025-06-17', 'Dia Mundial de Combate à Desertificação e à Seca'),
(345, '2025-06-18', 'Dia do Químico'),
(346, '2025-06-19', 'Dia do Cinema Brasileiro'),
(347, '2025-06-20', 'Dia Mundial do Refugiado'),
(348, '2025-06-21', 'Dia Internacional do Yoga / Início do Inverno'),
(349, '2025-06-22', 'Dia do Aeroviário'),
(350, '2025-06-24', 'Dia Internacional do Leite'),
(351, '2025-06-25', 'Dia Mundial do Marinheiro'),
(352, '2025-06-26', 'Dia Internacional contra o Abuso e Tráfico Ilícito de Drogas'),
(353, '2025-06-27', 'Dia das Micro, Pequenas e Médias Empresas'),
(354, '2025-06-28', 'Dia Internacional do Orgulho LGBTQIAPN+'),
(355, '2025-06-29', 'Dia do Pescador'),
(356, '2025-06-30', 'Dia do Caminhoneiro');

-- --------------------------------------------------------

--
-- Estrutura para tabela `modelo_documento`
--

CREATE TABLE `modelo_documento` (
  `id` int(11) NOT NULL,
  `documento` varchar(100) NOT NULL,
  `conteudo` text NOT NULL,
  `folha_modelo` varchar(250) NOT NULL,
  `tipo` varchar(1) NOT NULL,
  `ativo` enum('s','n') NOT NULL DEFAULT 's'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `modelo_documento`
--

INSERT INTO `modelo_documento` (`id`, `documento`, `conteudo`, `folha_modelo`, `tipo`, `ativo`) VALUES
(1, 'Protocolo de Reunião ', '<p style=\"text-align:center;\"><strong>Protocolo de Reunião Ordinária</strong><br><strong>Reunião Ordinária No {{PROXIMA_REUNIAO}} - Ano Rotário 2025-26</strong></p><p>Boa tarde, Companheiros!<br>Sejam todos bem-vindos à {{PROXIMA_REUNIAO}} reunião ordinária do {{ANO_ROTARIO}} do Rotaract<br>Club Erechim Paiol Grande, presidida pelo companheiro {{PRESIDENTE_NOME}}.</p><p>As datas comemorativas da semana são:<br>{{DATAS_COMEMORATIVAS}}</p><p>Faz presente também os convidados&nbsp;</p><p>No momento rotário da semana vamos falar sobre:<br>{{PILULA}}</p><p>Nada mais a declarar encerro aqui os serviços de protocolo, obrigado pela atenção.</p>', 'documentos/modelo_documento/1.pdf', 'p', 's'),
(3, 'Recibo de Mensalidade', '<p>&nbsp;</p>', 'documentos/modelo_documento/3.pdf', 'm', 's'),
(4, 'Modelo de Reunião', '<p style=\"text-align:center;\"><span style=\"background-color:transparent;color:#000000;\"><strong>Ata da xxxx</strong></span><span style=\"background-color:transparent;color:#ff0000;\"><strong>&nbsp;</strong></span><span style=\"background-color:transparent;color:#000000;\"><strong>reunião ordinária do Rotaract Club Erechim Paiol Grande do ano rotário dois mil e vinte e cinco, vinte e seis.</strong></span></p><p>&nbsp;</p><p style=\"text-align:justify;\"><span style=\"background-color:transparent;color:#000000;\">Ao vigésimo quinto</span><span style=\"background-color:transparent;color:#ff0000;\">&nbsp;</span><span style=\"background-color:transparent;color:#000000;\">dia do mês de março</span><span style=\"background-color:transparent;color:#ff0000;\">&nbsp;</span><span style=\"background-color:transparent;color:#000000;\">de dois mil e vinte e cinco, na Casa da Amizade, sob coordenação do Presidente Daniel Didoné, reuniram-se os companheiros e convidados que integram o Rotaract Club Erechim Paiol Grande, para discutir a seguinte pauta:<strong> 1) Leitura da Ata:&nbsp;</strong>O companheiro Tauan realizou a leitura da ata da reunião anterior para a ciência de todos os associados sobre os últimos assuntos abordados.<strong>&nbsp;</strong>&nbsp;<strong>2) Protocolo:&nbsp;</strong>A protocolo do ano rotário dois mil e vinte e quatro, vinte cinco, Luiza, realizou a leitura do protocolo da semana.&nbsp;3) Rally:&nbsp;O evento foi um grande sucesso, alcançando a impressionante marca de setecentos e oitenta e oito quilos de comida vendidos, o que destacou a relevância e o impacto da nossa ação. O vice-presidente Dani parabenizou a equipe pelo comprometimento, ressaltando o esforço de todos em superar a timidez e oferecer os produtos de maneira proativa. A companheira Manoela também manifestou sua satisfação com o resultado do evento, elogiando especialmente os novos membros pela participação ativa. Luiza complementou as palavras de Manoela, reforçando os elogios e destacando o empenho coletivo. O companheiro Gabriel trouxe uma contribuição valiosa ao sugerir que, para o próximo ano, haja uma organização mais detalhada dos horários, garantindo maior eficiência no atendimento e no desempenho geral.&nbsp;<strong>4) Pizzas:</strong> Até o momento, foram registradas dezesseis pizzas vendidas, mas foi enfatizada a necessidade de intensificar os esforços para alcançar uma meta maior, assegurando os recursos financeiros necessários para as atividades do clube. Daniel ficou encarregado de entrar em contato com os companheiros afastados para distribuir os blocos de vendas, ampliando o alcance da campanha. Foi também sugerido que o pessoal do Querência seja consultado sobre a possibilidade de doarem sacolinhas plásticas, que facilitarão a logística de entrega das pizzas. Daniel reiterou que, como forma de preservar a boa imagem do clube, será entregue uma pizza de cortesia, financiada de forma voluntária pelos companheiros Daniel e Camargo, às pessoas que tiveram uma experiência insatisfatória na compra de galeto e massa, demonstrando o comprometimento do clube com a qualidade e a satisfação dos seus apoiadores.</span></p><p style=\"text-align:justify;\"><span style=\"background-color:transparent;color:#000000;\">Nada mais a tratar, lavrou-se a presente ata. Erechim, dezoito de maio de dois mil e vinte e cinco</span></p><p>&nbsp;</p><figure class=\"table\" style=\"float:left;\"><table class=\"ck-table-resized\" style=\";\"><colgroup><col style=\"width:50%;\"><col style=\"width:50%;\"></colgroup><tbody><tr><td style=\"padding:0pt 5.4pt;vertical-align:top;\"><p style=\"text-align:center;\"><span style=\"background-color:transparent;color:#000000;\">Daniel Didoné</span></p><p style=\"text-align:center;\"><span style=\"background-color:transparent;color:#000000;\">Presidente do Rotaract Club</span></p><p style=\"text-align:center;\"><span style=\"background-color:transparent;color:#000000;\">Erechim Paiol Grande</span></p><p style=\"text-align:center;\"><span style=\"background-color:transparent;color:#000000;\">Ano Rotário 2025-26</span></p></td><td style=\"padding:0pt 5.4pt;vertical-align:top;\"><p style=\"text-align:center;\"><span style=\"background-color:transparent;color:#000000;\">Tauan Sérgio Flach</span></p><p style=\"text-align:center;\"><span style=\"background-color:transparent;color:#000000;\">Secretário do Rotaract Club</span></p><p style=\"text-align:center;\"><span style=\"background-color:transparent;color:#000000;\">Erechim Paiol Grande</span></p><p style=\"text-align:center;\"><span style=\"background-color:transparent;color:#000000;\">Ano Rotário 2025-26</span></p></td></tr></tbody></table></figure>', 'documentos/modelo_documento/4.pdf', 'o', 's'),
(5, 'Modelo de teste de reunião editada', '<p>Nome do presidente: <strong>{{PRESIDENTE_NOME}}</strong></p><p>Email do presidente:<strong> {{PRESIDENTE_EMAIL}}</strong></p><p>Data de nascimento: <i>{{PRESIDENTE_DT_NASCIMENTO}}</i></p>', 'documentos/modelo_documento/5.pdf', 'o', 's');

-- --------------------------------------------------------

--
-- Estrutura para tabela `pagamento_mensalidade`
--

CREATE TABLE `pagamento_mensalidade` (
  `id_pagamento` int(11) NOT NULL,
  `id_pessoa` int(11) NOT NULL,
  `mes_referencia` int(2) NOT NULL,
  `id_ano_rotario` int(11) NOT NULL,
  `data_pagamento` date NOT NULL,
  `valor` decimal(10,0) NOT NULL,
  `status` enum('p','a','i','e','r') NOT NULL COMMENT 'p = pago, a = aberto, i = isento, e = enviado, r = recusado',
  `comprovante` varchar(250) NOT NULL,
  `observacao` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `pagamento_mensalidade`
--

INSERT INTO `pagamento_mensalidade` (`id_pagamento`, `id_pessoa`, `mes_referencia`, `id_ano_rotario`, `data_pagamento`, `valor`, `status`, `comprovante`, `observacao`) VALUES
(1, 1, 1, 1, '2025-11-05', 35, 'r', 'documentos/comprovantes_pagamento/1.pdf', 'Recusado'),
(2, 1, 2, 1, '2025-11-25', 35, 'p', 'documentos/comprovantes_pagamento/2.pdf', ''),
(3, 1, 3, 1, '2025-12-03', 35, 'p', 'documentos/comprovantes_pagamento/3.pdf', ''),
(4, 1, 4, 1, '0000-00-00', 35, 'a', '', ''),
(5, 1, 5, 1, '0000-00-00', 35, 'a', '', ''),
(6, 1, 6, 1, '0000-00-00', 35, 'a', '', ''),
(7, 1, 7, 1, '0000-00-00', 35, 'a', '', ''),
(8, 1, 8, 1, '0000-00-00', 35, 'a', '', ''),
(9, 1, 9, 1, '0000-00-00', 35, 'a', '', ''),
(10, 1, 10, 1, '0000-00-00', 35, 'a', '', ''),
(11, 1, 11, 1, '0000-00-00', 35, 'a', '', ''),
(12, 1, 12, 1, '0000-00-00', 35, 'a', '', ''),
(13, 2, 12, 1, '0000-00-00', 420, 'a', '', '');

-- --------------------------------------------------------

--
-- Estrutura para tabela `permissao`
--

CREATE TABLE `permissao` (
  `id` int(11) NOT NULL,
  `nome_pagina` varchar(250) NOT NULL,
  `pagina_acesso` varchar(250) NOT NULL,
  `icone` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `permissao`
--

INSERT INTO `permissao` (`id`, `nome_pagina`, `pagina_acesso`, `icone`) VALUES
(1, 'Membros', 'membros.php', 'fa-solid fa-users'),
(2, 'Cargos', 'cargos.php', 'fa-solid fa-user-tie'),
(3, 'Protocolos', 'protocolos.php', 'fa-solid fa-file'),
(4, 'Ano Rotário', 'ano.php', 'fa-solid fa-calendar'),
(5, 'Modelos', 'documentos.php', 'fa-solid fa-file-pen'),
(6, 'Pagamentos', 'pagamentos.php', 'fa-solid fa-hand-holding-dollar'),
(7, 'Recebimentos', 'recebimentos.php', 'fa-solid fa-sack-dollar'),
(8, 'Reuniões', 'reunioes.php', 'fa-solid fa-comments'),
(9, 'Relatórios', 'relatorios.php', 'fa-solid fa-file-lines');

-- --------------------------------------------------------

--
-- Estrutura para tabela `permissao_cargo`
--

CREATE TABLE `permissao_cargo` (
  `id` int(11) NOT NULL,
  `id_cargo` int(11) NOT NULL,
  `id_permissao` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `permissao_cargo`
--

INSERT INTO `permissao_cargo` (`id`, `id_cargo`, `id_permissao`) VALUES
(1, 1, 2),
(2, 1, 1),
(3, 1, 3),
(6, 1, 6),
(7, 1, 7),
(8, 1, 8),
(9, 1, 9),
(10, 1, 5),
(11, 1, 4),
(12, 2, 1),
(13, 2, 2),
(14, 2, 3),
(15, 2, 4),
(16, 2, 5),
(17, 2, 6),
(18, 2, 7),
(19, 2, 8),
(20, 2, 9);

-- --------------------------------------------------------

--
-- Estrutura para tabela `pessoa`
--

CREATE TABLE `pessoa` (
  `id` int(11) NOT NULL,
  `nome` varchar(250) NOT NULL,
  `email` varchar(250) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `troca_senha` enum('s','n') NOT NULL DEFAULT 'n',
  `sexo` enum('m','f') DEFAULT NULL,
  `dt_nascimento` date NOT NULL,
  `status` enum('a','d','f','c') NOT NULL DEFAULT 'a' COMMENT 'a = ativa; d = desligada; f = afastada; c = convidado',
  `tipo_pagamento` enum('i','m','a') NOT NULL COMMENT 'i = isento, m = mensal, a = anual'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `pessoa`
--

INSERT INTO `pessoa` (`id`, `nome`, `email`, `senha`, `troca_senha`, `sexo`, `dt_nascimento`, `status`, `tipo_pagamento`) VALUES
(1, 'Eduardo Henrique', '101014@aluno.uricer.edu.br', '$2y$10$IccjoOgq6EwzcKsB.oBZhu2fIqdH1J2QUFShEP0Hc1C1.tO4k3eQ6', 'n', 'm', '2004-04-25', 'a', 'm'),
(2, 'Malomar Alex Seminotti', 'malomar@uricer.edu.br', '$2y$10$REt7tg7me3g8.mwmcbY5jOTlNrmu2n1OSXH.l5zTI3URWG.MxrJke', 'n', 'm', '1975-05-06', 'f', 'a');

-- --------------------------------------------------------

--
-- Estrutura para tabela `pilulas_rotarias`
--

CREATE TABLE `pilulas_rotarias` (
  `id` int(11) NOT NULL,
  `titulo` varchar(100) NOT NULL,
  `semana` varchar(100) NOT NULL,
  `descricao` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `pilulas_rotarias`
--

INSERT INTO `pilulas_rotarias` (`id`, `titulo`, `semana`, `descricao`) VALUES
(1, 'Boas-vindas ao Rotary', 'Semana 1', ' Bem-vindo ao Rotary , uma comunidade global dedicada ao serviço e à transformação social. Aqui, você se junta a uma rede de líderes que acreditam na força do voluntariado para construir um futuro mais justo e solidário. Este espaço celebra a amizade, a cooperação e o compromisso com a melhoria da qualidade de vida em nossas comunidades. Que sua jornada rotária seja repleta de aprendizado, inspiração e realizações que toquem vidas e criem mudanças duradouras.'),
(2, 'O que é o Rotary', 'Semana 2', 'O Rotary é uma organização internacional que reúne profissionais e líderes comprometidos com o serviço humanitário e a promoção da paz. Por meio de clubes locais, a instituição fomenta a colaboração entre pessoas de diversas áreas, incentivando a troca de experiências e a implementação de projetos que atendem às necessidades sociais. Essa união demonstra que, juntos, podemos transformar realidades, construir pontes e deixar um legado de solidariedade e desenvolvimento sustentável.'),
(3, 'Lema Rotário', 'Semana 3', '“Dar de si antes de pensar em si mesmo” é o lema que sintetiza a essência do Rotary . Esse princípio nos convida a agir com altruísmo e generosidade, colocando o bem coletivo à frente dos interesses individuais. Ao viver esse lema, cada rotariano se compromete a dedicar tempo, talento e recursos para ajudar o próximo, promovendo uma cultura de empatia e serviço que transforma desafios em oportunidades de crescimento e mudança positiva na sociedade.'),
(4, 'História do Rotary', 'Semana 4', 'A trajetória do Rotary teve início no começo do século XX, quando um grupo de profissionais se reuniu com o propósito de promover ética, amizade e serviço à comunidade. Desde então, a organização expandiu-se e se transformou em uma rede global que atua em diversas áreas – saúde, educação, meio ambiente, entre outras. Cada capítulo dessa história reforça o compromisso inabalável dos rotarianos em transformar realidades e construir um legado de solidariedade, união e esperança para as gerações futuras.'),
(5, 'Valores Fundamentais', 'Semana 5', 'Os valores que sustentam o Rotary – integridade, serviço, liderança, amizade e diversidade – são a base de todas as ações da organização. Esses princípios guiam cada decisão e inspiram projetos que promovem a justiça social e o bem-estar comunitário. Ao incorporar esses valores, os rotarianos demonstram que a ética e o compromisso com o bem comum são essenciais para transformar desafios em conquistas, criando um ambiente onde cada iniciativa se torna um passo rumo a um mundo mais humano e solidário.'),
(6, 'Clubes Rotários', 'Semana 6', 'Os clubes rotários são o coração da organização, onde indivíduos de diferentes áreas se reúnem para planejar e executar projetos de serviço. Em cada encontro, fortalece-se a troca de ideias, o aprendizado mútuo e o estabelecimento de laços de amizade. Esse ambiente de cooperação permite que os desafios locais sejam enfrentados com criatividade e união, demonstrando que o trabalho coletivo é a chave para melhorar a qualidade de vida das comunidades e construir uma rede de apoio que transcende fronteiras.'),
(7, 'Projetos de Serviço', 'Semana 7', 'Os projetos de serviço do Rotary são iniciativas planejadas para atender às necessidades específicas das comunidades. Desde ações voltadas à saúde e educação até programas de inclusão social e preservação ambiental, cada projeto é cuidadosamente estruturado para gerar impactos positivos e mensuráveis. Por meio da mobilização de recursos e da colaboração entre membros e parceiros, essas iniciativas transformam desafios cotidianos em oportunidades para construir um futuro mais justo, sustentável e repleto de esperança para todos.'),
(8, 'Encontros', 'Semana 8', 'Os encontros dos clubes rotários são momentos essenciais para fortalecer a rede, planejar ações e partilhar experiências. Nessas reuniões, os membros debatem ideias, atualizam-se sobre os projetos em andamento e definem estratégias para responder às demandas da comunidade. Esse ambiente de diálogo e cooperação não só amplia o conhecimento de cada participante, mas também solidifica os laços de amizade e o compromisso com o serviço, tornando cada encontro uma fonte de inspiração para novas iniciativas.'),
(9, 'Mentoria no Rotary', 'Semana 9', 'A prática da mentoria no Rotary consiste na orientação de novos membros por aqueles que já possuem experiência no serviço. Essa relação, baseada na troca de conhecimentos e na partilha de vivências, facilita a integração e o desenvolvimento pessoal e profissional dos rotarianos. Ao oferecer apoio e direcionamento, os mentores fortalecem o espírito de cooperação e contribuem para que cada novo integrante se sinta confiante para assumir desafios e transformar a realidade através de ações concretas e inspiradoras.'),
(10, 'Rotaract', 'Semana 10', 'O Rotaract é o braço jovem do Rotary , voltado para jovens adultos que desejam desenvolver habilidades de liderança e engajar-se em projetos de impacto social. Essa iniciativa cria um ambiente dinâmico e inovador , onde a energia e a criatividade dos jovens se unem à experiência dos rotarianos. Por meio do Rotaract, os participantes têm a oportunidade de experimentar o trabalho em equipe, ampliar suas redes de contato e contribuir com ideias frescas que promovem mudanças significativas e sustentáveis nas comunidades.'),
(11, 'Intercâmbio Juvenil', 'Semana 11', 'O intercâmbio juvenil promovido pelo Rotary oferece uma experiência enriquecedora que possibilita a troca cultural e o aprendizado entre jovens de diferentes países. Essa vivência estimula a compreensão mútua, a valorização das diversidades e a criação de laços internacionais. Durante o intercâmbio, os jovens compartilham experiências, desafios e sonhos, ampliando seus horizontes e desenvolvendo uma visão global que fortalece o compromisso com a paz, a solidariedade e a transformação social em escala mundial.'),
(12, 'Serviço Humanitário', 'Semana 12', 'O serviço humanitário é um dos pilares do Rotary , demonstrando o compromisso com a dignidade humana e a melhoria da qualidade de vida. Por meio de campanhas de vacinação, programas de assistência e ações de socorro em momentos de crise, os rotarianos levam apoio e esperança a comunidades em situação de vulnerabilidade. Cada iniciativa é planejada com cuidado para atender às necessidades específicas, mostrando que, com dedicação e união, é possível transformar a realidade e construir um mundo onde o cuidado com o próximo seja prioridade.'),
(13, 'Ação Local', 'Semana 13', 'A ação local é o reflexo do comprometimento do Rotary com a realidade de cada comunidade. Ao identificar desafios e potencialidades do entorno, os clubes desenvolvem projetos que promovem melhorias diretas na vida dos moradores. Essa atuação próxima e engajada fortalece os vínculos comunitários e estimula a participação de todos na busca por soluções. Através da ação local, os rotarianos demonstram que, com conhecimento e colaboração, mesmo pequenas iniciativas podem gerar transformações significativas e inspiradoras.'),
(14, 'Impacto Social', 'Semana 14', 'Cada iniciativa do Rotary é concebida para produzir um impacto social que vá além de ações pontuais. Ao mobilizar recursos, unir esforços e envolver a comunidade, os rotarianos conseguem transformar desafios em oportunidades de progresso. Esse impacto se reflete na melhoria dos índices de saúde, educação, meio ambiente e inclusão social, promovendo mudanças que se espalham e inspiram novas ações. O compromisso com o bem-estar coletivo torna-se, assim, um legado que transforma realidades e fomenta a esperança em cada projeto realizado.'),
(15, 'Liderança Servidora', 'Semana 15', 'A liderança servidora é a essência do comando no Rotary , onde o líder coloca as necessidades do grupo e da comunidade acima dos interesses pessoais. Esse modelo de liderança inspira os membros a atuarem com humildade, empatia e dedicação, promovendo um ambiente de colaboração e crescimento mútuo. Ao exercer a liderança servidora, os rotarianos mostram que o verdadeiro poder está em transformar desafios em oportunidades e que o compromisso com o bem comum é a força que impulsiona a realização de projetos significativos e transformadores.'),
(16, 'Networking', 'Semana 16', 'O networking no Rotary vai além da simples troca de contatos; trata-se de construir relações sólidas baseadas na confiança, na ética e na colaboração. Ao participar de encontros, eventos e projetos, os rotarianos ampliam sua rede de conexões, enriquecendo-se com a diversidade de experiências e conhecimentos dos demais membros. Essa rede global possibilita parcerias estratégicas, troca de ideias e apoio mútuo, fortalecendo não só a trajetória profissional, mas também o compromisso com a transformação social e o desenvolvimento sustentável das comunidades.'),
(17, 'Eventos e Campanhas', 'Semana 17', 'Os eventos e campanhas do Rotary são momentos de celebração e mobilização que reúnem membros, parceiros e a comunidade em prol de causas comuns. Durante esses encontros, são apresentados os resultados dos projetos, discutidas novas ideias e reforçado o compromisso com o serviço. Cada evento serve para engajar os participantes, fortalecer os laços de amizade e incentivar a continuidade das ações transformadoras. As campanhas, por sua vez, sensibilizam a sociedade para desafios importantes, mobilizando recursos e voluntários que colaboram para a realização de iniciativas de grande impacto social.'),
(18, 'Parcerias Globais', 'Semana 18', 'As parcerias globais são a prova de que a união de esforços ultrapassa fronteiras e amplia o alcance dos projetos do Rotary . Ao colaborar com clubes e organizações de outros países, os rotarianos compartilham conhecimentos, recursos e experiências que enriquecem cada iniciativa. Essa cooperação internacional possibilita a implementação de ações em escala global, promovendo a paz, a compreensão intercultural e o desenvolvimento sustentável. As parcerias demonstram que, juntos, podemos enfrentar desafios complexos e construir um futuro mais conectado e solidário para todas as nações.'),
(19, 'Crescimento Pessoal', 'Semana 19', 'Participar do Rotary é uma oportunidade singular para o crescimento pessoal e profissional. Ao se envolver em projetos desafiadores, os membros desenvolvem habilidades de liderança, comunicação e resolução de problemas, aprimorando sua capacidade de transformar realidades. Essa experiência enriquecedora vai além do ambiente de trabalho, promovendo autoconhecimento, resiliência e a confiança necessária para enfrentar desafios. O crescimento pessoal no Rotary é impulsionado pelo aprendizado contínuo e pelo convívio com pessoas que inspiram e motivam, criando líderes mais preparados e comprometidos com a transformação social.'),
(20, 'Capacitação e Treinamento', 'Semana 20', 'O investimento em capacitação e treinamento é uma prioridade no Rotary , garantindo que cada membro esteja preparado para liderar e inovar . Por meio de workshops, palestras e cursos, os rotarianos têm acesso a conhecimentos que aprimoram suas habilidades e expandem suas visões. Esse processo de aprendizagem contínua fortalece o senso de responsabilidade e a capacidade de planejar projetos de impacto. Ao capacitar seus membros, o Rotary assegura que cada ação seja realizada com excelência, contribuindo para a transformação social e o desenvolvimento sustentável das comunidades atendidas.'),
(21, 'Envolvimento Comunitário', 'Semana 21', 'O envolvimento da comunidade é a essência que legitima as ações do Rotary . Ao dialogar com os moradores e identificar as reais necessidades locais, os rotarianos estruturam projetos que fazem a diferença. Essa proximidade cria um ambiente de confiança, onde a população se sente parte ativa das iniciativas, colaborando e contribuindo para o sucesso dos projetos. O engajamento comunitário fortalece os laços sociais e permite que as ações sejam adaptadas à realidade de cada região, garantindo resultados duradouros e transformadores.'),
(22, 'O Rotary e a Educação', 'Semana 22', 'Acreditamos que a educação é a chave para um futuro melhor . O Rotary apoia e promove iniciativas que ampliam o acesso ao ensino, incentivam a qualificação profissional e despertam o interesse pelo conhecimento. Ao investir na educação, os rotarianos contribuem para a formação de cidadãos críticos e conscientes, capazes de enfrentar os desafios do mundo moderno. Essa ação não só melhora a realidade de cada indivíduo, mas também fortalece a base social, preparando gerações para construir uma sociedade mais próspera e justa.'),
(23, 'Sustentabilidade', 'Semana 23', 'A sustentabilidade permeia cada projeto do Rotary , refletindo o compromisso com o desenvolvimento equilibrado e a preservação do meio ambiente. Ao planejar iniciativas que respeitam os recursos naturais e promovem o uso consciente, os rotarianos garantem benefícios a longo prazo para as comunidades. Essa postura responsável alia inovação e ética, demonstrando que é possível unir progresso e respeito à natureza. Com cada ação sustentável, o Rotary deixa um legado que contribui para a construção de um futuro mais harmonioso e resiliente para as próximas gerações.'),
(24, 'Rotary e a Saúde', 'Semana 24', 'A saúde é uma prioridade vital no Rotary , que desenvolve projetos voltados para a promoção do bem-estar e a prevenção de doenças. Campanhas de vacinação, programas de prevenção e ações de apoio em situações de emergência são planejados com base nas necessidades das comunidades. Essas iniciativas, realizadas com cuidado e comprometimento, buscam melhorar a qualidade de vida e salvar vidas. Ao investir em saúde, o Rotary reafirma seu compromisso com a dignidade humana, demonstrando que cada ação, por menor que seja, pode fazer a diferença na vida de alguém.'),
(25, 'Cultura e Diversidade', 'Semana 25', 'Celebrar a cultura e a diversidade é fundamental para o Rotary , que enxerga na pluralidade uma fonte inesgotável de aprendizado e inspiração. A convivência entre pessoas de diferentes origens enriquece os debates e amplia horizontes, promovendo a tolerância e o respeito mútuo. Projetos que valorizam tradições e incentivam a inclusão demonstram que a diversidade fortalece a coesão social e impulsiona a criatividade. Ao abraçar a cultura e a diversidade, o Rotary constrói uma sociedade mais justa, vibrante e aberta às transformações necessárias para o progresso.'),
(26, 'Transparência', 'Semana 26', 'A transparência é um valor inegociável no Rotary , refletindo o compromisso com a ética e a prestação de contas em todas as ações. Cada projeto e cada recurso são geridos com clareza e responsabilidade, fortalecendo a confiança dos membros e da comunidade. Essa conduta exemplar assegura que o trabalho rotário seja sempre pautado pela integridade, inspirando parceiros e voluntários a contribuírem com segurança e entusiasmo. A transparência, assim, não só legitima as iniciativas, mas também consolida a credibilidade e o compromisso com o bem-estar coletivo.'),
(27, 'A Importância do Voluntariado', 'Semana 27', 'O voluntariado é a essência que impulsiona a transformação no Rotary . Ao dedicar tempo e energia para servir o próximo, cada membro contribui para a construção de uma sociedade mais justa e solidária. Essa prática enriquece tanto a comunidade quanto a vida pessoal dos voluntários, que experimentam o poder do compromisso e da empatia. No Rotary , o ato de voluntariar-se é celebrado como uma expressão de amor e responsabilidade, inspirando a continuidade de projetos que transformam desafios em oportunidades para o bem comum.'),
(28, 'Histórias Inspiradoras', 'Semana 28', 'As histórias inspiradoras dos rotarianos são testemunhos vivos do impacto que o serviço pode ter. Relatos de superação, dedicação e transformação são compartilhados em nossos encontros, motivando cada novo membro a acreditar no poder das ações simples para mudar vidas. Essas narrativas demonstram que, mesmo diante de desafios, o compromisso com o próximo gera resultados surpreendentes. Ao ouvir essas histórias, somos lembrados de que cada gesto, por menor que pareça, pode ser o ponto de partida para um legado de esperança e renovação.'),
(29, 'O Rotary no Brasil', 'Semana 29', 'A trajetória do Rotary no Brasil é marcada por iniciativas que transformaram comunidades e promoveram a melhoria da qualidade de vida. Com clubes espalhados por diversas regiões, a adaptação dos valores rotários às realidades locais evidencia o comprometimento dos membros com o serviço e a solidariedade. Essa história de sucesso é construída dia após dia, por meio do trabalho coletivo e da dedicação de rotarianos que, com ética e paixão, contribuem para o desenvolvimento social e cultural do nosso país.'),
(30, 'Conexões Internacionais', 'Semana 30', 'As conexões internacionais proporcionadas pelo Rotary ampliam nossos horizontes e enriquecem cada projeto. Ao estabelecer laços com clubes de outros países, os rotarianos compartilham conhecimentos, recursos e experiências que potencializam as ações locais. Essa rede global fortalece o sentimento de pertencimento a uma comunidade internacional, comprometida com a paz e o desenvolvimento sustentável. Juntas, essas conexões demonstram que, quando unimos esforços além das fronteiras, somos capazes de transformar desafios globais em oportunidades de cooperação e progresso.'),
(31, 'Uso de Tecnologia', 'Semana 31', 'A tecnologia tem sido uma aliada poderosa no fortalecimento das ações rotárias. Ferramentas digitais facilitam a comunicação, a organização de eventos e a divulgação de projetos, permitindo que as iniciativas alcancem um público cada vez maior . Ao incorporar inovações, os rotarianos tornam-se mais eficientes e conectados, integrando tradição e modernidade para promover mudanças reais. Esse uso consciente da tecnologia evidencia o compromisso do Rotary em evoluir e se adaptar aos desafios contemporâneos, sem jamais perder de vista seus valores fundamentais.'),
(32, 'Inovação Social', 'Semana 32', 'A inovação social no Rotary é o motor que impulsiona a criação de soluções criativas para desafios antigos. Estimular o pensamento “fora da caixa” permite o desenvolvimento de projetos que não apenas resolvem problemas imediatos, mas também geram transformações duradouras. Essa busca constante por novas abordagens é incentivada em cada encontro, onde o conhecimento e a experiência se unem para reinventar estratégias de ação. Com a inovação social, o Rotary reafirma seu compromisso com um futuro mais justo, sustentável e cheio de possibilidades.'),
(33, 'A Arte de Servir', 'Semana 33', 'Servir é muito mais que uma ação; é uma verdadeira arte que envolve sensibilidade, dedicação e amor ao próximo. No Rotary , cada gesto de auxílio é uma expressão de humanidade que transforma vidas e inspira mudanças. Essa arte de servir se manifesta na forma de projetos, na disposição em ajudar e na vontade de fazer a diferença, criando um ambiente de solidariedade e empatia. Ao praticar essa arte, os rotarianos demonstram que o serviço é uma obra contínua, capaz de iluminar caminhos e aquecer corações.'),
(34, 'Desenvolvimento de Projetos', 'Semana 34', 'No Rotary , o desenvolvimento de projetos é um processo estruturado que começa com a identificação de necessidades reais e passa pelo planejamento, execução e avaliação cuidadosa das ações. Cada projeto é concebido para gerar resultados mensuráveis e duradouros, sempre contando com a colaboração de parceiros e a mobilização dos recursos disponíveis. Esse método sistemático não só garante a eficácia das iniciativas, mas também fortalece a credibilidade do clube, demonstrando que, com organização e comprometimento, podemos transformar desafios em conquistas significativas.'),
(35, 'Rotary e o Empreendedorismo', 'Semana 35', 'Ao incentivar o espírito empreendedor , o Rotary estimula a criação de soluções inovadoras para problemas sociais. Essa junção entre empreendedorismo e serviço promove a transformação de ideias em projetos concretos que impulsionam o desenvolvimento econômico e social. Os rotarianos, ao adotarem uma postura empreendedora, aprendem a identificar oportunidades onde outros veem dificuldades, criando iniciativas que geram valor para a comunidade e inspiram uma cultura de inovação e responsabilidade.'),
(36, 'Valores em Ação', 'Semana 36', 'Ver os valores rotários em ação é testemunhar o compromisso diário com a ética, a integridade e o serviço ao próximo. Cada projeto, cada reunião e cada iniciativa revelam como os princípios de amizade, respeito e solidariedade são vivenciados na prática. Essa manifestação dos valores inspira confiança e engaja os membros, demonstrando que o Rotary não é apenas uma instituição, mas uma filosofia de vida que transforma sonhos em realidades concretas e contribui para a construção de um mundo melhor .'),
(37, 'O Papel da Mulher no Rotary', 'Semana 37', 'A participação cada vez maior das mulheres no Rotary tem enriquecido a organização com novas perspectivas, habilidades e sensibilidades. As rotarianas, por meio de sua atuação dedicada e inovadora, contribuem significativamente para o desenvolvimento de projetos e para a promoção da igualdade de oportunidades. Esse papel fundamental evidencia que a diversidade de gênero fortalece o grupo, fomenta o debate e constrói um ambiente mais inclusivo, onde cada voz é valorizada e onde o compromisso com a transformação social se amplia e se torna ainda mais robusto.'),
(38, 'Inclusão Social', 'Semana 38', 'A inclusão social é uma meta indispensável para a construção de comunidades justas e equilibradas. O Rotary desenvolve projetos que promovem a integração de pessoas de diferentes origens, condições e habilidades, garantindo que todos tenham acesso às mesmas oportunidades. Essa abordagem inclusiva fortalece os laços comunitários e estimula o respeito à diversidade, mostrando que a união de esforços para eliminar barreiras sociais é fundamental para transformar realidades e construir um ambiente onde cada indivíduo possa florescer e contribuir para o bem comum.'),
(39, 'Desafios e Superações', 'Semana 39', 'Os desafios enfrentados no caminho do serviço são oportunidades para demonstrar resiliência, criatividade e união. Cada obstáculo superado pelo Rotary se transforma em aprendizado e em inspiração para novos projetos. Essa trajetória de superação fortalece o espírito coletivo e comprova que, mesmo diante das adversidades, o compromisso com o bem-estar da comunidade é inabalável. Ao celebrar cada vitória, por menor que seja, os rotarianos reafirmam sua determinação em transformar dificuldades em marcos de progresso e esperança para todos.'),
(40, 'O Rotary e o Meio Ambiente', 'Semana 40', 'O compromisso com o meio ambiente está presente em cada ação do Rotary , que busca promover a sustentabilidade e a preservação dos recursos naturais. Projetos de educação ecológica, campanhas de conscientização e iniciativas para o uso responsável dos recursos demonstram que o respeito à natureza é fundamental para garantir um futuro equilibrado. Ao unir esforços para proteger o planeta, os rotarianos reforçam a mensagem de que desenvolvimento e preservação podem caminhar lado a lado, assegurando qualidade de vida para as presentes e futuras gerações.'),
(41, 'Tradições Rotárias', 'Semana 41', 'As tradições do Rotary são elementos que reforçam a identidade e a união dos membros. Rituais, celebrações e a transmissão de experiências de geração em geração criam um senso de pertencimento que fortalece o espírito de serviço. Essas práticas, que honram a história e os ideais da organização, inspiram os rotarianos a manter viva a chama da solidariedade e do compromisso ético. Ao celebrar suas tradições, o Rotary perpetua um legado de amizade, respeito e dedicação que transcende o tempo.'),
(42, 'Celebrando Conquistas', 'Semana 42', 'Cada conquista no Rotary é motivo para celebrar , pois representa o esforço coletivo e o comprometimento com a transformação social. Ao reconhecer os resultados dos projetos e as vitórias alcançadas, os rotarianos se inspiram mutuamente a seguir em frente e a superar novos desafios. Essa celebração fortalece o espírito de equipe e reafirma a importância de cada contribuição individual, demonstrando que, juntos, somos capazes de construir um legado de realizações e esperança que beneficia toda a comunidade.'),
(43, 'O Poder da Amizade', 'Semana 43', 'A amizade é um dos maiores tesouros que o Rotary oferece. Ela transcende os encontros formais e transforma a convivência em um ambiente de apoio mútuo e inspiração contínua. A partir do estabelecimento de laços sinceros, os membros encontram na amizade a motivação para enfrentar desafios e para celebrar cada pequena vitória. Essa rede de afeto e confiança é o alicerce que sustenta as ações do clube, evidenciando que, quando amigos se unem em prol do bem comum, a capacidade de transformar realidades se torna infinita.'),
(44, 'Eventos Regionais', 'Semana 44', 'Os eventos regionais promovem a integração entre clubes e a troca de experiências entre rotarianos de diversas localidades. Esses encontros, que incluem debates, workshops e atividades de networking, enriquecem o conhecimento de cada participante e fortalecem os laços da rede rotária. Ao compartilhar boas práticas e histórias de sucesso, os eventos regionais inspiram novas ideias e possibilitam parcerias que potencializam os projetos locais. Assim, cada encontro regional contribui para a construção de uma comunidade unida e comprometida com o desenvolvimento social.'),
(45, 'Princípios Éticos', 'Semana 45', 'Os princípios éticos são a base que sustenta todas as ações do Rotary . A integridade, a honestidade e o respeito mútuo orientam cada decisão e projeto, assegurando que as iniciativas sejam realizadas com transparência e responsabilidade. Ao seguir esses valores, os rotarianos constroem um ambiente de confiança e respeito, onde cada ação reflete o compromisso com a justiça e o bem-estar coletivo. Esses princípios não apenas norteiam a conduta individual, mas também elevam o padrão ético de toda a organização.'),
(46, 'Comunicação Eficaz', 'Semana 46', 'Uma comunicação eficaz é essencial para o sucesso de qualquer projeto rotário. Transmitir ideias com clareza, compartilhar experiências e mobilizar recursos de forma objetiva fortalece os laços entre os membros e amplia o alcance das iniciativas. No Rotary , investir em uma comunicação transparente e assertiva é fundamental para engajar tanto os integrantes quanto a comunidade externa. Essa troca de informações de forma fluida potencializa a colaboração e garante que cada mensagem contribua para a realização de ações transformadoras e o fortalecimento do espírito de serviço.'),
(47, 'O Rotary e a Juventude', 'Semana 47', 'O Rotary acredita no poder transformador da juventude e investe em programas que incentivam a participação ativa dos jovens. Por meio de iniciativas específicas, os rotarianos oferecem oportunidades de aprendizado, liderança e desenvolvimento pessoal, preparando as novas gerações para enfrentar os desafios do futuro. Essa integração gera um ambiente dinâmico e inovador , onde a energia e as ideias dos jovens se unem à experiência dos mais antigos, criando uma sinergia que impulsiona projetos de impacto social e fomenta uma cultura de compromisso e renovação.'),
(48, 'Responsabilidade Social', 'Semana 48', 'A responsabilidade social é o alicerce sobre o qual o Rotary constrói suas iniciativas. Cada ação é pensada para contribuir de maneira efetiva para o bem-estar da comunidade, promovendo a justiça, a inclusão e o desenvolvimento humano. Os rotarianos, conscientes do papel transformador que possuem, atuam com ética e comprometimento, demonstrando que a dedicação ao próximo é uma forma poderosa de construir um futuro mais equilibrado e humano. Essa responsabilidade é a expressão do compromisso com a transformação e a melhoria contínua da sociedade.'),
(49, 'A Importância do Planejamento', 'Semana 49', 'O sucesso de cada projeto no Rotary está fundamentado em um planejamento cuidadoso e estratégico. Identificar necessidades, definir metas claras, organizar recursos e estabelecer prazos são etapas essenciais para transformar ideias em ações concretas e bem-sucedidas. Esse processo de planejamento não só otimiza os resultados, mas também reforça o comprometimento dos membros com a execução de iniciativas que realmente fazem a diferença. Ao valorizar cada etapa do planejamento, o Rotary demonstra que a organização e o comprometimento são a chave para a transformação social.'),
(50, 'Trabalho em Equipe', 'Semana 50', 'O trabalho em equipe é a base do espírito rotário. Quando os membros se unem, combinando suas habilidades e experiências, os resultados alcançados superam quaisquer desafios. A cooperação e o apoio mútuo criam um ambiente onde cada ideia é valorizada e cada projeto é impulsionado pela força do grupo. Essa sinergia não só potencializa as ações, mas também fortalece os laços de amizade e confiança, provando que, juntos, somos capazes de transformar sonhos em realidades e construir um legado de serviço e solidariedade.'),
(51, 'Oportunidades de Crescimento', 'Semana 51', 'Ser parte do Rotary é abrir portas para inúmeras oportunidades de crescimento pessoal e profissional. Ao se envolver em projetos desafiadores e interagir com uma rede diversa de líderes, os rotarianos ampliam seus horizontes e desenvolvem habilidades essenciais para o futuro. Cada experiência no clube é uma chance de aprender , inovar e se reinventar , contribuindo para o aprimoramento contínuo de cada indivíduo. Essa busca pelo desenvolvimento integral inspira os membros a almejarem sempre o melhor , tanto na carreira quanto na vida pessoal.'),
(52, 'Legado Rotário', 'Semana 52', 'O legado do Rotary é construído a cada ação e a cada projeto que transforma realidades. Ao dedicar-se ao serviço, os rotarianos deixam uma marca indelével de solidariedade e comprometimento com o bem comum. Esse legado não se resume apenas aos resultados alcançados, mas também ao exemplo de vida que inspira futuras gerações. Trabalhar para um mundo melhor , pautado na ética, na amizade e na paixão pelo serviço, é a essência que perpetua o legado rotário e reafirma a missão de transformar o presente e construir um futuro repleto de esperança e justiça. Esses textos ampliados foram concebidos para serem lidos durante os protocolos das reuniões, proporcionando reflexões que ressoam com os valores do Rotary e fortalecem o compromisso com a transformação social. Se desejar ajustes ou a inclusão de mais detalhes em algum tópico específico, estou à disposição para colaborar .');

-- --------------------------------------------------------

--
-- Estrutura para tabela `presentes_reuniao`
--

CREATE TABLE `presentes_reuniao` (
  `id` int(11) NOT NULL,
  `id_reuniao` int(11) NOT NULL,
  `id_pessoa` int(11) NOT NULL,
  `presente` enum('s','n') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `presentes_reuniao`
--

INSERT INTO `presentes_reuniao` (`id`, `id_reuniao`, `id_pessoa`, `presente`) VALUES
(41, 21, 1, 's'),
(42, 21, 2, 'n');

-- --------------------------------------------------------

--
-- Estrutura para tabela `protocolo`
--

CREATE TABLE `protocolo` (
  `id` int(11) NOT NULL,
  `titulo` varchar(100) NOT NULL,
  `conteudo` text NOT NULL,
  `tipo` varchar(100) NOT NULL,
  `data_evento` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `protocolo`
--

INSERT INTO `protocolo` (`id`, `titulo`, `conteudo`, `tipo`, `data_evento`) VALUES
(10, 'Protocolo 2 Reunião Ordinária', '<p style=\"text-align:center;\"><strong>Protocolo de Reunião Ordinária</strong><br><strong>Reunião Ordinária No 12 - Ano Rotário 2025-26</strong></p><p>Boa tarde, Companheiros!<br>Sejam todos bem-vindos à 2 reunião ordinária do Ano Rotário 2025-26 do Rotaract<br>Club Erechim Paiol Grande, presidida pelo companheiro Eduardo Henrique.</p><p>As datas comemorativas da semana são:<br>Terça-feira, Dia 04: Dia do Inventor<br>Quarta-feira, Dia 05: Dia do Cinema Brasileiro<br>Quinta-feira, Dia 06: Dia Mundial do Interact<br>Sexta-feira, Dia 07: Dia do Radialista<br>Sábado, Dia 08: Dia Mundial do Urbanismo<br>Domingo, Dia 09: Dia Mundial da Liberdade<br>Segunda-feira, Dia 10: Dia do Trigo<br>&nbsp;</p><p>Faz presente também os convidados&nbsp;</p><p>No momento rotário da semana vamos falar sobre:<br>Os encontros dos clubes rotários são momentos essenciais para fortalecer a rede, planejar ações e partilhar experiências. Nessas reuniões, os membros debatem ideias, atualizam-se sobre os projetos em andamento e definem estratégias para responder às demandas da comunidade. Esse ambiente de diálogo e cooperação não só amplia o conhecimento de cada participante, mas também solidifica os laços de amizade e o compromisso com o serviço, tornando cada encontro uma fonte de inspiração para novas iniciativas.</p><p>Nada mais a declarar encerro aqui os serviços de protocolo, obrigado pela atenção.</p>', '1', '2025-11-05');

-- --------------------------------------------------------

--
-- Estrutura para tabela `relatorios`
--

CREATE TABLE `relatorios` (
  `id` int(11) NOT NULL,
  `titulo` varchar(250) NOT NULL,
  `descricao` varchar(250) NOT NULL,
  `parametros` enum('s','n') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Despejando dados para a tabela `relatorios`
--

INSERT INTO `relatorios` (`id`, `titulo`, `descricao`, `parametros`) VALUES
(1, 'Faltas por Mês', 'Faltas por associados de um mês específico.', 's'),
(2, 'Faltas por semestre', 'Faltas por associados nos últimos seis meses.', 's'),
(3, 'Faltas por Ano Rotário', 'Faltas por associados durante todo o decorrer do ano rotário.', 's'),
(4, 'Mensalidade Pendentes', 'Mensalidades pendentes de pagamento de cada associado e o valor total pendente.', 's'),
(5, 'Mensalidade por Associado', 'Pagamento das mensalidade de um associado específico.', 's'),
(6, 'Valores por mês', 'Mensalidades pagas, pendentes e isentas de um mês especifico.', 's'),
(7, 'Associados por Status', 'Relação de associados com um status específico.', 's'),
(8, 'Associados por Idade', 'Relação de associados com divisão por idade.', 'n'),
(9, 'Associados por Sexo', 'Relação de associados com divisão por sexo.', 'n');

-- --------------------------------------------------------

--
-- Estrutura para tabela `reuniao`
--

CREATE TABLE `reuniao` (
  `id` int(11) NOT NULL,
  `numero_reuniao` int(11) NOT NULL,
  `titulo` varchar(250) NOT NULL,
  `data_reuniao` date NOT NULL,
  `horario_reuniao` varchar(5) NOT NULL,
  `id_ano_rotario` int(11) NOT NULL,
  `local` varchar(250) NOT NULL,
  `periodicidade` enum('s','m','t') NOT NULL,
  `pauta` text DEFAULT NULL,
  `id_modelo` int(11) DEFAULT NULL,
  `ata` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `reuniao`
--

INSERT INTO `reuniao` (`id`, `numero_reuniao`, `titulo`, `data_reuniao`, `horario_reuniao`, `id_ano_rotario`, `local`, `periodicidade`, `pauta`, `id_modelo`, `ata`) VALUES
(20, 1, 'Apresentação do TCC', '2025-11-25', '17:10', 1, 'URI Campus II', 's', '', 4, '<p style=\"text-align:center;\"><span style=\"background-color:transparent;color:#000000;\"><strong>Ata da xxxx</strong></span><span style=\"background-color:transparent;color:#ff0000;\"><strong>&nbsp;</strong></span><span style=\"background-color:transparent;color:#000000;\"><strong>reunião ordinária do Rotaract Club Erechim Paiol Grande do ano rotário dois mil e vinte e cinco, vinte e seis.</strong></span></p><p>&nbsp;</p><p style=\"text-align:justify;\"><span style=\"background-color:transparent;color:#000000;\">Ao vigésimo quinto</span><span style=\"background-color:transparent;color:#ff0000;\">&nbsp;</span><span style=\"background-color:transparent;color:#000000;\">dia do mês de março</span><span style=\"background-color:transparent;color:#ff0000;\">&nbsp;</span><span style=\"background-color:transparent;color:#000000;\">de dois mil e vinte e cinco, na Casa da Amizade, sob coordenação do Presidente Daniel Didoné, reuniram-se os companheiros e convidados que integram o Rotaract Club Erechim Paiol Grande, para discutir a seguinte pauta:<strong> 1) Leitura da Ata:&nbsp;</strong>O companheiro Tauan realizou a leitura da ata da reunião anterior para a ciência de todos os associados sobre os últimos assuntos abordados.<strong>&nbsp;</strong>&nbsp;<strong>2) Protocolo:&nbsp;</strong>A protocolo do ano rotário dois mil e vinte e quatro, vinte cinco, Luiza, realizou a leitura do protocolo da semana.&nbsp;3) Rally:&nbsp;O evento foi um grande sucesso, alcançando a impressionante marca de setecentos e oitenta e oito quilos de comida vendidos, o que destacou a relevância e o impacto da nossa ação. O vice-presidente Dani parabenizou a equipe pelo comprometimento, ressaltando o esforço de todos em superar a timidez e oferecer os produtos de maneira proativa. A companheira Manoela também manifestou sua satisfação com o resultado do evento, elogiando especialmente os novos membros pela participação ativa. Luiza complementou as palavras de Manoela, reforçando os elogios e destacando o empenho coletivo. O companheiro Gabriel trouxe uma contribuição valiosa ao sugerir que, para o próximo ano, haja uma organização mais detalhada dos horários, garantindo maior eficiência no atendimento e no desempenho geral.&nbsp;<strong>4) Pizzas:</strong> Até o momento, foram registradas dezesseis pizzas vendidas, mas foi enfatizada a necessidade de intensificar os esforços para alcançar uma meta maior, assegurando os recursos financeiros necessários para as atividades do clube. Daniel ficou encarregado de entrar em contato com os companheiros afastados para distribuir os blocos de vendas, ampliando o alcance da campanha. Foi também sugerido que o pessoal do Querência seja consultado sobre a possibilidade de doarem sacolinhas plásticas, que facilitarão a logística de entrega das pizzas. Daniel reiterou que, como forma de preservar a boa imagem do clube, será entregue uma pizza de cortesia, financiada de forma voluntária pelos companheiros Daniel e Camargo, às pessoas que tiveram uma experiência insatisfatória na compra de galeto e massa, demonstrando o comprometimento do clube com a qualidade e a satisfação dos seus apoiadores.</span></p><p style=\"text-align:justify;\"><span style=\"background-color:transparent;color:#000000;\">Nada mais a tratar, lavrou-se a presente ata. Erechim, dezoito de maio de dois mil e vinte e cinco</span></p><p>&nbsp;</p><figure class=\"table\" style=\"float:left;\"><table class=\"ck-table-resized\"><colgroup><col style=\"width:50%;\"><col style=\"width:50%;\"></colgroup><tbody><tr><td style=\"padding:0pt 5.4pt;vertical-align:top;\"><p style=\"text-align:center;\"><span style=\"background-color:transparent;color:#000000;\">Daniel Didoné</span></p><p style=\"text-align:center;\"><span style=\"background-color:transparent;color:#000000;\">Presidente do Rotaract Club</span></p><p style=\"text-align:center;\"><span style=\"background-color:transparent;color:#000000;\">Erechim Paiol Grande</span></p><p style=\"text-align:center;\"><span style=\"background-color:transparent;color:#000000;\">Ano Rotário 2025-26</span></p></td><td style=\"padding:0pt 5.4pt;vertical-align:top;\"><p style=\"text-align:center;\"><span style=\"background-color:transparent;color:#000000;\">Tauan Sérgio Flach</span></p><p style=\"text-align:center;\"><span style=\"background-color:transparent;color:#000000;\">Secretário do Rotaract Club</span></p><p style=\"text-align:center;\"><span style=\"background-color:transparent;color:#000000;\">Erechim Paiol Grande</span></p><p style=\"text-align:center;\"><span style=\"background-color:transparent;color:#000000;\">Ano Rotário 2025-26</span></p></td></tr></tbody></table></figure>'),
(21, 2, 'Reunião de teste', '2025-12-03', '17:40', 1, 'Campus 2', 's', '<p>Pauta da reunião de teste</p>', 5, '<p>Nome do presidente: <strong>Eduardo Henrique</strong></p><p>Email do presidente:<strong> 101014@aluno.uricer.edu.br</strong></p><p>Data de nascimento: <i>000000</i></p>');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `ano_rotario`
--
ALTER TABLE `ano_rotario`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unico_ativo` (`ativo_flag`);

--
-- Índices de tabela `cargo`
--
ALTER TABLE `cargo`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `cargo_pessoa`
--
ALTER TABLE `cargo_pessoa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pessoa` (`id_pessoa`) USING BTREE,
  ADD KEY `fk_cargo` (`id_cargo`) USING BTREE;

--
-- Índices de tabela `datas_comemorativas`
--
ALTER TABLE `datas_comemorativas`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `modelo_documento`
--
ALTER TABLE `modelo_documento`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `pagamento_mensalidade`
--
ALTER TABLE `pagamento_mensalidade`
  ADD PRIMARY KEY (`id_pagamento`),
  ADD KEY `fk_pessoa` (`id_pessoa`),
  ADD KEY `fk_ano` (`id_ano_rotario`);

--
-- Índices de tabela `permissao`
--
ALTER TABLE `permissao`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `permissao_cargo`
--
ALTER TABLE `permissao_cargo`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_cargo` (`id_cargo`) USING BTREE,
  ADD KEY `fk_permissao` (`id_permissao`);

--
-- Índices de tabela `pessoa`
--
ALTER TABLE `pessoa`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `pilulas_rotarias`
--
ALTER TABLE `pilulas_rotarias`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `presentes_reuniao`
--
ALTER TABLE `presentes_reuniao`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_reuniao` (`id_reuniao`),
  ADD KEY `fk_pessoa` (`id_pessoa`);

--
-- Índices de tabela `protocolo`
--
ALTER TABLE `protocolo`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `relatorios`
--
ALTER TABLE `relatorios`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `reuniao`
--
ALTER TABLE `reuniao`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_ano` (`id_ano_rotario`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `ano_rotario`
--
ALTER TABLE `ano_rotario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de tabela `cargo`
--
ALTER TABLE `cargo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `cargo_pessoa`
--
ALTER TABLE `cargo_pessoa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `datas_comemorativas`
--
ALTER TABLE `datas_comemorativas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=357;

--
-- AUTO_INCREMENT de tabela `modelo_documento`
--
ALTER TABLE `modelo_documento`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `pagamento_mensalidade`
--
ALTER TABLE `pagamento_mensalidade`
  MODIFY `id_pagamento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT de tabela `permissao`
--
ALTER TABLE `permissao`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de tabela `permissao_cargo`
--
ALTER TABLE `permissao_cargo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT de tabela `pessoa`
--
ALTER TABLE `pessoa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `pilulas_rotarias`
--
ALTER TABLE `pilulas_rotarias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT de tabela `presentes_reuniao`
--
ALTER TABLE `presentes_reuniao`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT de tabela `protocolo`
--
ALTER TABLE `protocolo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de tabela `relatorios`
--
ALTER TABLE `relatorios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de tabela `reuniao`
--
ALTER TABLE `reuniao`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `cargo_pessoa`
--
ALTER TABLE `cargo_pessoa`
  ADD CONSTRAINT `cargo_pessoa_ibfk_1` FOREIGN KEY (`id_pessoa`) REFERENCES `pessoa` (`id`),
  ADD CONSTRAINT `cargo_pessoa_ibfk_2` FOREIGN KEY (`id_cargo`) REFERENCES `cargo` (`id`);

--
-- Restrições para tabelas `pagamento_mensalidade`
--
ALTER TABLE `pagamento_mensalidade`
  ADD CONSTRAINT `pagamento_mensalidade_ibfk_1` FOREIGN KEY (`id_pessoa`) REFERENCES `pessoa` (`id`),
  ADD CONSTRAINT `pagamento_mensalidade_ibfk_2` FOREIGN KEY (`id_ano_rotario`) REFERENCES `ano_rotario` (`id`);

--
-- Restrições para tabelas `permissao_cargo`
--
ALTER TABLE `permissao_cargo`
  ADD CONSTRAINT `permissao_cargo_ibfk_1` FOREIGN KEY (`id_cargo`) REFERENCES `cargo` (`id`),
  ADD CONSTRAINT `permissao_cargo_ibfk_2` FOREIGN KEY (`id_permissao`) REFERENCES `permissao` (`id`) ON UPDATE CASCADE;

--
-- Restrições para tabelas `presentes_reuniao`
--
ALTER TABLE `presentes_reuniao`
  ADD CONSTRAINT `presentes_reuniao_ibfk_1` FOREIGN KEY (`id_pessoa`) REFERENCES `pessoa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `presentes_reuniao_ibfk_2` FOREIGN KEY (`id_reuniao`) REFERENCES `reuniao` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Restrições para tabelas `reuniao`
--
ALTER TABLE `reuniao`
  ADD CONSTRAINT `reuniao_ibfk_1` FOREIGN KEY (`id_ano_rotario`) REFERENCES `ano_rotario` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
