<?php

namespace App\Support;

/**
 * Rodagem — dados fictícios da gestão de frota.
 *
 * Porte 1:1 de `fleet/react/src/data/mock.ts`. Os números do React nascem de um
 * PRNG de semente fixa (`mulberry32(20260821)`) e portanto são constantes: aqui
 * eles estão gravados literalmente. Só as datas continuam sendo calculadas, cada
 * uma pelo mesmo `daysAgo(dias, hora)` do React, para que o vencimento da
 * preventiva, da CNH, do seguro e do licenciamento continue fazendo sentido em
 * qualquer momento da demonstração.
 *
 * Invariantes preservadas:
 *  - **nada de derivado é gravado**: consumo (km/l), custo por km, pontuação da
 *    CNH e vencimento da preventiva saem sempre do cálculo, no cliente
 *    (`resources/js/app.js`), a partir destes registros;
 *  - `Trip.endAt` e `Trip.kmEnd` são anuláveis: 4 viagens estão em curso;
 *  - abastecimento e viagem são leituras do MESMO hodômetro, e a série é
 *    monótona: o hodômetro nunca anda para trás na linha do tempo;
 *  - `Trip.cargo`, `Maintenance.item` e `Fine.description` guardam **slugs de
 *    catálogo**, traduzidos por `cargo.*`, `maintenanceItems.*` e `fineTypes.*`;
 *  - imagens sempre por semente determinística (Unsplash), nunca picsum.photos.
 */
class FlData
{
    /** Acima disto o motorista aparece marcado na listagem. */
    public const POINTS_LIMIT = 20;

    /** Itens conferidos na saída da viagem. */
    public const CHECKLIST_OUT = ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'];

    /** Itens conferidos na chegada. A viagem só fecha com todos marcados. */
    public const CHECKLIST_IN = ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza'];

    /** Tipos de carga — traduzidos por `cargo.<slug>`. */
    public const CARGO_KINDS = ['bebidas', 'alimentos', 'pecas', 'construcao', 'eletronicos', 'graos', 'moveis', 'passageiros', 'equipe', 'vazio'];

    /** Serviços preventivos — traduzidos por `maintenanceItems.<slug>`. */
    public const PREVENTIVE_ITEMS = ['troca-oleo', 'revisao-programada', 'alinhamento-balanceamento', 'rodizio-pneus', 'tacografo', 'correia-dentada'];

    /** Serviços corretivos — traduzidos por `maintenanceItems.<slug>`. */
    public const CORRECTIVE_ITEMS = ['pastilhas-freio', 'embreagem', 'suspensao', 'ar-condicionado', 'eletrica', 'funilaria', 'bateria', 'radiador', 'escapamento'];

    /** Tipos de veículo, na ordem em que aparecem nas telas. */
    public const KINDS = ['leve', 'utilitario', 'caminhao', 'onibus'];

    /** Situações do veículo. */
    public const STATES = ['ativo', 'manutencao', 'parado', 'vendido'];

    /** Situações de uma ordem de manutenção. */
    public const ORDER_STATUSES = ['aberta', 'em-execucao', 'concluida'];

    /** Situações de uma multa. */
    public const FINE_STATUSES = ['aberta', 'paga', 'recorrida', 'vencida'];

    /** Categorias de CNH. */
    public const LICENSE_KINDS = ['A', 'B', 'C', 'D', 'E'];

    /** Períodos dos relatórios de custo. */
    public const PERIODS = ['mes', '30d', '90d', 'ano'];

    /** Oficinas usadas nas ordens de manutenção. */
    public const WORKSHOPS = [
        'Oficina Central Rodagem',
        'Auto Mecânica Vale',
        'Diesel Norte Serviços',
        'Truck Center BR-116',
        'Pneus & Cia',
        'Concessionária Autorizada',
    ];

    /** Postos usados nos lançamentos de abastecimento. */
    public const STATIONS = [
        'Posto Ipiranga BR-116',
        'Posto Shell Anhanguera',
        'Auto Posto Rodovia Norte',
        'Posto Petrobras Centro',
        'Posto Ale Marginal',
        'Rede Frota — Base',
    ];

    /** Perfil de cada tipo de veículo (tanque, consumo alvo, intervalo de revisão). */
    public const KIND_PROFILE = [
        'leve' => ['consumption' => 11.4, 'tank' => 48, 'kmPerFill' => 370, 'kmPerDay' => 48, 'serviceKm' => 10000, 'diesel' => false, 'fuels' => 3],
        'utilitario' => ['consumption' => 8.2, 'tank' => 80, 'kmPerFill' => 520, 'kmPerDay' => 72, 'serviceKm' => 15000, 'diesel' => true, 'fuels' => 3],
        'caminhao' => ['consumption' => 2.8, 'tank' => 275, 'kmPerFill' => 700, 'kmPerDay' => 155, 'serviceKm' => 20000, 'diesel' => true, 'fuels' => 4],
        'onibus' => ['consumption' => 3.3, 'tank' => 300, 'kmPerFill' => 830, 'kmPerDay' => 190, 'serviceKm' => 20000, 'diesel' => true, 'fuels' => 4],
    ];

    /** Antecedência padrão dos alertas de preventiva e de documento. */
    public const ALERTS = ['km' => 1000, 'days' => 30];

    /** A transportadora da demonstração. */
    public const COMPANY = ['name' => 'Rodagem Transportes Ltda', 'cnpj' => '18.442.907/0001-63', 'phone' => '+55 11 4002-8922', 'email' => 'operacao@rodagem.com', 'address' => 'Rod. Anhanguera, km 32 — Cajamar / SP'];

    // ---- Imagens ---------------------------------------------------------
    // Conjuntos Unsplash curados (IDs já verificados no monorepo).
    // Nunca use picsum.photos: a URL é determinística por semente.

    /** @var array<string,array<int,string>> */
    private const IMG = [
        'work' => [
            '1497366216548-37526070297c',
            '1497366811353-6870744d04b2',
            '1542744173-8e7e53415bb0',
            '1568992687947-868a62a9f521',
            '1521737711867-e3b97375f902',
            '1504384308090-c894fdcc538d',
            '1560264280-88b68371db39',
            '1486312338219-ce68d2c6f44d',
            '1521791136064-7986c2920216',
            '1560472354-b33ff0c44a43',
            '1516321318423-f06f85e504b3',
            '1600880292203-757bb62b4baf',
        ],
        'city' => ['1477959858617-67f85cf4f1df', '1496568816309-51d7c20e3b21', '1480714378408-67cf0d13bc1b'],
        'people' => [
            '1500648767791-00dcc994a43e',
            '1494790108377-be9c29b29330',
            '1507003211169-0a1dd7228f2d',
            '1438761681033-6461ffad8d80',
            '1633332755192-727a05c4013d',
            '1573496359142-b8d87734a5a2',
        ],
    ];

    /** @var array<string,mixed> */
    private static array $cache = [];

    // =====================================================================
    // Coleções
    // =====================================================================

