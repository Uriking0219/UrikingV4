/* common.js - included on every page to satisfy the JavaScript requirements */

(function () {
  'use strict';

  // Output type #1: console
  console.log('UriKing Pizza - common.js loaded');

  // Small helper
  function $(id) {
    return document.getElementById(id);
  }

  // Use an array + string functions
  const pizzaTips = [
    'Try adding fresh basil at the end (it keeps the aroma).',
    'If you like spicy, add a drizzle of chili oil.',
    'For extra crunch, bake your pizza on a preheated tray/stone.',
    'Balance salty toppings with a bit of sweetness (e.g., roasted pepper).'
  ];

  function getRandomTip() {
    const idx = Math.floor(Math.random() * pizzaTips.length);
    // String function example
    return pizzaTips[idx].toUpperCase().substring(0, 120);
  }

  document.addEventListener('DOMContentLoaded', () => {
    // Highlight active nav link (loop + condition)
    const path = (location.pathname.split('/').pop() || 'index.html').toLowerCase();
    document.querySelectorAll('nav a').forEach((a) => {
      const href = (a.getAttribute('href') || '').toLowerCase();
      if (href === path) {
        a.classList.add('active');
      }
    });

    // Output type #2: DOM (innerHTML/textContent)
    const tipBtn = $('tipBtn');
    const tipOutput = $('tipOutput');
    if (tipBtn && tipOutput) {
      tipBtn.addEventListener('click', () => {
        // Interaction with user
        const name = prompt('What is your name? (optional)') || 'Friend';
        tipOutput.textContent = `${name}, your tip: ${getRandomTip()}`;

        // Output type #3: alert
        alert('Tip printed on the page. Enjoy!');
      });
    }
  });
})();
