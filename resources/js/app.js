import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import ApexCharts from 'apexcharts';
import i18n, {
  LANGUAGES,
  formatCurrency,
  formatMoney,
  formatCompact,
  formatDate,
  formatDateTime,
  formatTime,
  formatNumber,
  formatMonthShort,
  formatKm,
  formatKmL,
  formatLiters,
  formatPerKm,
  toDateInput,
  fromDateInput,
} from './i18n.js';
import './pwa.js';

window.Alpine = Alpine;

// ─── Magics do Alpine expostos como globais ─────────────────────────────────
// As fábricas de página (vehiclesPage(), fuelPage(), …) são funções declaradas
// num <script>, fora do escopo de expressão do Alpine — que é onde o with(scope)
// coloca os magics. O Alpine injeta os magics no OBJETO DE DADOS
// (injectMagics), não no window, então um `$store` ou `$t` nu dentro dessas
// funções seria ReferenceError. Espelhamos os magics em window para que elas
// continuem legíveis. Alpine.store() devolve o mesmo proxy reativo do magic,
// então os getters que leem daqui continuam reativos.
window.$store = new Proxy(
  {},
  { get: (_target, name) => (typeof name === 'string' ? Alpine.store(name) : undefined) }
);
const registerMagic = Alpine.magic.bind(Alpine);
Alpine.magic = (name, callback) => {
  registerMagic(name, callback);
  Object.defineProperty(window, `$${name}`, { configurable: true, get: () => callback() });
};

Alpine.plugin(collapse);
window.ApexCharts = ApexCharts;

// ─── localStorage helpers (espelham o persist do zustand) ───────────────────
function load(key, fallback) {
  try {
    const raw = localStorage.getItem(key);
    if (!raw) return fallback;
    const parsed = JSON.parse(raw);
    // o persist do zustand embrulha o estado em { state, version }
    return parsed && parsed.state ? parsed.state : parsed;
  } catch (_) {
    return fallback;
  }
}
function save(key, state, version = 0) {
  try {
    localStorage.setItem(key, JSON.stringify({ state, version }));
  } catch (_) {}
}

const FL = window.FL || {};
const clone = (value) => JSON.parse(JSON.stringify(value ?? null));
const nextId = (rows) => (rows.length ? Math.max(...rows.map((r) => r.id)) + 1 : 1);

