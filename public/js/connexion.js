$(function () {

    $('#form-connexion').on('submit', function (evenement) {

        evenement.preventDefault();

        const email = $('#email').val().trim();
        const mdp = $('#mdp').val();
        const csrf = $('input[name="csrf"]').val();

        

        $.ajax({
            url: 'ajax.php',
            method: 'POST',
            dataType: 'json',
            data: {
                module: 'utilisateur',
                action: 'connexion',
                email: email,
                mdp: mdp,
                csrf: csrf
            }
        })
        .done(function (donnees) {
            window.location.href = donnees.redirection;
        })
        .fail(function (xhr) {
            const message = xhr.responseJSON ? xhr.responseJSON.erreur : 'Une erreur est survenue.';
            $('#erreur-connexion').text(message);
        });

    });

});
