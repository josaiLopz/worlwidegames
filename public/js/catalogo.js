document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.modal').forEach(function(modal) {
    const mainImg = modal.querySelector('.img-zoom-main');
    const thumbs = modal.querySelectorAll('.thumb-item');
    if (mainImg && thumbs.length) {
      thumbs.forEach(function(thumb) {
        thumb.addEventListener('click', function() {
          const full = this.getAttribute('data-full') || this.src;
          mainImg.src = full;
          thumbs.forEach(t => t.classList.remove('active'));
          this.classList.add('active');
        });
      });
    }
  });
});
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.modal').forEach(function(modal) {
    const mainImg = modal.querySelector('.img-zoom-main');
    const thumbs  = Array.from(modal.querySelectorAll('.thumb-item'));
    const prevBtn = modal.querySelector('[data-prev]');
    const nextBtn = modal.querySelector('[data-next]');
    if (!mainImg || !thumbs.length) return;

    let idx = Math.max(0, thumbs.findIndex(t => t.classList.contains('active')));
    const setActive = (i)=>{
      idx = (i + thumbs.length) % thumbs.length;
      thumbs.forEach(t => t.classList.remove('active'));
      const t = thumbs[idx];
      t.classList.add('active');
      mainImg.src = t.getAttribute('data-full') || t.src;
    };

    thumbs.forEach((t,i)=> t.addEventListener('click', ()=> setActive(i)));
    prevBtn?.addEventListener('click', ()=> setActive(idx-1));
    nextBtn?.addEventListener('click', ()=> setActive(idx+1));
  });
});
