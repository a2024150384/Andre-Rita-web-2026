-- Mala Pronta · Dados iniciais
-- Os 9 packs que estavam escritos à mão em packs.html (mesmos nomes, textos, preços e fotografias),
-- mais 6 acrescentados depois (no fim do ficheiro),
-- e as ideias para cada dia. As descrições e as melhores épocas vêm da versão antiga do site.
-- São 15 packs. Os ids 1 a 9 vão do mais barato ao mais caro; os acrescentados depois têm os ids 10 a 15.
-- latitude e longitude: coordenadas do destino (nos packs com duas cidades, as da primeira).

-- Packs
INSERT INTO packs (id, codigo, nome, destino, pais, latitude, longitude, tipo, dias, preco, resumo, descricao, inclui, melhor_epoca, foto_alt, destaque) VALUES
  (1, 'praga', 'Praga', 'Praga', 'Chéquia', 50.0755, 14.4378, 'cidade', 4, 390,
   'Pontes de pedra, telhados vermelhos e um centro histórico que se percorre a pé.',
   'Praga é uma das cidades mais bonitas da Europa Central e quase toda se percorre a pé. Entre a Cidade Velha, a Ponte Carlos e o bairro do castelo, há igrejas góticas, cervejarias antigas e miradouros sobre o rio Vltava. Fica a pouco mais de três horas de voo de Lisboa.',
   'Voo, 3 noites em hotel de 3 estrelas, pequeno-almoço',
   'Abril a junho e setembro a outubro',
   'Ponte Carlos e o Castelo de Praga sobre o rio Vltava', 0),

  (2, 'acores', 'São Miguel', 'Açores', 'Portugal', 37.7412, -25.6756, 'aventura', 5, 390,
   'Lagoas em crateras, termas naturais e observação de baleias.',
   'São Miguel é verde de ponta a ponta. Entre as Sete Cidades, a Lagoa do Fogo e as Furnas, há trilhos para todos os níveis, observação de baleias e piscinas naturais de água termal.',
   'Voo, 4 noites em hotel de 3 estrelas, carro alugado',
   'Maio a setembro',
   'Vista aérea de uma lagoa rodeada de verde nos Açores', 0),

  (3, 'marraquexe', 'Marraquexe', 'Marraquexe', 'Marrocos', 31.6295, -7.9811, 'cultura', 6, 450,
   'Mercados coloridos, riads tranquilos e uma noite no deserto.',
   'Marraquexe é cor, cheiros e barulho na praça Jemaa el-Fna. Fica a menos de duas horas de voo de Lisboa e é ponto de partida para o deserto de Agafay e para as montanhas do Atlas. Este pack inclui uma noite num acampamento no deserto.',
   'Voo, 5 noites em riad, noite no deserto',
   'Março a maio e outubro a novembro',
   'Minarete da Koutoubia em Marraquexe, com a cordilheira do Atlas ao fundo', 1),

  (4, 'roma', 'Escapadinha em Roma', 'Roma', 'Itália', 41.9028, 12.4964, 'cultura', 5, 520,
   'Coliseu, Vaticano e as praças de Trastevere.',
   'Do Coliseu à Fontana di Trevi, Roma é um museu ao ar livre. As praças enchem-se ao fim da tarde e cada trattoria tem a sua massa preferida. O pack inclui tempo livre para te perderes pelo Trastevere.',
   'Voo, 4 noites em hotel de 4 estrelas, entrada no Coliseu',
   'Abril a junho e setembro a outubro',
   'O Coliseu de Roma durante o dia', 1),

  (5, 'paris', 'Paris em 5 dias', 'Paris', 'França', 48.8566, 2.3522, 'cidade', 5, 590,
   'Museus, cafés e passeios à beira do Sena.',
   'Paris junta arte, história e boa comida em cada esquina. Entre o Louvre, Montmartre e os jardins do Luxemburgo, há sempre mais um bairro para descobrir a pé. É uma cidade fácil de visitar em poucos dias, com metro rápido e muitos voos diretos de Portugal.',
   'Voo, 4 noites em hotel de 3 estrelas, passe de metro',
   'Abril a junho e setembro a outubro',
   'Torre Eiffel ao pôr do sol', 1),

  (6, 'santorini', 'Santorini ao pôr do sol', 'Santorini', 'Grécia', 36.3932, 25.4615, 'praia', 6, 690,
   'Casas brancas, cúpulas azuis e praias de areia vulcânica.',
   'Santorini é uma ilha vulcânica com praias de areia negra e vermelha, vilas brancas penduradas na falésia e um dos pores do sol mais famosos do mundo. Ideal para descansar e passear de barco pela caldeira.',
   'Voo, 5 noites em hotel de 4 estrelas, transferes',
   'Maio a junho e setembro',
   'Igrejas de cúpula azul em Oia, Santorini', 1),

  (7, 'cabo-verde', 'Ilha do Sal tudo incluído', 'Ilha do Sal', 'Cabo Verde', 16.5980, -22.9050, 'praia', 7, 740,
   'Sol garantido, água morna e quilómetros de areia branca.',
   'A Ilha do Sal tem praias de areia branca, água morna e vento certo para o kitesurf. É um destino de descanso a apenas quatro horas de Lisboa, com o resort em regime de tudo incluído em Santa Maria.',
   'Voo, 6 noites em resort de 4 estrelas, tudo incluído',
   'Todo o ano (menos vento de maio a outubro)',
   'Palmeira junto ao mar na Ilha do Sal', 0),

  (8, 'islandia', 'Islândia: Círculo Dourado', 'Reiquiavique', 'Islândia', 64.1466, -21.9426, 'aventura', 5, 890,
   'Géiseres, cascatas e, no inverno, auroras boreais.',
   'A Islândia é paisagem a sério: cascatas, campos de lava, praias negras e, entre setembro e março, auroras boreais. A excursão guiada leva-te ao Círculo Dourado: o parque de Þingvellir, o géiser Strokkur e a cascata de Gullfoss.',
   'Voo, 4 noites em hotel de 3 estrelas, excursão guiada',
   'Junho a agosto (natureza) e outubro a março (auroras)',
   'Cascata de Skógafoss, na Islândia', 0),

  (9, 'nova-iorque', 'Nova Iorque em 6 dias', 'Nova Iorque', 'Estados Unidos', 40.7128, -74.0060, 'cidade', 6, 1090,
   'Arranha-céus, musicais da Broadway e o Central Park.',
   'Central Park, a Broadway, os museus e as vistas lá do alto: Nova Iorque cabe em seis dias bem planeados. O hotel fica em Manhattan, perto do metro, e o CityPASS dá-te entrada nas principais atrações.',
   'Voo, 5 noites em hotel de 3 estrelas, CityPASS',
   'Abril a junho e setembro a dezembro',
   'Vista aérea dos arranha-céus de Nova Iorque', 0);

