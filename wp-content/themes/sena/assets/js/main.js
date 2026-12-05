(() => {
  'use strict';
  const config = JSON.parse(document.getElementById('sena-config').textContent);
  const $ = (selector, root = document) => root.querySelector(selector);
  const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
  const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
  const film = $('.materials-film video');
  const filmPlay = $('.film-play');
  if (film && filmPlay) {
    filmPlay.hidden = false;
    film.controls = false;
    filmPlay.addEventListener('click', async () => {
      film.controls = true;
      try { await film.play(); } catch { filmPlay.hidden = false; }
    });
    film.addEventListener('play', () => { filmPlay.hidden = true; });
    film.addEventListener('pause', () => { filmPlay.hidden = false; });
    film.addEventListener('ended', () => { filmPlay.hidden = false; });
  }
  const products = JSON.parse(document.getElementById('sena-catalog').textContent);
  const aliases = {};
  const productId = id => aliases[id] || id;
  // Remove the retired wishlist data from returning visitors' browsers.
  try { localStorage.removeItem('sena-saved'); } catch { /* Storage may be unavailable. */ }
  function safeUrl(value) {
    if (!value) return '';
    try { const url = new URL(value, location.href); return ['http:', 'https:'].includes(url.protocol) ? url.href : ''; } catch { return ''; }
  }
  function visit(value) { const url = safeUrl(value); if (!url) return false; location.assign(url); return true; }
  const dialog = $('#site-dialog');
  const content = $('#dialog-content');
  let toastTimer;
  function toast(message) { clearTimeout(toastTimer); $('#toast').textContent = message; $('#toast').hidden = false; toastTimer = setTimeout(() => { $('#toast').hidden = true; }, 3200); }
  function showDialog(markup) {
    content.innerHTML = markup;
    if (!dialog.open) dialog.showModal();
    document.body.classList.add('modal-open');
  }
  $('.dialog-close').addEventListener('click', () => dialog.close());
  dialog.addEventListener('close', () => document.body.classList.remove('modal-open'));
  dialog.addEventListener('click', event => {
    if (event.target !== dialog) return;
    const r = dialog.getBoundingClientRect();
    if (event.clientX < r.left || event.clientX > r.right || event.clientY < r.top || event.clientY > r.bottom) dialog.close();
  });
  function showProduct(id) {
    const product = products[productId(id)];
    if (product && !product.comingSoon) visit(product.url);
  }
  function resultMarkup(ids) {
    const holder=document.createElement('div');
    ids.forEach(id=>{const p=products[id],button=document.createElement('button');button.className='result-row'+(p.comingSoon?' is-coming-soon':'');button.disabled=!!p.comingSoon;if(!p.comingSoon)button.dataset.detail=id;const img=document.createElement('img');img.src=p.image;img.alt='';img.width=60;img.height=80;const span=document.createElement('span');span.textContent=p.name;const small=document.createElement('small');small.textContent=p.comingSoon?'Coming Soon':p.color;span.append(small);button.append(img,span);holder.append(button);});return holder.innerHTML;
  }
  const info = config.panels || {};
  function openPanel(type) {
    if (visit(config.urls?.[type])) return;
    if (type === 'search') {
      showDialog(`<h2 id="dialog-title">Find your SENA</h2><label class="sr-only" for="watch-search">Search watches by name or color</label><input class="search-input" id="watch-search" type="search" placeholder="Try chronograph, burgundy, or green" autocomplete="off"><p class="sr-only" id="search-status" role="status"></p><div id="search-results">${resultMarkup(Object.keys(products))}</div>`);
      $('#watch-search').addEventListener('input', event => {
        const query = event.target.value.trim().toLowerCase();
        const ids = Object.keys(products).filter(id => (`sena ${products[id].name} ${products[id].edition || ''} ${products[id].movement || ''} ${products[id].color || ''} ${id}`).toLowerCase().includes(query));
        $('#search-results').innerHTML = ids.length ? resultMarkup(ids) : '<p class="dialog-copy">No watches found. Try a different name or color.</p>';
        $('#search-status').textContent = `${ids.length} watches found`;
      });
      $('#watch-search').focus(); return;
    }
    const [title, ...paragraphs] = info[type] || ['SENA Watches'];
    showDialog('<h2 id="dialog-title"></h2><div class="dialog-copy"></div>'); $('#dialog-title').textContent=title;paragraphs.forEach(text=>{const p=document.createElement('p');p.textContent=text;$('.dialog-copy').append(p);});
  }
  document.addEventListener('click', event => {
    const button = event.target.closest('button'); if (!button) return;
    if (button.dataset.open) openPanel(button.dataset.open);
    if (button.dataset.detail) showProduct(button.dataset.detail);
    if (button.hasAttribute('data-browse')) { dialog.close(); visit(config.collectionUrl); }
    if (button.dataset.purchase) visit(config.purchaseUrls?.[button.dataset.purchase] || config.storeUrl);
    if (button.dataset.social && !visit(config.social?.[button.dataset.social])) toast('Our social profiles will be available soon.');
  });
  $$('[data-filter]').forEach(button => button.addEventListener('click', () => {
    $$('[data-filter]').forEach(item => item.setAttribute('aria-pressed', String(item === button)));
    let count = 0;
    $$('.catalog-card').forEach(card => {card.hidden = button.dataset.filter !== 'all' && card.dataset.family !== button.dataset.filter; if (!card.hidden) count++;});
    $('.catalog-count').textContent = count + ' timepieces';
  }));
  const menus = [[$('.collection-toggle'), $('#collection-links')], [$('.mobile-menu-button'), $('#mobile-navigation')]].filter(([button,panel])=>button&&panel);
  function closeMenus() { menus.forEach(([button,panel]) => { button.setAttribute('aria-expanded','false'); panel.hidden = true; }); $$('#mobile-navigation details[open]').forEach(detail => { detail.open = false; }); }
  menus.forEach(([button,panel]) => button.addEventListener('click', () => { const opening = panel.hidden; closeMenus(); panel.hidden = !opening; button.setAttribute('aria-expanded',String(opening)); }));
  document.addEventListener('click', event => { if (!event.target.closest('.collection-menu, .mobile-menu-button, #mobile-navigation')) closeMenus(); if (event.target.closest('#mobile-navigation a, #collection-links a')) closeMenus(); });
  document.addEventListener('keydown', event => { if (event.key === 'Escape') { if(dialog.open){event.preventDefault();dialog.close();} const active = menus.find(([,panel]) => !panel.hidden); closeMenus(); if(active) active[0].focus(); } });
  const track = $('#product-track');
  if (track && track.firstElementChild) {
    let pageStops = [];
    function setupProductPages() {
      const first = track.firstElementChild;
      const step = first.getBoundingClientRect().width + parseFloat(getComputedStyle(track).gap);
      const visible = Math.max(1,Math.floor((track.clientWidth + parseFloat(getComputedStyle(track).gap)) / step));
      const max = Math.max(0,track.scrollWidth-track.clientWidth);
      $('.product-controls').hidden = max <= 2;
      pageStops = [0];
      for (let offset = visible*step; offset < max - 2; offset += visible*step) pageStops.push(offset);
      if (max > 2) pageStops.push(max);
      $('.product-dots').innerHTML = pageStops.map((_,i) => `<button aria-label="Collection page ${i+1}" data-product-page="${i}"></button>`).join('');
      syncProductPages();
    }
    function currentPage() { return pageStops.reduce((best,offset,i) => Math.abs(offset-track.scrollLeft) < Math.abs(pageStops[best]-track.scrollLeft) ? i : best,0); }
    function syncProductPages() { const active=currentPage(); $$('[data-product-page]').forEach((b,i) => b.setAttribute('aria-current',String(i===active))); $('[data-products-prev]').disabled=track.scrollLeft<2; $('[data-products-next]').disabled=track.scrollLeft>=track.scrollWidth-track.clientWidth-2; }
    function moveProducts(page) { track.scrollTo({left:pageStops[Math.max(0,Math.min(pageStops.length-1,page))],behavior:reducedMotion.matches?'instant':'smooth'}); }
    $('[data-products-prev]').addEventListener('click',()=>moveProducts(currentPage()-1));
    $('[data-products-next]').addEventListener('click',()=>moveProducts(currentPage()+1));
    $('.product-dots').addEventListener('click',event=>{const button=event.target.closest('[data-product-page]');if(button)moveProducts(Number(button.dataset.productPage));});
    track.addEventListener('scroll',syncProductPages,{passive:true});
    track.addEventListener('keydown',event=>{if(event.target!==track)return;if(['ArrowRight','ArrowLeft'].includes(event.key)){event.preventDefault();moveProducts(currentPage()+(event.key==='ArrowRight'?1:-1));}});
    new ResizeObserver(setupProductPages).observe(track);
    setupProductPages();

  }

  const collection = $('#collection');
  if (collection && (config.rotationProducts || []).length) {
    const colors = config.rotationProducts || [];
    // Give every watch three full seconds after its 300ms entrance transition.
    const rotationDelay = 3300;
    let colorIndex=0, timer, paused=reducedMotion.matches, inView=false;
    const rotationToggle=$('.rotation-toggle');
    function syncRotationButton(){rotationToggle.textContent=paused?'Play':'Pause';rotationToggle.setAttribute('aria-label',`${paused?'Play':'Pause'} watch rotation`);}
    function scheduleRotation(){clearTimeout(timer);if(paused||!inView||document.hidden)return;timer=setTimeout(()=>{selectColor((colorIndex+1)%colors.length);scheduleRotation();},rotationDelay);}
    function selectColor(index){const previous=colorIndex;colorIndex=index;collection.dataset.activeColor=products[colors[index]].colorId==='burgundy'?'red':products[colors[index]].colorId;$$('[data-watch]').forEach((img,i)=>{img.classList.toggle('is-active',i===index);img.classList.toggle('is-before',i===previous&&i!==index);img.setAttribute('aria-hidden',String(i!==index));});$$('[data-color]').forEach(button=>button.setAttribute('aria-pressed',String(button.dataset.color===colors[index])));}
    $$('[data-color]',collection).forEach(button=>button.addEventListener('click',()=>{selectColor(colors.indexOf(button.dataset.color));scheduleRotation();}));
    rotationToggle.addEventListener('click',()=>{paused=!paused;syncRotationButton();scheduleRotation();});
    $('#collection-detail').addEventListener('click',()=>{const watch=products[colors[colorIndex]]; if(watch)visit(watch.purchaseUrl || watch.url);});
    new IntersectionObserver(entries=>{const visible=entries[0].isIntersecting&&entries[0].intersectionRatio>=.2;if(visible!==inView){inView=visible;scheduleRotation();}},{threshold:[0,.2]}).observe(collection);
    document.addEventListener('visibilitychange',scheduleRotation);
    reducedMotion.addEventListener('change',()=>{if(reducedMotion.matches)paused=true;syncRotationButton();scheduleRotation();});
    selectColor(0);
    syncRotationButton();

  }

  const legacyImages=config.legacySlides || [];
  const legacySection = $('#legacy');
  if (legacySection && legacyImages.length) {
    let legacyIndex=0, legacyTimer, legacyVisible=false;
    const showLegacy = step => {
      legacyIndex=(legacyIndex+step+legacyImages.length)%legacyImages.length;
      const [src,alt,quote]=legacyImages[legacyIndex];
      $('#legacy-photo').src=src;
      $('#legacy-photo').alt=alt;
      $('#legacy-quote').textContent=quote;
    };
    showLegacy(0);
    const scheduleLegacy = () => {
      clearTimeout(legacyTimer);
      if (!legacyVisible || document.hidden) return;
      legacyTimer=setTimeout(()=>{showLegacy(1);scheduleLegacy();},5000);
    };
    $$('[data-legacy]',legacySection).forEach(button=>button.addEventListener('click',()=>{
      showLegacy(Number(button.dataset.legacy));
      scheduleLegacy();
    }));
    new IntersectionObserver(entries=>{
      const visible=entries[0].isIntersecting && entries[0].intersectionRatio>=.2;
      if (visible!==legacyVisible) { legacyVisible=visible; scheduleLegacy(); }
    },{threshold:[0,.2]}).observe(legacySection);
    document.addEventListener('visibilitychange',scheduleLegacy);
  }
  const comingSoon = $('#coming-soon');
  if (comingSoon) {
    const moveLight = event => {
      const bounds = comingSoon.getBoundingClientRect();
      comingSoon.style.setProperty('--light-x', `${event.clientX - bounds.left}px`);
      comingSoon.style.setProperty('--light-y', `${event.clientY - bounds.top}px`);
      comingSoon.classList.add('is-lit');
    };
    const hideLight = () => comingSoon.classList.remove('is-lit');
    comingSoon.addEventListener('pointerenter', event => { if (event.pointerType !== 'touch') moveLight(event); });
    comingSoon.addEventListener('pointermove', moveLight, {passive:true});
    comingSoon.addEventListener('pointerdown', moveLight, {passive:true});
    comingSoon.addEventListener('pointerleave', hideLight);
    comingSoon.addEventListener('pointercancel', hideLight);
    comingSoon.addEventListener('pointerup', event => { if (event.pointerType === 'touch') hideLight(); });
    window.addEventListener('blur', hideLight);
  }
  const copyrightYear=$('#copyright-year');
  if(copyrightYear)copyrightYear.textContent=String(new Date().getFullYear());
})();