    /** Os 22 veículos: 6 caminhões, 3 ônibus, 6 utilitários e 7 leves. */
    public static function vehicles(): array
    {
        return self::$cache['vehicles'] ??= [
            ['id' => 1, 'slug' => 'volvo-fh-460-6x2-rgm1a01', 'plate' => 'RGM1A01', 'model' => 'FH 460 6x2', 'brand' => 'Volvo', 'year' => 2021, 'kind' => 'caminhao', 'state' => 'ativo', 'odometer' => 486320, 'tankLiters' => 275, 'seeds' => ['veic-1-a', 'veic-1-b-patio', 'veic-1-c'], 'acquiredAt' => self::daysAgo(1620, 9), 'insuranceUntil' => self::daysAgo(-128, 9), 'licenseUntil' => self::daysAgo(-61, 9), 'driverId' => 1],
            ['id' => 2, 'slug' => 'scania-r-450-a6x2-rgm1a02', 'plate' => 'RGM1A02', 'model' => 'R 450 A6x2', 'brand' => 'Scania', 'year' => 2022, 'kind' => 'caminhao', 'state' => 'ativo', 'odometer' => 341780, 'tankLiters' => 275, 'seeds' => ['veic-2-a', 'veic-2-b-patio', 'veic-2-c'], 'acquiredAt' => self::daysAgo(1180, 9), 'insuranceUntil' => self::daysAgo(-24, 9), 'licenseUntil' => self::daysAgo(-210, 9), 'driverId' => 2],
            ['id' => 3, 'slug' => 'mercedes-benz-actros-2651-rgm1a03', 'plate' => 'RGM1A03', 'model' => 'Actros 2651', 'brand' => 'Mercedes-Benz', 'year' => 2020, 'kind' => 'caminhao', 'state' => 'manutencao', 'odometer' => 612940, 'tankLiters' => 275, 'seeds' => ['veic-3-a', 'veic-3-b-patio', 'veic-3-c'], 'acquiredAt' => self::daysAgo(2140, 9), 'insuranceUntil' => self::daysAgo(-305, 9), 'licenseUntil' => self::daysAgo(9, 9), 'driverId' => 4],
            ['id' => 4, 'slug' => 'volkswagen-constellation-24-280-rgm1a04', 'plate' => 'RGM1A04', 'model' => 'Constellation 24.280', 'brand' => 'Volkswagen', 'year' => 2023, 'kind' => 'caminhao', 'state' => 'ativo', 'odometer' => 198450, 'tankLiters' => 275, 'seeds' => ['veic-4-a', 'veic-4-b-patio', 'veic-4-c'], 'acquiredAt' => self::daysAgo(760, 9), 'insuranceUntil' => self::daysAgo(-240, 9), 'licenseUntil' => self::daysAgo(-155, 9), 'driverId' => 8],
            ['id' => 5, 'slug' => 'ford-cargo-1719-rgm1a05', 'plate' => 'RGM1A05', 'model' => 'Cargo 1719', 'brand' => 'Ford', 'year' => 2019, 'kind' => 'caminhao', 'state' => 'ativo', 'odometer' => 402110, 'tankLiters' => 275, 'seeds' => ['veic-5-a', 'veic-5-b-patio', 'veic-5-c'], 'acquiredAt' => self::daysAgo(2380, 9), 'insuranceUntil' => self::daysAgo(-17, 9), 'licenseUntil' => self::daysAgo(-420, 9), 'driverId' => 12],
            ['id' => 6, 'slug' => 'iveco-tector-11-190-rgm1a06', 'plate' => 'RGM1A06', 'model' => 'Tector 11-190', 'brand' => 'Iveco', 'year' => 2022, 'kind' => 'caminhao', 'state' => 'parado', 'odometer' => 176540, 'tankLiters' => 275, 'seeds' => ['veic-6-a', 'veic-6-b-patio', 'veic-6-c'], 'acquiredAt' => self::daysAgo(980, 9), 'insuranceUntil' => self::daysAgo(-380, 9), 'licenseUntil' => self::daysAgo(-96, 9), 'driverId' => null],
            ['id' => 7, 'slug' => 'marcopolo-paradiso-g7-1050-rgm2b01', 'plate' => 'RGM2B01', 'model' => 'Paradiso G7 1050', 'brand' => 'Marcopolo', 'year' => 2019, 'kind' => 'onibus', 'state' => 'ativo', 'odometer' => 478260, 'tankLiters' => 300, 'seeds' => ['veic-7-a', 'veic-7-b-patio', 'veic-7-c'], 'acquiredAt' => self::daysAgo(2260, 9), 'insuranceUntil' => self::daysAgo(-88, 9), 'licenseUntil' => self::daysAgo(-19, 9), 'driverId' => 3],
            ['id' => 8, 'slug' => 'comil-campione-3-65-rgm2b02', 'plate' => 'RGM2B02', 'model' => 'Campione 3.65', 'brand' => 'Comil', 'year' => 2021, 'kind' => 'onibus', 'state' => 'ativo', 'odometer' => 316780, 'tankLiters' => 300, 'seeds' => ['veic-8-a', 'veic-8-b-patio', 'veic-8-c'], 'acquiredAt' => self::daysAgo(1440, 9), 'insuranceUntil' => self::daysAgo(-195, 9), 'licenseUntil' => self::daysAgo(-288, 9), 'driverId' => 5],
            ['id' => 9, 'slug' => 'busscar-vissta-buss-360-rgm2b03', 'plate' => 'RGM2B03', 'model' => 'Vissta Buss 360', 'brand' => 'Busscar', 'year' => 2018, 'kind' => 'onibus', 'state' => 'ativo', 'odometer' => 552030, 'tankLiters' => 300, 'seeds' => ['veic-9-a', 'veic-9-b-patio', 'veic-9-c'], 'acquiredAt' => self::daysAgo(2810, 9), 'insuranceUntil' => self::daysAgo(21, 9), 'licenseUntil' => self::daysAgo(-330, 9), 'driverId' => 11],
            ['id' => 10, 'slug' => 'mercedes-benz-sprinter-416-rgm3c01', 'plate' => 'RGM3C01', 'model' => 'Sprinter 416', 'brand' => 'Mercedes-Benz', 'year' => 2022, 'kind' => 'utilitario', 'state' => 'ativo', 'odometer' => 142380, 'tankLiters' => 80, 'seeds' => ['veic-10-a', 'veic-10-b-patio', 'veic-10-c'], 'acquiredAt' => self::daysAgo(1080, 9), 'insuranceUntil' => self::daysAgo(-410, 9), 'licenseUntil' => self::daysAgo(-142, 9), 'driverId' => 6],
            ['id' => 11, 'slug' => 'renault-master-furgao-l3h2-rgm3c02', 'plate' => 'RGM3C02', 'model' => 'Master Furgão L3H2', 'brand' => 'Renault', 'year' => 2021, 'kind' => 'utilitario', 'state' => 'ativo', 'odometer' => 168920, 'tankLiters' => 80, 'seeds' => ['veic-11-a', 'veic-11-b-patio', 'veic-11-c'], 'acquiredAt' => self::daysAgo(1360, 9), 'insuranceUntil' => self::daysAgo(-55, 9), 'licenseUntil' => self::daysAgo(-12, 9), 'driverId' => 9],
            ['id' => 12, 'slug' => 'fiat-ducato-cargo-rgm3c03', 'plate' => 'RGM3C03', 'model' => 'Ducato Cargo', 'brand' => 'Fiat', 'year' => 2023, 'kind' => 'utilitario', 'state' => 'ativo', 'odometer' => 74610, 'tankLiters' => 80, 'seeds' => ['veic-12-a', 'veic-12-b-patio', 'veic-12-c'], 'acquiredAt' => self::daysAgo(620, 9), 'insuranceUntil' => self::daysAgo(-268, 9), 'licenseUntil' => self::daysAgo(-205, 9), 'driverId' => 13],
            ['id' => 13, 'slug' => 'ford-transit-350l-rgm3c04', 'plate' => 'RGM3C04', 'model' => 'Transit 350L', 'brand' => 'Ford', 'year' => 2020, 'kind' => 'utilitario', 'state' => 'manutencao', 'odometer' => 209470, 'tankLiters' => 80, 'seeds' => ['veic-13-a', 'veic-13-b-patio', 'veic-13-c'], 'acquiredAt' => self::daysAgo(1780, 9), 'insuranceUntil' => self::daysAgo(-132, 9), 'licenseUntil' => self::daysAgo(-77, 9), 'driverId' => 16],
            ['id' => 14, 'slug' => 'toyota-hilux-srv-4x4-rgm3c05', 'plate' => 'RGM3C05', 'model' => 'Hilux SRV 4x4', 'brand' => 'Toyota', 'year' => 2023, 'kind' => 'utilitario', 'state' => 'ativo', 'odometer' => 61240, 'tankLiters' => 80, 'seeds' => ['veic-14-a', 'veic-14-b-patio', 'veic-14-c'], 'acquiredAt' => self::daysAgo(540, 9), 'insuranceUntil' => self::daysAgo(-349, 9), 'licenseUntil' => self::daysAgo(-260, 9), 'driverId' => 15],
            ['id' => 15, 'slug' => 'fiat-fiorino-endurance-rgm3c06', 'plate' => 'RGM3C06', 'model' => 'Fiorino Endurance', 'brand' => 'Fiat', 'year' => 2022, 'kind' => 'utilitario', 'state' => 'ativo', 'odometer' => 88150, 'tankLiters' => 80, 'seeds' => ['veic-15-a', 'veic-15-b-patio', 'veic-15-c'], 'acquiredAt' => self::daysAgo(890, 9), 'insuranceUntil' => self::daysAgo(-74, 9), 'licenseUntil' => self::daysAgo(-39, 9), 'driverId' => null],
            ['id' => 16, 'slug' => 'chevrolet-onix-plus-1-0-rgm4d01', 'plate' => 'RGM4D01', 'model' => 'Onix Plus 1.0', 'brand' => 'Chevrolet', 'year' => 2023, 'kind' => 'leve', 'state' => 'ativo', 'odometer' => 54720, 'tankLiters' => 48, 'seeds' => ['veic-16-a', 'veic-16-b-patio', 'veic-16-c'], 'acquiredAt' => self::daysAgo(610, 9), 'insuranceUntil' => self::daysAgo(-290, 9), 'licenseUntil' => self::daysAgo(-175, 9), 'driverId' => 7],
            ['id' => 17, 'slug' => 'fiat-argo-drive-1-3-rgm4d02', 'plate' => 'RGM4D02', 'model' => 'Argo Drive 1.3', 'brand' => 'Fiat', 'year' => 2022, 'kind' => 'leve', 'state' => 'ativo', 'odometer' => 71380, 'tankLiters' => 48, 'seeds' => ['veic-17-a', 'veic-17-b-patio', 'veic-17-c'], 'acquiredAt' => self::daysAgo(940, 9), 'insuranceUntil' => self::daysAgo(-36, 9), 'licenseUntil' => self::daysAgo(-118, 9), 'driverId' => 10],
            ['id' => 18, 'slug' => 'hyundai-hb20s-comfort-rgm4d03', 'plate' => 'RGM4D03', 'model' => 'HB20S Comfort', 'brand' => 'Hyundai', 'year' => 2021, 'kind' => 'leve', 'state' => 'ativo', 'odometer' => 92640, 'tankLiters' => 48, 'seeds' => ['veic-18-a', 'veic-18-b-patio', 'veic-18-c'], 'acquiredAt' => self::daysAgo(1290, 9), 'insuranceUntil' => self::daysAgo(-163, 9), 'licenseUntil' => self::daysAgo(-244, 9), 'driverId' => 14],
            ['id' => 19, 'slug' => 'toyota-corolla-gli-rgm4d04', 'plate' => 'RGM4D04', 'model' => 'Corolla GLi', 'brand' => 'Toyota', 'year' => 2023, 'kind' => 'leve', 'state' => 'ativo', 'odometer' => 39810, 'tankLiters' => 48, 'seeds' => ['veic-19-a', 'veic-19-b-patio', 'veic-19-c'], 'acquiredAt' => self::daysAgo(500, 9), 'insuranceUntil' => self::daysAgo(-402, 9), 'licenseUntil' => self::daysAgo(-310, 9), 'driverId' => null],
            ['id' => 20, 'slug' => 'volkswagen-gol-1-0-mpi-rgm4d05', 'plate' => 'RGM4D05', 'model' => 'Gol 1.0 MPI', 'brand' => 'Volkswagen', 'year' => 2019, 'kind' => 'leve', 'state' => 'parado', 'odometer' => 118270, 'tankLiters' => 48, 'seeds' => ['veic-20-a', 'veic-20-b-patio', 'veic-20-c'], 'acquiredAt' => self::daysAgo(2210, 9), 'insuranceUntil' => self::daysAgo(48, 9), 'licenseUntil' => self::daysAgo(35, 9), 'driverId' => null],
            ['id' => 21, 'slug' => 'renault-kwid-zen-rgm4d06', 'plate' => 'RGM4D06', 'model' => 'Kwid Zen', 'brand' => 'Renault', 'year' => 2022, 'kind' => 'leve', 'state' => 'ativo', 'odometer' => 47930, 'tankLiters' => 48, 'seeds' => ['veic-21-a', 'veic-21-b-patio', 'veic-21-c'], 'acquiredAt' => self::daysAgo(830, 9), 'insuranceUntil' => self::daysAgo(-221, 9), 'licenseUntil' => self::daysAgo(-84, 9), 'driverId' => null],
            ['id' => 22, 'slug' => 'honda-city-exl-rgm4d07', 'plate' => 'RGM4D07', 'model' => 'City EXL', 'brand' => 'Honda', 'year' => 2020, 'kind' => 'leve', 'state' => 'vendido', 'odometer' => 134560, 'tankLiters' => 48, 'seeds' => ['veic-22-a', 'veic-22-b-patio', 'veic-22-c'], 'acquiredAt' => self::daysAgo(1960, 9), 'insuranceUntil' => self::daysAgo(190, 9), 'licenseUntil' => self::daysAgo(120, 9), 'driverId' => null],
        ];
    }

