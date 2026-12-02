/**
 * Desplegable propio para todos los <select> del sitio (público, zona privada y admin), con buscador interno.
 *
 * El <select> nativo sigue en su lugar y es la fuente de verdad: se intercepta su apertura y se muestra una
 * lista propia (montada en <body>, fuera de los componentes Livewire, así el morph no la pisa). Al elegir,
 * se cambia el valor del select y se disparan "input" y "change": wire:model, x-model, @change y onchange
 * siguen funcionando igual. Las opciones se leen del select cada vez que se abre, así que siempre están al día.
 *
 * Se excluyen: selects múltiples, con size > 1, deshabilitados y los que tengan data-nativo.
 */
const CON_BUSCADOR_DESDE = 7;   // a partir de cuántas opciones se muestra el buscador
const ALTO_MAXIMO = 320;

let abierto = null;   // { select, panel, lista, buscador, items, activo, alCerrar }

const normalizar = (t) => (t || '').toString().normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase().trim();

function aplica(el) {
    return el instanceof HTMLSelectElement
        && ! el.multiple
        && ! (el.size > 1)
        && ! el.disabled
        && ! el.hasAttribute('data-nativo')
        && ! el.closest('[data-nativo], .cke, .cke_dialog, .leaflet-container');
}

function opciones(select) {
    const items = [];
    for (const nodo of select.children) {
        if (nodo.tagName === 'OPTGROUP') {
            items.push({ grupo: nodo.label });
            for (const op of nodo.children) items.push(datosOpcion(op, nodo.disabled));
        } else if (nodo.tagName === 'OPTION') {
            items.push(datosOpcion(nodo, false));
        }
    }
    return items.filter((i) => i.grupo || ! i.oculta);
}

function datosOpcion(op, grupoDeshabilitado) {
    return {
        op,
        texto: op.textContent.trim(),
        valor: op.value,
        deshabilitada: op.disabled || grupoDeshabilitado,
        // Opción "placeholder" (value vacío y oculta/deshabilitada): no se lista
        oculta: op.hidden,
        buscable: normalizar(op.textContent),
    };
}

function abrir(select, textoInicial = '') {
    cerrar();

    const panel = document.createElement('div');
    panel.className = 'xu-sel-panel';
    panel.setAttribute('role', 'listbox');
    if (select.closest('#admin-main, .admin-scope')) panel.classList.add('xu-sel-admin');

    const items = opciones(select);
    const cantidad = items.filter((i) => ! i.grupo).length;

    let buscador = null;
    if (cantidad >= CON_BUSCADOR_DESDE || textoInicial) {
        const caja = document.createElement('div');
        caja.className = 'xu-sel-buscar';
        caja.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>';
        buscador = document.createElement('input');
        buscador.type = 'text';
        buscador.placeholder = 'Buscar…';
        buscador.setAttribute('aria-label', 'Buscar opción');
        buscador.autocomplete = 'off';
        caja.append(buscador);
        panel.append(caja);
    }

    const lista = document.createElement('ul');
    lista.className = 'xu-sel-lista';
    panel.append(lista);

    const vacio = document.createElement('p');
    vacio.className = 'xu-sel-vacio';
    vacio.textContent = 'Sin resultados';
    vacio.hidden = true;
    panel.append(vacio);

    document.body.append(panel);
    select.setAttribute('aria-expanded', 'true');
    select.classList.add('xu-sel-abierto');

    abierto = { select, panel, lista, buscador, items, vacio, activo: -1, visibles: [] };
    pintar('');
    posicionar();

    if (buscador) {
        buscador.value = textoInicial;
        if (textoInicial) pintar(textoInicial);
        buscador.addEventListener('input', () => pintar(buscador.value));
        buscador.addEventListener('keydown', teclasPanel);
        requestAnimationFrame(() => buscador.focus({ preventScroll: true }));
    } else {
        panel.tabIndex = -1;
        panel.addEventListener('keydown', teclasPanel);
        requestAnimationFrame(() => panel.focus({ preventScroll: true }));
    }

    // Lleva la opción elegida a la vista
    const elegido = lista.querySelector('[aria-selected="true"]');
    if (elegido) elegido.scrollIntoView({ block: 'nearest' });
}

function pintar(filtro) {
    const { lista, items, select, vacio } = abierto;
    const q = normalizar(filtro);
    lista.innerHTML = '';
    abierto.visibles = [];

    let grupoPendiente = null;
    items.forEach((item) => {
        if (item.grupo) { grupoPendiente = item.grupo; return; }
        if (q && ! item.buscable.includes(q)) return;
        if (grupoPendiente) {
            const g = document.createElement('li');
            g.className = 'xu-sel-grupo';
            g.textContent = grupoPendiente;
            lista.append(g);
            grupoPendiente = null;
        }
        const li = document.createElement('li');
        li.className = 'xu-sel-opcion';
        li.setAttribute('role', 'option');
        li.textContent = item.texto || ' ';
        // Sangría de los árboles de categorías ("-- Hija") que ya traen los textos: se respeta
        const seleccionada = item.op.selected && select.value === item.valor;
        li.setAttribute('aria-selected', seleccionada ? 'true' : 'false');
        if (item.deshabilitada) li.setAttribute('aria-disabled', 'true');
        if (item.valor === '' && ! item.deshabilitada) li.classList.add('xu-sel-placeholder');
        li.addEventListener('mousedown', (e) => e.preventDefault());
        li.addEventListener('click', () => { if (! item.deshabilitada) elegir(item); });
        li.addEventListener('mousemove', () => marcar(abierto.visibles.indexOf(item)));
        lista.append(li);
        abierto.visibles.push(item);
        item.li = li;
    });

    vacio.hidden = abierto.visibles.length > 0;
    const idxSel = abierto.visibles.findIndex((i) => i.li.getAttribute('aria-selected') === 'true');
    marcar(q ? abierto.visibles.findIndex((i) => ! i.deshabilitada) : idxSel);
}