// ===========================================================================
// Imagens — porte de fleet/react src/data/mock.ts
// Nunca use picsum.photos: a URL é determinística por semente, então o mesmo
// veículo mostra sempre a mesma foto.
// ===========================================================================
const IMG = {
  work: [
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
  city: ['1477959858617-67f85cf4f1df', '1496568816309-51d7c20e3b21', '1480714378408-67cf0d13bc1b'],
  people: [
    '1500648767791-00dcc994a43e',
    '1494790108377-be9c29b29330',
    '1507003211169-0a1dd7228f2d',
    '1438761681033-6461ffad8d80',
    '1633332755192-727a05c4013d',
    '1573496359142-b8d87734a5a2',
  ],
};

function imgHash(s) {
  let h = 0;
  for (let i = 0; i < s.length; i++) h = (h * 31 + s.charCodeAt(i)) >>> 0;
  return h;
}

function imgCategory(seed) {
  const s = String(seed).toLowerCase();
  if (/avatar|driver|motorista|people|person|profile|staff|team|depoimento/.test(s)) return 'people';
  if (/city|rota|route|hero|patio|estrada/.test(s)) return 'city';
  return 'work';
}

function unsplash(id, w, h) {
  return `https://images.unsplash.com/photo-${id}?w=${w}&h=${h}&fit=crop&q=70&auto=format`;
}

/** URL determinística por semente — fotos de veículo e avatares de motorista. */
export function flImage(seed, w = 960, h = 640) {
  const ids = IMG[imgCategory(seed)];
  return unsplash(ids[imgHash('fl-' + String(seed)) % ids.length], w, h);
}
window.flImage = flImage;

// ===========================================================================
// Consultas derivadas — porte 1:1 de fleet/react src/data/query.ts
//
// Regra de ouro deste template: **nada de derivado é gravado**. Consumo em
// km/l, custo por km, pontuação da CNH e vencimento da preventiva saem sempre
// daqui, dos lançamentos — lançar um abastecimento ou concluir uma ordem muda
// os números na mesma hora, sem recarregar a página.
// ===========================================================================
const MS_DAY = 86400000;
const KINDS = ['leve', 'utilitario', 'caminhao', 'onibus'];

const FLQ = {
  MS_DAY,
  KINDS,
  /** Acima disto o motorista aparece marcado na listagem. */
  POINTS_LIMIT: 20,
  PERIOD_KEYS: ['mes', '30d', '90d', 'ano'],
  CHECKLIST_OUT: FL.checklistOut || [],
  CHECKLIST_IN: FL.checklistIn || [],

  // ---- Lookups ----
  vehicleById(list, id) {
    if (id === null || id === undefined) return undefined;
    return list.find((v) => v.id === id);
  },
  vehicleBySlug(list, slug) {
    return list.find((v) => v.slug === slug || String(v.id) === String(slug));
  },
  driverById(list, id) {
    if (id === null || id === undefined) return undefined;
    return list.find((d) => d.id === id);
  },
  tripById(list, id) {
    return list.find((t) => t.id === id);
  },
  maintenanceById(list, id) {
    return list.find((m) => m.id === id);
  },
  vehicleLabel(v) {
    return v ? `${v.plate} — ${v.brand} ${v.model}` : '—';
  },
  driverName(list, id) {
    const d = FLQ.driverById(list, id);
    return d ? d.name : '—';
  },

  // ---- Datas ----
  /** Dias inteiros até a data (negativo = já passou). */
  daysUntil(iso, now = new Date()) {
    const target = new Date(iso);
    target.setHours(0, 0, 0, 0);
    const today = new Date(now);
    today.setHours(0, 0, 0, 0);
    return Math.round((target.getTime() - today.getTime()) / MS_DAY);
  },
  /** Intervalo de um período nomeado, sempre terminando agora. */
  periodRange(key, now = new Date()) {
    const to = new Date(now);
    const from = new Date(now);
    if (key === 'mes') {
      from.setDate(1);
      from.setHours(0, 0, 0, 0);
    } else if (key === '30d') {
      from.setDate(from.getDate() - 30);
    } else if (key === '90d') {
      from.setDate(from.getDate() - 90);
    } else {
      from.setMonth(0, 1);
      from.setHours(0, 0, 0, 0);
    }
    return { from: from.toISOString(), to: to.toISOString() };
  },
  inRange(iso, range) {
    if (!iso) return false;
    return iso >= range.from && iso <= range.to;
  },

  // ---- Consumo (km/l) ----
  // O consumo só fecha entre dois abastecimentos com tanque cheio. Um
  // abastecimento parcial não fecha nada: os litros ficam acumulados e entram
  // na conta do próximo cheio. O número nunca é gravado.

  /** Extrato de UM veículo, em ordem de hodômetro, com o consumo calculado. */
  consumptionRows(fuels, vehicleId) {
    const list = fuels
      .filter((f) => f.vehicleId === vehicleId)
      .slice()
      .sort((a, b) => a.odometer - b.odometer || (a.at < b.at ? -1 : 1));

    const rows = [];
    let lastFullOdometer = null;
    let pendingLiters = 0;

    for (const fuel of list) {
      pendingLiters += fuel.liters;

      if (!fuel.full) {
        // Parcial: acumula e segue — nada a calcular ainda.
        rows.push({ fuel, km: null, liters: pendingLiters, kmL: null, partial: true });
        continue;
      }

      const km = lastFullOdometer !== null ? fuel.odometer - lastFullOdometer : null;
      const kmL = km !== null && km > 0 && pendingLiters > 0 ? km / pendingLiters : null;
      rows.push({ fuel, km, liters: pendingLiters, kmL, partial: false });

      lastFullOdometer = fuel.odometer;
      pendingLiters = 0;
    }

    return rows;
  },
  /** Consumo médio do veículo: km fechados divididos pelos litros das janelas. */
  averageConsumption(fuels, vehicleId) {
    let km = 0;
    let liters = 0;
    for (const row of FLQ.consumptionRows(fuels, vehicleId)) {
      if (row.kmL === null || row.km === null) continue;
      km += row.km;
      liters += row.liters;
    }
    return liters > 0 ? km / liters : null;
  },
  /** Consumo médio da frota — mesma conta, somando todos os veículos. */
  fleetConsumption(fuels, vehicles) {
    let km = 0;
    let liters = 0;
    for (const v of vehicles) {
      for (const row of FLQ.consumptionRows(fuels, v.id)) {
        if (row.kmL === null || row.km === null) continue;
        km += row.km;
        liters += row.liters;
      }
    }
    return liters > 0 ? km / liters : null;
  },
  /** Consumo médio por tipo — comparar caminhão com carro não ajuda. */
  consumptionByKind(fuels, vehicles) {
    return KINDS.map((kind) => ({
      kind,
      kmL: FLQ.fleetConsumption(
        fuels,
        vehicles.filter((v) => v.kind === kind)
      ),
    }));
  },
  fuelCost(f) {
    return f.liters * f.pricePerLiter;
  },

  // ---- Km rodado ----
  // O hodômetro é a fonte: cada viagem e cada abastecimento é uma leitura. O km
  // do período é a leitura do fim menos a leitura do começo.
  readingsOf(vehicle, trips, fuels, now = new Date()) {
    const rows = [{ at: now.toISOString(), km: vehicle.odometer }];
    for (const t of trips) {
      if (t.vehicleId !== vehicle.id) continue;
      rows.push({ at: t.startAt, km: t.kmStart });
      if (t.endAt && t.kmEnd !== null) rows.push({ at: t.endAt, km: t.kmEnd });
    }
    for (const f of fuels) {
      if (f.vehicleId !== vehicle.id) continue;
      rows.push({ at: f.at, km: f.odometer });
    }
    return rows.sort((a, b) => (a.at < b.at ? -1 : 1));
  },
  /**
   * Km rodados no período: hodômetro no fim menos hodômetro no começo. Sem
   * leitura anterior ao começo, o ponto de partida é a primeira leitura dentro
   * do período — nunca se inventa quilometragem.
   */
  kmDriven(data, range, vehicleId) {
    const vehicles = vehicleId ? data.vehicles.filter((v) => v.id === vehicleId) : data.vehicles;
    let total = 0;

    // A leitura sintética "hodômetro agora" precisa entrar ou ficar de fora por
    // inteiro. O `to` do período nasce alguns milissegundos antes desta conta,
    // então comparar com um `new Date()` por veículo faria o total oscilar de
    // recarga para recarga. Numa janela que termina agora as duas pontas empatam;
    // numa janela já encerrada a leitura continua de fora.
    const now = Date.now();
    const toMs = Date.parse(range.to);
    const at = new Date(toMs >= now - 1000 ? toMs : now);

    for (const v of vehicles) {
      const readings = FLQ.readingsOf(v, data.trips, data.fuels, at);
      let start = null;
      let end = null;
      let firstInside = null;

      for (const r of readings) {
        if (r.at < range.from) {
          start = start === null ? r.km : Math.max(start, r.km);
          continue;
        }
        if (r.at > range.to) break;
        if (firstInside === null) firstInside = r.km;
        end = end === null ? r.km : Math.max(end, r.km);
      }

      // Nada dentro do período: o veículo não gerou leitura, então não rodou.
      if (end === null) continue;
      const from = start !== null ? start : firstInside;
      if (from !== null && end > from) total += end - from;
    }

    return total;
  },

  // ---- Custo por km ----
  // (manutenção + combustível + multas) / km rodado no período. O KPI, a tabela
  // de composição e o gráfico chamam esta mesma função.
  costBreakdown(data, range, vehicleId) {
    const sameVehicle = (id) => vehicleId === null || vehicleId === undefined || id === vehicleId;

    const maintenance = data.maintenances
      .filter((m) => sameVehicle(m.vehicleId) && FLQ.inRange(m.doneAt || m.openedAt, range))
      .reduce((sum, m) => sum + m.cost, 0);

    const fuel = data.fuels
      .filter((f) => sameVehicle(f.vehicleId) && FLQ.inRange(f.at, range))
      .reduce((sum, f) => sum + FLQ.fuelCost(f), 0);

    // Multa recorrida ainda não é despesa: fica de fora até o recurso ser julgado.
    const fines = data.fines
      .filter((f) => sameVehicle(f.vehicleId) && f.status !== 'recorrida' && FLQ.inRange(f.at, range))
      .reduce((sum, f) => sum + f.amount, 0);

    const km = FLQ.kmDriven(data, range, vehicleId);
    const total = maintenance + fuel + fines;

    return { maintenance, fuel, fines, total, km, perKm: km > 0 ? total / km : null };
  },
  /** Série mensal do custo por categoria — mesma função, um mês de cada vez. */
  costSeries(data, months, lang = 'pt-BR', vehicleId) {
    const points = [];
    const now = new Date();

    for (let i = months - 1; i >= 0; i--) {
      const from = new Date(now.getFullYear(), now.getMonth() - i, 1, 0, 0, 0, 0);
      const to = new Date(now.getFullYear(), now.getMonth() - i + 1, 0, 23, 59, 59, 999);
      const range = { from: from.toISOString(), to: to.toISOString() };
      points.push({
        label: formatMonthShort(from, lang),
        from: range.from,
        to: range.to,
        ...FLQ.costBreakdown(data, range, vehicleId),
      });
    }

    return points;
  },

  // ---- Manutenção preventiva ----
  /** A preventiva concluída mais recente que deixou o próximo vencimento marcado. */
  nextService(maintenances, vehicleId) {
    return maintenances
      .filter(
        (m) =>
          m.vehicleId === vehicleId &&
          m.kind === 'preventiva' &&
          m.status === 'concluida' &&
          (m.nextKm !== null || m.nextAt !== null)
      )
      .sort((a, b) => ((a.doneAt || a.openedAt) < (b.doneAt || b.openedAt) ? 1 : -1))[0];
  },
  /**
   * Compara o plano preventivo com o hodômetro atual e com hoje. As duas
   * condições são independentes: o alerta precisa dizer qual delas disparou.
   */
  serviceDue(vehicle, service, kmAhead, daysAhead) {
    const kmLeft = service && service.nextKm != null ? service.nextKm - vehicle.odometer : null;
    const daysLeft = service && service.nextAt != null ? FLQ.daysUntil(service.nextAt) : null;

    const reasons = [];
    if (kmLeft !== null && kmLeft <= kmAhead) reasons.push('km');
    if (daysLeft !== null && daysLeft <= daysAhead) reasons.push('date');

    const overdue = (kmLeft !== null && kmLeft < 0) || (daysLeft !== null && daysLeft < 0);
    return { reasons, kmLeft, daysLeft, due: reasons.length > 0, overdue };
  },

  // ---- Painel único de pendências ----
  // Preventiva vencendo, CNH, seguro e licenciamento no mesmo lugar, ordenados
  // por urgência. Km viram "dias equivalentes" para as duas escalas se comparar.
  severityOf(rank, daysAhead) {
    if (rank < 0) return 'vencido';
    if (rank <= daysAhead / 3) return 'critico';
    return 'atencao';
  },
  pendencies(data, kmAhead, daysAhead) {
    const rows = [];
    // Km por dia equivalente: converte a folga em km numa escala comparável a dias.
    const kmPerDay = kmAhead / Math.max(daysAhead, 1);

    for (const v of data.vehicles) {
      if (v.state === 'vendido') continue;

      // Preventiva
      const service = FLQ.nextService(data.maintenances, v.id);
      const due = FLQ.serviceDue(v, service, kmAhead, daysAhead);
      if (service && due.due) {
        const kmRank = due.kmLeft !== null && due.reasons.includes('km') ? due.kmLeft / kmPerDay : Infinity;
        const dayRank = due.daysLeft !== null && due.reasons.includes('date') ? due.daysLeft : Infinity;
        const rank = Math.min(kmRank, dayRank);
        rows.push({
          id: `prev-${service.id}`,
          kind: 'preventiva',
          severity: FLQ.severityOf(rank, daysAhead),
          vehicleId: v.id,
          driverId: null,
          subject: v.plate,
          itemKey: service.item,
          reasons: due.reasons,
          kmLeft: due.kmLeft,
          daysLeft: due.daysLeft,
          maintenanceId: service.id,
          rank,
        });
      }

      // Seguro
      const insurance = FLQ.daysUntil(v.insuranceUntil);
      if (insurance <= daysAhead) {
        rows.push({
          id: `seg-${v.id}`,
          kind: 'seguro',
          severity: FLQ.severityOf(insurance, daysAhead),
          vehicleId: v.id,
          driverId: null,
          subject: v.plate,
          itemKey: null,
          reasons: ['date'],
          kmLeft: null,
          daysLeft: insurance,
          maintenanceId: null,
          rank: insurance,
        });
      }

      // Licenciamento
      const license = FLQ.daysUntil(v.licenseUntil);
      if (license <= daysAhead) {
        rows.push({
          id: `lic-${v.id}`,
          kind: 'licenciamento',
          severity: FLQ.severityOf(license, daysAhead),
          vehicleId: v.id,
          driverId: null,
          subject: v.plate,
          itemKey: null,
          reasons: ['date'],
          kmLeft: null,
          daysLeft: license,
          maintenanceId: null,
          rank: license,
        });
      }
    }

    // CNH
    for (const d of data.drivers) {
      if (!d.active) continue;
      const left = FLQ.daysUntil(d.licenseUntil);
      if (left > daysAhead) continue;
      rows.push({
        id: `cnh-${d.id}`,
        kind: 'cnh',
        severity: FLQ.severityOf(left, daysAhead),
        vehicleId: d.vehicleId,
        driverId: d.id,
        subject: d.name,
        itemKey: null,
        reasons: ['date'],
        kmLeft: null,
        daysLeft: left,
        maintenanceId: null,
        rank: left,
      });
    }

    return rows.sort((a, b) => a.rank - b.rank);
  },

  // ---- Motoristas ----
  /** Pontuação da CNH: soma das multas não recorridas. Nunca é gravada. */
  driverPoints(fines, driverId) {
    return fines
      .filter((f) => f.driverId === driverId && f.status !== 'recorrida')
      .reduce((sum, f) => sum + f.points, 0);
  },
  isPointsCritical(fines, driverId) {
    return FLQ.driverPoints(fines, driverId) > FLQ.POINTS_LIMIT;
  },
  driverFines(fines, driverId) {
    return fines.filter((f) => f.driverId === driverId).sort((a, b) => (a.at < b.at ? 1 : -1));
  },

  // ---- Viagens ----
  tripStatus(t) {
    return t.endAt === null || t.kmEnd === null ? 'em-curso' : 'concluida';
  },
  tripKm(t) {
    return t.kmEnd === null ? null : t.kmEnd - t.kmStart;
  },
  /** A viagem só fecha com o checklist de chegada completo. */
  checklistComplete(marked, items) {
    return items.every((i) => marked.includes(i));
  },
  missingChecklist(marked, items) {
    return items.filter((i) => !marked.includes(i));
  },
  openTrips(trips) {
    return trips.filter((t) => FLQ.tripStatus(t) === 'em-curso');
  },
  /** Viagem em curso de um veículo — impede duas viagens abertas ao mesmo tempo. */
  openTripOf(trips, vehicleId) {
    return trips.find((t) => t.vehicleId === vehicleId && FLQ.tripStatus(t) === 'em-curso');
  },

  // ---- Multas ----
  openFines(fines) {
    return fines.filter((f) => f.status === 'aberta' || f.status === 'vencida');
  },
  finesTotal(fines) {
    return fines.reduce((sum, f) => sum + f.amount, 0);
  },

  // ---- Recortes por veículo ----
  vehicleTrips(trips, vehicleId) {
    return trips.filter((t) => t.vehicleId === vehicleId).sort((a, b) => (a.startAt < b.startAt ? 1 : -1));
  },
  vehicleMaintenances(maintenances, vehicleId) {
    return maintenances.filter((m) => m.vehicleId === vehicleId).sort((a, b) => (a.openedAt < b.openedAt ? 1 : -1));
  },
  vehicleFuels(fuels, vehicleId) {
    return fuels.filter((f) => f.vehicleId === vehicleId).sort((a, b) => (a.at < b.at ? 1 : -1));
  },
  vehicleFines(fines, vehicleId) {
    return fines.filter((f) => f.vehicleId === vehicleId).sort((a, b) => (a.at < b.at ? 1 : -1));
  },
  lastFuel(fuels, vehicleId) {
    return FLQ.vehicleFuels(fuels, vehicleId)[0];
  },

  // ---- Números da frota ----
  countByState(vehicles, state) {
    return vehicles.filter((v) => v.state === state).length;
  },
  countByKind(vehicles) {
    return KINDS.map((kind) => ({ kind, count: vehicles.filter((v) => v.kind === kind).length }));
  },
  totalOdometer(vehicles) {
    return vehicles.reduce((sum, v) => sum + v.odometer, 0);
  },
  openOrders(maintenances) {
    return maintenances.filter((m) => m.status !== 'concluida').sort((a, b) => (a.openedAt < b.openedAt ? 1 : -1));
  },

  // ---- Rótulos do painel de pendências ----
  /**
   * O texto do alerta diz QUAL das duas condições disparou e quanto falta. Uma
   * preventiva pode vencer por km, por data, ou pelas duas — e cada uma vira
   * uma frase própria.
   */
  pendingReasons(p) {
    const out = [];
    if (p.reasons.includes('km') && p.kmLeft !== null) {
      out.push(p.kmLeft < 0 ? i18n.t('alerts.kmOverdue', { count: -p.kmLeft }) : i18n.t('alerts.kmLeft', { count: p.kmLeft }));
    }
    if (p.reasons.includes('date') && p.daysLeft !== null) {
      out.push(
        p.daysLeft < 0
          ? i18n.t('alerts.daysOverdue', { count: -p.daysLeft })
          : p.daysLeft === 0
            ? i18n.t('alerts.today')
            : i18n.t('alerts.daysLeft', { count: p.daysLeft })
      );
    }
    return out;
  },
  pendingReasonsText(p) {
    return FLQ.pendingReasons(p).join(' · ');
  },
  pendingTitle(p) {
    if (p.kind === 'preventiva' && p.itemKey) {
      return i18n.t('alerts.kinds.preventivaItem', { item: i18n.t(`maintenanceItems.${p.itemKey}`) });
    }
    return i18n.t(`alerts.kinds.${p.kind}`);
  },
  /** Ícone do tipo de pendência. */
  pendingIcon(kind) {
    return { preventiva: 'wrench', cnh: 'id-card', seguro: 'shield', licenciamento: 'file-text' }[kind] || 'info';
  },
  /** Ícone do tipo de veículo. */
  kindIcon(kind) {
    return { leve: 'car', utilitario: 'van', caminhao: 'truck', onibus: 'bus' }[kind] || 'truck';
  },
  severityColor(severity) {
    return { vencido: 'error', critico: 'warning', atencao: 'gray' }[severity] || 'gray';
  },
  /** Fundo do ícone, por cor do Badge. */
  toneClass(color) {
    return (
      {
        error: 'bg-error-50 text-error-500 dark:bg-error-500/15',
        warning: 'bg-warning-50 text-warning-600 dark:bg-warning-500/15',
        gray: 'bg-gray-100 text-gray-500 dark:bg-gray-800 dark:text-gray-300',
        brand: 'bg-brand-50 text-brand-500 dark:bg-brand-500/15',
        success: 'bg-success-50 text-success-600 dark:bg-success-500/15',
      }[color] || 'bg-gray-100 text-gray-500 dark:bg-gray-800 dark:text-gray-300'
    );
  },

  slugify(value) {
    return String(value)
      .normalize('NFD')
      .replace(/[̀-ͯ]/g, '')
      .toLowerCase()
      .replace(/[^a-z0-9]+/g, '-')
      .replace(/(^-|-$)/g, '');
  },
};
window.FLQ = FLQ;

/** Formatadores expostos para as fábricas de página (fora do escopo do Alpine). */
window.flFormat = {
  currency: (v) => formatCurrency(v ?? 0, i18n.lang),
  money: (v) => formatMoney(v ?? 0, i18n.lang),
  number: (v) => formatNumber(v ?? 0, i18n.lang),
  km: (v) => formatKm(v ?? 0, i18n.lang),
  liters: (v) => formatLiters(v ?? 0, i18n.lang),
  kmL: (v) => formatKmL(v, i18n.lang),
  perKm: (v) => formatPerKm(v, i18n.lang),
  date: (iso) => (iso ? formatDate(iso, i18n.lang) : '—'),
  datetime: (iso) => (iso ? formatDateTime(iso, i18n.lang) : '—'),
  toDateInput,
  fromDateInput,
};

// ─── Magics de i18n e formatação ────────────────────────────────────────────
// Cada magic toca o `ui.lang` reativo para que x-text/x-bind rodem de novo
// quando o idioma muda (deixa a interface inteira reativa à troca de idioma).
const touchLang = () => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
};

