USE employee_challenge;

SET NAMES utf8mb4;
SET foreign_key_checks = 0;

INSERT INTO provincia
    (nombre_provincia, capital_provincia, descripcion_provincia, poblacion_provincia, superficie_provincia, latitud_provincia, longitud_provincia, id_region)
VALUES
    (
        'Azuay',
        'Cuenca',
        'Es llamada la Atenas del Ecuador por su arquitectura, su diversidad cultural, su aporte a las artes, ciencias y letras ecuatorianas y por ser el lugar de nacimiento de muchos personajes ilustres de la sociedad ecuatoriana.',
        569420,
        122.00,
        -2.902222,
        -79.005261,
        1
    ),
    (
        'Bolívar',
        'Guaranda',
        'Bolívar es una provincia del centro de Ecuador, en la cordillera occidental de los Andes. Su capital es la ciudad de Guaranda. La Provincia de Bolívar se llama así en honor al Libertador Simón Bolívar.',
        183641,
        3254.00,
        -1.600000,
        -79.000000,
        1
    ),
    (
        'Cañar',
        'Azogues',
        'La provincia destaca como uno de los sitios turísticos más importantes del país, destacándose entre otros la Fortaleza de Ingapirca, la Laguna de Culebrillas y la ciudad de Azogues.',
        33848,
        3908.00,
        -2.733333,
        -78.833333,
        1
    ),
    (
        'Carchi',
        'Tulcán',
        'Carchi es una provincia ecuatoriana situada al norte del Ecuador en la frontera con Colombia. Su capital es la ciudad de Tulcán. Forma parte de la región 1.',
        82734,
        3783.00,
        0.811667,
        -77.718611,
        1
    ),
    (
        'Chimborazo',
        'Riobamba',
        'En esta provincia se encuentran varias de las cumbres más elevadas del país, como el Carihuairazo, el Altar, Igualata, Sangay, entre otros, que en algunos casos comparte con otras provincias.',
        223586,
        6487.00,
        -1.666667,
        -78.650000,
        1
    ),
    (
        'Cotopaxi',
        'Latacunga',
        'La provincia toma el nombre del volcán más grande e importante de su territorio, el volcán Cotopaxi. Cotopaxi se encuentra dividida políticamente en 7 cantones.',
        409205,
        6569.00,
        -0.933333,
        -78.616667,
        1
    ),
    (
        'El Oro',
        'Machala',
        'La capital de la provincia de El Oro es la ciudad de Machala, quinta ciudad del país, considerada como la capital bananera del mundo.',
        260528,
        6188.00,
        -3.266669,
        -79.966700,
        2
    ),
    (
        'Esmeraldas',
        'Esmeraldas',
        'Provincia del Ecuador situada en su costa noroccidental, conocida popularmente como la provincia verde. Su capital homónima es uno de los puertos principales del Ecuador y terminal del oleoducto transandino.',
        189504,
        15954.00,
        -0.966667,
        -79.650000,
        2
    ),
    (
        'Galápagos',
        'Puerto Baquerizo Moreno',
        'Es el mayor centro turístico del Ecuador, así como también una de las reservas ecológicas más grandes e importantes del planeta. Con sus 26.640 habitantes, Galápagos es la provincia menos poblada del país.',
        5600,
        8010.00,
        -0.666667,
        -90.550000,
        3
    ),
    (
        'Guayas',
        'Guayaquil',
        'Es el mayor centro comercial e industrial del Ecuador. Con sus 3,8 millones de habitantes, Guayas es la provincia más poblada del país, constituyéndose con el 24,5% de la población de la República.',
        2526927,
        17139.00,
        -2.200000,
        -79.966700,
        2
    ),
    (
        'Imbabura',
        'Ibarra',
        'La provincia también es conocida por sus contrastes poblacionales, además desde siempre ha sido núcleo de artesanías y cultura.',
        181722,
        4599.00,
        0.350000,
        -78.133333,
        1
    ),
    (
        'Loja',
        'Loja',
        'Loja es una ciudad del Ecuador, capital de la provincia y cantón Loja, tiene una rica tradición en las artes, y por esta razón es conocida como la capital musical y cultural del Ecuador.',
        206830,
        57.00,
        -3.833000,
        -80.067000,
        1
    ),
    (
        'Los Ríos',
        'Babahoyo',
        'Los Ríos es una de las 24 provincias de la República del Ecuador, localizada en la Región Costa del país. Es uno de los más importantes centros agrícolas del Ecuador.',
        778115,
        6254.00,
        -1.766669,
        -79.450000,
        2
    ),
    (
        'Manabí',
        'Portoviejo',
        'Manabí es una provincia ecuatoriana localizada en el emplazamiento centro-noroeste del Ecuador continental. Con una población de 1.395.249 habitantes, es la tercera provincia más poblada de Ecuador.',
        1369780,
        18400.00,
        -1.052219,
        -80.450600,
        2
    ),
    (
        'Morona Santiago',
        'Macas',
        'Morona Santiago es una provincia de la Amazonía ecuatoriana. Su capital es la ciudad de Macas. Ocupa una superficie de 25.690 km², un área similar a la de Cerdeña.',
        147940,
        25690.00,
        -2.366667,
        -78.133333,
        4
    ),
    (
        'Napo',
        'Tena',
        'La provincia de Napo es una de las provincias de la Región Centro Norte del Ecuador, situada en la región amazónica ecuatoriana e incluyendo parte de las laderas de los Andes. Toma su nombre del río Napo.',
        103697,
        13271.00,
        0.989000,
        -77.815900,
        4
    ),
    (
        'Orellana',
        'Francisco de Orellana',
        'La capital de la provincia es El Coca. Es una de las provincias más nuevas del país, creada en 1998 al ser separada de Napo.',
        136396,
        20773.00,
        -0.933333,
        -75.666667,
        4
    ),
    (
        'Pastaza',
        'Puyo',
        'Pastaza es una de las 24 provincias que conforman la República del Ecuador, situada en la Región Amazónica. Recibe su nombre del río Pastaza.',
        83933,
        29520.00,
        -1.066667,
        -78.001111,
        4
    ),
    (
        'Pichincha',
        'Quito',
        'La Provincia de Pichincha es una de las 24 provincias que conforman la República del Ecuador. Su capital administrativa es la ciudad de Quito, la cual además es la capital del país y el principal centro comercial.',
        2576287,
        9612.00,
        -0.250000,
        -78.583333,
        1
    ),
    (
        'Santa Elena',
        'Santa Elena',
        'Santa Elena es una provincia de la costa de Ecuador creada el 7 de noviembre de 2007, la más reciente de las 24 actuales, con territorios que anterior a esa fecha formaban parte de la provincia del Guayas.',
        308693,
        3763.00,
        -2.226700,
        -80.858300,
        2
    ),
    (
        'Santo Domingo de los Tsáchilas',
        'Santo Domingo',
        'La Provincia de Santo Domingo de los Tsáchilas forma parte de la Región Costa. Su territorio está en zona de trópico húmedo. La provincia toma su nombre de los Tsáchilas, etnia ancestral de la zona.',
        410937,
        4180.00,
        -0.333333,
        -79.250000,
        2
    ),
    (
        'Sucumbíos',
        'Nueva Loja',
        'Sucumbíos es una provincia del nor-oriente del Ecuador. Es una de las principales provincias que proveen al Estado ecuatoriano del petróleo. Se caracteriza por sus bellos paisajes amazónicos.',
        176472,
        18612.00,
        -0.083333,
        -76.883333,
        4
    ),
    (
        'Tungurahua',
        'Ambato',
        'Tungurahua es una de las 24 provincias que conforman la República del Ecuador. Se encuentra al centro del país, en la región geográfica conocida como sierra. La ciudad de Ambato es su capital administrativa.',
        504583,
        3334.00,
        -1.233333,
        -78.616667,
        1
    ),
    (
        'Zamora Chinchipe',
        'Zamora',
        'Zamora Chinchipe es una provincia de Ecuador ubicada en el suroriente de la Amazonía ecuatoriana. Tiene una superficie de 10.556 km², con una orografía montañosa única que la distingue del resto de provincias amazónicas.',
        91376,
        10556.00,
        -2.883333,
        -79.000000,
        4
    )
ON DUPLICATE KEY UPDATE
    capital_provincia       = VALUES(capital_provincia),
    descripcion_provincia   = VALUES(descripcion_provincia),
    poblacion_provincia     = VALUES(poblacion_provincia),
    superficie_provincia    = VALUES(superficie_provincia),
    latitud_provincia       = VALUES(latitud_provincia),
    longitud_provincia      = VALUES(longitud_provincia),
    id_region               = VALUES(id_region);

SET foreign_key_checks = 1;

SELECT
    p.id_provincia,
    p.nombre_provincia,
    p.capital_provincia,
    p.poblacion_provincia,
    r.nombre_region
FROM provincia p
INNER JOIN region r ON r.id_region = p.id_region
ORDER BY r.nombre_region, p.nombre_provincia;