    /**
     * Os 16 motoristas. `points` é o retrato do momento da semeadura — a tela
     * sempre mostra o valor recalculado das multas não recorridas.
     */
    public static function drivers(): array
    {
        return self::$cache['drivers'] ??= [
            ['id' => 1, 'name' => 'Anderson Molina', 'avatar' => self::avatar('motorista-1'), 'license' => '02938475611', 'licenseKind' => 'E', 'licenseUntil' => self::daysAgo(-410, 9), 'points' => 9, 'phone' => '+55 11 98800-1001', 'hiredAt' => self::daysAgo(1680, 9), 'vehicleId' => 1, 'active' => true],
            ['id' => 2, 'name' => 'Cleber Damasceno', 'avatar' => self::avatar('motorista-2'), 'license' => '03847561220', 'licenseKind' => 'E', 'licenseUntil' => self::daysAgo(-18, 9), 'points' => 4, 'phone' => '+55 11 98800-1002', 'hiredAt' => self::daysAgo(1220, 9), 'vehicleId' => 2, 'active' => true],
            ['id' => 3, 'name' => 'Rogério Pastore', 'avatar' => self::avatar('motorista-3'), 'license' => '04756122033', 'licenseKind' => 'D', 'licenseUntil' => self::daysAgo(-640, 9), 'points' => 21, 'phone' => '+55 11 98800-1003', 'hiredAt' => self::daysAgo(2450, 9), 'vehicleId' => 7, 'active' => true],
            ['id' => 4, 'name' => 'Wanderson Brito', 'avatar' => self::avatar('motorista-4'), 'license' => '05612203344', 'licenseKind' => 'E', 'licenseUntil' => self::daysAgo(12, 9), 'points' => 11, 'phone' => '+55 11 98800-1004', 'hiredAt' => self::daysAgo(980, 9), 'vehicleId' => 3, 'active' => true],
            ['id' => 5, 'name' => 'Silvana Torres', 'avatar' => self::avatar('motorista-5'), 'license' => '06122033455', 'licenseKind' => 'D', 'licenseUntil' => self::daysAgo(-220, 9), 'points' => 0, 'phone' => '+55 11 98800-1005', 'hiredAt' => self::daysAgo(760, 9), 'vehicleId' => 8, 'active' => true],
            ['id' => 6, 'name' => 'Edmilson Rocha', 'avatar' => self::avatar('motorista-6'), 'license' => '07220334566', 'licenseKind' => 'C', 'licenseUntil' => self::daysAgo(-51, 9), 'points' => 4, 'phone' => '+55 11 98800-1006', 'hiredAt' => self::daysAgo(1540, 9), 'vehicleId' => 10, 'active' => true],
            ['id' => 7, 'name' => 'Jaqueline Prado', 'avatar' => self::avatar('motorista-7'), 'license' => '08303345677', 'licenseKind' => 'B', 'licenseUntil' => self::daysAgo(-890, 9), 'points' => 4, 'phone' => '+55 11 98800-1007', 'hiredAt' => self::daysAgo(420, 9), 'vehicleId' => 16, 'active' => true],
            ['id' => 8, 'name' => 'Marcos Vinícius Leal', 'avatar' => self::avatar('motorista-8'), 'license' => '09403456788', 'licenseKind' => 'E', 'licenseUntil' => self::daysAgo(-27, 9), 'points' => 5, 'phone' => '+55 11 98800-1008', 'hiredAt' => self::daysAgo(2010, 9), 'vehicleId' => 4, 'active' => true],
            ['id' => 9, 'name' => 'Fabiano Queiroz', 'avatar' => self::avatar('motorista-9'), 'license' => '10504567899', 'licenseKind' => 'C', 'licenseUntil' => self::daysAgo(-305, 9), 'points' => 5, 'phone' => '+55 11 98800-1009', 'hiredAt' => self::daysAgo(640, 9), 'vehicleId' => 11, 'active' => true],
            ['id' => 10, 'name' => 'Patrícia Nogueira', 'avatar' => self::avatar('motorista-10'), 'license' => '11605678900', 'licenseKind' => 'B', 'licenseUntil' => self::daysAgo(-1120, 9), 'points' => 7, 'phone' => '+55 11 98800-1010', 'hiredAt' => self::daysAgo(300, 9), 'vehicleId' => 17, 'active' => true],
            ['id' => 11, 'name' => 'Reginaldo Sampaio', 'avatar' => self::avatar('motorista-11'), 'license' => '12706789011', 'licenseKind' => 'D', 'licenseUntil' => self::daysAgo(-74, 9), 'points' => 5, 'phone' => '+55 11 98800-1011', 'hiredAt' => self::daysAgo(1890, 9), 'vehicleId' => 9, 'active' => true],
            ['id' => 12, 'name' => 'Antônio Bezerra', 'avatar' => self::avatar('motorista-12'), 'license' => '13807890122', 'licenseKind' => 'E', 'licenseUntil' => self::daysAgo(-520, 9), 'points' => 0, 'phone' => '+55 11 98800-1012', 'hiredAt' => self::daysAgo(3120, 9), 'vehicleId' => 5, 'active' => true],
            ['id' => 13, 'name' => 'Douglas Ferrari', 'avatar' => self::avatar('motorista-13'), 'license' => '14908901233', 'licenseKind' => 'C', 'licenseUntil' => self::daysAgo(-12, 9), 'points' => 7, 'phone' => '+55 11 98800-1013', 'hiredAt' => self::daysAgo(540, 9), 'vehicleId' => 12, 'active' => true],
            ['id' => 14, 'name' => 'Simone Vasques', 'avatar' => self::avatar('motorista-14'), 'license' => '15009012344', 'licenseKind' => 'B', 'licenseUntil' => self::daysAgo(-700, 9), 'points' => 4, 'phone' => '+55 11 98800-1014', 'hiredAt' => self::daysAgo(890, 9), 'vehicleId' => 18, 'active' => true],
            ['id' => 15, 'name' => 'Ivan Kobayashi', 'avatar' => self::avatar('motorista-15'), 'license' => '16100123455', 'licenseKind' => 'D', 'licenseUntil' => self::daysAgo(-460, 9), 'points' => 0, 'phone' => '+55 11 98800-1015', 'hiredAt' => self::daysAgo(1330, 9), 'vehicleId' => 14, 'active' => true],
            ['id' => 16, 'name' => 'Nelson Aparecido', 'avatar' => self::avatar('motorista-16'), 'license' => '17201234566', 'licenseKind' => 'C', 'licenseUntil' => self::daysAgo(-155, 9), 'points' => 0, 'phone' => '+55 11 98800-1016', 'hiredAt' => self::daysAgo(2680, 9), 'vehicleId' => 13, 'active' => false],
        ];
    }

