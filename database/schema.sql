DROP DATABASE IF EXISTS integra_tech;

CREATE DATABASE integra_tech CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE integra_tech;

CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  login VARCHAR(40) NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL,
  perfil ENUM(
    'admin',
    'psicologo',
    'assistente',
    'gestor',
    'escolar'
  ) NOT NULL
);

CREATE TABLE opcoes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tipo ENUM('categoria', 'acao', 'destino') NOT NULL,
  nome VARCHAR(120) NOT NULL,
  gatilho VARCHAR(20) NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  UNIQUE KEY (tipo, nome)
);

CREATE TABLE estudantes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(120) NOT NULL,
  nascimento DATE NOT NULL,
  matricula VARCHAR(30),
  unidade VARCHAR(100),
  etapa_ensino ENUM(
    'Ensino Fundamental',
    'Ensino Médio',
    'Ensino Técnico',
    'Outra'
  ) NOT NULL DEFAULT 'Ensino Médio',
  turma VARCHAR(20) NOT NULL,
  turno ENUM('Manhã', 'Tarde', 'Noite') NOT NULL,
  responsavel VARCHAR(120),
  contato VARCHAR(30),
  composicao_familiar TEXT,
  historico_previo TEXT,
  apoio TINYINT(1) NOT NULL DEFAULT 0,
  acessibilidade TEXT,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE atendimentos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  estudante_id INT NOT NULL,
  usuario_id INT NOT NULL,
  data_atendimento DATE NOT NULL,
  modalidade ENUM('Presencial', 'Remoto', 'Visita domiciliar') NOT NULL DEFAULT 'Presencial',
  tipo_acao VARCHAR(120) NOT NULL,
  descricao TEXT NOT NULL,
  responsavel VARCHAR(100),
  retorno DATE NULL,
  etapa ENUM(
    'identificacao',
    'acolhimento',
    'avaliacao',
    'responsaveis',
    'plano',
    'intervencao',
    'encaminhamento',
    'monitoramento',
    'encerrado'
  ) NOT NULL DEFAULT 'identificacao',
  urgente TINYINT(1) NOT NULL DEFAULT 0,
  continuidade TINYINT(1) NOT NULL DEFAULT 0,
  status ENUM('aberto', 'concluido') NOT NULL DEFAULT 'aberto',
  FOREIGN KEY (estudante_id) REFERENCES estudantes (id) ON DELETE CASCADE,
  FOREIGN KEY (usuario_id) REFERENCES usuarios (id)
);

CREATE TABLE atendimento_categorias (
  atendimento_id INT NOT NULL,
  categoria VARCHAR(120) NOT NULL,
  PRIMARY KEY (atendimento_id, categoria),
  FOREIGN KEY (atendimento_id) REFERENCES atendimentos (id) ON DELETE CASCADE
);

CREATE TABLE encaminhamentos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  atendimento_id INT NOT NULL,
  destino VARCHAR(120) NULL,
  descricao VARCHAR(200) NOT NULL,
  responsavel VARCHAR(100) NULL,
  prazo DATE NULL,
  status ENUM('pendente', 'concluido') NOT NULL DEFAULT 'pendente',
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  concluido_em DATETIME NULL,
  FOREIGN KEY (atendimento_id) REFERENCES atendimentos (id) ON DELETE CASCADE
);

CREATE TABLE logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NULL,
  acao VARCHAR(200) NOT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE alteracoes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NULL,
  tabela VARCHAR(40) NOT NULL,
  registro_id INT NOT NULL,
  campo VARCHAR(40) NOT NULL,
  valor_antes TEXT,
  valor_depois TEXT,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE login_tentativas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  login VARCHAR(40) NOT NULL,
  ip VARCHAR(45) NOT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX (login),
  INDEX (ip)
);

-- Dados fictícios. Senha dos usuários de teste: 123456 (troque em "Alterar senha")
INSERT INTO
  usuarios (nome, login, senha, perfil)
VALUES
  (
    'Administrador',
    'admin',
    '$2y$10$Byxs6w3TLkg25tp0Qc72SeFxW3u8oflBMHpGfmBN.4c9KH3xznlli',
    'admin'
  ),
  (
    'Psicóloga Ana',
    'psicologo',
    '$2y$10$Byxs6w3TLkg25tp0Qc72SeFxW3u8oflBMHpGfmBN.4c9KH3xznlli',
    'psicologo'
  ),
  (
    'Assistente Bruno',
    'assistente',
    '$2y$10$Byxs6w3TLkg25tp0Qc72SeFxW3u8oflBMHpGfmBN.4c9KH3xznlli',
    'assistente'
  ),
  (
    'Gestor Carlos',
    'gestor',
    '$2y$10$Byxs6w3TLkg25tp0Qc72SeFxW3u8oflBMHpGfmBN.4c9KH3xznlli',
    'gestor'
  ),
  (
    'Equipe Escolar',
    'escolar',
    '$2y$10$Byxs6w3TLkg25tp0Qc72SeFxW3u8oflBMHpGfmBN.4c9KH3xznlli',
    'escolar'
  );

INSERT INTO
  opcoes (tipo, nome, gatilho)
