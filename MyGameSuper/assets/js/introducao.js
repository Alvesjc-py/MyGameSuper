// introducao.js - Carrega texto de introdução via Fetch API
// -----------------------------------------------
import { apiFetch, showToast } from './app.js';

async function carregarIntroducao() {
  const alvo = document.getElementById('introTexto');
  if (!alvo) return;
  try {
    const texto = await apiFetch('../assets/conteudo/intro.txt', { headers: { 'Accept': 'text/plain' } });
    // Exibe mantendo quebras de linha
    alvo.textContent = texto;
  } catch (e) {
    showToast('Falha ao carregar introdução.', 'error');
  }
}

window.addEventListener('DOMContentLoaded', carregarIntroducao);
