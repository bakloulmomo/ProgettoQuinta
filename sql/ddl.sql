CREATE DATABASE IF NOT EXISTS ProgettoQuinta

USE ProgettoQuinta;

CREATE TABLE IF NOT EXISTS Citta (
    ISTAT CHAR(6),
    nome VARCHAR(50) NOT NULL,
    provincia CHAR(2) NOT NULL,
    regione VARCHAR(30) NOT NULL,
    numero_abitanti INT UNSIGNED,
    PRIMARY KEY (ISTAT)
);

CREATE TABLE IF NOT EXISTS Tipo_immobile (
    id INT UNSIGNED AUTO_INCREMENT,
    nome VARCHAR(30) NOT NULL,
    categoria ENUM('abitazione', 'ufficio', 'negozio', 'altro') DEFAULT 'abitazione',
    descrizione TEXT,
    PRIMARY KEY (id)
);

CREATE TABLE IF NOT EXISTS Proprietario (
    CF CHAR(16),
    nome VARCHAR(30) NOT NULL,
    cognome VARCHAR(30) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    PRIMARY KEY (CF)
);


CREATE TABLE IF NOT EXISTS Via (
    nome VARCHAR(50),
    max_num_civico SMALLINT UNSIGNED NOT NULL,
    lunghezza_km DECIMAL(6,2),
    citta_id CHAR(6) NOT NULL,
    PRIMARY KEY (nome, citta_id),
    FOREIGN KEY (citta_id)  REFERENCES Citta(ISTAT)
);

CREATE TABLE IF NOT EXISTS Immobile (
    id INT UNSIGNED AUTO_INCREMENT,
    cod_riferimento CHAR(6) NOT NULL UNIQUE,
    piano SMALLINT NOT NULL,
    numero_stanze TINYINT UNSIGNED NOT NULL,
    immagine_url VARCHAR(500),
    valore DECIMAL(12,2) UNSIGNED,
    numero_civico SMALLINT UNSIGNED NOT NULL,
    tipo_immobile_id INT UNSIGNED NOT NULL,
    via_nome VARCHAR(50) NOT NULL,
    via_citta CHAR(6) NOT NULL,
    PRIMARY KEY (id),
    FOREIGN KEY (tipo_immobile_id) REFERENCES Tipo_immobile(id),
    FOREIGN KEY (via_nome, via_citta) REFERENCES Via(nome, citta_id)
);

CREATE TABLE IF NOT EXISTS Proprieta (
    immobile_id INT UNSIGNED NOT NULL,
    proprietario_id CHAR(16) NOT NULL,
    quota_percentuale DECIMAL(5,2) NOT NULL,
    data_acquisto DATE NOT NULL,
    PRIMARY KEY (immobile_id, proprietario_id),
    CONSTRAINT chk_quota CHECK (quota_percentuale > 0 AND quota_percentuale <= 100),
    -- qua da aggiungere logica applicativa per quota divisa tra piu proprietari
    FOREIGN KEY (immobile_id) REFERENCES Immobile(id),
    FOREIGN KEY (proprietario_id) REFERENCES Proprietario(CF)
);
