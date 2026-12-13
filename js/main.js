/**
 * SamDU SI va RT davomat — JavaScript interaktivlik (10-talab) va AJAX (11-talab).
 */
(() => {
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const root = document.querySelector('meta[name="root"]')?.content || '';
  const $ = (s, ctx = document) => ctx.querySelector(s);
  const $$ = (s, ctx = document) => Array.from(ctx.querySelectorAll(s));

  function toast(xabar, tur = 'ok') {
    const q = $('#toastlar');
    if (!q) return;
    const el = document.createElement('div');
    el.className = `toast toast-${tur}`;
    el.textContent = xabar;
    q.appendChild(el);
    setTimeout(() => el.remove(), 3800);
  }

  async function api(url, metod = 'GET', data = null) {
    const opts = { method: metod, headers: { 'X-CSRF-Token': csrf } };
    if (data && metod !== 'GET') {
      const fd = new FormData();
      Object.entries(data).forEach(([k, v]) => fd.append(k, v));
      fd.append('csrf', csrf);
      opts.body = fd;
    }
    const r = await fetch(root + url, opts);
    return r.json();
  }

  /* JS #1: Tungi / kunduzgi rejim (localStorage) */
  const mavzu = $('#mavzuTugma');
  if (mavzu) {
    const upd = () => (mavzu.textContent = document.documentElement.classList.contains('tungi') ? '☀️' : '🌙');
    upd();
    mavzu.addEventListener('click', () => {
      const t = document.documentElement.classList.toggle('tungi');
      localStorage.setItem('samdu_mavzu', t ? 'tungi' : 'kunduzgi');
      upd();
    });
  }

  /* JS #2: Burger menyu, flash yopish, tepaga qaytish */
  const burger = $('#burger');
  const menyu = $('#asosiyMenyu');
  burger?.addEventListener('click', () => {
    const o = menyu.classList.toggle('ochiq');
    burger.setAttribute('aria-expanded', String(o));
  });
  $$('.flash-yop').forEach((b) => b.addEventListener('click', () => b.parentElement.remove()));
  const tepaga = $('#tepagaTugma');
  if (tepaga) {
    window.addEventListener('scroll', () => tepaga.classList.toggle('korinadi', window.scrollY > 250), { passive: true });
    tepaga.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }

  /* JS #3: Media Lightbox */
  const lb = $('#lightbox');
  const rasmlar = $$('.lightbox-rasm');
  if (lb && rasmlar.length) {
    let idx = 0;
    const korsat = (i) => {
      idx = (i + rasmlar.length) % rasmlar.length;
      $('#lbRasm').src = rasmlar[idx].src;
      $('#lbIzoh').textContent = `${rasmlar[idx].alt} (${idx + 1} / ${rasmlar.length})`;
      lb.hidden = false;
    };
    rasmlar.forEach((r, i) => r.addEventListener('click', () => korsat(i)));
    $('.lb-yop', lb)?.addEventListener('click', () => (lb.hidden = true));
    $('.lb-oldingi', lb)?.addEventListener('click', () => korsat(idx - 1));
    $('.lb-keyingi', lb)?.addEventListener('click', () => korsat(idx + 1));
    lb.addEventListener('click', (e) => { if (e.target === lb) lb.hidden = true; });
    document.addEventListener('keydown', (e) => {
      if (lb.hidden) return;
      if (e.key === 'Escape') lb.hidden = true;
      if (e.key === 'ArrowLeft') korsat(idx - 1);
      if (e.key === 'ArrowRight') korsat(idx + 1);
    });
  }

  /* JS #4: Guruhlar jadvalini ustun bo'yicha saralash */
  const gJadval = $('#guruhJadval');
  if (gJadval) {
    const tbody = $('tbody', gJadval);
    $$('th[data-tur]', gJadval).forEach((th, ustun) => {
      let osh = true;
      th.addEventListener('click', () => {
        $$('th[data-tur]', gJadval).forEach((h) => h.classList.remove('asc', 'desc'));
        th.classList.add(osh ? 'asc' : 'desc');
        const sonmi = th.dataset.tur === 'son';
        $$('tr', tbody)
          .sort((a, b) => {
            const A = a.children[ustun].dataset.qiymat ?? a.children[ustun].textContent.trim();
            const B = b.children[ustun].dataset.qiymat ?? b.children[ustun].textContent.trim();
            return (sonmi ? Number(A) - Number(B) : A.localeCompare(B, 'uz')) * (osh ? 1 : -1);
          })
          .forEach((tr) => tbody.appendChild(tr));
        osh = !osh;
      });
    });
  }

  /* JS #5: Real-vaqt validatsiya, parol kuchi, parolni ko'rsatish, belgilar hisoblagichi */
  function tekshir(el) {
    const q = el.dataset.qoida;
    const v = el.value.trim();
    let ok = true;
    if (q === 'ism') ok = v.length >= 3 && /^[\p{L}\s'`ʻʼ.\-]+$/u.test(v);
    else if (q === 'email') ok = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v);
    else if (q === 'parol') ok = v.length >= 8 && /[A-Za-z]/.test(v) && /\d/.test(v);
    else if (q === 'parol2') ok = v !== '' && v === $('#parol')?.value;
    else if (q === 'majburiy') ok = v !== '';
    el.classList.toggle('togri-maydon', ok);
    el.classList.toggle('xato-maydon', !ok);
  }
  $$('[data-qoida]').forEach((el) => el.addEventListener('blur', () => tekshir(el)));
  $$('.parol-korsat').forEach((btn) => {
    btn.addEventListener('click', () => {
      const i = $('#' + btn.dataset.maqsad);
      if (!i) return;
      i.type = i.type === 'password' ? 'text' : 'password';
      btn.textContent = i.type === 'password' ? '👁' : '🙈';
    });
  });
  const parol = $('#parol');
  if (parol && $('#kuchChiziq')) {
    parol.addEventListener('input', () => {
      const v = parol.value;
      let b = 0;
      if (v.length >= 8) b++;
      if (/[a-z]/.test(v) && /[A-Z]/.test(v)) b++;
      if (/\d/.test(v)) b++;
      if (/[^A-Za-z0-9]/.test(v)) b++;
      const h = [
        ['0%', '#e2e8f0', 'Kamida 8 belgi, harf va raqam'],
        ['25%', '#dc2626', 'Juda zaif'],
        ['50%', '#f59e0b', "O'rtacha"],
        ['75%', '#0f2557', 'Yaxshi'],
        ['100%', '#16a34a', 'Kuchli parol'],
      ][b];
      $('#kuchChiziq').style.width = h[0];
      $('#kuchChiziq').style.background = h[1];
      $('#kuchMatn').textContent = h[2];
    });
  }
  $$('[data-hisoblagich]').forEach((ta) => {
    const el = $('#' + ta.dataset.hisoblagich);
    const max = ta.getAttribute('maxlength') || 500;
    const u = () => { if (el) el.textContent = `${ta.value.length} / ${max}`; };
    u();
    ta.addEventListener('input', u);
  });
  $$('form[data-tasdiq]').forEach((f) => {
    f.addEventListener('submit', (e) => { if (!confirm(f.dataset.tasdiq)) e.preventDefault(); });
  });

  /* JS #6: Statistika sanagich animatsiyasi */
  const san = $$('.sanagich');
  if (san.length && 'IntersectionObserver' in window) {
    const io = new IntersectionObserver((ents) => {
      ents.forEach((en) => {
        if (!en.isIntersecting) return;
        const el = en.target;
        const m = Number(el.dataset.son || 0);
        let c = 0;
        const t = setInterval(() => {
          c = Math.min(m, c + Math.max(1, Math.ceil(m / 20)));
          el.textContent = c;
          if (c >= m) clearInterval(t);
        }, 25);
        io.unobserve(el);
      });
    }, { threshold: 0.2 });
    san.forEach((el) => io.observe(el));
  }

  /* AJAX #1: Davomat jadvalini jonli filtrlash (api/davomat.php) */
  const dFiltr = $('#davomatFiltr');
  if (dFiltr) {
    const gSel = $('#davomatGuruh');
    const qInp = $('#davomatQidiruv');
    let timer;
    const yukla = async () => {
      const p = new URLSearchParams({ guruh: gSel.value, q: qInp.value.trim() });
      const res = await api('api/davomat.php?' + p.toString());
      if (res.ok) {
        $('#davomatTbody').innerHTML = res.html || '<tr><td colspan="9">Ma\'lumot topilmadi.</td></tr>';
        $('#davomatSoni').innerHTML = `Jami: <b>${res.soni}</b> nafar talaba`;
      }
    };
    gSel.addEventListener('change', yukla);
    qInp.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(yukla, 250); });
    dFiltr.addEventListener('submit', (e) => { e.preventDefault(); yukla(); });
  }

  /* AJAX #2: Admin davomat katakchasini bosib o'zgartirish (api/davomat_belgila.php) */
  $$('.katak-btn').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const res = await api('api/davomat_belgila.php', 'POST', { id: btn.dataset.id, kun: btn.dataset.kun });
      if (res.ok) {
        btn.textContent = res.belgi;
        btn.className = 'katak-btn k-' + (res.qiymat === '+' ? 'ha' : (res.qiymat === 's' ? 's' : 'yoq'));
        const f = btn.closest('tr')?.querySelector('.foiz-katak span');
        if (f) {
          f.textContent = res.foiz + '%';
          f.className = 'foiz ' + (res.foiz >= 80 ? 'yashil' : (res.foiz >= 60 ? 'sariq' : 'qizil'));
        }
        toast(res.xabar, 'ok');
      } else toast(res.xabar || 'Xatolik', 'xato');
    });
  });

  /* AJAX #3: Pochta bandligini tekshirish (api/email_tekshir.php) */
  const bEmail = $('input[data-band-tekshir]');
  if (bEmail && $('#emailHolat')) {
    let t;
    const check = async () => {
      const v = bEmail.value.trim();
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) { $('#emailHolat').textContent = ''; return; }
      const res = await api('api/email_tekshir.php?email=' + encodeURIComponent(v));
      $('#emailHolat').textContent = res.xabar || '';
      $('#emailHolat').className = 'email-holat ' + (res.band ? 'band' : 'bosh-ok');
    };
    bEmail.addEventListener('input', () => { clearTimeout(t); t = setTimeout(check, 300); });
    bEmail.addEventListener('blur', check);
  }

  /* AJAX #4: Dekanatga murojaat yuborish (api/aloqa.php) */
  const aForma = $('#aloqaForma');
  if (aForma) {
    aForma.addEventListener('submit', async (e) => {
      e.preventDefault();
      const res = await api('api/aloqa.php', 'POST', {
        ism: $('#a1').value, email: $('#a2').value, mavzu: $('#a3').value, xabar: $('#a4').value,
      });
      const n = $('#aloqaNatija');
      n.textContent = res.xabar || '';
      n.style.color = res.ok ? '#15803d' : '#dc2626';
      if (res.ok) {
        $('#a3').value = '';
        $('#a4').value = '';
        toast(res.xabar, 'ok');
      }
    });
  }

  /* AJAX #5: Guruhlarni kurs va qidiruv bo'yicha filtrlash (api/guruhlar.php) */
  const gQ = $('#guruhQidiruv');
  const gK = $('#guruhKurs');
  if (gQ && gK) {
    let t;
    const loadG = async () => {
      const p = new URLSearchParams({ q: gQ.value.trim(), kurs: gK.value });
      const res = await api('api/guruhlar.php?' + p.toString());
      if (res.ok) {
        $('#guruhTbody').innerHTML = res.html || '<tr><td colspan="6">Guruh topilmadi.</td></tr>';
        $('#guruhSoni').innerHTML = `Topildi: <b>${res.soni}</b> ta guruh`;
      }
    };
    gQ.addEventListener('input', () => { clearTimeout(t); t = setTimeout(loadG, 250); });
    gK.addEventListener('change', loadG);
  }

  /* AJAX #6: Admin holat o'zgartirish, o'chirish va jonli statistika (api/admin.php) */
  $$('.ariza-holat').forEach((sel) => {
    sel.addEventListener('change', async () => {
      const res = await api('api/admin.php', 'POST', { amal: 'ariza_holat', id: sel.dataset.id, holat: sel.value });
      toast(res.xabar || 'Yangilandi', res.ok ? 'ok' : 'xato');
    });
  });
  $$('.ochir-tugma').forEach((btn) => {
    btn.addEventListener('click', async () => {
      if (!confirm(`"${btn.dataset.nomi}" ni o'chirmoqchimisiz?`)) return;
      const res = await api('api/admin.php', 'POST', { amal: btn.dataset.amal, id: btn.dataset.id });
      if (res.ok) {
        btn.closest('tr')?.remove();
        toast(res.xabar, 'ok');
      } else toast(res.xabar || 'Xatolik', 'xato');
    });
  });
  const statK = $('#statKartalar');
  if (statK) {
    setInterval(async () => {
      try {
        const res = await api('api/admin.php?amal=statistika');
        if (!res.ok) return;
        Object.entries(res.stat).forEach(([k, v]) => {
          const el = $(`[data-stat="${k}"]`, statK);
          if (el) el.textContent = v;
        });
        if ($('#statVaqt')) $('#statVaqt').textContent = `● yangilandi: ${res.vaqt}`;
      } catch {}
    }, 15000);
  }
})();
