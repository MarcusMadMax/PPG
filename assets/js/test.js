function openWindow(modal) {
	modal.style.display = 'block';
	setTimeout(() => { document.addEventListener('click', closeModal); });
}

function closeWindow(modal) {
	modal.style.display = 'none';
	setTimeout(() => { document.removeEventListener('click', closeModal); });
}

function closeModal(e) {
	const modal = getModalRoot(e.target);
	if (modal) return;
	
	[].forEach.call(document.querySelectorAll('.tooltip_modal'), closeWindow);
}

function getModalRoot(element) {
	if (!element || !element.classList) return null;
	if (element.classList.contains('modal-content')) return element;
	return getModalRoot(element.parentNode);
}

[].forEach.call(document.querySelectorAll('.tooltip_icon'), (x, i) => {
	x.id = `opener${i}`;	
	const modal = x.querySelector(`#${x.id} ~ .tooltip_modal`);
	
	x.addEventListener('click', () => { openWindow(modal); });	
	modal.querySelector('.close').addEventListener('click', () => { closeWindow(modal); });
});