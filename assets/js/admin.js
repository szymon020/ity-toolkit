document.addEventListener('DOMContentLoaded', function () {
	document.querySelectorAll('.ity-switch input').forEach(function (el) {
		el.addEventListener('change', function () {
			fetch(ityToolkit.restUrl, {
				method: 'POST',

				headers: {
					'Content-Type': 'application/json',
					'X-WP-Nonce': ityToolkit.nonce
				},

				body: JSON.stringify({
					key: this.dataset.key,
					value: this.checked
				})

			})
			.then(res => res.json())
			.then(data => {
				console.log(data);
			});
		});
	});

	document.querySelectorAll('.ity-action-btn').forEach(button => {
		button.addEventListener('click', async () => {
			const action = button.dataset.action;

			button.disabled = true;
			button.dataset.original = button.innerText;
			button.innerText = 'Processing...';

			const response = await fetch('/wp-json/ity/v1/action', {

				method: 'POST',

				headers: {
					'Content-Type': 'application/json',
					'X-WP-Nonce': ityToolkit.nonce
				},

				body: JSON.stringify({
					action
				})
			});

			const data = await response.json();

			button.innerText = data.success
				? 'Done'
				: 'Error';

			setTimeout(() => {
				button.disabled = false;
				button.innerText = button.dataset.original || 'Run';
			}, 2000);
		});
	});
});