Alpine.magic('t', () => (key, params) => {
  touchLang();
  return i18n.t(key, params);
});
Alpine.magic('tArray', () => (key) => {
  touchLang();
  return i18n.tArray(key);
});
Alpine.magic('lang', () => {
  touchLang();
  return i18n.lang;
});
Alpine.magic('currency', () => (value) => {
  touchLang();
  return formatCurrency(value ?? 0, i18n.lang);
});
/** Moeda sem centavos — KPIs e totais grandes. */
Alpine.magic('money', () => (value) => {
  touchLang();
  return formatMoney(value ?? 0, i18n.lang);
});
Alpine.magic('compact', () => (value) => {
  touchLang();
  return formatCompact(value ?? 0, i18n.lang);
});
Alpine.magic('number', () => (value) => {
  touchLang();
  return formatNumber(value ?? 0, i18n.lang);
});
Alpine.magic('date', () => (iso) => {
  touchLang();
  return iso ? formatDate(iso, i18n.lang) : '—';
});
Alpine.magic('datetime', () => (iso) => {
  touchLang();
  return iso ? formatDateTime(iso, i18n.lang) : '—';
});
Alpine.magic('time', () => (iso) => {
  touchLang();
  return iso ? formatTime(iso, i18n.lang) : '—';
});
/** Quilometragem — hodômetro, km rodado, folga da preventiva. */
Alpine.magic('km', () => (value) => {
  touchLang();
  return formatKm(value ?? 0, i18n.lang);
});
/** Litros do abastecimento. */
Alpine.magic('liters', () => (value) => {
  touchLang();
  return formatLiters(value ?? 0, i18n.lang);
});
/** Consumo em km/l — travessão enquanto não há duas leituras de tanque cheio. */
Alpine.magic('kmL', () => (value) => {
  touchLang();
  return formatKmL(value, i18n.lang);
});
/** Custo por km. */
Alpine.magic('perKm', () => (value) => {
  touchLang();
  return formatPerKm(value, i18n.lang);
});
/** Consultas derivadas de forma reativa ao idioma (rótulos traduzidos). */
Alpine.magic('q', () => FLQ);

