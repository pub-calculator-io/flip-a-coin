function calculate() {
  const coin = _('coin');
  const sides = ['tail', 'head'];
  let isFlipping = false;
  if(isFlipping) return false;
  coin.classList.add('flipping');

  let flips = 10;
  let flipCount = 0;
  let finalSide = '';

  const interval = setInterval(() => {
    coin.innerHTML = _(sides[flipCount % 2]).innerHTML;
    isFlipping = true;
    flipCount++;
    if (flipCount >= flips) {
      clearInterval(interval);

      coin.classList.remove('flipping');
      finalSide = sides[Math.floor(Math.random() * sides.length)];
      coin.innerHTML = _(finalSide).innerHTML;
      output.val(Number(_(`${finalSide}s_volume`).innerText) + 1).set(`${finalSide}s_volume`);
      isFlipping = false;
    }
  }, 100);
}

function additionalCalculate() {
  output.val(0).set('heads_volume');
  output.val(0).set('tails_volume');
}