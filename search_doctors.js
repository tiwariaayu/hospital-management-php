function searchDoctors() {
    const searchText = document.getElementById('doctorSearch')?.value.trim().toLowerCase();
    if (!searchText) return;

    document.querySelectorAll('.doctor-card').forEach(card => {
        const doctorName = card.querySelector('.doctor-name')?.textContent.toLowerCase() || '';
        card.style.display = doctorName.includes(searchText) ? '' : 'none';
    });
}