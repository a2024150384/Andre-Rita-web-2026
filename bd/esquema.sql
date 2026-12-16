-- Mala Pronta · Estrutura da base de dados (SQLite)
--
-- Três tabelas:
--   packs    → os packs de viagem (voo + alojamento) que aparecem no site
--   roteiro  → as ideias para cada dia de um pack
--   pedidos  → os pedidos de informações enviados pelo formulário de contactos.php
--
-- Cada dia do roteiro e cada pedido pertencem a UM pack (duas relações 1:N).
-- As FOREIGN KEY garantem que esse pack existe.

-- Apagar primeiro as tabelas que dependem de packs
DROP TABLE IF EXISTS pedidos;
DROP TABLE IF EXISTS roteiro;
DROP TABLE IF EXISTS packs;

CREATE TABLE packs (
  id           INTEGER PRIMARY KEY AUTOINCREMENT,
  codigo       TEXT    NOT NULL UNIQUE,   -- usado nos endereços: pack.php?id=roma (e no nome da fotografia)
  nome         TEXT    NOT NULL,          -- "Escapadinha em Roma"
  destino      TEXT    NOT NULL,          -- "Roma"
  pais         TEXT    NOT NULL,          -- "Itália"
  latitude     REAL    NOT NULL,          -- coordenadas do destino, para o tempo (js/tempo.js): 41.9028
  longitude    REAL    NOT NULL,          -- 12.4964 (negativa a oeste de Greenwich)
  tipo         TEXT    NOT NULL CHECK (tipo IN ('praia', 'cidade', 'aventura', 'cultura')),
  dias         INTEGER NOT NULL CHECK (dias > 0),
  preco        INTEGER NOT NULL CHECK (preco > 0),   -- por pessoa, em euros
  resumo       TEXT    NOT NULL,          -- uma frase, para os cartões
  descricao    TEXT    NOT NULL,          -- o texto da página do pack
  inclui       TEXT    NOT NULL,          -- separado por vírgulas: "Voo, 4 noites em hotel de 4 estrelas, …"
  melhor_epoca TEXT    NOT NULL,
  foto_alt     TEXT    NOT NULL,          -- texto alternativo da fotografia (atributo alt)
  destaque     INTEGER NOT NULL DEFAULT 0 CHECK (destaque IN (0, 1))  -- 1 = aparece na página inicial
);

CREATE TABLE roteiro (
  pack_id INTEGER NOT NULL REFERENCES packs(id) ON DELETE CASCADE,
  dia     INTEGER NOT NULL CHECK (dia > 0),
  texto   TEXT    NOT NULL,
  PRIMARY KEY (pack_id, dia)              -- cada pack tem no máximo um texto por dia
);

CREATE TABLE pedidos (
  id        INTEGER PRIMARY KEY AUTOINCREMENT,
  pack_id   INTEGER NOT NULL REFERENCES packs(id),
  nome      TEXT    NOT NULL,
  email     TEXT    NOT NULL,
  telemovel TEXT,                         -- opcional (NULL se não for indicado)
  pessoas   INTEGER NOT NULL CHECK (pessoas BETWEEN 1 AND 10),
  mes       TEXT,                         -- opcional: "2027-05" (o formato do <input type="month">)
  mensagem  TEXT,                         -- opcional
  criado_em TEXT    NOT NULL DEFAULT (datetime('now', 'localtime'))
);