VALUES
  (
    'categoria',
    'Dificuldades de aprendizagem e adaptação escolar',
    NULL
  ),
  (
    'categoria',
    'Faltas frequentes, risco de evasão e abandono escolar',
    NULL
  ),
  (
    'categoria',
    'Conflitos familiares e dificuldades de convivência',
    NULL
  ),
  (
    'categoria',
    'Situações de vulnerabilidade socioeconômica',
    NULL
  ),
  (
    'categoria',
    'Violência, negligência ou suspeita de violação de direitos',
    'urgencia'
  ),
  (
    'categoria',
    'Bullying, discriminação e conflitos interpessoais',
    NULL
  ),
  (
    'categoria',
    'Sofrimento emocional e dificuldades comportamentais',
    NULL
  ),
  (
    'categoria',
    'Necessidades de acessibilidade, inclusão e apoio educacional',
    NULL
  ),
  (
    'categoria',
    'Dificuldades de acesso a serviços e políticas públicas',
    NULL
  ),
  (
    'categoria',
    'Outras demandas identificadas no acolhimento',
    NULL
  ),
  ('acao', 'Acolhimento e escuta', NULL),
  ('acao', 'Orientação a estudante', NULL),
  ('acao', 'Orientação à família', NULL),
  ('acao', 'Mediação de conflito', NULL),
  ('acao', 'Visita domiciliar', NULL),
  (
    'acao',
    'Articulação com a rede de proteção',
    'rede'
  ),
  ('acao', 'Acompanhamento de plano', NULL),
  ('acao', 'Reavaliação', NULL),
  ('destino', 'Conselho Tutelar', NULL),
  ('destino', 'CRAS', NULL),
  ('destino', 'CREAS', NULL),
  ('destino', 'UBS/CAPS', NULL),
  ('destino', 'Ministério Público', NULL),
  ('destino', 'Outro', NULL);

INSERT INTO
  estudantes (
    nome,
    nascimento,
    matricula,
    unidade,
    etapa_ensino,
    turma,
    turno,
    responsavel,
    contato,
    composicao_familiar,
    historico_previo,
    apoio,
    acessibilidade
  )
VALUES
  (
    'Aluno Fictício 1',
    '2010-03-12',
    '2026001',
    'Unidade Centro',
    'Ensino Fundamental',
    '8A',
    'Manhã',
    'Responsável 1',
    '(31) 90000-0001',
    'Mora com a mãe e dois irmãos (dado fictício).',
    NULL,
    0,
    NULL
  ),
  (
    'Aluna Fictícia 2',
    '2009-07-21',
    '2026002',
    'Unidade Centro',
    'Ensino Médio',
    '2B',
    'Tarde',
    'Responsável 2',
    '(31) 90000-0002',
    'Mora com os avós (dado fictício).',
    'Acompanhada pelo CRAS em 2025 (dado fictício).',
    1,
    'Necessita de apoio de leitura ampliada (dado fictício).'
  );

INSERT INTO
  atendimentos (
    estudante_id,
    usuario_id,
    data_atendimento,
    modalidade,
    tipo_acao,
    descricao,
    responsavel,
    retorno,
    etapa,
    urgente
  )
VALUES
  (
    1,
    2,
    CURDATE(),
    'Presencial',
    'Acolhimento e escuta',
    'Acolhimento inicial (dado fictício).',
    'Psicóloga Ana',
    DATE_ADD(CURDATE(), INTERVAL 7 DAY),
    'acolhimento',
    0
  ),
  (
    2,
    2,
    DATE_SUB(CURDATE(), INTERVAL 40 DAY),
    'Presencial',
    'Mediação de conflito',
    'Relato de conflito entre colegas (dado fictício).',
    'Coordenação',
    DATE_ADD(CURDATE(), INTERVAL 3 DAY),
    'avaliacao',
    1
  ),
  (
    2,
    3,
    DATE_SUB(CURDATE(), INTERVAL 20 DAY),
    'Visita domiciliar',
    'Articulação com a rede de proteção',
    'Visita para conhecer a rede de apoio (dado fictício).',
    'Assistente Bruno',
    DATE_SUB(CURDATE(), INTERVAL 2 DAY),
    'encaminhamento',
    0
  );

INSERT INTO
  atendimento_categorias (atendimento_id, categoria)
VALUES
  (
    1,
    'Dificuldades de aprendizagem e adaptação escolar'
  ),
  (
    2,
    'Bullying, discriminação e conflitos interpessoais'
  ),
  (
    2,
    'Sofrimento emocional e dificuldades comportamentais'
  ),
  (3, 'Situações de vulnerabilidade socioeconômica');

INSERT INTO
  encaminhamentos (
    atendimento_id,
    destino,
    descricao,
    responsavel,
    prazo
  )
VALUES
  (
    1,
    NULL,
    'Reunião com responsáveis',
    'Psicóloga Ana',
    DATE_ADD(CURDATE(), INTERVAL 7 DAY)
  ),
  (
    2,
    NULL,
    'Mediação com a coordenação',
    'Coordenação',
    DATE_ADD(CURDATE(), INTERVAL 3 DAY)
  ),
  (
    3,
    'CRAS',
    'Encaminhamento ao CRAS',
    'Assistente Bruno',
    DATE_SUB(CURDATE(), INTERVAL 2 DAY)
  );
