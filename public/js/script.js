const DATA = window.MASIF_DATA;

/* Pengganti replaceChildren */
function setChildren(parent, node) {
  while (parent.firstChild) parent.removeChild(parent.firstChild);
  parent.appendChild(node);
}

if ("IntersectionObserver" in window) {
  document.documentElement.classList.add("js");
}

/* Pengaman agar konten tetap tampil */
setTimeout(() => {
  document.querySelectorAll(".reveal").forEach(n => n.classList.add("in"));
}, 2000);

/* Helper pembuat elemen */
const el = (tag, cls, text) => {
  const n = document.createElement(tag);
  if (cls) n.className = cls;
  if (text != null) n.textContent = text;
  return n;
};

const icon = (name) => {
  const i = el("i", "fas " + name);
  i.setAttribute("aria-hidden", "true");
  return i;
};

function renderEmpty(slot) {
  const box = el("div", "empty-content");
  box.append(
    icon(slot.dataset.emptyIcon),
    el("h3", null, slot.dataset.emptyTitle),
    el("p", null, slot.dataset.emptyText)
  );
  setChildren(slot, box);
}

function renderCards(slot, items, build, extraClass = "") {
  if (!slot) return;
  if (!items || !items.length) return renderEmpty(slot);

  const grid = el("div", "card-grid");

  items.forEach(it => {
    const c = build(it);
    c.classList.add("card", "reveal", "in");
    if (extraClass) c.classList.add(extraClass);
    grid.append(c);
  });

  setChildren(slot, grid);
}

function card(meta, title, desc, detail, extra) {
  const c = el("article");

  /* Foto (opsional), dipakai berita dari Instagram */
  if (extra && extra.foto) {
    const img = el("img", "card-foto");
    img.src = extra.foto;
    img.alt = title || "";
    img.loading = "lazy";
    c.append(img);
  }

  if (meta) c.append(el("div", "meta", meta));
  c.append(el("h3", null, title));

  if (desc) c.append(el("p", null, desc));

  if (detail) {
    const btn = el("button", "text-link card-more", "Lihat detail ");
    btn.type = "button";
    btn.append(icon("fa-arrow-right"));
    btn.addEventListener("click", () => {
      openDetail({
        meta,
        title,
        body: detail,
        foto: extra && extra.foto,
        link: extra && extra.link
      });
    });
    c.append(btn);
  }

  return c;
}

/* Detail konten */
function openDetail(d) {
  const dlg = document.getElementById("detailDialog");
  const body = document.getElementById("detailBody");

  if (!dlg || !body) return;

  const wrap = el("div");

  if (!d || !d.title) {
    wrap.append(
      el("h3", null, "Konten tidak ditemukan"),
      el("p", null, "Konten yang kamu cari tidak tersedia.")
    );
  } else {
    /* Foto di bagian atas popup (opsional) */
    if (d.foto) {
      const img = el("img", "detail-foto");
      img.src = d.foto;
      img.alt = d.title;
      wrap.append(img);
    }

    if (d.meta) wrap.append(el("div", "meta", d.meta));

    wrap.append(el("h3", null, d.title));

    (Array.isArray(d.body) ? d.body : [d.body]).forEach(t => {
      wrap.append(el("p", null, t));
    });

    /* Tombol ke postingan Instagram (hanya link instagram.com) */
    if (d.link && /^https?:\/\/(www\.)?instagram\.com\//i.test(d.link)) {
      const a = el("a", "btn btn-outline detail-link", "Lihat di Instagram ");
      a.href = d.link;
      a.target = "_blank";
      a.rel = "noopener noreferrer";
      a.append(icon("fa-arrow-up-right-from-square"));
      wrap.append(a);
    }
  }

  setChildren(body, wrap);

  if (dlg.showModal) {
    dlg.showModal();
  } else {
    dlg.setAttribute("open", "");
  }
}