    /** As 64 viagens, da mais recente para a mais antiga. 4 estão em curso. */
    public static function trips(): array
    {
        return self::$cache['trips'] ??= [
            ['id' => 1, 'vehicleId' => 8, 'driverId' => 5, 'origin' => 'Porto Alegre', 'destination' => 'Caxias do Sul', 'startAt' => self::daysAgo(2, 9), 'endAt' => null, 'kmStart' => 316735, 'kmEnd' => null, 'cargo' => 'equipe', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => []],
            ['id' => 2, 'vehicleId' => 3, 'driverId' => 4, 'origin' => 'Goiânia', 'destination' => 'Brasília', 'startAt' => self::daysAgo(4, 9), 'endAt' => null, 'kmStart' => 612870, 'kmEnd' => null, 'cargo' => 'construcao', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias']],
            ['id' => 3, 'vehicleId' => 9, 'driverId' => 11, 'origin' => 'Londrina', 'destination' => 'Maringá', 'startAt' => self::daysAgo(5, 9), 'endAt' => self::daysAgo(5, 17), 'kmStart' => 551881, 'kmEnd' => 552009, 'cargo' => 'equipe', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 4, 'vehicleId' => 5, 'driverId' => 12, 'origin' => 'Recife', 'destination' => 'Caruaru', 'startAt' => self::daysAgo(6, 9), 'endAt' => self::daysAgo(5, 17), 'kmStart' => 401971, 'kmEnd' => 402106, 'cargo' => 'graos', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 5, 'vehicleId' => 11, 'driverId' => 9, 'origin' => 'São Paulo', 'destination' => 'Santos', 'startAt' => self::daysAgo(8, 9), 'endAt' => self::daysAgo(8, 17), 'kmStart' => 168814, 'kmEnd' => 168893, 'cargo' => 'construcao', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 6, 'vehicleId' => 13, 'driverId' => 16, 'origin' => 'São Paulo', 'destination' => 'Curitiba', 'startAt' => self::daysAgo(10, 9), 'endAt' => null, 'kmStart' => 209292, 'kmEnd' => null, 'cargo' => 'graos', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus']],
            ['id' => 7, 'vehicleId' => 1, 'driverId' => 1, 'origin' => 'Campinas', 'destination' => 'Ribeirão Preto', 'startAt' => self::daysAgo(10, 9), 'endAt' => self::daysAgo(9, 17), 'kmStart' => 486081, 'kmEnd' => 486313, 'cargo' => 'alimentos', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 8, 'vehicleId' => 16, 'driverId' => 7, 'origin' => 'São Paulo', 'destination' => 'Campinas', 'startAt' => self::daysAgo(11, 9), 'endAt' => self::daysAgo(11, 17), 'kmStart' => 54588, 'kmEnd' => 54708, 'cargo' => 'bebidas', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 9, 'vehicleId' => 14, 'driverId' => 15, 'origin' => 'São Paulo', 'destination' => 'Sorocaba', 'startAt' => self::daysAgo(11, 9), 'endAt' => self::daysAgo(10, 17), 'kmStart' => 61087, 'kmEnd' => 61209, 'cargo' => 'moveis', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 10, 'vehicleId' => 9, 'driverId' => 11, 'origin' => 'São Paulo', 'destination' => 'Campinas', 'startAt' => self::daysAgo(11, 8), 'endAt' => self::daysAgo(10, 16), 'kmStart' => 551718, 'kmEnd' => 551840, 'cargo' => 'equipe', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 11, 'vehicleId' => 7, 'driverId' => 3, 'origin' => 'Curitiba', 'destination' => 'Florianópolis', 'startAt' => self::daysAgo(13, 9), 'endAt' => self::daysAgo(13, 17), 'kmStart' => 477927, 'kmEnd' => 478226, 'cargo' => 'passageiros', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 12, 'vehicleId' => 12, 'driverId' => 13, 'origin' => 'Curitiba', 'destination' => 'Joinville', 'startAt' => self::daysAgo(15, 9), 'endAt' => self::daysAgo(15, 17), 'kmStart' => 74441, 'kmEnd' => 74575, 'cargo' => 'eletronicos', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 13, 'vehicleId' => 18, 'driverId' => 14, 'origin' => 'Belo Horizonte', 'destination' => 'Uberlândia', 'startAt' => self::daysAgo(16, 9), 'endAt' => null, 'kmStart' => 92431, 'kmEnd' => null, 'cargo' => 'pecas', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes']],
            ['id' => 14, 'vehicleId' => 17, 'driverId' => 10, 'origin' => 'Campinas', 'destination' => 'Ribeirão Preto', 'startAt' => self::daysAgo(16, 9), 'endAt' => self::daysAgo(15, 17), 'kmStart' => 71138, 'kmEnd' => 71374, 'cargo' => 'alimentos', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 15, 'vehicleId' => 10, 'driverId' => 6, 'origin' => 'Salvador', 'destination' => 'Feira de Santana', 'startAt' => self::daysAgo(16, 9), 'endAt' => self::daysAgo(16, 17), 'kmStart' => 142219, 'kmEnd' => 142345, 'cargo' => 'pecas', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 16, 'vehicleId' => 5, 'driverId' => 12, 'origin' => 'Curitiba', 'destination' => 'Joinville', 'startAt' => self::daysAgo(16, 8), 'endAt' => self::daysAgo(16, 16), 'kmStart' => 401703, 'kmEnd' => 401835, 'cargo' => 'bebidas', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 17, 'vehicleId' => 8, 'driverId' => 5, 'origin' => 'Bauru', 'destination' => 'São Paulo', 'startAt' => self::daysAgo(18, 8), 'endAt' => self::daysAgo(18, 16), 'kmStart' => 316253, 'kmEnd' => 316587, 'cargo' => 'passageiros', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 18, 'vehicleId' => 1, 'driverId' => 1, 'origin' => 'Porto Alegre', 'destination' => 'Caxias do Sul', 'startAt' => self::daysAgo(20, 8), 'endAt' => self::daysAgo(19, 16), 'kmStart' => 485844, 'kmEnd' => 485999, 'cargo' => 'eletronicos', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 19, 'vehicleId' => 7, 'driverId' => 3, 'origin' => 'São Paulo', 'destination' => 'Sorocaba', 'startAt' => self::daysAgo(21, 8), 'endAt' => self::daysAgo(21, 16), 'kmStart' => 477723, 'kmEnd' => 477823, 'cargo' => 'equipe', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 20, 'vehicleId' => 3, 'driverId' => 4, 'origin' => 'Salvador', 'destination' => 'Feira de Santana', 'startAt' => self::daysAgo(21, 8), 'endAt' => self::daysAgo(21, 16), 'kmStart' => 612522, 'kmEnd' => 612640, 'cargo' => 'moveis', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 21, 'vehicleId' => 4, 'driverId' => 8, 'origin' => 'Rio de Janeiro', 'destination' => 'Vitória', 'startAt' => self::daysAgo(23, 9), 'endAt' => self::daysAgo(23, 17), 'kmStart' => 197889, 'kmEnd' => 198444, 'cargo' => 'eletronicos', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 22, 'vehicleId' => 9, 'driverId' => 11, 'origin' => 'Curitiba', 'destination' => 'Florianópolis', 'startAt' => self::daysAgo(24, 7), 'endAt' => self::daysAgo(24, 15), 'kmStart' => 551310, 'kmEnd' => 551598, 'cargo' => 'equipe', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 23, 'vehicleId' => 17, 'driverId' => 10, 'origin' => 'Porto Alegre', 'destination' => 'Caxias do Sul', 'startAt' => self::daysAgo(28, 8), 'endAt' => self::daysAgo(27, 16), 'kmStart' => 70955, 'kmEnd' => 71106, 'cargo' => 'eletronicos', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 24, 'vehicleId' => 5, 'driverId' => 12, 'origin' => 'Goiânia', 'destination' => 'Brasília', 'startAt' => self::daysAgo(28, 7), 'endAt' => self::daysAgo(28, 15), 'kmStart' => 401396, 'kmEnd' => 401600, 'cargo' => 'construcao', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 25, 'vehicleId' => 14, 'driverId' => 15, 'origin' => 'Recife', 'destination' => 'Caruaru', 'startAt' => self::daysAgo(30, 8), 'endAt' => self::daysAgo(29, 16), 'kmStart' => 60813, 'kmEnd' => 60948, 'cargo' => 'alimentos', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 26, 'vehicleId' => 2, 'driverId' => 2, 'origin' => 'Belo Horizonte', 'destination' => 'Uberlândia', 'startAt' => self::daysAgo(31, 9), 'endAt' => self::daysAgo(30, 17), 'kmStart' => 341224, 'kmEnd' => 341778, 'cargo' => 'pecas', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 27, 'vehicleId' => 4, 'driverId' => 8, 'origin' => 'São Paulo', 'destination' => 'Santos', 'startAt' => self::daysAgo(31, 8), 'endAt' => self::daysAgo(31, 16), 'kmStart' => 197703, 'kmEnd' => 197784, 'cargo' => 'passageiros', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 28, 'vehicleId' => 7, 'driverId' => 3, 'origin' => 'Recife', 'destination' => 'Caruaru', 'startAt' => self::daysAgo(31, 7), 'endAt' => self::daysAgo(30, 15), 'kmStart' => 477480, 'kmEnd' => 477621, 'cargo' => 'passageiros', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 29, 'vehicleId' => 9, 'driverId' => 11, 'origin' => 'São Paulo', 'destination' => 'Sorocaba', 'startAt' => self::daysAgo(31, 6), 'endAt' => self::daysAgo(31, 14), 'kmStart' => 551109, 'kmEnd' => 551222, 'cargo' => 'passageiros', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 30, 'vehicleId' => 1, 'driverId' => 1, 'origin' => 'Bauru', 'destination' => 'São Paulo', 'startAt' => self::daysAgo(36, 7), 'endAt' => self::daysAgo(36, 15), 'kmStart' => 485436, 'kmEnd' => 485757, 'cargo' => 'passageiros', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 31, 'vehicleId' => 8, 'driverId' => 5, 'origin' => 'São Paulo', 'destination' => 'Rio de Janeiro', 'startAt' => self::daysAgo(37, 7), 'endAt' => self::daysAgo(36, 15), 'kmStart' => 315714, 'kmEnd' => 316162, 'cargo' => 'passageiros', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 32, 'vehicleId' => 5, 'driverId' => 12, 'origin' => 'Salvador', 'destination' => 'Feira de Santana', 'startAt' => self::daysAgo(38, 6), 'endAt' => self::daysAgo(38, 14), 'kmStart' => 401147, 'kmEnd' => 401256, 'cargo' => 'moveis', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 33, 'vehicleId' => 3, 'driverId' => 4, 'origin' => 'Campinas', 'destination' => 'Ribeirão Preto', 'startAt' => self::daysAgo(39, 7), 'endAt' => self::daysAgo(38, 15), 'kmStart' => 612174, 'kmEnd' => 612402, 'cargo' => 'alimentos', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 34, 'vehicleId' => 12, 'driverId' => 13, 'origin' => 'Goiânia', 'destination' => 'Brasília', 'startAt' => self::daysAgo(40, 8), 'endAt' => self::daysAgo(39, 16), 'kmStart' => 74162, 'kmEnd' => 74367, 'cargo' => 'passageiros', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 35, 'vehicleId' => 7, 'driverId' => 3, 'origin' => 'Curitiba', 'destination' => 'Joinville', 'startAt' => self::daysAgo(40, 6), 'endAt' => self::daysAgo(40, 14), 'kmStart' => 477227, 'kmEnd' => 477379, 'cargo' => 'passageiros', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 36, 'vehicleId' => 2, 'driverId' => 2, 'origin' => 'Londrina', 'destination' => 'Maringá', 'startAt' => self::daysAgo(42, 8), 'endAt' => self::daysAgo(41, 16), 'kmStart' => 341025, 'kmEnd' => 341137, 'cargo' => 'graos', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 37, 'vehicleId' => 14, 'driverId' => 15, 'origin' => 'Curitiba', 'destination' => 'Joinville', 'startAt' => self::daysAgo(48, 7), 'endAt' => self::daysAgo(48, 15), 'kmStart' => 60554, 'kmEnd' => 60698, 'cargo' => 'eletronicos', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 38, 'vehicleId' => 3, 'driverId' => 4, 'origin' => 'Porto Alegre', 'destination' => 'Caxias do Sul', 'startAt' => self::daysAgo(50, 6), 'endAt' => self::daysAgo(50, 14), 'kmStart' => 611950, 'kmEnd' => 612102, 'cargo' => 'eletronicos', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 39, 'vehicleId' => 16, 'driverId' => 7, 'origin' => 'Curitiba', 'destination' => 'Florianópolis', 'startAt' => self::daysAgo(54, 8), 'endAt' => self::daysAgo(53, 16), 'kmStart' => 54081, 'kmEnd' => 54444, 'cargo' => 'construcao', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 40, 'vehicleId' => 10, 'driverId' => 6, 'origin' => 'Campinas', 'destination' => 'Ribeirão Preto', 'startAt' => self::daysAgo(54, 8), 'endAt' => self::daysAgo(53, 16), 'kmStart' => 141846, 'kmEnd' => 142105, 'cargo' => 'graos', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 41, 'vehicleId' => 2, 'driverId' => 2, 'origin' => 'São Paulo', 'destination' => 'Campinas', 'startAt' => self::daysAgo(55, 7), 'endAt' => self::daysAgo(55, 15), 'kmStart' => 340781, 'kmEnd' => 340884, 'cargo' => 'bebidas', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 42, 'vehicleId' => 4, 'driverId' => 8, 'origin' => 'Belo Horizonte', 'destination' => 'Uberlândia', 'startAt' => self::daysAgo(57, 7), 'endAt' => self::daysAgo(56, 15), 'kmStart' => 197074, 'kmEnd' => 197646, 'cargo' => 'pecas', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 43, 'vehicleId' => 8, 'driverId' => 5, 'origin' => 'São Paulo', 'destination' => 'Curitiba', 'startAt' => self::daysAgo(57, 6), 'endAt' => self::daysAgo(56, 14), 'kmStart' => 315118, 'kmEnd' => 315606, 'cargo' => 'equipe', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 44, 'vehicleId' => 1, 'driverId' => 1, 'origin' => 'São Paulo', 'destination' => 'Rio de Janeiro', 'startAt' => self::daysAgo(58, 6), 'endAt' => self::daysAgo(57, 14), 'kmStart' => 484912, 'kmEnd' => 485359, 'cargo' => 'pecas', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 45, 'vehicleId' => 11, 'driverId' => 9, 'origin' => 'Belo Horizonte', 'destination' => 'Uberlândia', 'startAt' => self::daysAgo(59, 8), 'endAt' => self::daysAgo(58, 16), 'kmStart' => 168131, 'kmEnd' => 168750, 'cargo' => 'moveis', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 46, 'vehicleId' => 17, 'driverId' => 10, 'origin' => 'Bauru', 'destination' => 'São Paulo', 'startAt' => self::daysAgo(60, 7), 'endAt' => self::daysAgo(60, 15), 'kmStart' => 70449, 'kmEnd' => 70840, 'cargo' => 'passageiros', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 47, 'vehicleId' => 12, 'driverId' => 13, 'origin' => 'Salvador', 'destination' => 'Feira de Santana', 'startAt' => self::daysAgo(63, 7), 'endAt' => self::daysAgo(63, 15), 'kmStart' => 73898, 'kmEnd' => 74035, 'cargo' => 'pecas', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 48, 'vehicleId' => 18, 'driverId' => 14, 'origin' => 'Londrina', 'destination' => 'Maringá', 'startAt' => self::daysAgo(65, 8), 'endAt' => self::daysAgo(65, 16), 'kmStart' => 91787, 'kmEnd' => 91906, 'cargo' => 'graos', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 49, 'vehicleId' => 4, 'driverId' => 8, 'origin' => 'Londrina', 'destination' => 'Maringá', 'startAt' => self::daysAgo(66, 6), 'endAt' => self::daysAgo(65, 14), 'kmStart' => 196879, 'kmEnd' => 196999, 'cargo' => 'graos', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 50, 'vehicleId' => 14, 'driverId' => 15, 'origin' => 'Goiânia', 'destination' => 'Brasília', 'startAt' => self::daysAgo(68, 6), 'endAt' => self::daysAgo(68, 14), 'kmStart' => 60264, 'kmEnd' => 60487, 'cargo' => 'passageiros', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 51, 'vehicleId' => 16, 'driverId' => 7, 'origin' => 'São Paulo', 'destination' => 'Sorocaba', 'startAt' => self::daysAgo(71, 7), 'endAt' => self::daysAgo(71, 15), 'kmStart' => 53872, 'kmEnd' => 53968, 'cargo' => 'moveis', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 52, 'vehicleId' => 11, 'driverId' => 9, 'origin' => 'Londrina', 'destination' => 'Maringá', 'startAt' => self::daysAgo(71, 7), 'endAt' => self::daysAgo(70, 15), 'kmStart' => 167968, 'kmEnd' => 168084, 'cargo' => 'alimentos', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 53, 'vehicleId' => 13, 'driverId' => 16, 'origin' => 'Rio de Janeiro', 'destination' => 'Vitória', 'startAt' => self::daysAgo(72, 8), 'endAt' => self::daysAgo(71, 16), 'kmStart' => 208247, 'kmEnd' => 208855, 'cargo' => 'bebidas', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 54, 'vehicleId' => 18, 'driverId' => 14, 'origin' => 'São Paulo', 'destination' => 'Campinas', 'startAt' => self::daysAgo(79, 7), 'endAt' => self::daysAgo(79, 15), 'kmStart' => 91611, 'kmEnd' => 91717, 'cargo' => 'bebidas', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 55, 'vehicleId' => 10, 'driverId' => 6, 'origin' => 'Porto Alegre', 'destination' => 'Caxias do Sul', 'startAt' => self::daysAgo(81, 7), 'endAt' => self::daysAgo(81, 15), 'kmStart' => 141577, 'kmEnd' => 141726, 'cargo' => 'bebidas', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 56, 'vehicleId' => 2, 'driverId' => 2, 'origin' => 'Curitiba', 'destination' => 'Florianópolis', 'startAt' => self::daysAgo(81, 6), 'endAt' => self::daysAgo(80, 14), 'kmStart' => 340313, 'kmEnd' => 340659, 'cargo' => 'construcao', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 57, 'vehicleId' => 13, 'driverId' => 16, 'origin' => 'São Paulo', 'destination' => 'Santos', 'startAt' => self::daysAgo(83, 7), 'endAt' => self::daysAgo(83, 15), 'kmStart' => 208053, 'kmEnd' => 208137, 'cargo' => 'construcao', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 58, 'vehicleId' => 11, 'driverId' => 9, 'origin' => 'São Paulo', 'destination' => 'Campinas', 'startAt' => self::daysAgo(83, 6), 'endAt' => self::daysAgo(83, 14), 'kmStart' => 167802, 'kmEnd' => 167897, 'cargo' => 'eletronicos', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 59, 'vehicleId' => 16, 'driverId' => 7, 'origin' => 'Recife', 'destination' => 'Caruaru', 'startAt' => self::daysAgo(97, 6), 'endAt' => self::daysAgo(97, 14), 'kmStart' => 53560, 'kmEnd' => 53728, 'cargo' => 'alimentos', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 60, 'vehicleId' => 17, 'driverId' => 10, 'origin' => 'São Paulo', 'destination' => 'Rio de Janeiro', 'startAt' => self::daysAgo(98, 6), 'endAt' => self::daysAgo(98, 14), 'kmStart' => 69864, 'kmEnd' => 70398, 'cargo' => 'pecas', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 61, 'vehicleId' => 12, 'driverId' => 13, 'origin' => 'Campinas', 'destination' => 'Ribeirão Preto', 'startAt' => self::daysAgo(98, 6), 'endAt' => self::daysAgo(97, 14), 'kmStart' => 73504, 'kmEnd' => 73771, 'cargo' => 'graos', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 62, 'vehicleId' => 18, 'driverId' => 14, 'origin' => 'Curitiba', 'destination' => 'Florianópolis', 'startAt' => self::daysAgo(113, 6), 'endAt' => self::daysAgo(112, 14), 'kmStart' => 91174, 'kmEnd' => 91543, 'cargo' => 'construcao', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 63, 'vehicleId' => 13, 'driverId' => 16, 'origin' => 'Belo Horizonte', 'destination' => 'Uberlândia', 'startAt' => self::daysAgo(123, 6), 'endAt' => self::daysAgo(122, 14), 'kmStart' => 207380, 'kmEnd' => 207979, 'cargo' => 'moveis', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
            ['id' => 64, 'vehicleId' => 10, 'driverId' => 6, 'origin' => 'Bauru', 'destination' => 'São Paulo', 'startAt' => self::daysAgo(126, 6), 'endAt' => self::daysAgo(126, 14), 'kmStart' => 141127, 'kmEnd' => 141525, 'cargo' => 'construcao', 'checklistOut' => ['pneus', 'oleo', 'agua', 'luzes', 'freios', 'documentos', 'extintor'], 'checklistIn' => ['pneus', 'luzes', 'avarias', 'carga', 'combustivel', 'limpeza']],
        ];
    }

    /** Os 72 abastecimentos, coerentes com o hodômetro de cada veículo. */
    public static function fuels(): array
    {
        return self::$cache['fuels'] ??= [
            ['id' => 1, 'vehicleId' => 17, 'driverId' => 10, 'at' => self::daysAgo(3, 10), 'liters' => 27.3, 'pricePerLiter' => 6.62, 'odometer' => 71332, 'station' => 'Posto Shell Anhanguera', 'full' => true],
            ['id' => 2, 'vehicleId' => 3, 'driverId' => 4, 'at' => self::daysAgo(5, 11), 'liters' => 272.4, 'pricePerLiter' => 6.84, 'odometer' => 612837, 'station' => 'Posto Ipiranga BR-116', 'full' => true],
            ['id' => 3, 'vehicleId' => 4, 'driverId' => 8, 'at' => self::daysAgo(6, 11), 'liters' => 237.4, 'pricePerLiter' => 6.25, 'odometer' => 198308, 'station' => 'Posto Shell Anhanguera', 'full' => true],
            ['id' => 4, 'vehicleId' => 13, 'driverId' => 16, 'at' => self::daysAgo(6, 10), 'liters' => 80.4, 'pricePerLiter' => 6.47, 'odometer' => 209365, 'station' => 'Posto Petrobras Centro', 'full' => true],
            ['id' => 5, 'vehicleId' => 18, 'driverId' => 14, 'at' => self::daysAgo(7, 10), 'liters' => 36.5, 'pricePerLiter' => 6.03, 'odometer' => 92549, 'station' => 'Auto Posto Rodovia Norte', 'full' => true],
            ['id' => 6, 'vehicleId' => 7, 'driverId' => 3, 'at' => self::daysAgo(11, 11), 'liters' => 284.8, 'pricePerLiter' => 6.99, 'odometer' => 477976, 'station' => 'Posto Ale Marginal', 'full' => true],
            ['id' => 7, 'vehicleId' => 1, 'driverId' => 1, 'at' => self::daysAgo(13, 11), 'liters' => 180.5, 'pricePerLiter' => 6.53, 'odometer' => 486003, 'station' => 'Posto Ale Marginal', 'full' => true],
            ['id' => 8, 'vehicleId' => 16, 'driverId' => 7, 'at' => self::daysAgo(13, 10), 'liters' => 25.1, 'pricePerLiter' => 6.28, 'odometer' => 54568, 'station' => 'Posto Ipiranga BR-116', 'full' => true],
            ['id' => 9, 'vehicleId' => 12, 'driverId' => 13, 'at' => self::daysAgo(14, 10), 'liters' => 110.2, 'pricePerLiter' => 6.82, 'odometer' => 74452, 'station' => 'Auto Posto Rodovia Norte', 'full' => true],
            ['id' => 10, 'vehicleId' => 8, 'driverId' => 5, 'at' => self::daysAgo(15, 11), 'liters' => 275.9, 'pricePerLiter' => 6.28, 'odometer' => 316353, 'station' => 'Rede Frota — Base', 'full' => true],
            ['id' => 11, 'vehicleId' => 5, 'driverId' => 12, 'at' => self::daysAgo(15, 11), 'liters' => 426.1, 'pricePerLiter' => 6.65, 'odometer' => 401734, 'station' => 'Auto Posto Rodovia Norte', 'full' => true],
            ['id' => 12, 'vehicleId' => 9, 'driverId' => 11, 'at' => self::daysAgo(17, 11), 'liters' => 252.1, 'pricePerLiter' => 6.37, 'odometer' => 551530, 'station' => 'Posto Ipiranga BR-116', 'full' => true],
            ['id' => 13, 'vehicleId' => 15, 'driverId' => 14, 'at' => self::daysAgo(17, 10), 'liters' => 75.6, 'pricePerLiter' => 6.81, 'odometer' => 87969, 'station' => 'Rede Frota — Base', 'full' => true],
            ['id' => 14, 'vehicleId' => 11, 'driverId' => 9, 'at' => self::daysAgo(17, 10), 'liters' => 56.4, 'pricePerLiter' => 6.96, 'odometer' => 168695, 'station' => 'Posto Shell Anhanguera', 'full' => true],
            ['id' => 15, 'vehicleId' => 10, 'driverId' => 6, 'at' => self::daysAgo(17, 10), 'liters' => 103.9, 'pricePerLiter' => 6.52, 'odometer' => 142208, 'station' => 'Posto Ipiranga BR-116', 'full' => true],
            ['id' => 16, 'vehicleId' => 2, 'driverId' => 2, 'at' => self::daysAgo(18, 11), 'liters' => 272.5, 'pricePerLiter' => 6.41, 'odometer' => 341444, 'station' => 'Rede Frota — Base', 'full' => true],
            ['id' => 17, 'vehicleId' => 21, 'driverId' => 16, 'at' => self::daysAgo(18, 10), 'liters' => 37.5, 'pricePerLiter' => 6.59, 'odometer' => 47794, 'station' => 'Rede Frota — Base', 'full' => true],
            ['id' => 18, 'vehicleId' => 19, 'driverId' => 10, 'at' => self::daysAgo(22, 10), 'liters' => 36.2, 'pricePerLiter' => 6.01, 'odometer' => 39564, 'station' => 'Posto Petrobras Centro', 'full' => true],
            ['id' => 19, 'vehicleId' => 14, 'driverId' => 15, 'at' => self::daysAgo(23, 10), 'liters' => 70, 'pricePerLiter' => 6.95, 'odometer' => 60915, 'station' => 'Posto Ale Marginal', 'full' => true],
            ['id' => 20, 'vehicleId' => 17, 'driverId' => 10, 'at' => self::daysAgo(25, 9), 'liters' => 30.6, 'pricePerLiter' => 6.49, 'odometer' => 71001, 'station' => 'Posto Ipiranga BR-116', 'full' => true],
            ['id' => 21, 'vehicleId' => 13, 'driverId' => 16, 'at' => self::daysAgo(35, 9), 'liters' => 29.7, 'pricePerLiter' => 6.9, 'odometer' => 208868, 'station' => 'Auto Posto Rodovia Norte', 'full' => false],
            ['id' => 22, 'vehicleId' => 4, 'driverId' => 8, 'at' => self::daysAgo(36, 10), 'liters' => 304.1, 'pricePerLiter' => 6.81, 'odometer' => 197593, 'station' => 'Posto Ipiranga BR-116', 'full' => true],
            ['id' => 23, 'vehicleId' => 1, 'driverId' => 1, 'at' => self::daysAgo(36, 10), 'liters' => 459.4, 'pricePerLiter' => 6.92, 'odometer' => 485441, 'station' => 'Posto Petrobras Centro', 'full' => true],
            ['id' => 24, 'vehicleId' => 18, 'driverId' => 14, 'at' => self::daysAgo(37, 9), 'liters' => 34.5, 'pricePerLiter' => 6.33, 'odometer' => 92160, 'station' => 'Posto Shell Anhanguera', 'full' => true],
            ['id' => 25, 'vehicleId' => 16, 'driverId' => 7, 'at' => self::daysAgo(38, 9), 'liters' => 35.7, 'pricePerLiter' => 6.23, 'odometer' => 54269, 'station' => 'Rede Frota — Base', 'full' => true],
            ['id' => 26, 'vehicleId' => 5, 'driverId' => 12, 'at' => self::daysAgo(42, 10), 'liters' => 128, 'pricePerLiter' => 6.55, 'odometer' => 401054, 'station' => 'Posto Shell Anhanguera', 'full' => false],
            ['id' => 27, 'vehicleId' => 9, 'driverId' => 11, 'at' => self::daysAgo(44, 10), 'liters' => 361.8, 'pricePerLiter' => 6.84, 'odometer' => 550739, 'station' => 'Rede Frota — Base', 'full' => true],
            ['id' => 28, 'vehicleId' => 8, 'driverId' => 5, 'at' => self::daysAgo(45, 10), 'liters' => 294.9, 'pricePerLiter' => 6.89, 'odometer' => 315453, 'station' => 'Posto Ale Marginal', 'full' => true],
            ['id' => 29, 'vehicleId' => 3, 'driverId' => 4, 'at' => self::daysAgo(46, 10), 'liters' => 199.6, 'pricePerLiter' => 6.58, 'odometer' => 612027, 'station' => 'Rede Frota — Base', 'full' => true],
            ['id' => 30, 'vehicleId' => 7, 'driverId' => 3, 'at' => self::daysAgo(47, 10), 'liters' => 206.8, 'pricePerLiter' => 6.8, 'odometer' => 477069, 'station' => 'Posto Petrobras Centro', 'full' => true],
            ['id' => 31, 'vehicleId' => 17, 'driverId' => 10, 'at' => self::daysAgo(47, 8), 'liters' => 27.3, 'pricePerLiter' => 6.62, 'odometer' => 70656, 'station' => 'Rede Frota — Base', 'full' => true],
            ['id' => 32, 'vehicleId' => 11, 'driverId' => 9, 'at' => self::daysAgo(50, 9), 'liters' => 80.6, 'pricePerLiter' => 6.85, 'odometer' => 168245, 'station' => 'Posto Ipiranga BR-116', 'full' => true],
            ['id' => 33, 'vehicleId' => 6, 'driverId' => 3, 'at' => self::daysAgo(53, 10), 'liters' => 204.1, 'pricePerLiter' => 6.53, 'odometer' => 176433, 'station' => 'Auto Posto Rodovia Norte', 'full' => true],
            ['id' => 34, 'vehicleId' => 2, 'driverId' => 2, 'at' => self::daysAgo(59, 10), 'liters' => 319.9, 'pricePerLiter' => 6.23, 'odometer' => 340712, 'station' => 'Posto Ale Marginal', 'full' => true],
            ['id' => 35, 'vehicleId' => 19, 'driverId' => 10, 'at' => self::daysAgo(61, 9), 'liters' => 30.1, 'pricePerLiter' => 6.4, 'odometer' => 39132, 'station' => 'Auto Posto Rodovia Norte', 'full' => true],
            ['id' => 36, 'vehicleId' => 14, 'driverId' => 15, 'at' => self::daysAgo(63, 9), 'liters' => 67.6, 'pricePerLiter' => 6.49, 'odometer' => 60340, 'station' => 'Posto Petrobras Centro', 'full' => true],
            ['id' => 37, 'vehicleId' => 12, 'driverId' => 13, 'at' => self::daysAgo(64, 9), 'liters' => 21.8, 'pricePerLiter' => 6.75, 'odometer' => 73882, 'station' => 'Posto Shell Anhanguera', 'full' => false],
            ['id' => 38, 'vehicleId' => 18, 'driverId' => 14, 'at' => self::daysAgo(64, 8), 'liters' => 24.4, 'pricePerLiter' => 6.33, 'odometer' => 91800, 'station' => 'Posto Ipiranga BR-116', 'full' => true],
            ['id' => 39, 'vehicleId' => 13, 'driverId' => 16, 'at' => self::daysAgo(65, 8), 'liters' => 42.9, 'pricePerLiter' => 6.68, 'odometer' => 208364, 'station' => 'Posto Shell Anhanguera', 'full' => true],
            ['id' => 40, 'vehicleId' => 4, 'driverId' => 8, 'at' => self::daysAgo(67, 9), 'liters' => 280, 'pricePerLiter' => 6.83, 'odometer' => 196835, 'station' => 'Rede Frota — Base', 'full' => true],
            ['id' => 41, 'vehicleId' => 1, 'driverId' => 1, 'at' => self::daysAgo(69, 9), 'liters' => 161.5, 'pricePerLiter' => 6.58, 'odometer' => 484646, 'station' => 'Auto Posto Rodovia Norte', 'full' => false],
            ['id' => 42, 'vehicleId' => 16, 'driverId' => 7, 'at' => self::daysAgo(69, 8), 'liters' => 36.6, 'pricePerLiter' => 6.13, 'odometer' => 53902, 'station' => 'Posto Ale Marginal', 'full' => true],
            ['id' => 43, 'vehicleId' => 5, 'driverId' => 12, 'at' => self::daysAgo(70, 9), 'liters' => 328, 'pricePerLiter' => 6.15, 'odometer' => 400347, 'station' => 'Posto Ipiranga BR-116', 'full' => true],
            ['id' => 44, 'vehicleId' => 15, 'driverId' => 14, 'at' => self::daysAgo(73, 9), 'liters' => 63.7, 'pricePerLiter' => 6.38, 'odometer' => 87397, 'station' => 'Posto Ale Marginal', 'full' => true],
            ['id' => 45, 'vehicleId' => 7, 'driverId' => 3, 'at' => self::daysAgo(73, 9), 'liters' => 258.2, 'pricePerLiter' => 6.79, 'odometer' => 476396, 'station' => 'Auto Posto Rodovia Norte', 'full' => true],
            ['id' => 46, 'vehicleId' => 21, 'driverId' => 16, 'at' => self::daysAgo(74, 9), 'liters' => 32.7, 'pricePerLiter' => 5.99, 'odometer' => 47371, 'station' => 'Posto Ale Marginal', 'full' => true],
            ['id' => 47, 'vehicleId' => 9, 'driverId' => 11, 'at' => self::daysAgo(75, 9), 'liters' => 147.5, 'pricePerLiter' => 6.73, 'odometer' => 549831, 'station' => 'Posto Ale Marginal', 'full' => false],
            ['id' => 48, 'vehicleId' => 10, 'driverId' => 6, 'at' => self::daysAgo(76, 9), 'liters' => 28.4, 'pricePerLiter' => 6.71, 'odometer' => 141627, 'station' => 'Rede Frota — Base', 'full' => false],
            ['id' => 49, 'vehicleId' => 3, 'driverId' => 4, 'at' => self::daysAgo(77, 9), 'liters' => 222.4, 'pricePerLiter' => 6.44, 'odometer' => 611409, 'station' => 'Posto Ale Marginal', 'full' => true],
            ['id' => 50, 'vehicleId' => 8, 'driverId' => 5, 'at' => self::daysAgo(79, 9), 'liters' => 259.9, 'pricePerLiter' => 6.67, 'odometer' => 314466, 'station' => 'Posto Petrobras Centro', 'full' => true],
            ['id' => 51, 'vehicleId' => 20, 'driverId' => 13, 'at' => self::daysAgo(91, 9), 'liters' => 36.3, 'pricePerLiter' => 5.97, 'odometer' => 118059, 'station' => 'Posto Petrobras Centro', 'full' => true],
            ['id' => 52, 'vehicleId' => 19, 'driverId' => 10, 'at' => self::daysAgo(93, 8), 'liters' => 32.3, 'pricePerLiter' => 6.01, 'odometer' => 38783, 'station' => 'Posto Shell Anhanguera', 'full' => true],
            ['id' => 53, 'vehicleId' => 11, 'driverId' => 9, 'at' => self::daysAgo(94, 8), 'liters' => 40.2, 'pricePerLiter' => 6.11, 'odometer' => 167652, 'station' => 'Rede Frota — Base', 'full' => true],
            ['id' => 54, 'vehicleId' => 2, 'driverId' => 2, 'at' => self::daysAgo(95, 9), 'liters' => 102.2, 'pricePerLiter' => 6.37, 'odometer' => 340047, 'station' => 'Posto Petrobras Centro', 'full' => false],
            ['id' => 55, 'vehicleId' => 6, 'driverId' => 3, 'at' => self::daysAgo(97, 9), 'liters' => 312.9, 'pricePerLiter' => 6.15, 'odometer' => 175829, 'station' => 'Posto Shell Anhanguera', 'full' => true],
            ['id' => 56, 'vehicleId' => 4, 'driverId' => 8, 'at' => self::daysAgo(98, 8), 'liters' => 169.9, 'pricePerLiter' => 6.45, 'odometer' => 196089, 'station' => 'Posto Ale Marginal', 'full' => true],
            ['id' => 57, 'vehicleId' => 1, 'driverId' => 1, 'at' => self::daysAgo(100, 8), 'liters' => 192.3, 'pricePerLiter' => 6.38, 'odometer' => 483885, 'station' => 'Posto Shell Anhanguera', 'full' => true],
            ['id' => 58, 'vehicleId' => 12, 'driverId' => 13, 'at' => self::daysAgo(103, 8), 'liters' => 55.7, 'pricePerLiter' => 6.72, 'odometer' => 73451, 'station' => 'Posto Ipiranga BR-116', 'full' => true],
            ['id' => 59, 'vehicleId' => 5, 'driverId' => 12, 'at' => self::daysAgo(103, 8), 'liters' => 200.1, 'pricePerLiter' => 6.01, 'odometer' => 399535, 'station' => 'Rede Frota — Base', 'full' => true],
            ['id' => 60, 'vehicleId' => 14, 'driverId' => 15, 'at' => self::daysAgo(104, 8), 'liters' => 53.9, 'pricePerLiter' => 6.58, 'odometer' => 59755, 'station' => 'Auto Posto Rodovia Norte', 'full' => true],
            ['id' => 61, 'vehicleId' => 9, 'driverId' => 11, 'at' => self::daysAgo(107, 8), 'liters' => 225.8, 'pricePerLiter' => 6.51, 'odometer' => 548890, 'station' => 'Posto Petrobras Centro', 'full' => true],
            ['id' => 62, 'vehicleId' => 7, 'driverId' => 3, 'at' => self::daysAgo(108, 8), 'liters' => 223.4, 'pricePerLiter' => 6.51, 'odometer' => 475502, 'station' => 'Posto Shell Anhanguera', 'full' => true],
            ['id' => 63, 'vehicleId' => 8, 'driverId' => 5, 'at' => self::daysAgo(109, 8), 'liters' => 187.2, 'pricePerLiter' => 6.22, 'odometer' => 313595, 'station' => 'Auto Posto Rodovia Norte', 'full' => true],
            ['id' => 64, 'vehicleId' => 3, 'driverId' => 4, 'at' => self::daysAgo(111, 8), 'liters' => 140.2, 'pricePerLiter' => 6.39, 'odometer' => 610751, 'station' => 'Posto Petrobras Centro', 'full' => true],
            ['id' => 65, 'vehicleId' => 15, 'driverId' => 14, 'at' => self::daysAgo(123, 8), 'liters' => 63.5, 'pricePerLiter' => 6.32, 'odometer' => 86875, 'station' => 'Posto Petrobras Centro', 'full' => true],
            ['id' => 66, 'vehicleId' => 21, 'driverId' => 16, 'at' => self::daysAgo(126, 8), 'liters' => 35, 'pricePerLiter' => 5.81, 'odometer' => 46979, 'station' => 'Posto Petrobras Centro', 'full' => true],
            ['id' => 67, 'vehicleId' => 10, 'driverId' => 6, 'at' => self::daysAgo(129, 8), 'liters' => 44.5, 'pricePerLiter' => 6.51, 'odometer' => 141103, 'station' => 'Posto Ale Marginal', 'full' => true],
            ['id' => 68, 'vehicleId' => 2, 'driverId' => 2, 'at' => self::daysAgo(129, 8), 'liters' => 208.7, 'pricePerLiter' => 6.54, 'odometer' => 339434, 'station' => 'Auto Posto Rodovia Norte', 'full' => true],
            ['id' => 69, 'vehicleId' => 6, 'driverId' => 3, 'at' => self::daysAgo(154, 8), 'liters' => 215, 'pricePerLiter' => 6.1, 'odometer' => 175036, 'station' => 'Posto Ipiranga BR-116', 'full' => true],
            ['id' => 70, 'vehicleId' => 20, 'driverId' => 13, 'at' => self::daysAgo(175, 8), 'liters' => 36.5, 'pricePerLiter' => 5.86, 'odometer' => 117669, 'station' => 'Auto Posto Rodovia Norte', 'full' => true],
            ['id' => 71, 'vehicleId' => 22, 'driverId' => 3, 'at' => self::daysAgo(241, 9), 'liters' => 31.6, 'pricePerLiter' => 5.71, 'odometer' => 134386, 'station' => 'Rede Frota — Base', 'full' => true],
            ['id' => 72, 'vehicleId' => 22, 'driverId' => 3, 'at' => self::daysAgo(308, 8), 'liters' => 36.2, 'pricePerLiter' => 5.7, 'odometer' => 134012, 'station' => 'Posto Ale Marginal', 'full' => true],
        ];
    }

    /** As 35 ordens de manutenção: preventivas concluídas com plano + corretivas. */
    public static function maintenances(): array
    {
        return self::$cache['maintenances'] ??= [
            ['id' => 1, 'vehicleId' => 13, 'kind' => 'corretiva', 'item' => 'suspensao', 'status' => 'em-execucao', 'openedAt' => self::daysAgo(2, 10), 'doneAt' => null, 'odometer' => 209470, 'cost' => 1438, 'workshop' => 'Pneus & Cia', 'nextKm' => null, 'nextAt' => null],
            ['id' => 2, 'vehicleId' => 1, 'kind' => 'corretiva', 'item' => 'eletrica', 'status' => 'aberta', 'openedAt' => self::daysAgo(3, 10), 'doneAt' => null, 'odometer' => 486320, 'cost' => 1589, 'workshop' => 'Pneus & Cia', 'nextKm' => null, 'nextAt' => null],
            ['id' => 3, 'vehicleId' => 17, 'kind' => 'corretiva', 'item' => 'bateria', 'status' => 'aberta', 'openedAt' => self::daysAgo(6, 10), 'doneAt' => null, 'odometer' => 71380, 'cost' => 577, 'workshop' => 'Diesel Norte Serviços', 'nextKm' => null, 'nextAt' => null],
            ['id' => 4, 'vehicleId' => 11, 'kind' => 'corretiva', 'item' => 'radiador', 'status' => 'em-execucao', 'openedAt' => self::daysAgo(10, 10), 'doneAt' => null, 'odometer' => 168920, 'cost' => 1055, 'workshop' => 'Diesel Norte Serviços', 'nextKm' => null, 'nextAt' => null],
            ['id' => 5, 'vehicleId' => 9, 'kind' => 'preventiva', 'item' => 'rodizio-pneus', 'status' => 'aberta', 'openedAt' => self::daysAgo(11, 10), 'doneAt' => null, 'odometer' => 552030, 'cost' => 1925, 'workshop' => 'Oficina Central Rodagem', 'nextKm' => null, 'nextAt' => null],
            ['id' => 6, 'vehicleId' => 5, 'kind' => 'corretiva', 'item' => 'ar-condicionado', 'status' => 'aberta', 'openedAt' => self::daysAgo(11, 10), 'doneAt' => null, 'odometer' => 402110, 'cost' => 2657, 'workshop' => 'Diesel Norte Serviços', 'nextKm' => null, 'nextAt' => null],
            ['id' => 7, 'vehicleId' => 3, 'kind' => 'corretiva', 'item' => 'embreagem', 'status' => 'em-execucao', 'openedAt' => self::daysAgo(12, 10), 'doneAt' => null, 'odometer' => 612940, 'cost' => 2697, 'workshop' => 'Oficina Central Rodagem', 'nextKm' => null, 'nextAt' => null],
            ['id' => 8, 'vehicleId' => 2, 'kind' => 'preventiva', 'item' => 'revisao-programada', 'status' => 'concluida', 'openedAt' => self::daysAgo(79, 9), 'doneAt' => self::daysAgo(77, 16), 'odometer' => 329824, 'cost' => 3621, 'workshop' => 'Truck Center BR-116', 'nextKm' => 353268, 'nextAt' => self::daysAgo(-94, 9)],
            ['id' => 9, 'vehicleId' => 6, 'kind' => 'preventiva', 'item' => 'correia-dentada', 'status' => 'concluida', 'openedAt' => self::daysAgo(82, 9), 'doneAt' => self::daysAgo(80, 16), 'odometer' => 164174, 'cost' => 1915, 'workshop' => 'Auto Mecânica Vale', 'nextKm' => 192531, 'nextAt' => self::daysAgo(-116, 9)],
            ['id' => 10, 'vehicleId' => 7, 'kind' => 'preventiva', 'item' => 'troca-oleo', 'status' => 'concluida', 'openedAt' => self::daysAgo(90, 9), 'doneAt' => self::daysAgo(88, 16), 'odometer' => 461491, 'cost' => 3491, 'workshop' => 'Diesel Norte Serviços', 'nextKm' => 492112, 'nextAt' => self::daysAgo(-10, 9)],
            ['id' => 11, 'vehicleId' => 8, 'kind' => 'preventiva', 'item' => 'revisao-programada', 'status' => 'concluida', 'openedAt' => self::daysAgo(98, 9), 'doneAt' => self::daysAgo(96, 16), 'odometer' => 298446, 'cost' => 3498, 'workshop' => 'Truck Center BR-116', 'nextKm' => 330042, 'nextAt' => self::daysAgo(-90, 9)],
            ['id' => 12, 'vehicleId' => 5, 'kind' => 'preventiva', 'item' => 'tacografo', 'status' => 'concluida', 'openedAt' => self::daysAgo(101, 9), 'doneAt' => self::daysAgo(99, 16), 'odometer' => 386701, 'cost' => 2636, 'workshop' => 'Oficina Central Rodagem', 'nextKm' => 400849, 'nextAt' => self::daysAgo(-111, 9)],
            ['id' => 13, 'vehicleId' => 9, 'kind' => 'preventiva', 'item' => 'alinhamento-balanceamento', 'status' => 'concluida', 'openedAt' => self::daysAgo(102, 9), 'doneAt' => self::daysAgo(100, 16), 'odometer' => 533048, 'cost' => 2216, 'workshop' => 'Pneus & Cia', 'nextKm' => 551706, 'nextAt' => self::daysAgo(11, 9)],
            ['id' => 14, 'vehicleId' => 4, 'kind' => 'preventiva', 'item' => 'rodizio-pneus', 'status' => 'concluida', 'openedAt' => self::daysAgo(105, 9), 'doneAt' => self::daysAgo(103, 16), 'odometer' => 182559, 'cost' => 2650, 'workshop' => 'Concessionária Autorizada', 'nextKm' => 212200, 'nextAt' => self::daysAgo(19, 9)],
            ['id' => 15, 'vehicleId' => 3, 'kind' => 'preventiva', 'item' => 'alinhamento-balanceamento', 'status' => 'concluida', 'openedAt' => self::daysAgo(121, 9), 'doneAt' => self::daysAgo(119, 16), 'odometer' => 594555, 'cost' => 2339, 'workshop' => 'Pneus & Cia', 'nextKm' => 613403, 'nextAt' => self::daysAgo(-70, 9)],
            ['id' => 16, 'vehicleId' => 1, 'kind' => 'preventiva', 'item' => 'troca-oleo', 'status' => 'concluida', 'openedAt' => self::daysAgo(122, 9), 'doneAt' => self::daysAgo(120, 16), 'odometer' => 467689, 'cost' => 2081, 'workshop' => 'Diesel Norte Serviços', 'nextKm' => 485020, 'nextAt' => self::daysAgo(-152, 9)],
            ['id' => 17, 'vehicleId' => 22, 'kind' => 'preventiva', 'item' => 'rodizio-pneus', 'status' => 'concluida', 'openedAt' => self::daysAgo(127, 9), 'doneAt' => self::daysAgo(125, 16), 'odometer' => 128547, 'cost' => 729, 'workshop' => 'Concessionária Autorizada', 'nextKm' => 142119, 'nextAt' => self::daysAgo(-117, 9)],
            ['id' => 18, 'vehicleId' => 13, 'kind' => 'preventiva', 'item' => 'troca-oleo', 'status' => 'concluida', 'openedAt' => self::daysAgo(132, 9), 'doneAt' => self::daysAgo(130, 16), 'odometer' => 200111, 'cost' => 1258, 'workshop' => 'Diesel Norte Serviços', 'nextKm' => 219594, 'nextAt' => self::daysAgo(-6, 9)],
            ['id' => 19, 'vehicleId' => 18, 'kind' => 'preventiva', 'item' => 'correia-dentada', 'status' => 'concluida', 'openedAt' => self::daysAgo(137, 9), 'doneAt' => self::daysAgo(135, 16), 'odometer' => 86166, 'cost' => 580, 'workshop' => 'Auto Mecânica Vale', 'nextKm' => 100159, 'nextAt' => self::daysAgo(-102, 9)],
            ['id' => 20, 'vehicleId' => 21, 'kind' => 'preventiva', 'item' => 'alinhamento-balanceamento', 'status' => 'concluida', 'openedAt' => self::daysAgo(141, 9), 'doneAt' => self::daysAgo(139, 16), 'odometer' => 41250, 'cost' => 487, 'workshop' => 'Pneus & Cia', 'nextKm' => 56609, 'nextAt' => self::daysAgo(-121, 9)],
            ['id' => 21, 'vehicleId' => 11, 'kind' => 'preventiva', 'item' => 'tacografo', 'status' => 'concluida', 'openedAt' => self::daysAgo(143, 9), 'doneAt' => self::daysAgo(141, 16), 'odometer' => 158740, 'cost' => 1404, 'workshop' => 'Oficina Central Rodagem', 'nextKm' => 179880, 'nextAt' => self::daysAgo(-90, 9)],
            ['id' => 22, 'vehicleId' => 10, 'kind' => 'preventiva', 'item' => 'rodizio-pneus', 'status' => 'concluida', 'openedAt' => self::daysAgo(148, 9), 'doneAt' => self::daysAgo(146, 16), 'odometer' => 131884, 'cost' => 1035, 'workshop' => 'Concessionária Autorizada', 'nextKm' => 141662, 'nextAt' => self::daysAgo(-74, 9)],
            ['id' => 23, 'vehicleId' => 19, 'kind' => 'preventiva', 'item' => 'troca-oleo', 'status' => 'concluida', 'openedAt' => self::daysAgo(151, 9), 'doneAt' => self::daysAgo(149, 16), 'odometer' => 32648, 'cost' => 480, 'workshop' => 'Diesel Norte Serviços', 'nextKm' => 46587, 'nextAt' => self::daysAgo(-80, 9)],
            ['id' => 24, 'vehicleId' => 9, 'kind' => 'corretiva', 'item' => 'bateria', 'status' => 'concluida', 'openedAt' => self::daysAgo(154, 8), 'doneAt' => self::daysAgo(153, 17), 'odometer' => 530651, 'cost' => 2210, 'workshop' => 'Truck Center BR-116', 'nextKm' => null, 'nextAt' => null],
            ['id' => 25, 'vehicleId' => 15, 'kind' => 'preventiva', 'item' => 'alinhamento-balanceamento', 'status' => 'concluida', 'openedAt' => self::daysAgo(159, 9), 'doneAt' => self::daysAgo(157, 16), 'odometer' => 76828, 'cost' => 1130, 'workshop' => 'Pneus & Cia', 'nextKm' => 88680, 'nextAt' => self::daysAgo(-125, 9)],
            ['id' => 26, 'vehicleId' => 14, 'kind' => 'preventiva', 'item' => 'revisao-programada', 'status' => 'concluida', 'openedAt' => self::daysAgo(171, 9), 'doneAt' => self::daysAgo(169, 16), 'odometer' => 49101, 'cost' => 1389, 'workshop' => 'Truck Center BR-116', 'nextKm' => 70531, 'nextAt' => self::daysAgo(-120, 9)],
            ['id' => 27, 'vehicleId' => 17, 'kind' => 'preventiva', 'item' => 'tacografo', 'status' => 'concluida', 'openedAt' => self::daysAgo(180, 9), 'doneAt' => self::daysAgo(178, 16), 'odometer' => 62853, 'cost' => 747, 'workshop' => 'Oficina Central Rodagem', 'nextKm' => 76305, 'nextAt' => self::daysAgo(-191, 9)],
            ['id' => 28, 'vehicleId' => 16, 'kind' => 'preventiva', 'item' => 'rodizio-pneus', 'status' => 'concluida', 'openedAt' => self::daysAgo(196, 9), 'doneAt' => self::daysAgo(194, 16), 'odometer' => 45405, 'cost' => 650, 'workshop' => 'Concessionária Autorizada', 'nextKm' => 62402, 'nextAt' => self::daysAgo(-157, 9)],
            ['id' => 29, 'vehicleId' => 20, 'kind' => 'preventiva', 'item' => 'revisao-programada', 'status' => 'concluida', 'openedAt' => self::daysAgo(199, 9), 'doneAt' => self::daysAgo(197, 16), 'odometer' => 108823, 'cost' => 836, 'workshop' => 'Truck Center BR-116', 'nextKm' => 123890, 'nextAt' => self::daysAgo(-99, 9)],
            ['id' => 30, 'vehicleId' => 12, 'kind' => 'preventiva', 'item' => 'correia-dentada', 'status' => 'concluida', 'openedAt' => self::daysAgo(199, 9), 'doneAt' => self::daysAgo(197, 16), 'odometer' => 60439, 'cost' => 1033, 'workshop' => 'Auto Mecânica Vale', 'nextKm' => 83247, 'nextAt' => self::daysAgo(6, 9)],
            ['id' => 31, 'vehicleId' => 5, 'kind' => 'corretiva', 'item' => 'ar-condicionado', 'status' => 'concluida', 'openedAt' => self::daysAgo(211, 8), 'doneAt' => self::daysAgo(210, 17), 'odometer' => 383568, 'cost' => 1199, 'workshop' => 'Concessionária Autorizada', 'nextKm' => null, 'nextAt' => null],
            ['id' => 32, 'vehicleId' => 1, 'kind' => 'corretiva', 'item' => 'pastilhas-freio', 'status' => 'concluida', 'openedAt' => self::daysAgo(217, 8), 'doneAt' => self::daysAgo(216, 17), 'odometer' => 462600, 'cost' => 3021, 'workshop' => 'Auto Mecânica Vale', 'nextKm' => null, 'nextAt' => null],
            ['id' => 33, 'vehicleId' => 21, 'kind' => 'corretiva', 'item' => 'bateria', 'status' => 'concluida', 'openedAt' => self::daysAgo(219, 8), 'doneAt' => self::daysAgo(218, 17), 'odometer' => 39708, 'cost' => 715, 'workshop' => 'Truck Center BR-116', 'nextKm' => null, 'nextAt' => null],
            ['id' => 34, 'vehicleId' => 17, 'kind' => 'corretiva', 'item' => 'ar-condicionado', 'status' => 'concluida', 'openedAt' => self::daysAgo(260, 8), 'doneAt' => self::daysAgo(259, 17), 'odometer' => 61251, 'cost' => 706, 'workshop' => 'Concessionária Autorizada', 'nextKm' => null, 'nextAt' => null],
            ['id' => 35, 'vehicleId' => 13, 'kind' => 'corretiva', 'item' => 'pastilhas-freio', 'status' => 'concluida', 'openedAt' => self::daysAgo(269, 8), 'doneAt' => self::daysAgo(268, 17), 'odometer' => 198236, 'cost' => 671, 'workshop' => 'Auto Mecânica Vale', 'nextKm' => null, 'nextAt' => null],
        ];
    }

    /** As 18 multas. A pontuação da CNH sai daqui. */
    public static function fines(): array
    {
        return self::$cache['fines'] ??= [
            ['id' => 1, 'vehicleId' => 7, 'driverId' => 3, 'at' => self::daysAgo(168, 11), 'code' => '51851', 'description' => 'sinal-vermelho', 'points' => 7, 'amount' => 293.47, 'dueAt' => self::daysAgo(138, 11), 'status' => 'paga'],
            ['id' => 2, 'vehicleId' => 7, 'driverId' => 3, 'at' => self::daysAgo(96, 11), 'code' => '55414', 'description' => 'celular', 'points' => 7, 'amount' => 293.47, 'dueAt' => self::daysAgo(66, 11), 'status' => 'aberta'],
            ['id' => 3, 'vehicleId' => 7, 'driverId' => 3, 'at' => self::daysAgo(41, 11), 'code' => '54870', 'description' => 'faixa-pedestre', 'points' => 7, 'amount' => 293.47, 'dueAt' => self::daysAgo(11, 11), 'status' => 'aberta'],
            ['id' => 4, 'vehicleId' => 1, 'driverId' => 1, 'at' => self::daysAgo(132, 11), 'code' => '74630', 'description' => 'velocidade-50', 'points' => 5, 'amount' => 195.23, 'dueAt' => self::daysAgo(102, 11), 'status' => 'paga'],
            ['id' => 5, 'vehicleId' => 1, 'driverId' => 1, 'at' => self::daysAgo(58, 11), 'code' => '74550', 'description' => 'velocidade-20', 'points' => 4, 'amount' => 130.16, 'dueAt' => self::daysAgo(28, 11), 'status' => 'aberta'],
            ['id' => 6, 'vehicleId' => 2, 'driverId' => 2, 'at' => self::daysAgo(205, 11), 'code' => '76331', 'description' => 'excesso-peso', 'points' => 5, 'amount' => 195.23, 'dueAt' => self::daysAgo(175, 11), 'status' => 'recorrida'],
            ['id' => 7, 'vehicleId' => 2, 'driverId' => 2, 'at' => self::daysAgo(77, 11), 'code' => '74550', 'description' => 'velocidade-20', 'points' => 4, 'amount' => 130.16, 'dueAt' => self::daysAgo(47, 11), 'status' => 'vencida'],
            ['id' => 8, 'vehicleId' => 3, 'driverId' => 4, 'at' => self::daysAgo(149, 11), 'code' => '51930', 'description' => 'ultrapassagem', 'points' => 7, 'amount' => 880.41, 'dueAt' => self::daysAgo(119, 11), 'status' => 'paga'],
            ['id' => 9, 'vehicleId' => 3, 'driverId' => 4, 'at' => self::daysAgo(24, 11), 'code' => '60501', 'description' => 'estacionamento', 'points' => 4, 'amount' => 130.16, 'dueAt' => self::daysAgo(-6, 11), 'status' => 'aberta'],
            ['id' => 10, 'vehicleId' => 4, 'driverId' => 8, 'at' => self::daysAgo(111, 11), 'code' => '55500', 'description' => 'cinto', 'points' => 5, 'amount' => 195.23, 'dueAt' => self::daysAgo(81, 11), 'status' => 'paga'],
            ['id' => 11, 'vehicleId' => 8, 'driverId' => 5, 'at' => self::daysAgo(63, 11), 'code' => '74550', 'description' => 'velocidade-20', 'points' => 4, 'amount' => 130.16, 'dueAt' => self::daysAgo(33, 11), 'status' => 'recorrida'],
            ['id' => 12, 'vehicleId' => 10, 'driverId' => 6, 'at' => self::daysAgo(189, 11), 'code' => '60501', 'description' => 'estacionamento', 'points' => 4, 'amount' => 130.16, 'dueAt' => self::daysAgo(159, 11), 'status' => 'paga'],
            ['id' => 13, 'vehicleId' => 11, 'driverId' => 9, 'at' => self::daysAgo(35, 11), 'code' => '74630', 'description' => 'velocidade-50', 'points' => 5, 'amount' => 195.23, 'dueAt' => self::daysAgo(5, 11), 'status' => 'aberta'],
            ['id' => 14, 'vehicleId' => 12, 'driverId' => 13, 'at' => self::daysAgo(88, 11), 'code' => '55414', 'description' => 'celular', 'points' => 7, 'amount' => 293.47, 'dueAt' => self::daysAgo(58, 11), 'status' => 'vencida'],
            ['id' => 15, 'vehicleId' => 16, 'driverId' => 7, 'at' => self::daysAgo(142, 11), 'code' => '74550', 'description' => 'velocidade-20', 'points' => 4, 'amount' => 130.16, 'dueAt' => self::daysAgo(112, 11), 'status' => 'paga'],
            ['id' => 16, 'vehicleId' => 17, 'driverId' => 10, 'at' => self::daysAgo(19, 11), 'code' => '54870', 'description' => 'faixa-pedestre', 'points' => 7, 'amount' => 293.47, 'dueAt' => self::daysAgo(-11, 11), 'status' => 'aberta'],
            ['id' => 17, 'vehicleId' => 18, 'driverId' => 14, 'at' => self::daysAgo(71, 11), 'code' => '60501', 'description' => 'estacionamento', 'points' => 4, 'amount' => 130.16, 'dueAt' => self::daysAgo(41, 11), 'status' => 'paga'],
            ['id' => 18, 'vehicleId' => 9, 'driverId' => 11, 'at' => self::daysAgo(8, 11), 'code' => '74630', 'description' => 'velocidade-50', 'points' => 5, 'amount' => 195.23, 'dueAt' => self::daysAgo(-22, 11), 'status' => 'aberta'],
        ];
    }

    /** Depoimentos do site público. */
    public static function testimonials(): array
    {
        return self::$cache['testimonials'] ??= [
            ['id' => 1, 'key' => 'transportadora', 'name' => 'Márcia Bittencourt', 'avatar' => self::avatar('depoimento-1')],
            ['id' => 2, 'key' => 'distribuidora', 'name' => 'Everton Sales', 'avatar' => self::avatar('depoimento-2')],
            ['id' => 3, 'key' => 'fretamento', 'name' => 'Luana Ferrari', 'avatar' => self::avatar('depoimento-3')],
        ];
    }

    /** Planos por número de veículos (`/precos`). */
    public static function plans(): array
    {
        return self::$cache['plans'] ??= [
            ['key' => 'partida', 'vehicles' => 10, 'price' => 149, 'featured' => false, 'features' => ['vehicles', 'drivers', 'fuel', 'alerts']],
            ['key' => 'estrada', 'vehicles' => 40, 'price' => 389, 'featured' => true, 'features' => ['vehicles', 'drivers', 'fuel', 'alerts', 'maintenance', 'costPerKm', 'checklist']],
            ['key' => 'frota', 'vehicles' => 150, 'price' => 890, 'featured' => false, 'features' => ['vehicles', 'drivers', 'fuel', 'alerts', 'maintenance', 'costPerKm', 'checklist', 'api', 'support']],
        ];
    }

    /** Vitrine dos tipos de veículo atendidos (`/frota`). */
    public static function kindShowcase(): array
    {
        return self::$cache['showcase'] ??= array_map(
            static fn (array $k): array => $k + ['image' => self::image($k['seed'])],
            [
                ['kind' => 'leve', 'seed' => 'vitrine-leve'],
                ['kind' => 'utilitario', 'seed' => 'vitrine-utilitario-patio'],
                ['kind' => 'caminhao', 'seed' => 'vitrine-caminhao'],
                ['kind' => 'onibus', 'seed' => 'vitrine-onibus-estrada'],
            ]
        );
    }

    /** Veículo por slug (ou por id, como no React). */
    public static function vehicleBySlug(string $slug): ?array
    {
        foreach (self::vehicles() as $v) {
            if ($v['slug'] === $slug || (string) $v['id'] === $slug) {
                return $v;
            }
        }

        return null;
    }

    /** Rótulo curto do veículo: placa e modelo. */
    public static function vehicleLabel(array $v): string
    {
        return $v['plate'].' — '.$v['brand'].' '.$v['model'];
    }

    // =====================================================================
    // Imagens — determinísticas por semente
    // =====================================================================

    /**
     * Mesmo hash do React (`h = (h * 31 + charCodeAt(i)) >>> 0`), lendo unidades
     * UTF-16 para bater com `String.prototype.charCodeAt`.
     */
    public static function seedHash(string $s): int
    {
        $u = mb_convert_encoding($s, 'UTF-16LE', 'UTF-8');
        $h = 0;
        $len = strlen($u);
        for ($i = 0; $i < $len; $i += 2) {
            $code = ord($u[$i]) | (ord($u[$i + 1]) << 8);
            $h = ($h * 31 + $code) % 4294967296;
        }

        return $h;
    }

    private static function imgCategory(string $seed): string
    {
        $s = mb_strtolower($seed);
        if (preg_match('/avatar|driver|motorista|people|person|profile|staff|team|depoimento/u', $s)) {
            return 'people';
        }
        if (preg_match('/city|rota|route|hero|patio|estrada/u', $s)) {
            return 'city';
        }

        return 'work';
    }

    private static function unsplash(string $id, int $w, int $h): string
    {
        return "https://images.unsplash.com/photo-{$id}?w={$w}&h={$h}&fit=crop&q=70&auto=format";
    }

    /** URL determinística por semente — fotos de veículo e da vitrine. */
    public static function image(string $seed, int $w = 960, int $h = 640): string
    {
        $ids = self::IMG[self::imgCategory($seed)];

        return self::unsplash($ids[self::seedHash('fl-'.$seed) % count($ids)], $w, $h);
    }

    /** Avatar quadrado (conjunto `people`) — motoristas e depoimentos. */
    public static function avatar(string $seed, int $size = 160): string
    {
        $ids = self::IMG['people'];

        return self::unsplash($ids[self::seedHash('fl-av-'.$seed) % count($ids)], $size, $size);
    }

    // =====================================================================
    // Datas — sempre relativas a hoje, como no React
    // =====================================================================

    /**
     * Mesmo `daysAgo(dias, hora)` do React: meia-noite de hoje mais `hora`, menos
     * `dias`, serializado como `Date#toISOString()` (UTC, com milissegundos).
     */
    private static function daysAgo(int $days, int $hour = 9): string
    {
        // `modify('-N days')` anda em dias de calendário e preserva a hora local,
        // igual ao `setDate(getDate() - N)` do React. Subtrair milissegundos
        // daria uma hora diferente ao cruzar o horário de verão.
        $d = (new \DateTimeImmutable('now'))
            ->setTime($hour, 0, 0, 0)
            ->modify(($days >= 0 ? '-' : '+').abs($days).' days');

        return $d->setTimezone(new \DateTimeZone('UTC'))->format('Y-m-d\TH:i:s.v\Z');
    }
}
