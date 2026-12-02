(function () {
  'use strict';

  function closeDropdowns(except) {
    var dropdowns = document.querySelectorAll('.lang-switcher[open]');

    Array.prototype.forEach.call(dropdowns, function (dropdown) {
      if (dropdown !== except) {
        dropdown.open = false;
      }
    });
  }

  document.addEventListener('click', function (event) {
    var dropdown = event.target.closest ? event.target.closest('.lang-switcher') : null;
    closeDropdowns(dropdown);
  });

  document.addEventListener('keydown', function (event) {
    if ('Escape' !== event.key) {
      return;
    }

    closeDropdowns(null);

    var toggle = document.querySelector('.lang-switcher__toggle');
    if (toggle) {
      toggle.focus();
    }
  });
})();
