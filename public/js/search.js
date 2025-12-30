

const debounce = (fn, delay=200) => {
  let t = null;
  return (...args) => { clearTimeout(t); t = setTimeout(() => fn(...args), delay); };
};

document.addEventListener('DOMContentLoaded', () => {
  initSuggest('include');
  initSuggest('exclude');
  document.getElementById('run-search')?.addEventListener('click', runSearch);
  document.getElementById('clear-search')?.addEventListener('click', clearSearch);

  document.addEventListener('click', (e) => {
    const chipClose = e.target.closest('.chip-close');
    if (chipClose) {
      chipClose.parentElement.remove();
    }
    const suggestItem = e.target.closest('.suggest-item');
    if (suggestItem) {
      const kind = suggestItem.dataset.kind; // include/exclude
      pushChip(kind, suggestItem.dataset.name);
      hideSuggest(kind);
    }
    const showBtn = e.target.closest('.show-recipe');
    if (showBtn) {
      
      return;
    }
  });
});

function initSuggest(kind) {
  const input = document.getElementById(`${kind}-input`);
  const list = document.getElementById(`${kind}-suggest`);
  if (!input || !list) return;

  const onInput = debounce(async () => {
    const q = input.value.trim();
    if (!q) { hideSuggest(kind); return; }
    const res = await fetch(`index.php?page=search&action=suggest&q=${encodeURIComponent(q)}`);
    const data = await res.json();
    if (!data.success || !data.items) { hideSuggest(kind); return; }
    renderSuggest(kind, data.items);
  }, 250);

  input.addEventListener('input', onInput);
  input.addEventListener('focus', onInput);
}

function renderSuggest(kind, items) {
  const list = document.getElementById(`${kind}-suggest`);
  if (!list) return;
  if (items.length === 0) { hideSuggest(kind); return; }
  list.innerHTML = items.map(it => `
    <div class="suggest-item" data-kind="${kind}" data-name="${escapeHtml(it.name)}">
      ${escapeHtml(it.name)}
    </div>
  `).join('');
  list.classList.remove('d-none');
}

function hideSuggest(kind) {
  const list = document.getElementById(`${kind}-suggest`);
  if (list) { list.classList.add('d-none'); list.innerHTML = ''; }
}

function pushChip(kind, name) {
  const chips = document.getElementById(`${kind}-chips`);
  if (!chips) return;
  
  const exists = Array.from(chips.querySelectorAll('.chip-label'))
    .some(el => el.textContent === name);
  if (exists) return;

  const chip = document.createElement('div');
  chip.className = 'chip';
  chip.innerHTML = `
    <span class="chip-label">${escapeHtml(name)}</span>
    <button class="chip-close" title="Retirer">×</button>
  `;
  chips.appendChild(chip);

  const input = document.getElementById(`${kind}-input`);
  if (input) { input.value = ''; hideSuggest(kind); }
}

function collectChips(kind) {
  const chips = document.getElementById(`${kind}-chips`);
  if (!chips) return [];
  return Array.from(chips.querySelectorAll('.chip-label'))
    .map(el => el.textContent.trim())
    .filter(Boolean);
}

async function runSearch() {
  const include = collectChips('include');
  const exclude = collectChips('exclude');
  const res = await fetch('index.php?page=search&action=run', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ include, exclude })
  });
  const data = await res.json();
  if (!data.success) return;
  renderResults(data.results || []);
}

function clearSearch() {
  ['include', 'exclude'].forEach(kind => {
    const chips = document.getElementById(`${kind}-chips`);
    const input = document.getElementById(`${kind}-input`);
    const suggest = document.getElementById(`${kind}-suggest`);
    chips && (chips.innerHTML = '');
    input && (input.value = '');
    suggest && (suggest.classList.add('d-none'), suggest.innerHTML = '');
  });
  renderResults([]);
}

function renderResults(items) {
  const grid = document.getElementById('results-grid');
  const count = document.getElementById('result-count');
  if (!grid || !count) return;

 if (items.length === 0) {
  count.textContent = 'Aucune recette trouvée.';
  grid.innerHTML = `
    <div class="results-empty">
      🍹 Essayez d’ajouter ou modifier les ingrédients recherchés.
    </div>
  `;
  return;
}

  count.textContent = `${items.length} résultat(s)`;

  grid.innerHTML = items.map(r => {
    const img = r.photo ? `${escapeHtml(BASE_URL)}photos/${escapeHtml(r.photo)}` : '';
    const shortPrep = (r.preparation || '').slice(0, 160) + (r.preparation && r.preparation.length > 160 ? '…' : '');
    const scorePct = Math.round((r.score || 0) * 100);
    return `
      <div class="recipe-card">
        <div class="recipe-image">
          ${img ? `<img src="${img}" alt="${escapeHtml(r.title)}">` : '🍹'}
        </div>
        <div class="recipe-content">
          <h4 class="recipe-title">${escapeHtml(r.title)}</h4>
          <div class="recipe-preparation">${escapeHtml(shortPrep)}</div>
          <div class="recipe-actions">
            <button class="btn btn-secondary btn-sm show-recipe" data-recipe-id="${r.recipe_id}">Voir la recette</button>
            <span class="score-badge" title="Score">${scorePct}%</span>
          </div>
        </div>
      </div>
    `;
  }).join('');
}

function escapeHtml(s) {
  return String(s).replace(/[&<>"']/g, c => ({
    '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'
  }[c]));
}

const BASE_URL = (typeof window.BASE_URL !== 'undefined') ? window.BASE_URL : (document.querySelector('base')?.href || '');