// ─── UI store — chave: fl-ui ────────────────────────────────────────────────
let toastId = 0;
const savedUi = load('fl-ui', {});
Alpine.store('ui', {
  darkMode: savedUi.darkMode ?? false,
  sidebarCollapsed: savedUi.sidebarCollapsed ?? false,
  sidebarMobileOpen: false,
  toasts: [],
  cookiesAccepted: savedUi.cookiesAccepted ?? false,
  showCookieBanner: false,
  lang: i18n.lang,

  init() {
    this.applyTheme();
    Alpine.effect(() => {
      this.darkMode;
      this.sidebarCollapsed;
      this.cookiesAccepted;
      this.applyTheme();
      save('fl-ui', {
        darkMode: this.darkMode,
        sidebarCollapsed: this.sidebarCollapsed,
        cookiesAccepted: this.cookiesAccepted,
      });
    });
    document.addEventListener('i18n:changed', (e) => {
      this.lang = e.detail.lang;
    });
    if (!this.cookiesAccepted) {
      setTimeout(() => this.openCookieBanner(), 800);
    }
  },
  applyTheme() {
    const root = document.documentElement;
    if (this.darkMode) root.classList.add('dark');
    else root.classList.remove('dark');
  },
  toggleDarkMode() {
    this.darkMode = !this.darkMode;
  },
  setDarkMode(v) {
    this.darkMode = v;
  },
  toggleSidebar() {
    this.sidebarCollapsed = !this.sidebarCollapsed;
  },
  toggleSidebarMobile(v) {
    this.sidebarMobileOpen = v !== undefined ? v : !this.sidebarMobileOpen;
  },
  setLang(lang) {
    i18n.setLang(lang);
    this.lang = lang;
  },
  get languages() {
    return LANGUAGES;
  },
  get currentLanguage() {
    return LANGUAGES.find((l) => l.code === this.lang) || LANGUAGES[0];
  },

  notify(message, type = 'info', duration = 4000) {
    const id = ++toastId;
    this.toasts.push({ id, message, type, duration });
    setTimeout(() => this.dismissToast(id), duration);
  },
  notifySuccess(m) {
    this.notify(m, 'success');
  },
  notifyError(m) {
    this.notify(m, 'error');
  },
  notifyWarning(m) {
    this.notify(m, 'warning');
  },
  dismissToast(id) {
    const i = this.toasts.findIndex((t) => t.id === id);
    if (i !== -1) this.toasts.splice(i, 1);
  },
  acceptCookies() {
    this.cookiesAccepted = true;
    this.showCookieBanner = false;
  },
  declineCookies() {
    this.cookiesAccepted = false;
    this.showCookieBanner = false;
  },
  openCookieBanner() {
    this.showCookieBanner = true;
  },
  closeCookieBanner() {
    this.showCookieBanner = false;
  },
});

