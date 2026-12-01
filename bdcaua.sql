-- Script SQL - Banco de Dados Caua Cars Automóveis
-- Estrutura e carga inicial para CodeIgniter 4

CREATE DATABASE IF NOT EXISTS `bdcaua`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `bdcaua`;

-- --------------------------------------------------------
-- Tabela principal exigida pela atividade: `produtos`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `produtos`;

CREATE TABLE `produtos` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(150) NOT NULL,
  `descricao` TEXT NOT NULL,
  `preco` DECIMAL(10, 2) NOT NULL,
  `categoria` VARCHAR(80) NOT NULL,
  `marca` VARCHAR(80) NOT NULL,
  `ano` VARCHAR(20) NOT NULL,
  `km` INT UNSIGNED NOT NULL DEFAULT 0,
  `combustivel` VARCHAR(50) NOT NULL,
  `cambio` VARCHAR(50) NOT NULL,
  `cor` VARCHAR(50) NOT NULL,
  `destaque` VARCHAR(50) DEFAULT NULL,
  `imagem` VARCHAR(500) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `produtos`
(`nome`, `descricao`, `preco`, `categoria`, `marca`, `ano`, `km`, `combustivel`, `cambio`, `cor`, `destaque`, `imagem`)
VALUES
(
  'Toyota Camry XSE Hybrid',
  'Sedan executivo com motorização híbrida 2.5 de alta eficiência, teto solar panorâmico, bancos em couro esportivos e pacote completo de assistência à condução.',
  289900.00,
  'Sedan',
  'Toyota',
  '2025/2026',
  0,
  'Híbrido',
  'Automático CVT',
  'Cinza Eclipse',
  'Zero KM',
  'assets/img/carros/carro-1.jpg'
),
(
  'Porsche Panamera Turbo V8',
  'Sedan esportivo de alto desempenho com motor 4.0 V8 biturbo, suspensão a ar adaptativa, aerofólio ativo e acabamento interno em couro exclusivo.',
  895000.00,
  'Sedan',
  'Porsche',
  '2023/2024',
  18500,
  'Gasolina',
  'PDK 8 Marchas',
  'Preto Jet',
  'Premium',
  'assets/img/carros/carro-14.jpg'
),
(
  'Mercedes-Benz GLE 450 4MATIC',
  'SUV de luxo com sistema híbrido leve EQ Boost, tração integral 4MATIC, painel MBUX com dupla tela de 12,3 polegadas e som Burmester.',
  549000.00,
  'SUV',
  'Mercedes-Benz',
  '2024/2025',
  11200,
  'Híbrido Leve',
  'Automático 9M',
  'Branco Polar',
  'Premium',
  'assets/img/carros/carro-2.jpg'
),
(
  'Honda CR-V Touring AWD',
  'SUV familiar com tração integral sob demanda, amplo espaço interno, teto solar elétrico, carregador por indução e alerta de ponto cego.',
  229900.00,
  'SUV',
  'Honda',
  '2023/2024',
  26400,
  'Gasolina',
  'Automático CVT',
  'Branco Pérola',
  'Seminovo',
  'assets/img/carros/carro-3.jpg'
),
(
  'Ford Expedition Limited 4x4',
  'SUV grande para 7 passageiros com motor EcoBoost V6 biturbo, tração 4x4 com seletor de terreno, bancos climatizados e porta-malas elétrico.',
  465000.00,
  'SUV',
  'Ford',
  '2022/2023',
  39800,
  'Gasolina',
  'Automático 10M',
  'Branco Oxford',
  'Seminovo',
  'assets/img/carros/carro-4.jpg'
),
(
  'Nissan Kicks Exclusive 1.6',
  'SUV compacto econômico e ágil para o dia a dia urbano, com visão 360 graus, alerta de colisão frontal e sistema de som Bose integrado.',
  138900.00,
  'SUV',
  'Nissan',
  '2024/2025',
  14500,
  'Flex',
  'Automático CVT',
  'Prata Classic',
  'Econômico',
  'assets/img/carros/carro-8.jpg'
),
(
  'BMW M4 Competition Coupé',
  'Cupê esportivo com motor 3.0 biturbo de 510 cv, freios M em carbono-cerâmica, bancos concha em fibra de carbono e modos de pista configuráveis.',
  689000.00,
  'Esportivo',
  'BMW',
  '2024/2025',
  4800,
  'Gasolina',
  'Automático 8M',
  'Cinza Frozen',
  'Oferta',
  'assets/img/carros/carro-5.jpg'
),
(
  'Chevrolet Camaro SS 6.2 V8',
  'Muscle car icônico equipado com motor 6.2 V8 aspirado de 461 cv, escapamento esportivo ativo, head-up display e freios Brembo de alto desempenho.',
  449000.00,
  'Esportivo',
  'Chevrolet',
  '2023/2024',
  9300,
  'Gasolina',
  'Automático 10M',
  'Azul Hyper',
  'Oferta',
  'assets/img/carros/carro-13.jpg'
),
(
  'Ford F-150 Lariat FX4 V8',
  'Picape full-size com motor Coyote 5.0 V8, tração 4x4 FX4 off-road, painel digital de 12 polegadas, caçamba com tomada elétrica e assistente de reboque.',
  479900.00,
  'Picape',
  'Ford',
  '2025/2026',
  0,
  'Gasolina',
  'Automático 10M',
  'Azul Velocity',
  'Zero KM',
  'assets/img/carros/carro-7.jpg'
),
(
  'Volkswagen Polo Highline 200 TSI',
  'Hatch urbano moderno com motor 1.0 turbo flex, painel digital Active Info Display, ar-condicionado digital Climatronic e excelente consumo.',
  104900.00,
  'Hatch',
  'Volkswagen',
  '2024/2025',
  15200,
  'Flex',
  'Automático 6M',
  'Azul Biscay',
  'Econômico',
  'assets/img/carros/carro-10.jpg'
),
(
  'Tesla Model 3 Long Range AWD',
  'Sedan 100% elétrico com tração integral de dois motores, autonomia superior a 550 km, piloto automático avançado e teto panorâmico em vidro.',
  349900.00,
  'Elétrico',
  'Tesla',
  '2025/2026',
  0,
  'Elétrico',
  'Automático 1M',
  'Branco Pérola',
  'Zero KM',
  'assets/img/carros/carro-11.jpg'
),
(
  'Tesla Roadster Founders Edition',
  'Superesportivo 100% elétrico com aceleração extrema de 0 a 100 km/h abaixo de 2 segundos, teto removível em vidro e autonomia de referência.',
  990000.00,
  'Elétrico',
  'Tesla',
  '2025/2026',
  0,
  'Elétrico',
  'Automático 1M',
  'Branco Glacier',
  'Exclusivo',
  'assets/img/carros/carro-12.jpg'
);

