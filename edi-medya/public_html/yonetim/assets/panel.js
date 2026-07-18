// Panel: ünlü listesinde sürükle-bırak sıralama + AJAX kayıt.
document.addEventListener('DOMContentLoaded', function () {
  var liste = document.getElementById('unlu-liste');
  if (!liste) return;

  var csrf = liste.dataset.csrf;
  var durum = document.getElementById('sira-durum');
  var suruklenen = null;

  liste.addEventListener('dragstart', function (ev) {
    var li = ev.target.closest('.p-unlu');
    if (!li) return;
    suruklenen = li;
    li.classList.add('p-surukleniyor');
    ev.dataTransfer.effectAllowed = 'move';
    ev.dataTransfer.setData('text/plain', li.dataset.id);
  });

  liste.addEventListener('dragover', function (ev) {
    if (!suruklenen) return;
    ev.preventDefault();
    ev.dataTransfer.dropEffect = 'move';
    var hedef = ev.target.closest('.p-unlu');
    if (!hedef || hedef === suruklenen) return;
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
    var idler = Array.prototype.map.call(liste.querySelectorAll('.p-unlu'), function (li) {
      return parseInt(li.dataset.id, 10);
    });
    durum.textContent = 'Kaydediliyor…';
    durum.classList.remove('hata');
    fetch('/yonetim/ajax/sirala.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF': csrf },
      body: JSON.stringify({ sira: idler })
    })
      .then(function (r) { return r.json(); })
      .then(function (veri) {
        if (veri.ok) {
          durum.textContent = 'Sıra kaydedildi ✓';
          setTimeout(function () { durum.textContent = ''; }, 2500);
        } else {
          throw new Error(veri.hata || 'Bilinmeyen hata');
        }
      })
      .catch(function (e) {
        durum.textContent = 'Kaydedilemedi: ' + e.message + ' — sayfayı yenileyin.';
        durum.classList.add('hata');
      });
  }
});
