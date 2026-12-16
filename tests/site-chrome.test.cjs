/* Test unitaire de la barre mobile ; aucune requête réseau ni installation WordPress. */
const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');

const source = fs.readFileSync(path.join(__dirname, '../assets/js/site-chrome.js'), 'utf8');

function fixture({fixed = true, height = 88} = {}) {
    let position = fixed ? 'fixed' : 'static';
    let barHeight = height;
    const callbacks = {};
    const props = {};
    const scrolls = [];
    const frames = [];
    class HTMLElement {
        constructor(rect, inNav = false) { this.rect = rect; this.inNav = inNav; }
        getBoundingClientRect() { return this.rect; }
    }
    const nav = {
        contains: (element) => element.inNav,
        getBoundingClientRect: () => ({height: barHeight, top: 667 - barHeight})
    };
    const document = {
        querySelector: () => nav,
        documentElement: {style: {
            setProperty: (key, value) => { props[key] = value; },
            removeProperty: (key) => { delete props[key]; }
        }},
        addEventListener: (name, fn) => { callbacks[name] = fn; },
        activeElement: null
    };
    class ResizeObserver {
        constructor(callback) { callbacks.observer = callback; }
        observe(target) { assert.equal(target, nav); }
    }
    const window = {
        innerHeight: 667,
        scrollBy: (options) => scrolls.push(options.top),
        addEventListener: (name, fn) => { callbacks[name] = fn; },
        ResizeObserver
    };
    vm.runInNewContext(source, {
        document, window, HTMLElement, ResizeObserver,
        getComputedStyle: () => ({position}),
        requestAnimationFrame: (fn) => frames.push(fn)
    });
    function focus(rect, inNav = false) {
        const element = new HTMLElement(rect, inNav);
        document.activeElement = element;
        callbacks.focusin({target: element});
        return element;
    }
    return {props, scrolls, callbacks, frames, document, focus,
        setHeight: value => { barHeight = value; callbacks.observer(); },
        setPosition: value => { position = value; callbacks.resize(); }
    };
}

test('la réserve de place suit la hauteur mesurée et le retour au mode statique', () => {
    const f = fixture();
    assert.equal(f.props['--eco-mobile-nav-height'], '88px');
    f.setHeight(104);
    assert.equal(f.props['--eco-mobile-nav-height'], '104px');
    f.setPosition('static');
    assert.equal(f.props['--eco-mobile-nav-height'], undefined);
});

test('un focus caché par la barre est déplacé juste au-dessus', () => {
    const f = fixture();
    f.focus({top: 600, bottom: 630, height: 30});
    f.frames.shift()();
    assert.deepEqual(f.scrolls, [59]); // 630 - (667 - 88) + 8
});

test('aucun défilement pour un focus visible, dans la navigation ou en mode statique', () => {
    const f = fixture();
    f.focus({top: 300, bottom: 330, height: 30});
    f.frames.shift()();
    f.focus({top: 600, bottom: 630, height: 30}, true);
    assert.equal(f.frames.length, 0);
    f.setPosition('static');
    f.focus({top: 600, bottom: 630, height: 30});
    f.frames.shift()();
    assert.deepEqual(f.scrolls, []);
});

test('un focus ancien n’affecte pas le nouveau contrôle', () => {
    const f = fixture();
    f.focus({top: 600, bottom: 630, height: 30});
    f.focus({top: 100, bottom: 130, height: 30});
    for (const fn of f.frames) fn();
    assert.deepEqual(f.scrolls, []);
});

test('un contrôle très haut garde son début visible', () => {
    const f = fixture();
    f.focus({top: 30, bottom: 660, height: 630});
    f.frames.shift()();
    assert.deepEqual(f.scrolls, [22]); // Ne pas remonter son début derrière le bord haut.
});