-- --------------------------------------------------------
-- Tabela legada `carros` mantida para compatibilidade com a rota /Vitrine
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `carros` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `marca` VARCHAR(100) NOT NULL,
  `modelo` VARCHAR(100) NOT NULL,
  `motor` VARCHAR(100) NOT NULL,
  `ano` INT(4) NOT NULL,
  `valor` DECIMAL(10, 0) NOT NULL,
  `km` INT(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT IGNORE INTO `carros` (`id`, `marca`, `modelo`, `motor`, `ano`, `valor`, `km`) VALUES
(1, 'Toyota', 'Corolla Altis', '2.0', 2021, 145000, 35000),
(2, 'Honda', 'Civic Touring', '1.5 Turbo', 2020, 138000, 42000),
(3, 'Volkswagen', 'Polo Highline', '1.0 TSI', 2023, 85000, 12000),
(4, 'Chevrolet', 'Onix Premier', '1.0 Turbo', 2022, 78000, 25000),
(5, 'Hyundai', 'HB20 Comfort', '1.0', 2021, 65000, 40000),
(6, 'Fiat', 'Argo Trekking', '1.3', 2022, 72000, 30000),
(7, 'Jeep', 'Compass Longitude', '2.0 Diesel', 2021, 165000, 55000),
(8, 'Renault', 'Duster Iconic', '1.6', 2023, 115000, 15000),
(9, 'Ford', 'Ranger XLT', '3.2 Diesel', 2019, 185000, 80000),
(10, 'Nissan', 'Kicks Advance', '1.6', 2022, 105000, 22000);