// ─── Auth store — chave: fl-auth (demo gestor@rodagem.com / demo123) ────────
Alpine.store('auth', {
  user: load('fl-auth', { user: null }).user ?? null,

  init() {
    // A sessão do Laravel é a fonte da verdade: entrou pelo /login, o store
    // acompanha; saiu, o store esvazia.
    this.user = FL.user ?? null;
    Alpine.effect(() => {
      this.user;
      save('fl-auth', { user: this.user });
    });
  },
  get isAuthenticated() {
    return this.user !== null;
  },
  setUser(user) {
    this.user = user;
  },
  logout() {
    this.user = null;
  },
  updateProfile(patch) {
    if (!this.user) return;
    this.user = { ...this.user, ...patch };
  },
  get initials() {
    if (!this.user) return '?';
    return this.user.name
      .split(' ')
      .slice(0, 2)
      .map((w) => (w[0] || '').toUpperCase())
      .join('');
  },
});

// ─── Filtros — chave: fl-filters ────────────────────────────────────────────
const savedFilters = load('fl-filters', {});
Alpine.store('filters', {
  /** Busca da listagem de veículos (placa, modelo, marca). */
  search: '',
  kind: savedFilters.kind ?? 'todos',
  state: savedFilters.state ?? 'todos',
  /** Período dos relatórios de custo. */
  period: savedFilters.period ?? 'mes',

  init() {
    Alpine.effect(() => {
      this.kind;
      this.state;
      this.period;
      save('fl-filters', { kind: this.kind, state: this.state, period: this.period });
    });
  },
  setSearch(v) {
    this.search = v;
  },
  setKind(v) {
    this.kind = v;
  },
  setState(v) {
    this.state = v;
  },
  setPeriod(v) {
    this.period = v;
  },
  clear() {
    this.search = '';
    this.kind = 'todos';
    this.state = 'todos';
  },
  /** Quantos filtros da listagem estão ativos. */
  get activeCount() {
    return [this.search !== '', this.kind !== 'todos', this.state !== 'todos'].filter(Boolean).length;
  },
  get range() {
    return FLQ.periodRange(this.period);
  },
});

