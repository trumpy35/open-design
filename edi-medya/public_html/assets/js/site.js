// Edi Medya — ön yüz. Şimdilik yalnızca grid kartlarına yumuşak görünme.
document.addEventListener('DOMContentLoaded', function () {
  if (!('IntersectionObserver' in window)) return;
  var io = new IntersectionObserver(function (girisler) {
    girisler.forEach(function (g) {
      if (g.isIntersecting) {
        g.target.style.opacity = '1';
        g.target.style.transform = 'none';
        io.unobserve(g.target);
      }
    });
  }, { rootMargin: '60px' });
  document.querySelectorAll('.kart').forEach(function (k, i) {
    k.style.opacity = '0';
    k.style.transform = 'translateY(14px)';
    k.style.transition = 'opacity .3s cubic-bezier(0.23,1,0.32,1) ' + (i % 4) * 40 + 'ms, transform .3s cubic-bezier(0.23,1,0.32,1) ' + (i % 4) * 40 + 'ms';
    io.observe(k);
  });
});
