INSERT INTO Citta (ISTAT, nome, provincia, regione, numero_abitanti)
VALUES
('017029', 'Brescia', 'BS', 'Lombardia', 196000),
('020030', 'Mantova', 'MN', 'Lombardia', 49000),
('023091', 'Verona', 'VR', 'Veneto', 255000),
('026006', 'Treviso', 'TV', 'Veneto', 85000),
('012029', 'Como', 'CO', 'Lombardia', 84000),
('034001', 'Trento', 'TN', 'Trentino-Alto Adige', 119000);

 
INSERT INTO Tipo_immobile (nome, categoria, descrizione)
VALUES
('Appartamento', 'abitazione', 'Appartamento situato in un palazzo o condominio'),
('Casa Villetta', 'abitazione', 'Abitazione indipendente con giardino'),
('Loft', 'abitazione', 'Abitazione caratterizzata da spazi aperti'),
('Ufficio privato', 'ufficio', 'Locale destinato ad attività professionali'),
('Negozio alimentare', 'negozio', 'Locale destinato alla vendita di prodotti alimentari'),
('Capannone', 'altro', 'Struttura destinata ad attività industriali');


INSERT INTO Proprietario (CF, nome, cognome, telefono, email)
VALUES
('PLLMRC82A15B157X', 'Andrea', 'Pellegrini', '3334567890', 'andrea@email.it'),
('GLLFNC79C20F205Y', 'Francesca', 'Galli', '3476543210', 'francesca@email.it'),
('MRNLCU91D12H501Z', 'Alessandro', 'Marini', '3398765432', 'alessandro@email.it'),
('RCCSRA85E45L781W', 'Sara', 'Ricci', '3209876543', 'sara@email.it'),
('BRNFBA76F10D548K', 'Fabio', 'Bernardi', '3287654321', 'fabio@email.it'),
('CLNMRT88G25A794M', 'Martina', 'Colombo', '3456789012', 'martina@email.it');


INSERT INTO Via (nome, max_num_civico, lunghezza_km, citta_id)
VALUES
('Via Milano', 150, 2.40, '017029'),
('Viale Risorgimento', 120, 1.80, '020030'),
('Corso Porta Nuova', 100, 1.50, '023091'),
('Viale della Repubblica', 110, 1.60, '026006'),
('Via Garibaldi', 95, 1.30, '012029'),
('Corso Italia', 75, 0.80, '034001');


INSERT INTO Immobile
(cod_riferimento, piano, numero_stanze, immagine_url, valore,
 numero_civico, tipo_immobile_id, via_nome, via_citta)
VALUES
('CAS001', 5, 4, 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/a2/Apartment_building_near_the_Duomo_in_Milan.jpg/960px-Apartment_building_near_the_Duomo_in_Milan.jpg', 280000.00,
 32, 1, 'Via Milano', '017029'),

('CAS002', 1, 5, 'https://upload.wikimedia.org/wikipedia/commons/thumb/0/03/Maria_Woerth_Teixlbucht_Sueduferstrasse_197_Villa_Fichteneck_NW-Ansicht_19042017_7776.jpg/960px-Maria_Woerth_Teixlbucht_Sueduferstrasse_197_Villa_Fichteneck_NW-Ansicht_19042017_7776.jpg', 310000.00,
 18, 2, 'Viale Risorgimento', '020030'),

('CAS003', 3, 2, 'https://upload.wikimedia.org/wikipedia/commons/thumb/f/f0/Loft_op_Strijp-S.jpg/960px-Loft_op_Strijp-S.jpg', 175000.00,
 25, 3, 'Corso Porta Nuova', '023091'),

('CAS004', 2, 6, 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/a5/CubeSpace.jpg/960px-CubeSpace.jpg', 240000.00,
 44, 4, 'Viale della Repubblica', '026006'),

('CAS005', 0, 3, 'https://upload.wikimedia.org/wikipedia/commons/thumb/b/b6/2016_Via_Panisperna%2C_245_Roma.jpg/960px-2016_Via_Panisperna%2C_245_Roma.jpg', 135000.00,
 12, 5, 'Via Garibaldi', '012029'),

('CAS006', 0, 4, 'https://upload.wikimedia.org/wikipedia/commons/thumb/4/41/03_Logistikzentrum_2351_Wr._Neudorf.jpg/960px-03_Logistikzentrum_2351_Wr._Neudorf.jpg', 195000.00,
 55, 6, 'Corso Italia', '034001');


INSERT INTO Proprieta
(immobile_id, proprietario_id, quota_percentuale, data_acquisto)
VALUES
(1, 'PLLMRC82A15B157X', 100.00, '2019-03-15'),

(2, 'GLLFNC79C20F205Y', 60.00, '2021-06-20'),
(2, 'MRNLCU91D12H501Z', 40.00, '2021-06-20'),

(3, 'RCCSRA85E45L781W', 100.00, '2022-09-10'),

(4, 'BRNFBA76F10D548K', 50.00, '2018-11-25'),
(4, 'CLNMRT88G25A794M', 50.00, '2018-11-25'),

(5, 'CLNMRT88G25A794M', 100.00, '2020-04-12'),

(6, 'MRNLCU91D12H501Z', 70.00, '2023-01-18'),
(6, 'PLLMRC82A15B157X', 30.00, '2023-01-18');