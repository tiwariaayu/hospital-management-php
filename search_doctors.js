function searchDoctors() {
    const searchInput = document.getElementById('doctorSearch');
    const searchText = searchInput.value.toLowerCase();
    const doctorCards = document.getElementsByClassName('doctor-card');

    Array.from(doctorCards).forEach(card => {
        const doctorName = card.querySelector('.doctor-name').textContent.toLowerCase();
        if (doctorName.includes(searchText)) {
            card.style.display = '';
        } else {
            card.style.display = 'none';
        }
    });
}
