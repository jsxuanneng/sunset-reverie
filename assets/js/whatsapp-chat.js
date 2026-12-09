(function () {
	'use strict';

	var item = document.querySelector('.floating-contact__item--whatsapp');

	if (!item) {
		return;
	}

	var toggle = item.querySelector('.jsxn-chat-toggle');
	var chat = item.querySelector('.floating-contact__chat');
	var closeButton = item.querySelector('.jsxn-chat-close');
	var form = item.querySelector('.jsxn-chat-form');
	var input = item.querySelector('.jsxn-chat-input');
	var body = item.querySelector('.jsxn-chat-body');

	if (!toggle || !chat || !form || !input || !body) {
		return;
	}

	var waUrl = chat.getAttribute('data-wa-url') || '';
	var contactUrl = form.getAttribute('data-contact-url') || '';

	function openChat(event) {
		if (event) {
			event.preventDefault();
		}

		item.classList.add('is-open');
		toggle.setAttribute('aria-expanded', 'true');
		input.focus();
		input.select();
	}

	function closeChat() {
		item.classList.remove('is-open');
		toggle.setAttribute('aria-expanded', 'false');
	}

	toggle.addEventListener('click', openChat);

	if (closeButton) {
		closeButton.addEventListener('click', closeChat);
	}

	document.addEventListener('click', function (event) {
		if (item.classList.contains('is-open') && !item.contains(event.target)) {
			closeChat();
		}
	});

	document.addEventListener('keydown', function (event) {
		if ('Escape' === event.key && item.classList.contains('is-open')) {
			closeChat();
		}
	});

	form.addEventListener('submit', function (event) {
		event.preventDefault();

		var message = input.value.trim();

		if (!message) {
			if (contactUrl) {
				window.location.href = contactUrl;
			}
			return;
		}

		if (!waUrl) {
			return;
		}

		var bubble = document.createElement('p');
		bubble.className = 'floating-contact__chat__message floating-contact__chat__message--sent';
		bubble.textContent = message;
		body.appendChild(bubble);
		body.scrollTop = body.scrollHeight;

		var separator = waUrl.indexOf('?') !== -1 ? '&' : '?';
		window.open(waUrl + separator + 'text=' + encodeURIComponent(message), '_blank', 'noopener');

		input.value = '';
	});
})();