function marcar(idx) {
    if (! abierto) return;
    const { visibles } = abierto;
    visibles.forEach((i) => i.li.classList.remove('xu-sel-activa'));
    abierto.activo = idx;
    const item = visibles[idx];
    if (item) {
        item.li.classList.add('xu-sel-activa');
        item.li.scrollIntoView({ block: 'nearest' });
    }
}

function mover(paso) {
    const { visibles } = abierto;
    if (! visibles.length) return;
    let i = abierto.activo;
    for (let n = 0; n < visibles.length; n++) {
        i = (i + paso + visibles.length) % visibles.length;
        if (! visibles[i].deshabilitada) break;
    }
    marcar(i);
}

function teclasPanel(e) {
    if (! abierto) return;
    if (e.key === 'ArrowDown') { e.preventDefault(); mover(1); }
    else if (e.key === 'ArrowUp') { e.preventDefault(); mover(-1); }
    else if (e.key === 'Enter') {
        e.preventDefault();
        const item = abierto.visibles[abierto.activo];
        if (item && ! item.deshabilitada) elegir(item);
    } else if (e.key === 'Escape') { e.preventDefault(); cerrar(true); }
    else if (e.key === 'Tab') { cerrar(); }
}

function elegir(item) {
    const { select } = abierto;
    const cambio = select.value !== item.valor || ! item.op.selected;
    item.op.selected = true;
    select.value = item.valor;
    cerrar(true);
    if (cambio) {
        select.dispatchEvent(new Event('input', { bubbles: true }));
        select.dispatchEvent(new Event('change', { bubbles: true }));
    }
}

function posicionar() {
    if (! abierto) return;
    const { select, panel } = abierto;
    const r = select.getBoundingClientRect();
    if (r.width === 0 && r.height === 0) { cerrar(); return; }

    const ancho = Math.max(r.width, 220);
    const abajo = window.innerHeight - r.bottom - 8;
    const arriba = r.top - 8;
    const alto = Math.min(ALTO_MAXIMO, panel.scrollHeight);
    const haciaArriba = abajo < Math.min(alto, 220) && arriba > abajo;

    panel.style.width = ancho + 'px';
    panel.style.left = Math.max(8, Math.min(r.left, window.innerWidth - ancho - 8)) + 'px';
    panel.style.maxHeight = Math.max(160, Math.min(ALTO_MAXIMO, haciaArriba ? arriba : abajo)) + 'px';
    if (haciaArriba) {
        panel.style.top = '';
        panel.style.bottom = (window.innerHeight - r.top + 4) + 'px';
        panel.classList.add('xu-sel-arriba');
    } else {
        panel.style.bottom = '';
        panel.style.top = (r.bottom + 4) + 'px';
        panel.classList.remove('xu-sel-arriba');
    }
}

function cerrar(devolverFoco = false) {
    if (! abierto) return;
    const { select, panel } = abierto;
    abierto = null;
    panel.remove();
    select.removeAttribute('aria-expanded');
    select.classList.remove('xu-sel-abierto');
    if (devolverFoco && document.contains(select)) select.focus({ preventScroll: true });
}

/* ───────── Intercepción de la apertura nativa ───────── */

// Escritorio: el select nativo se abre en mousedown
document.addEventListener('mousedown', (e) => {
    const select = e.target.closest?.('select');
    if (abierto && ! abierto.panel.contains(e.target) && select !== abierto.select) cerrar();
    if (! select || ! aplica(select) || e.button !== 0) return;
    e.preventDefault();
    if (abierto?.select === select) { cerrar(true); return; }
    select.focus({ preventScroll: true });
    abrir(select);
}, true);

// Táctil: se abre con un toque (no si el dedo se movió para hacer scroll)
let toque = null;
document.addEventListener('touchstart', (e) => {
    const select = e.target.closest?.('select');
    toque = select && aplica(select) ? { select, x: e.touches[0].clientX, y: e.touches[0].clientY } : null;
}, { capture: true, passive: true });
document.addEventListener('touchend', (e) => {
    if (! toque) return;
    const t = e.changedTouches[0];
    const movio = Math.abs(t.clientX - toque.x) > 10 || Math.abs(t.clientY - toque.y) > 10;
    const { select } = toque;
    toque = null;
    if (movio) return;
    e.preventDefault();
    if (abierto?.select === select) { cerrar(); return; }
    abrir(select);
}, { capture: true, passive: false });

// Teclado sobre el select: Enter / Espacio / flechas abren; una letra abre con el buscador escrito
document.addEventListener('keydown', (e) => {
    const select = e.target;
    if (! aplica(select) || abierto) return;
    if (['Enter', ' ', 'ArrowDown', 'ArrowUp'].includes(e.key) || (e.altKey && e.key === 'ArrowDown')) {
        e.preventDefault();
        abrir(select);
    } else if (e.key.length === 1 && ! e.ctrlKey && ! e.metaKey && ! e.altKey && select.options.length >= CON_BUSCADOR_DESDE) {
        e.preventDefault();
        abrir(select, e.key);
    }
}, true);

// Clic afuera, scroll de la página (no de la lista), cambio de tamaño o navegación: se cierra / reubica
document.addEventListener('click', (e) => {
    if (abierto && ! abierto.panel.contains(e.target) && e.target !== abierto.select) cerrar();
}, true);
window.addEventListener('resize', () => cerrar());
document.addEventListener('scroll', (e) => {
    if (abierto && ! abierto.panel.contains(e.target)) posicionar();
}, true);
document.addEventListener('livewire:navigating', () => cerrar());
