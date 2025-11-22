// app.js - Funções utilitárias e inicializações globais
// -----------------------------------------------
// Mantém helpers reaproveitáveis para fetch, mensagens e navegação mobile.

// Wrapper de fetch com tratamento padrão de erro e JSON.
export async function apiFetch(url, options = {}) {
  const defaultHeaders = { 'Accept': 'application/json' };
  if (options.body && !(options.body instanceof FormData)) {
    defaultHeaders['Content-Type'] = 'application/json';
  }
  const merged = { ...options, headers: { ...defaultHeaders, ...(options.headers || {}) } };
  try {
    const res = await fetch(url, merged);
    if (!res.ok) {
      const text = await res.text();
      throw new Error(`HTTP ${res.status} - ${text.substring(0,200)}`);
    }
    const contentType = res.headers.get('content-type') || '';
    if (contentType.includes('application/json')) return res.json();
    return res.text();
  } catch (err) {
    showToast(err.message, 'error');
    throw err;
  }
}

// Toast simples para feedback
export function showToast(message, type = 'info', timeout = 4000) {
  let wrapper = document.querySelector('.toast-wrapper');
  if (!wrapper) {
    wrapper = document.createElement('div');
    wrapper.className = 'toast-wrapper';
    document.body.appendChild(wrapper);
  }
  const el = document.createElement('div');
  el.className = 'toast ' + (type === 'error' ? 'error' : '');
  el.textContent = message;
  wrapper.appendChild(el);
  setTimeout(() => { el.remove(); if (!wrapper.children.length) wrapper.remove(); }, timeout);
}

// Menu mobile toggle
export function initNavToggle() {
  const toggle = document.querySelector('.nav-toggle');
  const navList = document.querySelector('nav ul');
  if (!toggle || !navList) return;
  toggle.addEventListener('click', () => navList.classList.toggle('open'));
}

// Utilitário para validar email
export function isValidEmail(email) {
  return /.+@.+\..+/.test(email);
}

// Execução comum ao carregar qualquer página
window.addEventListener('DOMContentLoaded', () => {
  initNavToggle();
});
