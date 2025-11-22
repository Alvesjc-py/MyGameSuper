// tierlist.js - Consome API de jogos e renderiza cards
// -----------------------------------------------
import { apiFetch, showToast } from './app.js';

async function carregarTierList() {
  const grid = document.getElementById('tierGrid');
  if (!grid) return;
  grid.innerHTML = '<p class="muted">Carregando jogos...</p>';
  try {
    const dados = await apiFetch('../backend/api_games.php');
    if (!Array.isArray(dados)) throw new Error('Formato inesperado');
    if (!dados.length) {
      grid.innerHTML = '<p class="muted">Nenhum jogo cadastrado ainda.</p>';
      return;
    }
    grid.classList.add('tierlist');
    // Mapeamento dos títulos para links da Wikipédia
    const wikiLinks = {
      'Super Mario World': 'https://en.wikipedia.org/wiki/Super_Mario_World',
      'The Legend of Zelda: A Link to the Past': 'https://en.wikipedia.org/wiki/The_Legend_of_Zelda%3A_A_Link_to_the_Past',
      'Donkey Kong Country': 'https://en.wikipedia.org/wiki/Donkey_Kong_Country',
      'Super Metroid': 'https://en.wikipedia.org/wiki/Super_Metroid',
      'Chrono Trigger': 'https://en.wikipedia.org/wiki/Chrono_Trigger',
      'Street Fighter II': 'https://en.wikipedia.org/wiki/Street_Fighter_II',
      'Final Fantasy VI': 'https://en.wikipedia.org/wiki/Final_Fantasy_VI',
      'Mega Man X': 'https://en.wikipedia.org/wiki/Mega_Man_X_%28video_game%29',
      'Super Mario Kart': 'https://en.wikipedia.org/wiki/Super_Mario_Kart',
      'Yoshi’s Island': 'https://en.wikipedia.org/wiki/Yoshi%27s_Island',
      'EarthBound': 'https://en.wikipedia.org/wiki/EarthBound',
      'Kirby Super Star': 'https://en.wikipedia.org/wiki/Kirby_Super_Star'
    };
    grid.innerHTML = dados.map(jogo => {
      const base = jogo.imagem || '';
      const src = base ? `../assets/upload/${base}` : placeholderDataURI();
      const titulo = escapeHtml(jogo.titulo);
      const wiki = wikiLinks[jogo.titulo] || null;
      return `<div class="card" tabindex="0" aria-label="${titulo}">
        <img src="${src}" alt="Capa do jogo ${titulo}" loading="lazy" onerror="this.onerror=null;this.src='${placeholderDataURI()}'" />
        <h3>${wiki ? `<a href="${wiki}" target="_blank" rel="noopener noreferrer">${titulo}</a>` : titulo}</h3>
        <p>${escapeHtml(jogo.descricao)}</p>
      </div>`;
    }).join('');
  } catch (e) {
    grid.innerHTML = '<p class="muted">Erro ao carregar lista.</p>';
    showToast('Falha ao listar jogos', 'error');
  }
}

// Sanitização simples para evitar inserção HTML
function escapeHtml(str = '') {
  return str.replace(/[&<>"]/g, c => ({ '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;' }[c]));
}

function placeholderDataURI() {
  // PNG transparente 1x1
  return 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/pXQAAAAASUVORK5CYII=';
}

window.addEventListener('DOMContentLoaded', carregarTierList);