// ─── Fleet store — chave: fl-data ───────────────────────────────────────────
// Espelha fleet/react src/stores/fleet.ts: veículos, motoristas, viagens,
// manutenções, abastecimentos e multas, com as mesmas ações e as mesmas
// recusas (hodômetro para trás, checklist de chegada incompleto).
function seedFleet() {
  return {
    vehicles: clone(FL.vehicles || []),
    drivers: clone(FL.drivers || []),
    trips: clone(FL.trips || []),
    maintenances: clone(FL.maintenances || []),
    fuels: clone(FL.fuels || []),
    fines: clone(FL.fines || []),
    company: clone(FL.company || {}),
    alerts: clone(FL.alerts || { km: 1000, days: 30 }),
  };
}

const savedFleet = load('fl-data', null);

Alpine.store('fleet', {
  ...(savedFleet && savedFleet.vehicles ? savedFleet : seedFleet()),

  init() {
    Alpine.effect(() => {
      // Toca cada coleção para o efeito reagir a qualquer alteração.
      this.vehicles.length;
      this.drivers.length;
      this.trips.length;
      this.maintenances.length;
      this.fuels.length;
      this.fines.length;
      JSON.stringify(this.company);
      JSON.stringify(this.alerts);
      save(
        'fl-data',
        {
          vehicles: this.vehicles,
          drivers: this.drivers,
          trips: this.trips,
          maintenances: this.maintenances,
          fuels: this.fuels,
          fines: this.fines,
          company: this.company,
          alerts: this.alerts,
        },
        1
      );
    });
  },

  /** Tudo que as consultas derivadas precisam, num objeto só. */
  get data() {
    return {
      vehicles: this.vehicles,
      drivers: this.drivers,
      trips: this.trips,
      maintenances: this.maintenances,
      fuels: this.fuels,
      fines: this.fines,
    };
  },

  // ---- Veículos ----
  vehicle(id) {
    return FLQ.vehicleById(this.vehicles, id);
  },
  vehicleBySlug(slug) {
    return FLQ.vehicleBySlug(this.vehicles, slug);
  },
  addVehicle(data) {
    const id = nextId(this.vehicles);
    const vehicle = {
      id,
      slug: FLQ.slugify(`${data.brand} ${data.model} ${data.plate}`) || `veiculo-${id}`,
      plate: String(data.plate).toUpperCase(),
      model: data.model,
      brand: data.brand,
      year: data.year,
      kind: data.kind,
      state: data.state,
      odometer: data.odometer,
      tankLiters: (FL.kindProfile && FL.kindProfile[data.kind] ? FL.kindProfile[data.kind].tank : 60),
      seeds: [`veic-${id}-a`, `veic-${id}-b-patio`, `veic-${id}-c`],
      acquiredAt: new Date().toISOString(),
      insuranceUntil: data.insuranceUntil,
      licenseUntil: data.licenseUntil,
      driverId: null,
    };
    this.vehicles.push(vehicle);
    if (data.driverId !== null && data.driverId !== undefined) this.assignDriver(id, data.driverId);
    return vehicle;
  },
  updateVehicle(id, patch) {
    const { driverId, ...rest } = patch;
    const i = this.vehicles.findIndex((v) => v.id === id);
    if (i !== -1) this.vehicles[i] = { ...this.vehicles[i], ...rest };
    // O vínculo nunca é gravado direto: passa sempre pelo assignDriver.
    if (driverId !== undefined) this.assignDriver(id, driverId);
  },
  removeVehicle(id) {
    this.vehicles = this.vehicles.filter((v) => v.id !== id);
    this.drivers = this.drivers.map((d) => (d.vehicleId === id ? { ...d, vehicleId: null } : d));
    this.trips = this.trips.filter((t) => t.vehicleId !== id);
    this.maintenances = this.maintenances.filter((m) => m.vehicleId !== id);
    this.fuels = this.fuels.filter((f) => f.vehicleId !== id);
    this.fines = this.fines.filter((f) => f.vehicleId !== id);
  },
  setVehicleState(id, state) {
    const i = this.vehicles.findIndex((v) => v.id === id);
    if (i !== -1) this.vehicles[i] = { ...this.vehicles[i], state };
  },

  // ---- Motoristas ----
  driver(id) {
    return FLQ.driverById(this.drivers, id);
  },
  addDriver(data) {
    const id = nextId(this.drivers);
    const driver = {
      id,
      name: data.name,
      avatar: flImage(`motorista-${id}-avatar`, 160, 160),
      license: data.license,
      licenseKind: data.licenseKind,
      licenseUntil: data.licenseUntil,
      points: 0,
      phone: data.phone,
      hiredAt: new Date().toISOString(),
      vehicleId: null,
      active: data.active,
    };
    this.drivers.push(driver);
    if (data.vehicleId !== null && data.vehicleId !== undefined) this.assignDriver(data.vehicleId, id);
    return driver;
  },
  updateDriver(id, patch) {
    const { vehicleId, ...rest } = patch;
    const i = this.drivers.findIndex((d) => d.id === id);
    if (i !== -1) this.drivers[i] = { ...this.drivers[i], ...rest };
    if (vehicleId !== undefined) {
      const current = this.drivers.find((d) => d.id === id);
      if (current && current.vehicleId !== null && current.vehicleId !== vehicleId) {
        // Solta o veículo que este motorista ocupava.
        this.assignDriver(current.vehicleId, null);
      }
      if (vehicleId !== null) this.assignDriver(vehicleId, id);
    }
  },
  removeDriver(id) {
    this.drivers = this.drivers.filter((d) => d.id !== id);
    this.vehicles = this.vehicles.map((v) => (v.driverId === id ? { ...v, driverId: null } : v));
  },
  /**
   * Vincular é exclusivo dos dois lados: ao ligar motorista e veículo, o
   * veículo anterior do motorista e o motorista anterior do veículo ficam
   * livres. Nunca sobra um vínculo pendurado.
   */
  assignDriver(vehicleId, driverId) {
    const vehicle = this.vehicles.find((v) => v.id === vehicleId);
    if (!vehicle) return;

    const previousDriverId = vehicle.driverId;
    const driver = driverId !== null ? this.drivers.find((d) => d.id === driverId) : null;
    const previousVehicleId = driver ? driver.vehicleId : null;

    this.vehicles = this.vehicles.map((v) => {
      if (v.id === vehicleId) return { ...v, driverId };
      // O veículo que o motorista ocupava antes fica sem motorista.
      if (driverId !== null && v.id === previousVehicleId) return { ...v, driverId: null };
      return v;
    });

    this.drivers = this.drivers.map((d) => {
      if (driverId !== null && d.id === driverId) return { ...d, vehicleId };
      // O motorista que estava neste veículo fica sem veículo.
      if (previousDriverId !== null && d.id === previousDriverId && d.id !== driverId) {
        return { ...d, vehicleId: null };
      }
      return d;
    });
  },
  /** Quem o vínculo vai soltar — o diálogo avisa antes de trocar. */
  assignImpact(vehicleId, driverId) {
    const vehicle = this.vehicles.find((v) => v.id === vehicleId);
    const driver = driverId !== null ? this.drivers.find((d) => d.id === driverId) : null;
    const releasedDriver =
      vehicle && vehicle.driverId !== null && vehicle.driverId !== driverId
        ? this.drivers.find((d) => d.id === vehicle.driverId)
        : null;
    const releasedVehicle =
      driver && driver.vehicleId !== null && driver.vehicleId !== vehicleId
        ? this.vehicles.find((v) => v.id === driver.vehicleId)
        : null;
    return { releasedDriver: releasedDriver || null, releasedVehicle: releasedVehicle || null };
  },

  // ---- Viagens ----
  trip(id) {
    return FLQ.tripById(this.trips, id);
  },
  addTrip(data) {
    const vehicle = this.vehicles.find((v) => v.id === data.vehicleId);
    if (!vehicle) return { ok: false, reason: 'notFound' };
    // A saída também é uma leitura de hodômetro: não pode ser menor.
    if (data.kmStart < vehicle.odometer) {
      return { ok: false, reason: 'odometer', current: vehicle.odometer, given: data.kmStart };
    }
    const trip = {
      id: nextId(this.trips),
      vehicleId: data.vehicleId,
      driverId: data.driverId,
      origin: data.origin,
      destination: data.destination,
      startAt: new Date().toISOString(),
      endAt: null,
      kmStart: data.kmStart,
      kmEnd: null,
      cargo: data.cargo,
      checklistOut: [...data.checklistOut],
      checklistIn: [],
    };
    this.trips.unshift(trip);
    this.vehicles = this.vehicles.map((v) => (v.id === data.vehicleId ? { ...v, odometer: data.kmStart } : v));
    return { ok: true, trip };
  },
  toggleChecklist(tripId, side, item) {
    const key = side === 'out' ? 'checklistOut' : 'checklistIn';
    const i = this.trips.findIndex((t) => t.id === tripId);
    if (i === -1) return;
    const list = this.trips[i][key];
    const next = list.includes(item) ? list.filter((x) => x !== item) : [...list, item];
    this.trips[i] = { ...this.trips[i], [key]: next };
  },
  /**
   * Fechar a viagem exige as duas coisas: checklist de chegada completo e
   * hodômetro à frente do atual.
   */
  closeTrip(tripId, kmEnd) {
    const trip = this.trips.find((t) => t.id === tripId);
    if (!trip) return { ok: false, reason: 'notFound' };

    if (!FLQ.checklistComplete(trip.checklistIn, FLQ.CHECKLIST_IN)) {
      return { ok: false, reason: 'checklist', missing: FLQ.missingChecklist(trip.checklistIn, FLQ.CHECKLIST_IN) };
    }

    const vehicle = this.vehicles.find((v) => v.id === trip.vehicleId);
    const current = Math.max(vehicle ? vehicle.odometer : 0, trip.kmStart);
    if (kmEnd < current) {
      return { ok: false, reason: 'odometer', current, given: kmEnd };
    }

    this.trips = this.trips.map((t) => (t.id === tripId ? { ...t, endAt: new Date().toISOString(), kmEnd } : t));
    this.vehicles = this.vehicles.map((v) => (v.id === trip.vehicleId ? { ...v, odometer: kmEnd } : v));
    return { ok: true };
  },
  removeTrip(id) {
    this.trips = this.trips.filter((t) => t.id !== id);
  },

  // ---- Manutenção ----
  openOrder(data) {
    const order = {
      id: nextId(this.maintenances),
      vehicleId: data.vehicleId,
      kind: data.kind,
      item: data.item,
      status: 'aberta',
      openedAt: new Date().toISOString(),
      doneAt: null,
      odometer: data.odometer,
      cost: data.cost,
      workshop: data.workshop,
      nextKm: null,
      nextAt: null,
    };
    this.maintenances.unshift(order);
    return order;
  },
  setOrderStatus(id, status) {
    this.maintenances = this.maintenances.map((m) =>
      m.id === id
        ? { ...m, status, doneAt: status === 'concluida' ? m.doneAt ?? new Date().toISOString() : null }
        : m
    );
  },
  completeOrder(id, data) {
    this.maintenances = this.maintenances.map((m) =>
      m.id === id
        ? {
            ...m,
            status: 'concluida',
            doneAt: new Date().toISOString(),
            cost: data.cost,
            nextKm: data.nextKm,
            nextAt: data.nextAt,
          }
        : m
    );
  },
  removeOrder(id) {
    this.maintenances = this.maintenances.filter((m) => m.id !== id);
  },

  // ---- Abastecimento ----
  /** O hodômetro nunca anda para trás: leitura menor que a atual é recusada. */
  addFuel(data) {
    const vehicle = this.vehicles.find((v) => v.id === data.vehicleId);
    if (!vehicle) return { ok: false, reason: 'notFound' };
    if (data.odometer < vehicle.odometer) {
      return { ok: false, reason: 'odometer', current: vehicle.odometer, given: data.odometer };
    }
    const fuel = {
      id: nextId(this.fuels),
      vehicleId: data.vehicleId,
      driverId: data.driverId,
      at: new Date().toISOString(),
      liters: data.liters,
      pricePerLiter: data.pricePerLiter,
      odometer: data.odometer,
      station: data.station,
      full: data.full,
    };
    this.fuels.unshift(fuel);
    this.vehicles = this.vehicles.map((v) => (v.id === data.vehicleId ? { ...v, odometer: data.odometer } : v));
    return { ok: true, fuel };
  },
  removeFuel(id) {
    this.fuels = this.fuels.filter((f) => f.id !== id);
  },

  // ---- Multas ----
  addFine(data) {
    const fine = {
      id: nextId(this.fines),
      vehicleId: data.vehicleId,
      driverId: data.driverId,
      at: new Date().toISOString(),
      code: data.code,
      description: data.description,
      points: data.points,
      amount: data.amount,
      dueAt: data.dueAt,
      status: 'aberta',
    };
    this.fines.unshift(fine);
    return fine;
  },
  setFineStatus(id, status) {
    this.fines = this.fines.map((f) => (f.id === id ? { ...f, status } : f));
  },
  removeFine(id) {
    this.fines = this.fines.filter((f) => f.id !== id);
  },

  updateCompany(patch) {
    this.company = { ...this.company, ...patch };
  },
  updateAlerts(patch) {
    this.alerts = { ...this.alerts, ...patch };
  },
  reset() {
    Object.assign(this, seedFleet());
  },

  // ---- Atalhos derivados usados pelas telas ----
  get pendencies() {
    return FLQ.pendencies(this.data, this.alerts.km, this.alerts.days);
  },
  get openOrders() {
    return FLQ.openOrders(this.maintenances);
  },
  get openTrips() {
    return FLQ.openTrips(this.trips);
  },
  get openFines() {
    return FLQ.openFines(this.fines);
  },
  serviceOf(vehicleId) {
    return FLQ.nextService(this.maintenances, vehicleId);
  },
  dueOf(vehicle) {
    return FLQ.serviceDue(vehicle, FLQ.nextService(this.maintenances, vehicle.id), this.alerts.km, this.alerts.days);
  },
  pointsOf(driverId) {
    return FLQ.driverPoints(this.fines, driverId);
  },
  costIn(range, vehicleId) {
    return FLQ.costBreakdown(this.data, range, vehicleId);
  },
});

Alpine.start();
