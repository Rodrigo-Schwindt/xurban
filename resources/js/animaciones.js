/**
 * Animaciones de entrada del sitio público y la zona privada.
 *
 * Recorre las secciones de <main>, marca sus bloques (y los ítems de grillas/listas, escalonados)
 * y los hace aparecer al entrar en pantalla. No requiere tocar las vistas: alcanza con que el
 * contenido esté dentro de <main data-animar> (layouts public y zone; el admin no). Para excluir un bloque: data-no-animar.
 *
 * Los atributos que se agregan se quitan al terminar la animación, así no interfieren con el
 * morph de Livewire ni dejan transforms aplicados (que romperían hijos position:fixed).
 */
const reducido = window.matchMedia('(prefers-reduced-motion: reduce)');
const MAX_POR_GRUPO = 12;   // a partir de acá no se escalona más
const PASO_MS = 70;

let observer = null;

function esVisible(el) {
    if (!(el instanceof HTMLElement)) return false;
    if (el.closest('[data-no-animar]')) return false;
    const cs = getComputedStyle(el);
    if (cs.position === 'absolute' || cs.position === 'fixed' || cs.position === 'sticky') return false;
    if (cs.display === 'none' || cs.visibility === 'hidden' || el.hidden) return false;
    if (['SCRIPT', 'STYLE', 'TEMPLATE', 'BR', 'INPUT', 'SELECT', 'TEXTAREA', 'OPTION'].includes(el.tagName)) return false;
    return el.offsetWidth > 0 && el.offsetHeight > 0;
}

/** Grillas y filas con varios ítems: se animan sus hijos, de a uno */
function esLista(el) {
    const visibles = [...el.children].filter(esVisible);
    if (visibles.length < 2) return false;
    const cs = getComputedStyle(el);
    if (cs.display.includes('grid')) return true;
    if (['UL', 'OL'].includes(el.tagName) && visibles.length >= 3) return true;
    return cs.display.includes('flex') && cs.flexWrap === 'wrap' && visibles.length >= 3;
}

function marcar(el, orden) {
    if (el.dataset.xuReveal !== undefined || el.closest('[data-xu-reveal]')) return;
    el.dataset.xuReveal = '';
    el.style.setProperty('--xu-delay', `${Math.min(orden, MAX_POR_GRUPO) * PASO_MS}ms`);
    observer.observe(el);
}

/** Baja por los contenedores de un solo hijo (wrappers de max-width, etc.) y marca los bloques */
function recorrer(raiz, profundidad = 0) {
    let el = raiz;
    // Solo se baja por hijos "normales": un slide absoluto (hero) o un modal fijo no se animan
    while (el.children.length === 1 && esVisible(el.firstElementChild) && profundidad < 6) {
        el = el.firstElementChild;
        profundidad++;
    }

    const lista = esLista(el);
    [...el.children].filter(esVisible).forEach((hijo, i) => {
        // Bloques altos con estructura propia (columna de productos, grilla de cards) se recorren
        // un nivel más, para animar sus ítems de a uno en vez de todo junto
        const alto = hijo.offsetHeight > window.innerHeight * 0.9;
        if (profundidad < 6 && hijo.children.length > 0 && (alto || (!lista && esLista(hijo)))) {
            recorrer(hijo, profundidad + 1);
        } else {
            marcar(hijo, i);
        }
    });
}

function escanear() {
    const main = document.querySelector('main[data-animar]');
    if (!main || reducido.matches) return;

    observer?.disconnect();
    observer = new IntersectionObserver((entradas) => {
        entradas.forEach(({ target, isIntersecting }) => {
            if (!isIntersecting) return;
            observer.unobserve(target);
            target.classList.add('xu-in');
            const limpiar = () => {
                target.removeAttribute('data-xu-reveal');
                target.classList.remove('xu-in');
                target.style.removeProperty('--xu-delay');
            };
            target.addEventListener('transitionend', limpiar, { once: true });
            setTimeout(limpiar, 1600); // por si el transitionend no llega
        });
    }, { rootMargin: '0px 0px -6% 0px', threshold: 0.08 });

    // Si ya había bloques marcados (re-escaneo), el observer nuevo también los vigila
    main.querySelectorAll('[data-xu-reveal]').forEach((el) => observer.observe(el));

    const secciones = [...main.querySelectorAll('section')].filter((s) => !s.parentElement.closest('section'));
    const raices = secciones.length ? secciones : [...main.children];
    raices.forEach((s) => recorrer(s));
}

/** Contenido que Livewire agrega después (filtros, paginación, etc.): aparece suave */
function animarAgregados() {
    if (!window.Livewire?.hook) return;
    let tanda = new Set();
    window.Livewire.hook('morph.added', ({ el }) => {
        if (reducido.matches || !(el instanceof HTMLElement) || !el.closest('main[data-animar]')) return;
        if (el.parentElement && tanda.has(el.parentElement)) { tanda.add(el); return; }
        tanda.add(el);
        queueMicrotask(() => { tanda = new Set(); });
        el.animate(
            [{ opacity: 0, transform: 'translateY(12px)' }, { opacity: 1, transform: 'none' }],
            { duration: 450, easing: 'cubic-bezier(.22,1,.36,1)' },
        );
    });
}

// livewire:navigated corre en la carga inicial y en cada navegación con wire:navigate
let enganchado = false;
let escaneado = false;
document.addEventListener('livewire:navigated', () => { escaneado = true; requestAnimationFrame(escanear); });
window.addEventListener('load', () => { if (!escaneado) { escaneado = true; escanear(); } });
document.addEventListener('livewire:init', () => {
    if (!enganchado) { enganchado = true; animarAgregados(); }
});