/* Grafik prestasi berdasarkan jumlah prestasi per tahun */
function renderPrestasiChart(slot) {
  if (!slot) return;

  const tahun = ["2018", "2019", "2020", "2021", "2022", "2023"];
  const jumlah = [3, 2, 4, 3, 1, 3];

  const wrap = el("div", "prestasi-chart-wrap");
  const summary = el("p", "prestasi-chart-summary",
    "Grafik menunjukkan jumlah prestasi mahasiswa Sistem Informasi UNIPMA berdasarkan tahun."
  );

  const chartBox = el("div", "prestasi-chart-box");
  const canvas = el("canvas", "prestasi-chart-canvas");
  canvas.setAttribute("aria-label", "Grafik jumlah prestasi per tahun");
  chartBox.append(canvas);

  const detail = el("div", "prestasi-detail");
  const heading = el("h3", "prestasi-detail-heading", "Ringkasan Prestasi");
  const total = el("p", "prestasi-total", "Total prestasi: 16");
  const list = el("ul", "prestasi-list");

  tahun.forEach((t, i) => {
  const item = el("li", "prestasi-item");
  const tahunLabel = el("span", "prestasi-number", t);
  const jumlahLabel = el("span", "prestasi-count", jumlah[i] + " prestasi");
  item.append(tahunLabel, jumlahLabel);
  list.append(item);
});


  detail.append(heading, total, list);

  const source = el("p", "prestasi-chart-source");
  source.append(document.createTextNode("Sumber data: "));

  const link1 = el("a", null, "Prestasi Prodi SI UNIPMA halaman 1");
  link1.href = "https://si.unipma.ac.id/prestasi?page=1";
  link1.target = "_blank";
  link1.rel = "noopener";

  const link2 = el("a", null, "halaman 2");
  link2.href = "https://si.unipma.ac.id/prestasi?page=2";
  link2.target = "_blank";
  link2.rel = "noopener";

  source.append(link1, document.createTextNode(" dan "), link2);

  wrap.append(summary, chartBox, detail, source);
  setChildren(slot, wrap);

  /* Periksa apakah Chart.js sudah dimuat */
  if (typeof Chart === "undefined") {
    chartBox.append(
      el("p", null, "Grafik belum dapat ditampilkan. Periksa pemuatan Chart.js di home.blade.php.")
    );
    return;
  }

  new Chart(canvas, {
    type: "bar",
    data: {
      labels: tahun,
      datasets: [{
        label: "Jumlah Prestasi",
        data: jumlah,
        borderWidth: 1,
        borderRadius: 6
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          display: true
        },
        tooltip: {
          callbacks: {
            label: context => context.raw + " prestasi"
          }
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            stepSize: 1
          },
          title: {
            display: true,
            text: "Jumlah Prestasi"
          }
        },
        x: {
          title: {
            display: true,
            text: "Tahun"
          }
        }
      },
      onClick: (event, elements) => {
        if (!elements.length) return;

        const index = elements[0].index;
        heading.textContent = "Prestasi Tahun " + tahun[index];
        total.textContent = "Jumlah prestasi: " + jumlah[index];
      }
    }
  });
}

/* Menampilkan seluruh konten halaman */
function renderAll() {
  const $ = id => document.getElementById(id);

  /* Struktur organisasi */
  renderCards($("strukturList"), DATA.struktur, p => {
    const c = el("article");
    const av = el("div", "avatar");

    av.append(icon("fa-user"));

    c.append(
      av,
      el("h3", null, p.nama),
      el("p", null, [p.jabatan, p.divisi].filter(Boolean).join(" • "))
    );

    return c;
  }, "person");

  /* Program kerja yang sudah terlaksana dan boleh dipublikasikan */
  const prokerPublik = (DATA.proker || []).filter(
    p => p.status === "Terlaksana" && p.publik === true
  );

  renderCards($("prokerList"), prokerPublik, p => {
    const c = card(
      [p.tanggal, p.divisi].filter(Boolean).join(" • "),
      p.nama,
      p.deskripsi,
      p.deskripsi
    );

    const b = el("span", "badge");
    b.append(icon("fa-circle-check"), document.createTextNode(" Terlaksana"));
    c.prepend(b);

    return c;
  });

  /* Berita */
  renderCards(
    $("panel-berita"),
    DATA.berita,
    b => card(
      b.tanggal,
      b.judul,
      b.ringkasan,
      b.isi || b.ringkasan,
      { foto: b.foto, link: b.link }
    )
  );

  /* Galeri: kotak gambar, klik langsung membuka postingan Instagram */
  renderCards(
    $("panel-galeri"),
    DATA.galeri,
    g => {
      const a = el("a", "galeri-link");
      const aman = /^https?:\/\/(www\.)?instagram\.com\//i.test(g.link || "");

      if (aman) {
        a.href = g.link;
        a.target = "_blank";
        a.rel = "noopener noreferrer";
      }

      a.setAttribute("aria-label", g.judul + " (buka di Instagram)");

      const img = el("img");
      img.src = g.foto;
      img.alt = g.judul;
      img.loading = "lazy";

      a.append(img, el("span", "galeri-cap", g.judul));
      return a;
    },
    "galeri-tile"
  );

  /* Grafik prestasi */
  renderPrestasiChart($("panel-prestasi"));

  /* Informasi rekrutmen */
  const r = DATA.rekrutmen;
  const slot = $("rekrutmenInfo");

  if (!r) {
    renderEmpty(slot);
  } else {
    const box = el("div", "recruit");
    const open = r.dibuka === true;

    const st = el("span", "badge " + (open ? "" : "badge-off"));
    st.append(
      icon(open ? "fa-circle-check" : "fa-clock"),
      document.createTextNode(
        open ? " Pendaftaran dibuka" : " Pendaftaran belum dibuka"
      )
    );

    box.append(st);

    if (!open && r.periodeBerikutnya) {
      box.append(
        el("p", "recruit-next", "Periode berikutnya: " + r.periodeBerikutnya)
      );
    }

    const grid = el("div", "recruit-grid");

    [
      ["fa-list-check", "Persyaratan", r.persyaratan],
      ["fa-calendar-days", "Jadwal", r.jadwal],
      ["fa-route", "Tata Cara", r.tataCara]
    ].forEach(([ic, t, items]) => {
      const col = el("div", "card");
      const h = el("h3");

      h.append(icon(ic), document.createTextNode(" " + t));
      col.append(h);

      const ul = el("ul", "recruit-list");

      (items || []).forEach(x => {
        ul.append(el("li", null, x));
      });

      col.append(ul);
      grid.append(col);
    });

    box.append(grid);

    if (r.link) {
      const l = el("a", "btn btn-dark", "Buka Info Pendaftaran ");
      l.href = r.link;
      l.target = "_blank";
      l.rel = "noopener";
      l.append(icon("fa-arrow-up-right-from-square"));
      box.append(l);
    }

    setChildren(slot, box);
  }
}

