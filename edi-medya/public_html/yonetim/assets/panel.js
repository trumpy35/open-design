// Panel: sürükle-bırak sıralama + AJAX kayıt.
// Her .p-siralanabilir liste bağımsız çalışır; data-tablo hangi tabloya
// yazılacağını, data-durum durum mesajı elemanının id'sini söyler.
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.p-siralanabilir').forEach(kurSiralama);

  function kurSiralama(liste) {
    var csrf = liste.dataset.csrf;
    var tablo = liste.dataset.tablo || 'unluler';
    var durum = document.getElementById(liste.dataset.durum || 'sira-durum');
    var suruklenen = null;

    liste.addEventListener('dragstart', function (ev) {
      var li = ev.target.closest('[draggable="true"]');
      if (!li || !liste.contains(li)) return;
      suruklenen = li;
      li.classList.add('p-surukleniyor');
      ev.dataTransfer.effectAllowed = 'move';
      ev.dataTransfer.setData('text/plain', li.dataset.id);
    });

    liste.addEventListener('dragover', function (ev) {
      if (!suruklenen) return;
      ev.preventDefault();
      ev.dataTransfer.dropEffect = 'move';
      var hedef = ev.target.closest('[draggable="true"]');
      if (!hedef || hedef === suruklenen || !liste.contains(hedef)) return;
      var kutu = hedef.getBoundingClientRect();
      var ustYarim = ev.clientY < kutu.top + kutu.height / 2;
      liste.insertBefore(suruklenen, ustYarim ? hedef : hedef.nextSibling);
    });

    liste.addEventListener('drop', function (ev) { ev.preventDefault(); });

    liste.addEventListener('dragend', function () {
      if (!suruklenen) return;
      suruklenen.classList.remove('p-surukleniyor');
      suruklenen = null;
      kaydet();
    });

    function kaydet() {
      var idler = Array.prototype.map.call(liste.querySelectorAll('[draggable="true"]'), function (li) {
        return parseInt(li.dataset.id, 10);
      });
      if (durum) { durum.textContent = 'Kaydediliyor…'; durum.classList.remove('hata'); }
      fetch('/yonetim/ajax/sirala.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF': csrf },
        body: JSON.stringify({ tablo: tablo, sira: idler })
      })
        .then(function (r) { return r.json(); })
        .then(function (veri) {
          if (!veri.ok) throw new Error(veri.hata || 'Bilinmeyen hata');
          if (durum) {
            durum.textContent = 'Sıra kaydedildi ✓';
            setTimeout(function () { durum.textContent = ''; }, 2500);
          }
        })
        .catch(function (e) {
          if (durum) {
            durum.textContent = 'Kaydedilemedi: ' + e.message + ' — sayfayı yenileyin.';
            durum.classList.add('hata');
          }
        });
    }
  }
});
