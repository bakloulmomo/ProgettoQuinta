create database if not exists ProgettoQuinta;

CREATE TABLE IF NOT EXIST Citta (
    ISTAT INT,
    nome VARCHAR(30) NOT NULL,
    provincia CHAR(2) NOT NULL,
    regione VARCHAR(30) NOT NULL,
    PRIMARY KEY(ISTAT);
);

CREATE TABLE IF NOT EXIST Immobile (
    id INT UNSIGNED AUTO_INCREMENT,
    cod_riferimento CHAR(6) NOT NULL,
    piano TINYINT NOT NULL,
    numero_stanze TINYINT NOT NULL,
    PRIMARY KEY(id);
    // FK Tipo_immobile
    // FK Via
);


CREATE TABLE IF NOT EXIST Tipo_immobile (
    id INT UNSIGNED AUTO_INCREMENT,
    nome VARCHAR(30) NOT NULL,
    categoria ENUM('abitazionE', 'ufficio', 'negozio') DEFAULT('abitazione'),
    descrizione TEXT NOT NULL,
    PRIMARY KEY(id);
);


CREATE TABLE IF NOT EXIST Proprietario (
    CF INT,
    nome VARCHAR(30) NOT NULL,
    cognome VARCHAR(30) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    email VARCHAR(30),

    primary key(CF);
);


CREATE TABLE IF NOT EXIST Via (
    nome VARCHAR(30),
    max_num_civico INT NOT NULL,
    lunghezza_KM INT,
    // FK CITTA
    primary key(id);
);



CREATE TABLE IF NOT EXIST Proprietà (
    quota_percentuale DECIMAL(3, 2) NOT NULL,
    data_acquisto DATE NOT NULL,
    // FK Immobile
    // FK PROPRIETA
    primary key(id);
);
