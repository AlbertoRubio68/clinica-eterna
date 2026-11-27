/* Isolated consent lifecycle checks. No network or WordPress state is used. */
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');
const root = process.argv[2] || path.resolve(__dirname, '..');
const source = fs.readFileSync(path.join(root, 'wp-content/themes/clinica-eterna/assets/js/integrations.js'), 'utf8');

function harness({ api = true, faz = true } = {}) {
  let consent = { isUserActionCompleted: false, categories: {} };
  let reloads = 0;
  const listeners = {};
  const scripts = [];
  const removed = [];
  const button = { hidden: true, addEventListener() {} };
  const preview = { remove() { removed.push('preview'); } };
  const map = {
    classList: { remove() {} },
    querySelector() { return button; },
    querySelectorAll() { return [preview]; },
  };
  const window = {
    clinicaEternaIntegrations: { faz, gtm: 'GTM-TEST123', mapSettingsLabel: 'Configurar', fazCloseLabel: 'Cerrar', fazRevisitLabel: 'Configurar cookies' },
    location: { reload() { reloads++; } },
    addEventListener() {},
  };
  if (api) window.getFazConsent = () => consent;
  const document = {
    body: {},
    head: { append(script) { scripts.push(script); } },
    createElement() { return {}; },
    querySelectorAll(selector) { return selector === '[data-ce-map]' ? [map] : []; },
    addEventListener(name, callback) { listeners[name] = callback; },
  };
  vm.runInNewContext(source, { window, document, localStorage: { removeItem() {} }, MutationObserver: class { observe() {} } });
  return {
    scripts, removed, button,
    get reloads() { return reloads; },
    update(next) { consent = next; listeners.fazcookie_consent_update(); },
    restore(next) { consent = next; listeners.fazcookie_consent_ready(); },
  };
}

for (const options of [{ api: false }, { faz: false }]) {
  const h = harness(options);
  h.update({ isUserActionCompleted: true, categories: { analytics: true, functional: true } });
  assert.equal(h.scripts.length, 0, 'No tracking without FAZ and its consent API');
  assert.equal(h.removed.length, 0, 'Map preview stays blocked without FAZ');
}
const h = harness();
assert.equal(h.scripts.length, 0, 'Initial visit does not load GTM');
h.update({ isUserActionCompleted: false, categories: { analytics: true, functional: true } });
assert.equal(h.scripts.length, 0, 'A category default is not completed consent');
h.update({ isUserActionCompleted: true, categories: { analytics: false, functional: false } });
assert.equal(h.scripts.length, 0, 'Reject all does not load GTM');
assert.equal(h.removed.length, 0, 'Reject all preserves the map placeholder');
h.update({ isUserActionCompleted: true, categories: { analytics: false, functional: true } });
assert.equal(h.scripts.length, 0, 'Functional consent alone does not load analytics');
assert.equal(h.removed.length, 1, 'Functional consent releases the map presentation');
h.update({ isUserActionCompleted: true, categories: { analytics: true, functional: true } });
h.restore({ isUserActionCompleted: true, categories: { analytics: true, functional: true } });
assert.equal(h.scripts.length, 1, 'Analytics consent loads one container across repeated events');
assert.match(h.scripts[0].src, /^https:\/\/www\.googletagmanager\.com\/gtm\.js\?id=GTM-TEST123$/);
h.update({ isUserActionCompleted: true, categories: { analytics: false, functional: true } });
assert.equal(h.reloads, 1, 'Withdrawing analytics stops running tags by reloading');
const mapOnly = harness();
mapOnly.restore({ isUserActionCompleted: true, categories: { analytics: false, functional: true } });
mapOnly.update({ isUserActionCompleted: true, categories: { analytics: false, functional: false } });
assert.equal(mapOnly.reloads, 1, 'Withdrawing functional consent stops the active embed');
console.log('PASS: FAZ availability, initial/default/reject states, separate categories, duplicate events and withdrawal.');