-- Ideias para cada dia (um texto por dia de cada pack)
INSERT INTO roteiro (pack_id, dia, texto) VALUES
  -- 1. Praga
  (1, 1, 'Chegada e passeio pela Praça da Cidade Velha. Ao fim da tarde, vê o relógio astronómico a dar as horas.'),
  (1, 2, 'Atravessa a Ponte Carlos de manhã cedo, antes das multidões, e sobe ao Castelo de Praga e à Catedral de São Vito.'),
  (1, 3, 'Explora o bairro judeu (Josefov) e, à tarde, sobe à colina de Petřín para ver os telhados vermelhos lá de cima.'),
  (1, 4, 'Último passeio pelas ruas de Malá Strana e regresso.'),

  -- 2. São Miguel
  (2, 1, 'Chegada a Ponta Delgada, levantamento do carro e passeio pelas Portas da Cidade e pela marina.'),
  (2, 2, 'Sete Cidades: miradouro da Vista do Rei e trilho junto às lagoas Azul e Verde.'),
  (2, 3, 'Observação de baleias e golfinhos de manhã. À tarde, visita às estufas de ananás.'),
  (2, 4, 'Furnas: cozido das Furnas ao almoço e banho de água quente na Poça da Dona Beija. No regresso, paragem na Lagoa do Fogo.'),
  (2, 5, 'Plantação de chá Gorreana, a mais antiga da Europa, e regresso.'),

  -- 3. Marraquexe
  (3, 1, 'Chegada ao riad, na medina, e primeiro contacto com a praça Jemaa el-Fna ao anoitecer, cheia de bancas de comida.'),
  (3, 2, 'Souks da medina: especiarias, couro e cerâmica. Regatear faz parte!'),
  (3, 3, 'Jardim Majorelle de manhã e Palácio da Bahia à tarde.'),
  (3, 4, 'Partida para o deserto de Agafay: passeio de camelo ao pôr do sol, jantar e noite no acampamento.'),
  (3, 5, 'Regresso à cidade e tarde num hammam tradicional.'),
  (3, 6, 'Último chá de menta num terraço sobre a medina e regresso.'),

  -- 4. Roma
  (4, 1, 'Chegada e passeio ao fim da tarde: Fontana di Trevi, Panteão e Piazza Navona.'),
  (4, 2, 'Coliseu (a entrada está incluída), Fórum Romano e Monte Palatino.'),
  (4, 3, 'Vaticano: Basílica de São Pedro e Museus do Vaticano, com a Capela Sistina.'),
  (4, 4, 'Dia livre no Trastevere: ruas de pedra, gelados e jantar numa trattoria.'),
  (4, 5, 'Escadaria da Praça de Espanha e regresso.'),

  -- 5. Paris
  (5, 1, 'Chegada e passeio à beira do Sena até à Torre Eiffel, para a veres iluminada.'),
  (5, 2, 'Museu do Louvre de manhã e Jardim das Tulherias à tarde.'),
  (5, 3, 'Montmartre: a Basílica do Sacré-Cœur, a Place du Tertre e os pintores de rua.'),
  (5, 4, 'Notre-Dame, Île de la Cité e o Quartier Latin, com paragem nos jardins do Luxemburgo.'),
  (5, 5, 'Croissant num café de bairro e regresso.'),

  -- 6. Santorini
  (6, 1, 'Chegada, transfere para o hotel e primeiro passeio por Fira.'),
  (6, 2, 'Praia de Perissa, de areia negra, e banho em água transparente.'),
  (6, 3, 'Caminhada de Fira até Oia pela falésia (cerca de 10 km) e pôr do sol em Oia.'),
  (6, 4, 'Passeio de barco pela caldeira, com banho nas águas termais do vulcão.'),
  (6, 5, 'Praia Vermelha e as ruínas da cidade antiga de Akrotiri.'),
  (6, 6, 'Manhã livre e regresso.'),

  -- 7. Ilha do Sal
  (7, 1, 'Chegada a Santa Maria e fim de tarde na praia do resort.'),
  (7, 2, 'Dia de praia em Santa Maria e passeio pelo pontão dos pescadores.'),
  (7, 3, 'Salinas de Pedra de Lume: flutua na água salgada dentro de uma cratera.'),
  (7, 4, 'Batismo de kitesurf ou de mergulho na Kite Beach.'),
  (7, 5, 'Buracona e o Olho Azul, uma piscina natural onde a água fica azul ao meio-dia.'),
  (7, 6, 'Dia livre no resort: piscina, praia e tudo incluído.'),
  (7, 7, 'Último banho de mar e regresso.'),

  -- 8. Islândia
  (8, 1, 'Chegada a Reiquiavique e passeio até à igreja Hallgrímskirkja e ao porto.'),
  (8, 2, 'Excursão guiada ao Círculo Dourado: Þingvellir, o géiser Strokkur e a cascata de Gullfoss.'),
  (8, 3, 'Costa sul: as cascatas de Seljalandsfoss e Skógafoss e a praia negra de Reynisfjara.'),
  (8, 4, 'Banho quente numa lagoa geotérmica e, se o céu ajudar, saída à noite à procura de auroras boreais.'),
  (8, 5, 'Manhã livre em Reiquiavique e regresso.'),

  -- 9. Nova Iorque
  (9, 1, 'Chegada a Manhattan e primeira noite em Times Square.'),
  (9, 2, 'Central Park de bicicleta e Museu Metropolitano de Arte.'),
  (9, 3, 'Estátua da Liberdade e Ellis Island de manhã. À tarde, Wall Street e o memorial do 11 de Setembro.'),
  (9, 4, 'Atravessa a Ponte de Brooklyn a pé e almoça em DUMBO. À noite, um musical da Broadway.'),
  (9, 5, 'High Line, Chelsea Market e o pôr do sol no Top of the Rock.'),
  (9, 6, 'Compras na Quinta Avenida e regresso.');

