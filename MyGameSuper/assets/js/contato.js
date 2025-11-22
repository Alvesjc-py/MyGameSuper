// contato.js - Envia formulário de contato via Fetch API
// -----------------------------------------------
import { apiFetch, showToast, isValidEmail } from './app.js';

function initFormulario() {
  const form = document.getElementById('formContato');
  if (!form) return;
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = form.querySelector('button[type="submit"]');
    btn.disabled = true;

    // Coleta valores
    const nome = form.nome.value.trim();
    const email = form.email.value.trim();
    const telefone = form.telefone.value.trim();
    const mensagem = form.mensagem.value.trim();

    // Validações simples
    if (!nome || !email || !mensagem) {
      showToast('Preencha nome, email e mensagem.', 'error');
      btn.disabled = false;
      return;
    }
    if (!isValidEmail(email)) {
      showToast('Email inválido.', 'error');
      btn.disabled = false;
      return;
    }

    try {
      const payload = { nome, email, telefone, mensagem };
      const resp = await apiFetch('../backend/salvar_contato.php', {
        method: 'POST',
        body: JSON.stringify(payload)
      });

      if (resp && resp.sucesso) {
        showToast('Contato enviado com sucesso!');
        form.reset();
      } else {
        showToast(resp.mensagem || 'Erro ao enviar contato.', 'error');
      }
    } catch (err) {
      // apiFetch já mostra toast de erro
    } finally {
      btn.disabled = false;
    }
  });
}

window.addEventListener('DOMContentLoaded', initFormulario);