/* Inisialisasi halaman setelah HTML selesai dimuat */
document.addEventListener("DOMContentLoaded", () => {
  try {
    renderAll();
  } catch (e) {
    console.error("Terjadi kesalahan saat menampilkan konten:", e);
  }

  const year = document.getElementById("year");
  if (year) year.textContent = new Date().getFullYear();

  /* Header bayangan saat scroll */
  const header = document.getElementById("header");

  if (header) {
    const onScroll = () => {
      header.classList.toggle("scrolled", window.scrollY > 10);
    };

    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
  }

  /* Menu mobile */
  const toggle = document.getElementById("menuToggle");
  const nav = document.getElementById("navLinks");

  if (toggle && nav) {
    const icn = toggle.querySelector("i");

    const setMenu = open => {
      nav.classList.toggle("show", open);

      if (icn) {
        icn.classList.toggle("fa-bars", !open);
        icn.classList.toggle("fa-xmark", open);
      }

      toggle.setAttribute("aria-expanded", String(open));
      toggle.setAttribute("aria-label", open ? "Tutup menu" : "Buka menu");
    };

    toggle.addEventListener("click", () => {
      setMenu(!nav.classList.contains("show"));
    });

    nav.querySelectorAll("a").forEach(a => {
      a.addEventListener("click", () => setMenu(false));
    });

    document.addEventListener("keydown", e => {
      if (e.key === "Escape") setMenu(false);
    });

    /* Menu aktif sesuai section */
    const links = [...nav.querySelectorAll("a[href^='#']")].filter(
      a => !a.classList.contains("btn-login")
    );

    if ("IntersectionObserver" in window) {
      const spy = new IntersectionObserver(entries => {
        entries.forEach(en => {
          if (en.isIntersecting) {
            links.forEach(a => {
              const on = a.getAttribute("href") === "#" + en.target.id;
              a.classList.toggle("active", on);

              if (on) {
                a.setAttribute("aria-current", "true");
              } else {
                a.removeAttribute("aria-current");
              }
            });
          }
        });
      }, { rootMargin: "-45% 0px -50% 0px" });

      links.forEach(a => {
        const s = document.querySelector(a.getAttribute("href"));
        if (s) spy.observe(s);
      });
    }
  }

  /* Animasi muncul */
  if ("IntersectionObserver" in window) {
    const rv = new IntersectionObserver((es, o) => {
      es.forEach(e => {
        if (e.isIntersecting) {
          e.target.classList.add("in");
          o.unobserve(e.target);
        }
      });
    }, { threshold: 0.12 });

    document.querySelectorAll(".reveal:not(.in)").forEach(n => {
      rv.observe(n);
    });
  }

  /* Tabs Publikasi */
  const tabs = [...document.querySelectorAll(".tab")];

  const select = t => {
    tabs.forEach(x => {
      const on = x === t;

      x.setAttribute("aria-selected", on);
      x.tabIndex = on ? 0 : -1;

      const panel = document.getElementById(x.getAttribute("aria-controls"));
      if (panel) panel.hidden = !on;
    });
  };

  tabs.forEach((t, i) => {
    t.addEventListener("click", () => select(t));

    t.addEventListener("keydown", e => {
      if (e.key !== "ArrowRight" && e.key !== "ArrowLeft") return;

      const n = tabs[
        (i + (e.key === "ArrowRight" ? 1 : -1) + tabs.length) % tabs.length
      ];

      select(n);
      n.focus();
    });
  });
});