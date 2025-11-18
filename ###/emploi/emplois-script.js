// scripts.js
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');

    if (form) {
        form.addEventListener('submit', function(e) {
            const title = document.getElementById('title').value.trim();
            const description = document.getElementById('description').value.trim();
            const location = document.getElementById('location').value.trim();
            const company = document.getElementById('company').value.trim();

            if (title.length < 5 || description.length < 20 || location.length < 2 || company.length < 2) {
                e.preventDefault();
                alert('Veuillez remplir tous les champs correctement :\n- Titre : au moins 5 caractères\n- Description : au moins 20 caractères\n- Lieu : au moins 2 caractères\n- Entreprise : au moins 2 caractères');
            } else {
                console.log('Formulaire soumis avec succès :', { title, description, location, company });
            }
        });
    }

    console.log("Scripts chargés.");
});