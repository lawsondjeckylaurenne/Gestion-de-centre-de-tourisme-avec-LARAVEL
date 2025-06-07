document.addEventListener('DOMContentLoaded', (event) => {
    const signUpButton = document.getElementById('signUp');
    const signInButton = document.getElementById('signIn');
    const conteneur = document.getElementById('conteneur');

    signUpButton.addEventListener('click', () => {
        conteneur.classList.add("right-panel-active");
    });

    signInButton.addEventListener('click', () => {
        conteneur.classList.remove("right-panel-active");
    });
});