-- =============================================================================
-- Packs acrescentados depois: Londres, Barcelona, Amesterdão, Madeira, Tailândia e Egito
-- Ids 10 a 15. Fotografias em imagens/packs/<codigo>.jpg (ex.: londres.jpg).
-- =============================================================================

INSERT INTO packs (id, codigo, nome, destino, pais, latitude, longitude, tipo, dias, preco, resumo, descricao, inclui, melhor_epoca, foto_alt, destaque) VALUES
  (10, 'londres', 'Londres em 4 dias', 'Londres', 'Reino Unido', 51.5074, -0.1278, 'cidade', 4, 560,
   'Museus gratuitos, mercados de rua e o Tamisa ao fim da tarde.',
   'Londres mistura palácios reais, bairros cheios de vida e alguns dos melhores museus do mundo, muitos deles gratuitos. Com o passe de metro incluído, chegas a todo o lado num instante, de Westminster a Camden.',
   'Voo, 3 noites em hotel de 3 estrelas, passe de metro',
   'Maio a setembro',
   'O Big Ben e o Parlamento de Londres, junto ao rio Tamisa', 0),

  (11, 'barcelona', 'Barcelona entre a cidade e a praia', 'Barcelona', 'Espanha', 41.3874, 2.1686, 'praia', 5, 480,
   'Gaudí de manhã, praia à tarde.',
   'Barcelona é das poucas cidades onde se passa de uma catedral de Gaudí para a praia em vinte minutos de metro. Tem bairros para todos os gostos, do Gótico ao Gràcia, e comida a qualquer hora. O hotel fica a poucos minutos a pé do mar.',
   'Voo, 4 noites em hotel de 3 estrelas perto da praia, pequeno-almoço',
   'Maio a junho e setembro',
   'A praia da Barceloneta, com a cidade de Barcelona ao fundo', 0),

  (12, 'amesterdao', 'Amesterdão dos museus', 'Amesterdão', 'Países Baixos', 52.3676, 4.9041, 'cultura', 4, 540,
   'Canais, bicicletas e os quadros de Van Gogh e Rembrandt.',
   'Amesterdão percorre-se a pé ou de bicicleta, ao longo de canais com casas estreitas e pontes floridas. Tem museus de primeira, como o Rijksmuseum e o Museu Van Gogh, e a Casa de Anne Frank, que ajuda a perceber a história da cidade.',
   'Voo, 3 noites em hotel de 3 estrelas, entrada no Museu Van Gogh',
   'Abril a maio (tulipas) e setembro',
   'Casas estreitas e bicicletas junto a um canal de Amesterdão', 0),

  (13, 'madeira', 'Madeira: levadas e montanha', 'Madeira', 'Portugal', 32.6669, -16.9241, 'aventura', 6, 590,
   'Levadas na floresta, picos acima das nuvens e piscinas naturais.',
   'A Madeira é um jardim no meio do Atlântico. Os trilhos ao longo das levadas atravessam a floresta Laurissilva, património da UNESCO, e do Pico do Arieiro vê-se o nascer do sol por cima das nuvens. Com o carro incluído, chegas às piscinas naturais do Porto Moniz e às vilas da costa norte.',
   'Voo, 5 noites em hotel de 4 estrelas no Funchal, carro alugado',
   'Todo o ano (abril a outubro para caminhar)',
   'Trilho de montanha na Madeira, acima de um mar de nuvens', 0),

  (14, 'tailandia', 'Tailândia: Banguecoque e ilhas', 'Banguecoque e Krabi', 'Tailândia', 13.7563, 100.5018, 'praia', 10, 1490,
   'Templos dourados, mercados de rua e praias de água turquesa.',
   'A viagem começa em Banguecoque, com os seus templos, mercados flutuantes e comida de rua, e acaba nas praias de Krabi, entre falésias de calcário e ilhas de água turquesa. É uma viagem longa, por isso o pack tem dez dias, com o voo entre Banguecoque e Krabi incluído.',
   'Voo, 9 noites em hotéis de 4 estrelas, voo interno para Krabi, pequeno-almoço',
   'Novembro a março',
   'Barco de cauda longa numa praia de água turquesa em Krabi', 0),

  (15, 'egito', 'Egito: pirâmides e Nilo', 'Cairo e Luxor', 'Egito', 30.0444, 31.2357, 'cultura', 8, 1090,
   'As pirâmides de Gizé e um cruzeiro no Nilo entre templos.',
   'O Egito é uma viagem no tempo. No Cairo ficam as pirâmides de Gizé e a Esfinge; ao longo do Nilo, o barco para em templos com mais de três mil anos, de Assuão a Luxor. O pack inclui o cruzeiro com pensão completa e um guia em português nas visitas.',
   'Voo, 3 noites em hotel de 4 estrelas no Cairo, voo interno, cruzeiro de 4 noites no Nilo, guia em português',
   'Outubro a abril',
   'As pirâmides de Gizé ao pôr do sol', 0);

