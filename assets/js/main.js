const input = document.getElementById('recherche');
const cartes = document.querySelectorAll('.carte');
const aucun = document.getElementById('aucun-resultat');

input.addEventListener('input', function () {
    const terme = this.value.toLowerCase().trim();
    let visible = 0;
    cartes.forEach(c => {
        const match = c.dataset.nom.includes(terme) || c.dataset.lieu.includes(terme);
        c.style.display = match ? '' : 'none';
        if (match) visible++;
    });
    aucun.style.display = visible === 0 ? 'block' : 'none';
});

document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
        e.preventDefault();
        document.querySelector(a.getAttribute('href'))
            ?.scrollIntoView({ behavior:'smooth' });
    });
});