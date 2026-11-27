// Halaman Pembelian: baris nota dikelola di browser, dikirim sekali saat disimpan.
(() => {
  const form = document.getElementById('pembelian-form');
  if (!form) return;

  const rp = (n) => 'Rp' + Math.round(n).toLocaleString('id-ID');
  const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

  const select = document.getElementById('pb');
  const jmlEl = document.getElementById('pj');
  const hargaEl = document.getElementById('ph');
  const errorEl = document.getElementById('pb-error');
  const rowsEl = document.getElementById('pb-rows');

  const nama = {};
  select.querySelectorAll('option').forEach((o) => { nama[o.value] = o.dataset.nama; });

  let rows = [];
  try { rows = JSON.parse(form.dataset.rows) || []; } catch (_) { rows = []; }

  function render() {
    document.getElementById('pb-empty').hidden = rows.length > 0;
    document.getElementById('pb-filled').hidden = rows.length === 0;

    let total = 0;
    rowsEl.innerHTML = rows.map((r, i) => {
      total += r.jml * r.harga;
      return `<tr>
        <td>${esc(nama[r.id] ?? '?')}</td>
        <td>${r.jml} x ${rp(r.harga)}</td>
        <td class="text-right">${rp(r.jml * r.harga)}</td>
        <td><button type="button" class="btn btn--small" data-remove="${i}" aria-label="Hapus">x</button></td>
      </tr>`;
    }).join('');
    document.getElementById('pb-total').textContent = rp(total);
  }

  function showError(text) {
    errorEl.textContent = text;
    errorEl.hidden = !text;
  }

  function addRow() {
    const jml = parseInt(jmlEl.value, 10);
    const harga = parseFloat(hargaEl.value);
    if (!jml || jml < 1 || Number.isNaN(harga) || harga < 0) {
      showError('Isi jumlah dan harga beli dengan benar.');
      return;
    }
    showError('');
    rows.push({ id: +select.value, jml, harga });
    jmlEl.value = '';
    hargaEl.value = '';
    render();
  }

  // Isi otomatis harga beli terakhir saat barang dipilih.
  select.addEventListener('change', () => { hargaEl.value = select.selectedOptions[0].dataset.harga; });

  document.getElementById('pb-add').addEventListener('click', addRow);
  [jmlEl, hargaEl].forEach((el) => el.addEventListener('keydown', (e) => {
    if (e.key === 'Enter') { e.preventDefault(); addRow(); }
  }));

  rowsEl.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-remove]');
    if (!btn) return;
    rows.splice(+btn.dataset.remove, 1);
    render();
  });

  form.addEventListener('submit', (e) => {
    if (rows.length === 0) { e.preventDefault(); showError('Belum ada barang pada nota ini.'); return; }
    document.getElementById('rows-json').value = JSON.stringify(rows);
  });

  render();
})();
