
document.addEventListener("DOMContentLoaded", function () {

    const form = document.querySelector("form");

    if (!form) {
        console.error("Form not found!");
        return;
    }

    form.addEventListener("submit", function (e) {

        const role = document.querySelector(
            'input[name="role"]:checked'
        );

        if (!role) {
            e.preventDefault();
            alert("Välj en roll!");
            return;
        }

        const rolePages = {
            admin: "administrator/index.php",
            trainer: "tranare/index.php",
            parent: "foralder/index.php",
            participant: "deltagare/index.php"
        };

        if (!rolePages[role.value]) {
            e.preventDefault();
            alert("Ogiltig roll!");
            return;
        }

        e.preventDefault();
        window.location.href = rolePages[role.value];

    });

});