INSERT INTO roteiro (pack_id, dia, texto) VALUES
  -- 10. Londres
  (10, 1, 'Chegada e passeio pela margem sul do Tamisa, do London Eye à Tate Modern.'),
  (10, 2, 'Big Ben, Abadia de Westminster e o render da guarda no Palácio de Buckingham.'),
  (10, 3, 'Museu Britânico de manhã (a entrada é gratuita) e, à tarde, Covent Garden e o Soho.'),
  (10, 4, 'Mercado de Camden ou as casas coloridas de Notting Hill, e regresso.'),

  -- 11. Barcelona
  (11, 1, 'Chegada e passeio pelas Ramblas até ao porto antigo.'),
  (11, 2, 'Sagrada Família de manhã e tarde na praia da Barceloneta.'),
  (11, 3, 'Parque Güell e o bairro de Gràcia, com as suas praças cheias de esplanadas.'),
  (11, 4, 'Bairro Gótico, Mercado da Boqueria e fim de tarde na praia de Bogatell.'),
  (11, 5, 'Último mergulho no Mediterrâneo e regresso.'),

  -- 12. Amesterdão
  (12, 1, 'Chegada e passeio de barco pelos canais ao fim da tarde.'),
  (12, 2, 'Rijksmuseum e Museu Van Gogh (a entrada está incluída), na Praça dos Museus.'),
  (12, 3, 'Casa de Anne Frank (reserva os bilhetes com antecedência) e o bairro de Jordaan, de bicicleta.'),
  (12, 4, 'Mercado das flores e regresso.'),

  -- 13. Madeira
  (13, 1, 'Chegada ao Funchal, levantamento do carro e passeio pela zona velha e pelo Mercado dos Lavradores.'),
  (13, 2, 'Nascer do sol no Pico do Arieiro e trilho até ao Pico Ruivo, o ponto mais alto da ilha.'),
  (13, 3, 'Levada do Caldeirão Verde, no meio da floresta Laurissilva.'),
  (13, 4, 'Costa norte: piscinas naturais do Porto Moniz e o miradouro do Véu da Noiva.'),
  (13, 5, 'Descida do Monte num carro de cesto e tarde livre no Funchal.'),
  (13, 6, 'Manhã livre e regresso.'),

  -- 14. Tailândia
  (14, 1, 'Chegada a Banguecoque e primeira noite na Khao San Road.'),
  (14, 2, 'Grande Palácio, o Buda Esmeralda e o templo Wat Pho.'),
  (14, 3, 'Mercado flutuante de Damnoen Saduak e, à noite, um terraço com vista sobre a cidade.'),
  (14, 4, 'Voo para Krabi e fim de tarde na praia de Ao Nang.'),
  (14, 5, 'Passeio de barco às quatro ilhas, com mergulho de máscara e tubo.'),
  (14, 6, 'Praia de Railay, só acessível de barco, entre falésias de calcário.'),
  (14, 7, 'Excursão às ilhas Phi Phi e à baía de Maya.'),
  (14, 8, 'Dia livre: massagem tailandesa e aula de cozinha.'),
  (14, 9, 'Último dia de praia em Ao Nang.'),
  (14, 10, 'Regresso, com escala em Banguecoque.'),

  -- 15. Egito
  (15, 1, 'Chegada ao Cairo e jantar com vista para o Nilo.'),
  (15, 2, 'Pirâmides de Gizé e a Esfinge. À tarde, o Grande Museu Egípcio.'),
  (15, 3, 'Bazar de Khan el-Khalili e as mesquitas do Cairo islâmico.'),
  (15, 4, 'Voo para Assuão e embarque no cruzeiro. Passeio de faluca ao pôr do sol.'),
  (15, 5, 'Abu Simbel de madrugada (opcional) e o templo de Philae à tarde.'),
  (15, 6, 'Templos de Kom Ombo e Edfu, ao longo do Nilo.'),
  (15, 7, 'Luxor: Vale dos Reis e o templo de Hatshepsut.'),
  (15, 8, 'Templo de Karnak de manhã e regresso, com escala no Cairo.');

