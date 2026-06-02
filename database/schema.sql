-- Grupo Croácia — Schema completo
-- MySQL 5.7+ / utf8mb4
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ============= USUARIOS =============
DROP TABLE IF EXISTS usuarios;
CREATE TABLE usuarios (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL,
  role ENUM('admin','editor') NOT NULL DEFAULT 'editor',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Usuário admin padrão — TROQUE A SENHA imediatamente após o primeiro login.
-- O hash abaixo corresponde a uma senha inicial documentada apenas no deploy/onboarding privado.
INSERT INTO usuarios (nome, email, senha, role) VALUES
('Administrador', 'admin@grupocroacia.com.br', '$2y$10$nHah.DqnGq7iKtsXnvGOSOOf3HfSbf34bwNLzUQykSh4TFUbam/6a', 'admin');

-- ============= CATEGORIAS EQUIPAMENTOS =============
DROP TABLE IF EXISTS categorias_equipamentos;
CREATE TABLE categorias_equipamentos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  slug VARCHAR(100) NOT NULL UNIQUE,
  tipo ENUM('linha_leve','linha_profissional') NOT NULL DEFAULT 'linha_profissional',
  icone VARCHAR(50) DEFAULT NULL,
  ordem INT NOT NULL DEFAULT 0,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO categorias_equipamentos (nome, slug, tipo, icone, ordem) VALUES
('Concretagem', 'concretagem', 'linha_profissional', 'box', 1),
('Elevação', 'elevacao', 'linha_profissional', 'crane', 2),
('Perfuração', 'perfuracao', 'linha_profissional', 'wrench', 3),
('Compactação', 'compactacao', 'linha_profissional', 'gear', 4),
('Estrutura Metálica', 'estrutura-metalica', 'linha_profissional', 'box', 5),
('Pintura', 'pintura', 'linha_leve', 'box', 6),
('Esgotamento e Drenagem', 'esgotamento-drenagem', 'linha_profissional', 'gear', 7),
('Geradores', 'geradores', 'linha_profissional', 'gear', 8),
('Carpintaria', 'carpintaria', 'linha_leve', 'wrench', 9),
('Transporte', 'transporte', 'linha_profissional', 'truck', 10),
('Fundação', 'fundacao', 'linha_profissional', 'box', 11),
('Entulho', 'entulho', 'linha_leve', 'box', 12),
('Revestimento', 'revestimento', 'linha_leve', 'wrench', 13);

-- ============= EQUIPAMENTOS =============
DROP TABLE IF EXISTS equipamentos;
CREATE TABLE equipamentos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  categoria_id INT UNSIGNED NOT NULL,
  nome VARCHAR(200) NOT NULL,
  slug VARCHAR(200) NOT NULL UNIQUE,
  descricao TEXT,
  especificacoes TEXT,
  imagem VARCHAR(255) DEFAULT NULL,
  imagem_thumb VARCHAR(255) DEFAULT NULL,
  destaque TINYINT(1) NOT NULL DEFAULT 0,
  tipo ENUM('locacao','venda','ambos') NOT NULL DEFAULT 'locacao',
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_eq_categoria (categoria_id),
  KEY idx_eq_destaque (destaque, ativo),
  CONSTRAINT fk_eq_categoria FOREIGN KEY (categoria_id) REFERENCES categorias_equipamentos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO equipamentos (categoria_id, nome, slug, descricao, especificacoes, destaque, tipo) VALUES
(1, 'Betoneira 400L Profissional', 'betoneira-400l-profissional', 'Betoneira de 400 litros para concretagem em obras de médio e grande porte. Motor robusto, tambor reforçado e operação contínua.', "Capacidade: 400L\nMotor: 2 HP\nVoltagem: 220V monofásico\nPeso: 165 kg\nTambor: aço reforçado", 1, 'ambos'),
(4, 'Compactador de Solo Tipo Sapo', 'compactador-solo-tipo-sapo', 'Compactador a diesel para compactação de aterros, valetas e bases. Alta produtividade em terrenos difíceis.', "Peso: 78 kg\nMotor: Diesel Yanmar\nFrequência: 700 golpes/min\nPlaca: 285 x 335 mm", 1, 'locacao'),
(1, 'Vibrador de Imersão para Concreto', 'vibrador-imersao-concreto', 'Vibrador de imersão com mangote flexível para adensamento perfeito do concreto em pilares, vigas e lajes.', "Mangote: 5 metros\nVoltagem: 220V\nPotência: 1500W\nDiâmetro da agulha: 38 mm", 1, 'locacao'),
(5, 'Andaime Fachadeiro Galvanizado', 'andaime-fachadeiro-galvanizado', 'Sistema modular de andaime fachadeiro em aço galvanizado. Montagem rápida, alta segurança e durabilidade.', "Módulo: 1,5m\nMaterial: aço galvanizado\nCarga máxima por nível: 200 kg/m²\nCom certificado NR-18", 1, 'locacao'),
(4, 'Placa Vibratória Reversível', 'placa-vibratoria-reversivel', 'Placa vibratória reversível com avanço/recuo, ideal para compactação de areia, brita e solos coesivos.', "Peso: 180 kg\nForça centrífuga: 35 kN\nVelocidade: 25 m/min\nMotor: gasolina 9 HP", 1, 'ambos'),
(8, 'Gerador a Diesel Silenciado 15 kVA', 'gerador-diesel-silenciado-15kva', 'Gerador silenciado para canteiros que exigem baixo ruído. Partida automática e sistema de proteção total.', "Potência: 15 kVA\nMotor: Diesel\nNível de ruído: 67 dB(A) a 7m\nTanque: 60L\nAutonomia: 12h", 1, 'locacao'),
(13, 'Serra Mármore Refrigerada', 'serra-marmore-refrigerada', 'Serra mármore profissional com refrigeração a água para corte de cerâmica, porcelanato e mármore.', "Potência: 1300W\nVoltagem: 110V\nDisco: 110 mm\nRotação: 13.500 rpm", 0, 'venda'),
(1, 'Rompedor Pneumático 28kg', 'rompedor-pneumatico-28kg', 'Rompedor pneumático de alta potência para demolição de concreto, asfalto e rochas.', "Peso: 28 kg\nConsumo de ar: 1,2 m³/min\nFrequência: 1.000 golpes/min\nEnergia por golpe: 60 J", 1, 'locacao'),
(3, 'Perfuratriz Rotativa Manual', 'perfuratriz-rotativa-manual', 'Perfuratriz rotativa para furos em concreto e alvenaria. Encaixe SDS-Max e potência industrial.', "Potência: 800W\nEncaixe: SDS-Max\nDiâmetro máximo: 38 mm\nPercussão: 4.500 ipm", 0, 'locacao'),
(8, 'Compressor de Ar 10 HP', 'compressor-ar-10hp', 'Compressor de ar de pistão 10 HP com reservatório de 250 litros. Para uso intensivo em obra.', "Potência: 10 HP\nReservatório: 250L\nPressão: 175 psi\nVazão: 850 L/min\nVoltagem: 220V trifásico", 1, 'locacao'),
(13, 'Lixadeira de Parede Profissional', 'lixadeira-parede-profissional', 'Lixadeira girafa para acabamento de paredes e tetos com aspiração e iluminação LED.', "Potência: 710W\nDisco: 215 mm\nLED integrado\nMangueira de aspiração: 4m", 0, 'locacao'),
(2, 'Guincho Elétrico de Coluna', 'guincho-eletrico-coluna', 'Guincho de coluna 500 kg para elevação vertical em obras de médio porte. Comando elétrico e cabo de aço.', "Capacidade: 500 kg\nVoltagem: 220V\nVelocidade: 30 m/min\nAltura máxima: 35m", 1, 'ambos');

-- ============= CATEGORIAS GUINDASTES =============
DROP TABLE IF EXISTS categorias_guindastes;
CREATE TABLE categorias_guindastes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  slug VARCHAR(100) NOT NULL UNIQUE,
  ordem INT NOT NULL DEFAULT 0,
  ativo TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO categorias_guindastes (nome, slug, ordem) VALUES
('Linha PK', 'linha-pk', 1),
('Linha MD', 'linha-md', 2);

-- ============= GUINDASTES =============
DROP TABLE IF EXISTS guindastes;
CREATE TABLE guindastes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  categoria_id INT UNSIGNED NOT NULL,
  nome VARCHAR(200) NOT NULL,
  subtitulo VARCHAR(150) DEFAULT NULL,
  slug VARCHAR(200) NOT NULL UNIQUE,
  linha ENUM('pk','md') NOT NULL,
  descricao TEXT,
  caracteristicas TEXT,
  disponibilidade TEXT,
  especificacoes TEXT,
  dados_tecnicos TEXT,
  tecnologias LONGTEXT,
  capacidade VARCHAR(100) DEFAULT NULL,
  momento_carga VARCHAR(50) DEFAULT NULL,
  alcance VARCHAR(50) DEFAULT NULL,
  peso VARCHAR(50) DEFAULT NULL,
  imagem VARCHAR(255) DEFAULT NULL,
  imagem_thumb VARCHAR(255) DEFAULT NULL,
  grafico_carga VARCHAR(255) DEFAULT NULL,
  destaque TINYINT(1) NOT NULL DEFAULT 0,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_gd_categoria (categoria_id),
  KEY idx_gd_linha (linha, ativo),
  CONSTRAINT fk_gd_categoria FOREIGN KEY (categoria_id) REFERENCES categorias_guindastes(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO guindastes (categoria_id, nome, slug, linha, descricao, especificacoes, capacidade, destaque) VALUES
(1, 'Palfinger PK 36002 EH', 'palfinger-pk-36002-eh', 'pk', 'Guindaste articulado de alta performance para construção pesada e óleo & gás. Sistema HPSC e geometria Power Link Plus.', "Momento de carga: 36 t·m\nAlcance hidráulico: 18,2 m\nLanças: até 7 hidráulicas\nSistema HPSC\nComando rádio remoto", '36 t·m', 1),
(1, 'Palfinger PK 53002 SH', 'palfinger-pk-53002-sh', 'pk', 'Guindaste de grande porte para movimentação de cargas pesadas em projetos industriais e infraestrutura.', "Momento de carga: 53 t·m\nAlcance: 22 m\nGeometria Power Link Plus\nProteção sobrecarga HPSC", '53 t·m', 1),
(1, 'Palfinger PK 92002 SH', 'palfinger-pk-92002-sh', 'pk', 'Topo de linha PK para óleo & gás, mineração e operações offshore com máxima estabilidade.', "Momento de carga: 92 t·m\nAlcance: 25 m\nGeometria inteligente\nSistema regenerativo hidráulico", '92 t·m', 1),
(2, 'Palfinger MD 8002', 'palfinger-md-8002', 'md', 'Guindaste compacto para distribuição urbana e logística — leve, ágil e eficiente.', "Momento de carga: 8 t·m\nAlcance: 8 m\nBaixo peso próprio\nIdeal para áreas restritas", '8 t·m', 1),
(2, 'Palfinger MD 12002', 'palfinger-md-12002', 'md', 'Guindaste leve com excelente relação peso/capacidade para entregas e serviços urbanos.', "Momento de carga: 12 t·m\nAlcance: 10 m\nOperação rápida\nBaixo consumo de combustível", '12 t·m', 1),
(2, 'Palfinger MD 15002', 'palfinger-md-15002', 'md', 'Modelo intermediário da linha MD para distribuição pesada e canteiros de obra leves.', "Momento de carga: 15 t·m\nAlcance: 12 m\nEficiência energética\nFácil instalação", '15 t·m', 0);

-- ============= CATEGORIAS BLOG =============
DROP TABLE IF EXISTS categorias_blog;
CREATE TABLE categorias_blog (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  slug VARCHAR(100) NOT NULL UNIQUE,
  ativo TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO categorias_blog (nome, slug) VALUES
('Equipamentos', 'equipamentos'),
('Guindastes', 'guindastes'),
('Construção Civil', 'construcao-civil'),
('Dicas', 'dicas');

-- ============= BLOG POSTS =============
DROP TABLE IF EXISTS blog_posts;
CREATE TABLE blog_posts (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  categoria_id INT UNSIGNED NOT NULL,
  usuario_id INT UNSIGNED NOT NULL,
  titulo VARCHAR(250) NOT NULL,
  slug VARCHAR(250) NOT NULL UNIQUE,
  resumo TEXT,
  conteudo LONGTEXT,
  imagem_capa VARCHAR(255) DEFAULT NULL,
  imagem_thumb VARCHAR(255) DEFAULT NULL,
  tags VARCHAR(255) DEFAULT NULL,
  publicado TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_post_pub (publicado, created_at),
  KEY idx_post_cat (categoria_id),
  CONSTRAINT fk_post_cat FOREIGN KEY (categoria_id) REFERENCES categorias_blog(id),
  CONSTRAINT fk_post_user FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO blog_posts (categoria_id, usuario_id, titulo, slug, resumo, conteudo, tags, publicado) VALUES
(1, 1, 'Croácia Equipamentos amplia frota com 12 novos itens para a safra de obras 2026', 'croacia-amplia-frota-2026',
'Investimento de mais de R$ 4 milhões traz novos compactadores, geradores e sistemas de andaime para atender o ciclo de obras 2026 em todo o estado.',
'<p>O Grupo Croácia anuncia o maior investimento em frota dos últimos cinco anos. Com aporte superior a R$ 4 milhões, a Croácia Equipamentos passa a contar com 12 novos itens em estoque, fortalecendo a capacidade de atendimento durante o ciclo de obras 2026 em Mato Grosso.</p><h2>O que entrou na frota</h2><p>Entre os destaques estão placas vibratórias reversíveis de 180 kg, geradores silenciados de 15 e 30 kVA, sistemas modulares de andaime fachadeiro e novas betoneiras profissionais de 400L com tambor reforçado.</p><h2>Por que agora</h2><p>O setor da construção em Cuiabá registra alta de 18% nas obras residenciais no primeiro trimestre, segundo dados do Sinduscon-MT. A demanda por equipamentos de qualidade cresce em ritmo igual.</p><blockquote>"Quem investe em frota investe em parceria. Nosso compromisso é entregar equipamento certo, na hora certa, com manutenção em dia."</blockquote>',
'frota, novos equipamentos, obras 2026, mato grosso', 1),
(2, 1, 'Como escolher o guindaste articulado certo para sua operação em Mato Grosso', 'como-escolher-guindaste-articulado',
'Carga útil, alcance, geometria e ambiente operacional — um guia técnico para tomadores de decisão na construção pesada.',
'<p>A escolha do guindaste articulado certo é uma das decisões mais importantes para qualquer operação que envolva movimentação de cargas pesadas.</p><h2>1. Capacidade nominal e momento de carga</h2><p>O momento de carga (medido em t·m) é a métrica fundamental. Combina o peso máximo elevável com o alcance horizontal correspondente.</p><h2>2. Geometria e alcance</h2><p>A geometria <strong>Power Link Plus</strong> dos guindastes Palfinger oferece curvas de carga superiores em alcances máximos.</p><h2>3. Sistemas de segurança</h2><p>O HPSC monitora a estabilidade em tempo real e adapta a curva de carga conforme a abertura dos estabilizadores.</p><blockquote>"Antes de comprar potência, entenda seu envelope operacional. 80% das aplicações usam menos da metade da capacidade máxima."</blockquote><h2>4. Suporte técnico regional</h2><p>Em uma região vasta como o centro-oeste, ter um representante autorizado com peças e equipe próprias garante a continuidade operacional.</p>',
'palfinger, guindastes, escolha técnica', 1),
(4, 1, '5 sinais de que seu equipamento de locação precisa de revisão preventiva', '5-sinais-revisao-preventiva',
'Identifique antes que vire problema. Vibração anormal, perda de potência, vazamentos e mais.',
'<p>A manutenção preventiva é a diferença entre um canteiro produtivo e uma máquina parada com prejuízo.</p><h2>1. Vibração anormal</h2><p>Trincas em rolamentos e desalinhamentos costumam aparecer primeiro como vibração fora do padrão.</p><h2>2. Perda de potência</h2><p>Filtros saturados ou problemas em sistemas de injeção reduzem rendimento progressivamente.</p><h2>3. Vazamentos</h2><p>Óleo, combustível ou hidráulico — qualquer vazamento exige diagnóstico imediato.</p><h2>4. Ruído incomum</h2><p>Estalos, batidas ou sibilos indicam folgas, falta de lubrificação ou desgaste.</p><h2>5. Aquecimento excessivo</h2><p>Superaquecimento é sinal claro de obstrução em radiador ou problema de bomba.</p>',
'manutenção, dicas, prevenção', 1),
(3, 1, 'Cuiabá registra alta de 18% em obras residenciais no primeiro trimestre', 'cuiaba-alta-obras-residenciais',
'Setor aquecido demanda mais equipamentos e parceiros confiáveis. Veja como o Grupo Croácia está se preparando.',
'<p>Dados do Sinduscon-MT revelam que Cuiabá teve um primeiro trimestre robusto: 18% mais obras residenciais lançadas em comparação com o mesmo período do ano anterior.</p><h2>O que está por trás dos números</h2><p>Linhas de crédito mais acessíveis, taxa Selic estabilizada e demanda reprimida pós-pandemia explicam parte do movimento.</p><h2>Como o Grupo Croácia se prepara</h2><p>Ampliação de frota, contratação de técnicos especializados e investimento em logística para entrega rápida em todo o estado.</p>',
'mercado, construção civil, cuiabá', 1);

-- ============= CONTATOS =============
DROP TABLE IF EXISTS contatos;
CREATE TABLE contatos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL,
  telefone VARCHAR(50) DEFAULT NULL,
  assunto VARCHAR(200) DEFAULT NULL,
  mensagem TEXT NOT NULL,
  unidade ENUM('equipamentos','guindastes','indefinido') NOT NULL DEFAULT 'indefinido',
  lido TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_contato_lido (lido, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
