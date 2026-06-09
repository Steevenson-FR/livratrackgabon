document.addEventListener('DOMContentLoaded', () => {
  const pollContainer = document.querySelector('[data-poll-status]');

  if (!pollContainer) {
    return;
  }

  const endpoint = pollContainer.dataset.pollStatus;
  const statusBadge = document.getElementById('current-status');
  const timeline = document.getElementById('timeline');

  const renderTimeline = (items) => {
    timeline.innerHTML = items.map((item) => `
      <li>
        <span class="dot"></span>
        <div>
          <strong>${escapeHtml(item.statut_label)}</strong>
          <p>${escapeHtml(item.localisation)} - ${escapeHtml(item.date)}</p>
          ${item.commentaire ? `<small>${escapeHtml(item.commentaire)}</small>` : ''}
        </div>
      </li>
    `).join('');
  };

  const refreshStatus = async () => {
    try {
      const response = await fetch(endpoint, { headers: { Accept: 'application/json' } });
      if (!response.ok) {
        return;
      }

      const payload = await response.json();
      statusBadge.textContent = payload.statut_label;
      statusBadge.className = `badge ${payload.statut}`;
      renderTimeline(payload.etapes);
    } catch (error) {
      console.warn('Actualisation du suivi indisponible', error);
    }
  };

  refreshStatus();
  setInterval(refreshStatus, 5000);
});

function escapeHtml(value) {
  return String(value ?? '')
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#039;');
}
