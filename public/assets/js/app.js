const $ = (selector, root = document) => root.querySelector(selector);

// Menu: mobile toggle + dropdown
const menu = $('#menu');
$('.menu-toggle').onclick = (e) => {
  const open = menu.classList.toggle('open');
  e.currentTarget.setAttribute('aria-expanded', open);
};
menu.addEventListener('click', (e) => {
  if (!matchMedia('(max-width: 991.98px)').matches) return; // desktop par menu hover se khulta hai
  const button = e.target.closest('button');
  if (button) button.setAttribute('aria-expanded', button.getAttribute('aria-expanded') !== 'true');
});

// Quote popup
const dialog = $('#quote-dialog');
document.addEventListener('click', (e) => {
  if (e.target.closest('[data-quote]')) {
    e.preventDefault();
    dialog.showModal();
  } else if (e.target === dialog || e.target.closest('.dialog-close')) {
    dialog.close();
  }
  // Video: click par hi YouTube player load hota hai
  const video = e.target.closest('[data-video]');
  if (video) {
    const frame = document.createElement('iframe');
    frame.src = video.dataset.video + '?autoplay=1';
    frame.allow = 'autoplay; fullscreen';
    frame.title = 'Video player';
    const holder = document.createElement('div');
    holder.className = 'video';
    holder.append(frame);
    video.replaceWith(holder);
  }
});

// Booking aur review forms
document.querySelectorAll('[data-ajax]').forEach((form) => form.addEventListener('submit', async (e) => {
  e.preventDefault();
  const result = $('.form-result', form);
  const button = $('button', form);
  button.disabled = true;
  let reply;
  try {
    const response = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { 'X-Requested-With': 'XMLHttpRequest' } });
    // Booking form "1" ya error ka HTML bhejta hai (Contacts controller), review form JSON
    const text = (await response.text()).trim();
    if (text === '1') {
      reply = { ok: true, message: 'Thank you. We have your request and will call you back on the number you gave.' };
    } else {
      try { reply = JSON.parse(text); } catch { reply = { ok: false, html: text }; }
    }
  } catch {
    reply = { ok: false, message: 'The form could not be sent. Please refresh the page and try again, or call us.' };
  }
  button.disabled = false;
  if (reply.html) result.innerHTML = reply.html; else result.textContent = reply.message;
  result.classList.toggle('error', !reply.ok);
  if (reply.ok) form.reset();
}));

// Cost calculator (rates app/Config/Rates.php se aate hain)
const calc = $('#calculator');
if (calc) {
  const rates = JSON.parse(calc.dataset.rates);
  const rupees = (n) => '₹' + (Math.round(n / 100) * 100).toLocaleString('en-IN');
  const update = () => {
    const other = calc.to.value === 'other';
    $('#calc-km-box').hidden = !other;
    const km = Math.max(0, Number(other ? calc.km.value : calc.to.value));
    const home = rates.homes[calc.home.value];
    const range = [0, 1].map((i) => {
      const distance = (item) => item.base[i] + item.km[i] * km;
      let total = (km ? distance(home) : home.local[i]) * calc.packing.value;
      total += calc.floors.value * [300, 600][i];
      // Vehicle apni alag gaadi me jata hai, local me chalakar le ja sakte hain
      ['car', 'bike'].forEach((name) => { if (calc[name].checked && km) total += distance(rates.vehicles[name]); });
      return total;
    });
    $('output', calc).textContent = range.map(rupees).join(' - ');
    ['car', 'bike'].forEach((name) => { calc[name].disabled = !km; });
  };
  calc.addEventListener('input', update);
  calc.addEventListener('submit', (e) => e.preventDefault());
  update();
}

// FAQ: khula hua sawal dobara click par band na ho (ek hamesha khula rahe)
document.querySelectorAll('.faq summary').forEach(s => s.addEventListener('click', e => { if (s.parentElement.open) e.preventDefault(); }));
