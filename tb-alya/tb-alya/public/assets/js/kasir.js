// Halaman Kasir: keranjang di browser, dikirim sekali saat "Simpan penjualan".
// Server tetap memvalidasi stok dan menghitung harga dari database.
(() => {
  const root = document.getElementById('kasir');
  if (!root) return;

  const STORAGE_KEY = 'tbalya_cart';
  const rp = (n) => 'Rp' + Math.round(n).toLocaleString('id-ID');
  const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

  const form = document.getElementById('kasir-form');
  const rowsEl = document.getElementById('cart-rows');

  // Data barang dibaca dari atribut data-* tombol (sudah di-escape server).
  const items = {};
  root.querySelectorAll('.item').forEach((btn) => {
    const d = btn.dataset;
    items[d.id] = { id: +d.id, nama: d.nama, satuan: d.satuan, harga: +d.harga, stok: +d.stok };
  });

  // Keranjang bertahan saat pindah halaman; dikosongkan setelah penjualan tersimpan.
  if (root.dataset.clearCart === '1') sessionStorage.removeItem(STORAGE_KEY);
  let cart = [];
  try { cart = JSON.parse(sessionStorage.getItem(STORAGE_KEY)) || []; } catch (_) { cart = []; }
  cart = cart.filter((c) => items[c.id]).map((c) => ({ id: c.id, jml: Math.min(c.jml, items[c.id].stok) })).filter((c) => c.jml > 0);

  function render() {
    sessionStorage.setItem(STORAGE_KEY, JSON.stringify(cart));
    document.getElementById('cart-empty').hidden = cart.length > 0;
    document.getElementById('cart-filled').hidden = cart.length === 0;

    let total = 0;
    rowsEl.innerHTML = cart.map((c, i) => {
      const b = items[c.id];
      total += c.jml * b.harga;
      return `<tr>
        <td>${esc(b.nama)}<br><small class="muted">${rp(b.harga)} / ${esc(b.satuan)}</small></td>
        <td><input class="input-qty" type="number" min="1" max="${b.stok}" value="${c.jml}" data-i="${i}" aria-label="Jumlah ${esc(b.nama)}"></td>
        <td class="text-right">${rp(c.jml * b.harga)}</td>
        <td><button type="button" class="btn btn--small" data-remove="${i}" aria-label="Hapus">x</button></td>
      </tr>`;
    }).join('');
    document.getElementById('cart-total').textContent = rp(total);
  }

  // Klik barang: tambah satu (tidak melebihi stok).
  root.querySelector('.items').addEventListener('click', (e) => {
    const btn = e.target.closest('.item');
    if (!btn) return;
    const id = +btn.dataset.id;
    const line = cart.find((c) => c.id === id);
    if (line) { if (line.jml < items[id].stok) line.jml++; } else cart.push({ id, jml: 1 });
    render();
  });

  rowsEl.addEventListener('change', (e) => {
    const input = e.target.closest('input[data-i]');
    if (!input) return;
    const line = cart[+input.dataset.i];
    line.jml = Math.min(items[line.id].stok, Math.max(1, parseInt(input.value, 10) || 1));
    render();
  });

  rowsEl.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-remove]');
    if (!btn) return;
    cart.splice(+btn.dataset.remove, 1);
    render();
  });

  // Pencarian barang (di browser, supaya keranjang tidak hilang).
  const q = document.getElementById('q');
  q.addEventListener('input', () => {
    const term = q.value.trim().toLowerCase();
    let shown = 0;
    root.querySelectorAll('.item').forEach((btn) => {
      const match = btn.dataset.cari.toLowerCase().includes(term);
      btn.hidden = !match;
      if (match) shown++;
    });
    document.getElementById('items-empty').hidden = shown > 0;
  });

  form.addEventListener('submit', (e) => {
    if (cart.length === 0) { e.preventDefault(); return; }
    document.getElementById('cart-json').value = JSON.stringify(cart);
  });

  render();
})();