-- =============================================================================
-- Pedidos de exemplo, para a área de administração (admin/) ter dados para mostrar.
-- Nomes, emails e telemóveis fictícios (os emails usam o domínio exemplo.pt).
-- A data (criado_em) é indicada à mão; nos pedidos reais é o SQLite que a põe (DEFAULT).
-- Os campos opcionais vazios ficam NULL, como faz o contactos.php.
-- =============================================================================

INSERT INTO pedidos (pack_id, nome, email, telemovel, pessoas, mes, mensagem, criado_em) VALUES
  (4,  'Ana Ribeiro',     'ana.ribeiro@exemplo.pt',     '911200301', 2, '2027-04', NULL,                                '2026-10-05 10:12:00'),
  (5,  'Bruno Lopes',     'bruno.lopes@exemplo.pt',     '912300402', 2, '2027-04', NULL,                                '2026-10-12 21:30:00'),
  (4,  'Carla Dias',      'carla.dias@exemplo.pt',      '913400503', 3, '2027-05', 'Há quartos com vista?',             '2026-10-20 09:45:00'),
  (11, 'Diogo Matos',     'diogo.matos@exemplo.pt',     '914500604', 2, '2027-07', NULL,                                '2026-10-28 18:20:00'),
  (6,  'Eva Pinto',       'eva.pinto@exemplo.pt',       '915600705', 2, '2027-06', 'Lua de mel.',                       '2026-11-03 20:10:00'),
  (4,  'Filipe Correia',  'filipe.correia@exemplo.pt',  '916700806', 1, '2027-04', NULL,                                '2026-11-08 11:33:00'),
  (5,  'Gabriela Nunes',  'gabriela.nunes@exemplo.pt',  '917800907', 4, '2027-09', 'Vamos com duas crianças.',          '2026-11-13 19:02:00'),
  (3,  'Hugo Teixeira',   'hugo.teixeira@exemplo.pt',   '918901008', 2, '2027-03', NULL,                                '2026-11-17 15:48:00'),
  (6,  'Inês Barbosa',    'ines.barbosa@exemplo.pt',    '919002109', 3, '2027-07', NULL,                                '2026-11-21 10:27:00'),
  (11, 'João Faria',      'joao.faria@exemplo.pt',      '911103210', 5, '2027-08', 'Somos um grupo de amigos.',         '2026-11-25 22:14:00'),
  (4,  'Kátia Moreira',   'katia.moreira@exemplo.pt',   '912204311', 2, NULL,      NULL,                                '2026-11-29 08:50:00'),
  (5,  'Luís Antunes',    'luis.antunes@exemplo.pt',    '913305412', 2, '2027-05', NULL,                                '2026-12-03 17:36:00'),
  (3,  'Marta Rocha',     'marta.rocha@exemplo.pt',     '914406513', 4, '2027-10', 'Viajamos em família.',              '2026-12-06 13:20:00'),
  (10, 'Nuno Cardoso',    'nuno.cardoso@exemplo.pt',    '915507614', 2, '2027-12', 'Queríamos ver as luzes de Natal.',  '2026-12-10 09:15:00'),
  (13, 'Olívia Gomes',    'olivia.gomes@exemplo.pt',    '916608715', 1, '2027-05', NULL,                                '2026-12-14 14:30:00');
