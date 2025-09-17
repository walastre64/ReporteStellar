const icons = [...document.querySelectorAll('.bi')].map(el => el.classList[1].replace('bi-', ''));
copy(JSON.stringify([...new Set(icons)]));
