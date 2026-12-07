
// Знімає фокус з активного елемента перед закриттям модального вікна.

document.addEventListener('DOMContentLoaded', function () {
    const coachModalElement = document.getElementById('coachModal');

    if (coachModalElement) {
        coachModalElement.addEventListener('hide.bs.modal', function () {
            if (this.contains(document.activeElement)) {
                document.activeElement.blur();
            }
        });
    }
});
// ==================================================

// 1. IMPORTERA DATA
// ІМПОРТ ДАНИХ
// ==================================================

// Hämtar importknappen och resultatelementet
// Отримує кнопку імпорту та елемент результату

const importBtn = document.getElementById('importBtn');
const importResult = document.getElementById('importResult');

if (importBtn && importResult) {

    // Hanterar klick på importknappen
    // Обробляє натискання кнопки імпорту

    importBtn.addEventListener('click', async function () {

        // Inaktiverar knappen under importen
        // Деактивує кнопку під час імпорту

        importBtn.disabled = true;
        importResult.textContent = 'Importerar data...';

        try {
            // Skickar en POST-förfrågan till PHP-filen
            // Надсилає POST-запит до PHP-файлу

            const response = await fetch('api/import_json.php', {
                method: 'POST'
            });

            // Läser serverns svar i JSON-format
            // Отримує відповідь сервера у форматі JSON

            const result = await response.json();

            // Kontrollerar om importen lyckades
            // Перевіряє, чи успішно виконано імпорт

            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Importfel!');
            }

            // Visar resultatet av importen
            // Відображає результат імпорту

            importResult.textContent =
                'Import klar! Medlemmar: ' + result.medlemmar +
                ', Träningar: ' + result.tranings;

        } catch (error) {
            // Visar felmeddelande om importen misslyckas
            // Показує повідомлення про помилку, якщо імпорт не вдався

            console.error(error);
            importResult.textContent = 'Fel: ' + error.message;

        } finally {
            // Aktiverar knappen igen
            // Повторно активує кнопку

            importBtn.disabled = false;
        }
    });
}



// ==================================================

// 2. HÄMTA MEDLEMMAR FRÅN MYSQL-DATABASEN
// ОТРИМАННЯ УЧАСНИКІВ ІЗ MYSQL
// ==================================================

// Hämtar alla medlemmar från databasen
// Отримує всіх учасників із бази даних

async function getAllMembers() {

    const response = await fetch('/sports_club/api/members.php');

    // Kontrollerar om serverns svar är korrekt
    // Перевіряє, чи правильна відповідь сервера

    if (!response.ok) {
        throw new Error('Kunde inte hämta medlemmar');
    }

    // Returnerar medlemsinformationen i JSON-format
    // Повертає інформацію про учасників у форматі JSON

    return await response.json();
}



// ==================================================

// 3. STATISTIK
// СТАТИСТИКА
// ==================================================

// Hämtar klubbens statistik från databasen
// Отримує статистику клубу з бази даних

async function getClubStatistics() {

    const response = await fetch('/sports_club/api/get_statistics.php');

    // Kontrollerar serverns svar
    // Перевіряє відповідь сервера

    if (!response.ok) {
        throw new Error('Помилка завантаження статистики');
    }

    // Läser statistikdata från servern
    // Отримує статистичні дані із сервера

    const stats = await response.json();

    // Kontrollerar om statistikförfrågan lyckades
    // Перевіряє, чи успішно отримано статистику

    if (!stats.success) {
        throw new Error(stats.message || 'Помилка отримання статистики');
    }

    return stats;
}



// ==================================================

// 4. STARTA ADMINPANELEN
// ЗАПУСК АДМІНІСТРАТИВНОЇ ПАНЕЛІ
// ==================================================

// Kör koden när HTML-dokumentet har laddats
// Виконує код після завантаження HTML-документа

document.addEventListener('DOMContentLoaded', async () => {

    try {
        // Hämtar medlemslistan
        // Завантажує список учасників

        await loadMembers();

        // Hämtar statistik från databasen
        // Отримує статистику з бази даних

        const stats = await getClubStatistics();

        // Visar statistikuppgifterna i konsolen
        // Відображає статистичні дані в консолі

        console.log("Загальна кількість учасників:", stats.members);
        console.log("Кількість команд:", stats.teams);
        console.log("Кількість тренерів:", stats.coaches);
        console.log("Неоплачені членські внески:", stats.unpaid);

        // Hämtar HTML-elementen för statistik
        // Отримує HTML-елементи для статистики

        const statMembers = document.getElementById('statMembers');
        const statTeams = document.getElementById('statTeams');
        const statCoaches = document.getElementById('statCoaches');
        const statUnpaid = document.getElementById('statUnpaid');

        // Visar vilka HTML-element som finns
        // Показує, які HTML-елементи існують

        console.log('HTML elements:', {
            statMembers,
            statTeams,
            statCoaches,
            statUnpaid
        });

        // Visar statistiken på administratörspanelen
        // Відображає статистику в адміністративній панелі

        if (statMembers) statMembers.textContent = stats.members;
        if (statTeams) statTeams.textContent = stats.teams;
        if (statCoaches) statCoaches.textContent = stats.coaches;
        if (statUnpaid) statUnpaid.textContent = stats.unpaid;

    } catch (error) {
        // Hanterar fel vid hämtning av statistik
        // Обробляє помилки під час отримання статистики

        console.error('Помилка завантаження статистики:', error);
    }

});



// ==================================================

// 5. LÄGG TILL NY MEDLEM
// ДОДАВАННЯ НОВОГО УЧАСНИКА
// ==================================================

// Visar formuläret för att lägga till en ny medlem
// Показує форму для додавання нового учасника

function showAddMemberForm() {
    document.getElementById('addMemberForm').style.display = 'block';
}


// Sparar en ny medlem i databasen
// Зберігає нового учасника в базі даних

async function saveNewMember() {

    // Samlar in information från formuläret
    // Збирає інформацію з форми

    const member = {
        medlemsnummer: document.getElementById('medlemsnummer').value.trim(),
        fornamn: document.getElementById('fornamn').value.trim(),
        efternamn: document.getElementById('efternamn').value.trim(),
        fodelsear: document.getElementById('fodelsear').value,
        kon: document.getElementById('kon').value.trim(),
        lag: document.getElementById('lag').value.trim(),
        medlem_sedan: document.getElementById('medlem_sedan').value,
        epost: document.getElementById('epost').value.trim()
    };

    // Kontrollerar att obligatoriska fält är ifyllda
    // Перевіряє, чи заповнені обов'язкові поля

    if (!member.medlemsnummer || !member.fornamn || !member.efternamn) {
        alert('Fyll i obligatoriska fält / Заповніть обов’язкові поля');
        return;
    }

    try {
        // Skickar medlemsinformationen till PHP-filen
        // Надсилає інформацію про учасника до PHP-файлу

        const response = await fetch('/sports_club/api/add_member.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(member)
        });

        // Läser serverns svar
        // Отримує відповідь сервера

        const result = await response.json();

        // Kontrollerar om medlemmen sparades
        // Перевіряє, чи збережено учасника

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Kunde inte spara medlemmen');
        }

        // Visar ett meddelande när medlemmen har sparats
        // Показує повідомлення після збереження учасника

        alert('Medlemmen har sparats / Учасника збережено');

        // Rensar formulärets inmatningsfält
        // Очищає поля введення форми

        document.getElementById('addMemberForm').querySelectorAll('input').forEach(input => {
            input.value = '';
        });

        // Stänger formuläret
        // Закриває форму

        document.getElementById('addMemberForm').style.display = 'none';

        // Uppdaterar medlemslistan
        // Оновлює список учасників

        if (typeof loadMembers === 'function') {
            loadMembers();
        }

    } catch (error) {
        // Hanterar fel vid sparande
        // Обробляє помилки під час збереження

        console.error('Fel vid sparande / Помилка збереження:', error);
        alert(error.message);
    }
}



// ==================================================

// 6. MEDLEMSDATA OCH HTML-SÄKERHET
// ДАНІ УЧАСНИКІВ ТА ЗАХИСТ HTML
// ==================================================

// Lagrar medlemsinformationen i en array
// Зберігає інформацію про учасників у масиві

let membersData = [];


// Skyddar HTML-innehåll genom att ersätta specialtecken
// Захищає HTML-вміст, замінюючи спеціальні символи

function escapeMemberHTML(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    })[char]);
}



// ==================================================

// 7. MEDLEMSFÖRFRÅGAN
// ЗАПИТ ДО СЕРВЕРА
// ==================================================

// Skickar data till servern och kontrollerar svaret
// Надсилає дані на сервер та перевіряє відповідь

async function memberRequest(url, data) {

    const response = await fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    });

    // Läser serverns svar i JSON-format
    // Отримує відповідь сервера у форматі JSON

    const result = await response.json();

    // Kontrollerar om servern har utfört operationen
    // Перевіряє, чи сервер виконав операцію успішно

    if (!response.ok || !result.success) {
        throw new Error(result.message || 'Serverfel');
    }

    // Returnerar resultatet från servern
    // Повертає результат від сервера

    return result;
}



// ==================================================

// 8. LADDA MEDLEMMAR
// ЗАВАНТАЖЕННЯ УЧАСНИКІВ
// ==================================================

// Hämtar medlemmar och visar dem i HTML-tabellen
// Завантажує учасників та відображає їх у HTML-таблиці

async function loadMembers() {
    try {
        // Hämtar medlemsinformation från API:et
        // Отримує інформацію про учасників через API

        const response = await fetch('/sports_club/api/members.php');
        if (!response.ok) throw new Error('Kunde inte ladda medlemmar');

        // Sparar medlemsinformationen i arrayen
        // Зберігає інформацію про учасників у масиві

        membersData = await response.json();

        // Hämtar tabellens body-element
        // Отримує елемент body таблиці

        const tbody = document.getElementById('membersTableBody');

        // Kontrollerar om det finns några medlemmar
        // Перевіряє, чи є учасники у списку

        if (!membersData.length) {
            tbody.innerHTML =
                '<tr><td colspan="5">Inga medlemmar</td></tr>';
            return;
        }

        // Skapar HTML-rader för alla medlemmar
        // Створює HTML-рядки для всіх учасників

        tbody.innerHTML = membersData.map(m => {

            // Kontrollerar om medlemsavgiften är betald
            // Перевіряє, чи оплачений членський внесок

            const paid = Number(m.betald) === 1;

            return `
                <tr>
                    <td>
                        ${escapeMemberHTML(m.fornamn)}
                        ${escapeMemberHTML(m.efternamn)}
                        <br>
                        <small>${escapeMemberHTML(m.medlemsnummer)}</small>
                    </td>

                    <td>${escapeMemberHTML(m.lag)}</td>

                    <td>${escapeMemberHTML(m.medlem_sedan)}</td>

                    <td>
                        <button type="button"
                            class="btn btn-sm ${paid ? 'btn-success' : 'btn-danger'}"
                            data-action="fee"
                            data-id="${escapeMemberHTML(m.medlemsnummer)}">
                            ${paid ? 'Betald' : 'Obetald'}
                        </button>
                        <br>
                        <small>${escapeMemberHTML(m.belopp_eur ?? '')} €</small>
                    </td>

                    <td>
                        <button type="button"
                            class="btn btn-sm btn-primary"
                            data-action="edit"
                            data-id="${escapeMemberHTML(m.medlemsnummer)}">
                            <i class="bi bi-pencil"></i>
                        </button>

                        <button type="button"
                            class="btn btn-sm btn-danger"
                            data-action="delete"
                            data-id="${escapeMemberHTML(m.medlemsnummer)}">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
        }).join('');

    } catch (error) {
        // Hanterar fel vid laddning av medlemslistan
        // Обробляє помилки під час завантаження списку учасників

        console.error('Fel vid laddning:', error);
        alert(error.message);
    }
}






// ==================================================
// 9. КНОПКИ ТАБЛИЦІ УЧАСНИКІВ
// ==================================================

const membersTableBody = document.getElementById('membersTableBody');

if (membersTableBody) {

    membersTableBody.addEventListener('click', async function(event) {

        const button = event.target.closest('button[data-action]');
        if (!button) return;

        const id = button.dataset.id;
        const action = button.dataset.action;

        const member = membersData.find(
            m => String(m.medlemsnummer) === String(id)
        );

        if (!member) {
            alert('Учасника не знайдено!');
            return;
        }

        try {

            // ==========================================
            // РЕДАГУВАННЯ УЧАСНИКА
            // ==========================================

            if (action === 'edit') {

                const modal = document.getElementById('editMemberModal');
                const content = modal?.querySelector('.edit-modal-content');

                if (!modal || !content) {
                    throw new Error('Не знайдено панель редагування!');
                }

                // Заповнюємо форму
                document.getElementById('editMedlemsnummer').value =
                    member.medlemsnummer;

                document.getElementById('editFornamn').value =
                    member.fornamn || '';

                document.getElementById('editEfternamn').value =
                    member.efternamn || '';

                document.getElementById('editLag').value =
                    member.lag || '';

                document.getElementById('editEpost').value =
                    member.epost || '';

                document.getElementById('editAvgift').value =
                    String(member.betald ?? 0);

                // Переміщуємо модальне вікно безпосередньо в body
                if (modal.parentElement !== document.body) {
                    document.body.appendChild(modal);
                }

                // Показуємо модальне вікно
                modal.style.setProperty('display', 'block', 'important');
                modal.style.setProperty('position', 'fixed', 'important');
                modal.style.setProperty('inset', '0', 'important');
                modal.style.setProperty('width', '100%', 'important');
                modal.style.setProperty('height', '100%', 'important');
                modal.style.setProperty('z-index', '999999', 'important');
                modal.style.setProperty('background', 'transparent', 'important');
                modal.style.setProperty('opacity', '1', 'important');
                modal.style.setProperty('pointer-events', 'auto', 'important');

                // Білий фон і центральне розташування панелі
                content.style.setProperty('display', 'block', 'important');
                content.style.setProperty('position', 'fixed', 'important');
                content.style.setProperty('top', '50%', 'important');
                content.style.setProperty('left', '50%', 'important');
                content.style.setProperty(
                    'transform',
                    'translate(-50%, -50%)',
                    'important'
                );

                content.style.setProperty(
                    'width',
                    '480px',
                    'important'
                );

                content.style.setProperty(
                    'max-width',
                    'calc(100vw - 32px)',
                    'important'
                );

                content.style.setProperty(
                    'max-height',
                    '90vh',
                    'important'
                );

                content.style.setProperty('overflow-y', 'auto', 'important');
                content.style.setProperty('background', '#ffffff', 'important');
                content.style.setProperty('background-color', '#ffffff', 'important');
                content.style.setProperty('background-image', 'none', 'important');
                content.style.setProperty('opacity', '1', 'important');
                content.style.setProperty('visibility', 'visible', 'important');
                content.style.setProperty('filter', 'none', 'important');
                content.style.setProperty('backdrop-filter', 'none', 'important');
                content.style.setProperty('z-index', '1000000', 'important');
                content.style.setProperty('pointer-events', 'auto', 'important');
                content.style.setProperty('box-sizing', 'border-box', 'important');

                console.log('Панель редагування відкрита');
            }

            // ==========================================
            // ОПЛАТА ЧЛЕНСЬКОГО ВНЕСКУ
            // ==========================================

            if (action === 'fee') {

                await memberRequest(
                    '/sports_club/api/update_fee.php',
                    { medlemsnummer: id }
                );

                await loadMembers();
            }

            // ==========================================
            // ВИДАЛЕННЯ УЧАСНИКА
            // ==========================================

            if (action === 'delete') {

                if (!confirm(
                    `Vill du verkligen ta bort ${member.fornamn} ${member.efternamn}?`
                )) {
                    return;
                }

                await memberRequest(
                    '/sports_club/api/delete_member.php',
                    { medlemsnummer: id }
                );

                await loadMembers();
            }

        } catch (error) {

            console.error('Member action error:', error);
            alert(error.message);

        }

    });

}


// ==================================================
// 10. ЗАКРИТТЯ МОДАЛЬНОГО ВІКНА
// ==================================================

const editMemberModal = document.getElementById('editMemberModal');

if (editMemberModal) {

    const cancelEditButton = document.getElementById('cancelEdit');

    // Кнопка Avbryt
    if (cancelEditButton) {

        cancelEditButton.addEventListener('click', function() {
            editMemberModal.style.setProperty(
                'display',
                'none',
                'important'
            );
        });

    }

    // Клік поза білою панеллю
    editMemberModal.addEventListener('click', function(event) {

        if (event.target === editMemberModal) {

            editMemberModal.style.setProperty(
                'display',
                'none',
                'important'
            );

        }

    });

    // Закриття клавішею Escape
    document.addEventListener('keydown', function(event) {

        if (
            event.key === 'Escape' &&
            editMemberModal.style.display !== 'none'
        ) {

            editMemberModal.style.setProperty(
                'display',
                'none',
                'important'
            );

        }

    });

}


// ==================================================
// 11. SPARA ÄNDRINGAR AV MEDLEM
// ЗБЕРЕЖЕННЯ ЗМІН УЧАСНИКА
// ==================================================

async function saveEditedMember() {

    const member = {
        medlemsnummer: document.getElementById('editMedlemsnummer').value.trim(),

        fornamn: document.getElementById('editFornamn').value.trim(),

        efternamn: document.getElementById('editEfternamn').value.trim(),

        lag: document.getElementById('editLag').value.trim(),

        epost: document.getElementById('editEpost').value.trim(),

        betald: Number(document.getElementById('editAvgift').value)
    };

    if (!member.medlemsnummer || !member.fornamn || !member.efternamn) {
        alert('Заповніть обов’язкові поля!');
        return;
    }

    try {

        const result = await memberRequest(
            '/sports_club/api/update_member.php',
            member
        );

        alert('Ändringarna har sparats! / Зміни збережено!');

        // Закриваємо модальне вікно
        document.getElementById('editMemberModal')
            .style.setProperty('display', 'none', 'important');

        // Завантажуємо оновлений список
        await loadMembers();

    } catch (error) {

        console.error('Fel vid uppdatering:', error);

        alert('Помилка збереження: ' + error.message);

    }
}


// ==================================================
// КНОПКА ЗБЕРЕЖЕННЯ
// ==================================================

// Підключення кнопки збереження після завантаження HTML
function connectSaveMemberButton() {

    const form = document.getElementById('editMemberForm');

    if (!form) {
        console.error('Форму editMemberForm не знайдено!');
        return;
    }

    form.addEventListener('submit', async function(event) {

        event.preventDefault();

        console.log('Натиснуто Spara');

        await saveEditedMember();

    });

    console.log('Форму редагування підключено');
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', connectSaveMemberButton);
} else {
    connectSaveMemberButton();
}



// ==================================================
// 12. FORMULÄR FÖR ATT SKAPA OCH REDIGERA LAG
// ФОРМА СТВОРЕННЯ ТА РЕДАГУВАННЯ КОМАНД
// ==================================================

const TEAMS_API = "/sports_club/api/teams.php";
const DELETE_TEAM_API = "/sports_club/api/delete_team.php";


// ==================================================
// 12.1 STÄNGA FORMULÄR
// ЗАКРИТИ ФОРМУ
// ==================================================

function closeTeamForm() {

    document.getElementById("createTeamForm").style.display = "none";

    document.getElementById("teamId").value = "";
    document.getElementById("teamName").value = "";
    document.getElementById("teamCoachId").value = "";
    document.getElementById("memberIds").value = "";
}


// ==================================================
// 12.2 VISA FORMULÄR FÖR ATT SKAPA LAG
// ВІДКРИТИ ФОРМУ СТВОРЕННЯ КОМАНДИ
// ==================================================


async function showCreateTeamForm() {

    document.getElementById("createTeamForm").style.display = "block";

    document.getElementById("teamId").value = "";
    document.getElementById("teamName").value = "";
    document.getElementById("memberIds").value = "";

    await loadTeamCoachOptions();

    document.getElementById("createTeamForm").scrollIntoView({
        behavior: "smooth",
        block: "start"
    });
}



/// 12.3 РЕДАГУВАННЯ КОМАНДИ
// Завантажуємо тренерів перед встановленням вибраного тренера

async function editTeam(id, name, coachId) {
    document.getElementById("createTeamForm").style.display = "block";

    document.getElementById("teamId").value = id;
    document.getElementById("teamName").value = name;
    document.getElementById("memberIds").value = "";

    // Завантажуємо список тренерів і вибираємо потрібного
    await loadTeamCoachOptions(coachId);

    document.getElementById("createTeamForm").scrollIntoView({
        behavior: "smooth",
        block: "start"
    });
}


// ==================================================
// 12.4 LADDA ALLA LAG
// ЗАВАНТАЖИТИ ТА ПОКАЗАТИ ВСІ КОМАНДИ
// ==================================================

async function loadTeams() {

    const teamsList = document.getElementById("teamsList");

    if (!teamsList) {
        console.error("teamsList hittades inte!");
        return;
    }

    teamsList.innerHTML = "<p>Laddar lag...</p>";

    try {

        const response = await fetch(
            "/sports_club/api/teams.php",
            {
                method: "GET",
                cache: "no-store"
            }
        );

        const responseText = await response.text();

        if (!response.ok) {
            throw new Error(
                "HTTP " + response.status + ": " + responseText
            );
        }

        let teams;

        try {
            teams = JSON.parse(responseText);
        } catch {
            throw new Error("PHP returnerade inte giltig JSON.");
        }

        if (!Array.isArray(teams)) {
            throw new Error(
                teams.message || "Felaktigt dataformat från PHP."
            );
        }

        teamsList.replaceChildren();

        if (teams.length === 0) {
            teamsList.textContent = "Inga lag har skapats ännu.";
            return;
        }

        teams.forEach(team => {

            const row = document.createElement("div");
            row.className = "hs-row";

            const content = document.createElement("div");
            content.className = "hs-row__content";

            const title = document.createElement("strong");

            // Назва команди з teams.php (team_name AS name)
            title.textContent = team.name ?? "";

            const details = document.createElement("small");

            details.textContent =
                `ID: ${team.id} | Tränare: ${team.coach_id ?? "-"}`;

            content.append(title, details);

            const actions = document.createElement("div");
            actions.className = "hs-row__actions";

            // Redigera lag / Редагувати команду
            const editButton = document.createElement("button");

            editButton.type = "button";
            editButton.className = "hs-btn";
            editButton.innerHTML =
                '<i class="bi bi-pencil"></i> Redigera';

            editButton.addEventListener("click", () => {

                editTeam(
                    team.id,
                    team.name,
                    team.coach_id
                );

            });

            // Ta bort lag / Видалити команду
            const deleteButton = document.createElement("button");

            deleteButton.type = "button";
            deleteButton.className = "hs-btn hs-btn--danger";
            deleteButton.innerHTML =
                '<i class="bi bi-trash"></i> Ta bort';

            deleteButton.addEventListener("click", () => {

                deleteTeam(
                    team.id,
                    team.name
                );

            });

            actions.append(editButton, deleteButton);

            row.append(content, actions);

            teamsList.appendChild(row);

        });

    } catch (error) {

        console.error("Teams error:", error);

        teamsList.textContent =
            "Kunde inte hämta lagen: " + error.message;

    }
}


async function handleCreateTeam() {

    const name = document.getElementById("teamName").value.trim();
    const coachId = document.getElementById("teamCoachId").value;
    const memberText = document.getElementById("memberIds").value.trim();

    if (!name) {
        alert("Ange lagnamn!");
        return;
    }

    if (!coachId) {
        alert("Välj en tränare!");
        return;
    }

    const memberIds = memberText
        ? memberText.split(",").map(id => id.trim()).filter(Boolean)
        : [];

    try {

        await createTeam(name, coachId, memberIds);

        alert("Laget har sparats!");

        closeTeamForm();

        await loadTeams();

    } catch (error) {

        console.error("Create team error:", error);

        alert("Fel vid sparande: " + error.message);
    }
}





// ==================================================
// 12.5 TA BORT LAG
// ВИДАЛИТИ КОМАНДУ
// ==================================================

async function deleteTeam(id, name) {

    if (!confirm(`Vill du verkligen ta bort laget "${name}"?`)) {
        return;
    }

    try {

        const response = await fetch(DELETE_TEAM_API, {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                id: Number(id)
            })
        });

        const responseText = await response.text();

        let result;

        try {
            result = JSON.parse(responseText);
        } catch {
            throw new Error("PHP returnerade inte giltig JSON.");
        }

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || "Kunde inte ta bort laget."
            );
        }

        alert("Laget har tagits bort!");

        await loadTeams();

    } catch (error) {

        console.error("Delete team error:", error);

        alert("Fel vid borttagning: " + error.message);
    }
}




// ==================================================
// 13. SKAPA ETT NYTT LAG
// СТВОРЕННЯ НОВОЇ КОМАНДИ
// ==================================================

async function createTeam(name, coachId, memberIds) {
    const formData = new URLSearchParams();

    formData.append("name", name);
    formData.append("coach_id", coachId);
    formData.append("member_ids", memberIds.join(","));

    const response = await fetch("/sports_club/api/add_team.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: formData
    });

    const responseText = await response.text();

    console.log("HTTP status:", response.status);
    console.log("PHP response:", responseText);

    let result;

    try {
        result = JSON.parse(responseText);
    } catch (error) {
        throw new Error(
            "Сервер повернув HTML замість JSON: " +
            responseText.substring(0, 300)
        );
    }

    if (!response.ok || !result.success) {
        throw new Error(result.message || "Помилка створення команди");
    }

    return result;
}



// ==================================================
// 14. HÄMTA ALLA LAG
// ОТРИМАТИ ВСІ КОМАНДИ
// ==================================================

async function getAllTeams() {

    try {

        const response = await fetch(
            "/sports_club/api/teams.php",
            {
                method: "GET",
                cache: "no-store"
            }
        );

        if (!response.ok) {
            throw new Error(
                "Kunde inte hämta lagen: HTTP " + response.status
            );
        }

        const teams = await response.json();

        if (!Array.isArray(teams)) {
            throw new Error("Felaktigt dataformat från PHP.");
        }

        console.table(teams);

        return teams;

    } catch (error) {

        console.error("Teams error:", error);

        return [];
    }
}


// ==================================================
// 15. HANTERA TRÄNARE
// 15. УПРАВЛІННЯ ТРЕНЕРАМИ
// ==================================================


// ==================================================
// 15.1 ELEMENT OCH VARIABLER
// 15.1 ЕЛЕМЕНТИ ТА ЗМІННІ
// ==================================================

const coachesList = document.getElementById('coachesList');

const coachModalElement = document.getElementById('coachModal');

const addCoachBtn = document.getElementById('addCoachBtn');

const saveCoachBtn = document.getElementById('saveCoachBtn');

let coachModal = null;

let coachesCache = [];


// ==================================================
// 15.2 INITIERA MODAL
// 15.2 ІНІЦІАЛІЗАЦІЯ МОДАЛЬНОГО ВІКНА
// ==================================================

if (coachModalElement && window.bootstrap) {

    coachModal = new bootstrap.Modal(coachModalElement);

}


// ==================================================
// 15.3 API-HJÄLPFUNKTION
// 15.3 ДОПОМІЖНА ФУНКЦІЯ API
// ==================================================

async function fetchJSON(url, options = {}) {

    const response = await fetch(url, options);

    const text = await response.text();

    if (!response.ok) {

        throw new Error(
            `HTTP ${response.status}: ${url}\n${text.substring(0, 300)}`
        );

    }

    try {

        return JSON.parse(text);

    } catch (error) {

        throw new Error(
            `Servern returnerade inte JSON: ${url}\n${text.substring(0, 300)}`
        );

    }
}


// ==================================================
// 15.4 LADDA LAG FÖR TRÄNARE
// 15.4 ЗАВАНТАЖЕННЯ КОМАНД ДЛЯ ТРЕНЕРА
// ==================================================

async function loadCoachTeams(selectedTeamId = '') {

    const select = document.getElementById('coachTeam');

    if (!select) {
        console.error('Element coachTeam hittades inte');
        return false;
    }

    select.innerHTML =
        '<option value="">Laddar lag...</option>';

    try {

        const teams = await getAllTeams();

        console.log('Alla lag:', teams);

        if (!Array.isArray(teams) || teams.length === 0) {

            select.innerHTML =
                '<option value="">Inga lag tillgängliga</option>';

            return false;
        }

        select.innerHTML =
            '<option value="">Välj lag</option>';

        teams.forEach(team => {

            const option = document.createElement('option');

            option.value = String(team.id);

            // У твоїй таблиці поле називається name
            option.textContent =
                team.name || team.team_name || 'Okänt lag';

            select.appendChild(option);

        });

        if (selectedTeamId !== '' && selectedTeamId !== null) {

            select.value = String(selectedTeamId);

        }

        console.log(
            'Antal lag i dropdown:',
            select.options.length - 1
        );

        console.log(
            'Vald lag:',
            select.value
        );

        return true;

    } catch (error) {

        console.error('Fel vid laddning av lag:', error);

        select.innerHTML =
            '<option value="">Kunde inte ladda lag</option>';

        return false;
    }
}


// ==================================================
// 15.5 LADDA TRÄNARE FÖR LAG
// 15.5 ЗАВАНТАЖЕННЯ ТРЕНЕРІВ ДЛЯ КОМАНДИ
// ==================================================

async function loadTeamCoachOptions(selectedCoachId = '') {

    const select = document.getElementById('teamCoachId');

    if (!select) {

        console.error('Element teamCoachId hittades inte');

        return;
    }

    select.innerHTML =
        '<option value="">Laddar tränare...</option>';

    try {

        const data = await fetchJSON(
            '/sports_club/api/get_coaches.php',
            { cache: 'no-store' }
        );

        if (!data.success || !Array.isArray(data.coaches)) {

            throw new Error(
                data.message || 'Kunde inte hämta tränare'
            );

        }

        select.innerHTML =
            '<option value="">Välj tränare</option>';

        data.coaches.forEach(coach => {

            const option = document.createElement('option');

            option.value = String(coach.id);

            option.textContent = coach.coach_name;

            select.appendChild(option);

        });

        if (selectedCoachId !== '') {

            select.value = String(selectedCoachId);

        }

        console.log(
            'Tränare laddade:',
            data.coaches.length
        );

    } catch (error) {

        console.error(
            'Fel vid laddning av tränare:',
            error
        );

        select.innerHTML =
            '<option value="">Kunde inte ladda tränare</option>';

    }
}


// ==================================================
// 15.6 HÄMTA ALLA TRÄNARE
// 15.6 ОТРИМАННЯ ВСІХ ТРЕНЕРІВ
// ==================================================

async function loadCoaches() {

    if (!coachesList) return;

    try {

        const data = await fetchJSON(
            '/sports_club/api/get_coaches.php',
            { cache: 'no-store' }
        );

        if (!data.success || !Array.isArray(data.coaches)) {

            throw new Error(
                data.message || 'Kunde inte hämta tränare'
            );

        }

        coachesCache = data.coaches;

        coachesList.replaceChildren();

        if (!coachesCache.length) {

            const li = document.createElement('li');

            li.textContent = 'Inga tränare ännu';

            coachesList.appendChild(li);

            return;
        }

        coachesCache.forEach(coach => {

            const li = document.createElement('li');

            const info = document.createElement('div');

            info.className = 'coach-info';


            // TRÄNARENS LAG OCH NAMN

            const top = document.createElement('div');

            top.className = 'coach-info__top';

            const team = document.createElement('span');

            team.className = 'hs-chip';

            team.textContent =
                coach.team_name || 'Inget lag';

            const name = document.createElement('strong');

            name.className = 'coach-info__name';

            name.textContent =
                coach.coach_name || 'Okänd tränare';

            top.append(team, name);

            info.appendChild(top);


            // E-POST

            if (coach.coach_email) {

                const email = document.createElement('div');

                email.className = 'coach-info__contact';

                const emailIcon = document.createElement('i');

                emailIcon.className = 'bi bi-envelope';

                const emailLink = document.createElement('a');

                emailLink.href =
                    'mailto:' + coach.coach_email;

                emailLink.textContent =
                    coach.coach_email;

                email.append(emailIcon, emailLink);

                info.appendChild(email);
            }


            // TELEFON

            if (coach.coach_phone) {

                const phone = document.createElement('div');

                phone.className = 'coach-info__contact';

                const phoneIcon = document.createElement('i');

                phoneIcon.className = 'bi bi-telephone';

                const phoneLink = document.createElement('a');

                phoneLink.href =
                    'tel:' + coach.coach_phone;

                phoneLink.textContent =
                    coach.coach_phone;

                phone.append(phoneIcon, phoneLink);

                info.appendChild(phone);
            }


            // ANTAL SPELARE

            const players = document.createElement('small');

            players.textContent =
                `${Number(coach.player_count) || 0} spelare`;


            // REDIGERA TRÄNARE

            const editBtn = document.createElement('button');

            editBtn.type = 'button';

            editBtn.className =
                'btn btn-sm btn-outline-primary mt-2';

            editBtn.textContent = 'Redigera';

            editBtn.addEventListener('click', () => {

                editCoach(coach.id);

            });


            // LÄGG TILL ELEMENT

            li.append(info, players, editBtn);

            coachesList.appendChild(li);

        });

    } catch (error) {

        console.error(
            'Fel vid hämtning av tränare:',
            error
        );

        coachesList.textContent =
            'Kunde inte ladda tränare';

    }
}


// ==================================================
// 15.7 LÄGG TILL NY TRÄNARE
// 15.7 ДОДАТИ НОВОГО ТРЕНЕРА
// ==================================================

if (addCoachBtn) {

    addCoachBtn.addEventListener('click', async () => {

        if (!coachModal) {

            console.error(
                'Bootstrap-modal kunde inte startas'
            );

            return;
        }

        const form = document.getElementById('coachForm');

        if (!form) {

            console.error('coachForm hittades inte');

            return;
        }

        form.reset();

        document.getElementById('coachId').value = '';

        document.getElementById('coachModalTitle').textContent =
            'Lägg till tränare';

        const teamsLoaded = await loadCoachTeams('');

        if (!teamsLoaded) return;

        coachModal.show();

    });

}


// ==================================================
// 15.8 REDIGERA BEFINTLIG TRÄNARE
// 15.8 РЕДАГУВАТИ ІСНУЮЧОГО ТРЕНЕРА
// ==================================================

async function editCoach(id) {

    const coach = coachesCache.find(
        c => Number(c.id) === Number(id)
    );

    if (!coach) {

        console.error('Tränaren hittades inte:', id);

        return;
    }

    if (!coachModal) {

        console.error('Coach modal kunde inte startas');

        return;
    }

    // LADDA LAG OCH VÄLJ TRÄNARENS NUVARANDE LAG

    const teamsLoaded = await loadCoachTeams(
        coach.team_id || ''
    );

    if (!teamsLoaded) return;


    // FYLL I FORMULÄRET

    document.getElementById('coachId').value =
        coach.id;

    document.getElementById('coachName').value =
        coach.coach_name || '';

    document.getElementById('coachEmail').value =
        coach.coach_email || '';

    document.getElementById('coachPhone').value =
        coach.coach_phone || '';

    document.getElementById('coachTeam').value =
        coach.team_id || '';


    // ÄNDRA RUBRIKEN

    document.getElementById('coachModalTitle').textContent =
        'Redigera tränare';


    // ÖPPNA MODAL

    coachModal.show();

}


// ==================================================
// 15.9 SPARA TRÄNARE
// 15.9 ЗБЕРЕГТИ ТРЕНЕРА
// ==================================================

if (saveCoachBtn) {

    saveCoachBtn.addEventListener('click', async () => {

        const form = document.getElementById('coachForm');

        if (!form || !form.reportValidity()) return;


        // HÄMTA ID

        const id =
            document.getElementById('coachId').value;


        // SAMLA FORMULÄRDATA

        const payload = {

            id: id,

            coach_name:
                document.getElementById('coachName').value.trim(),

            coach_email:
                document.getElementById('coachEmail').value.trim(),

            coach_phone:
                document.getElementById('coachPhone').value.trim(),

            team_id:
                document.getElementById('coachTeam').value

        };


        // KONTROLLERA NAMN

        if (!payload.coach_name) {

            alert('Ange tränarens namn');

            return;
        }


        try {

            // VÄLJ API

            const url = id
                ? '/sports_club/api/update_coach.php'
                : '/sports_club/api/add_coach.php';


            // SKICKA DATA

            const result = await fetchJSON(url, {

                method: 'POST',

                headers: {
                    'Content-Type': 'application/json'
                },

                body: JSON.stringify(payload)

            });


            if (!result.success) {

                throw new Error(
                    result.message ||
                    'Kunde inte spara tränaren'
                );

            }


            // STÄNG MODAL

            coachModal.hide();


            // UPPDATERA LISTAN

            await loadCoaches();


            // BEKRÄFTELSE

            alert(
                id
                    ? 'Tränaren har uppdaterats!'
                    : 'Tränaren har lagts till!'
            );


        } catch (error) {

            console.error(
                'Fel vid sparande av tränare:',
                error
            );

            alert(error.message);

        }

    });

}


// ==================================================
// 15.10 STARTA HÄMTNING AV TRÄNARE
// 15.10 ЗАПУСК ЗАВАНТАЖЕННЯ ТРЕНЕРІВ
// ==================================================

if (coachesList) {

    loadCoaches();

}



// ==================================================
// 16. KLUBBENS KALENDER
// КАЛЕНДАР КЛУБУ
// ==================================================

document.addEventListener('DOMContentLoaded', () => {

    const calendar = document.getElementById('kalender');

    if (!calendar) return;

    const eventList = calendar.querySelector('.hs-plain');
    const weekDays = calendar.querySelectorAll('.hs-week__day');

    const meta = calendar.querySelector('.hs-meta');
    const toggle = calendar.querySelector('[data-toggle]');
    const body = calendar.querySelector('.hs-card__body');

    if (!eventList || !weekDays.length) return;

    let selectedDate = null;
    let currentMonday = null;

    // ==================================================
    // 16.1 DATUM OCH VECKA
    // ДАТА ТА НОМЕР ТИЖНЯ
    // ==================================================

    function formatDate(date) {

        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');

        return `${year}-${month}-${day}`;
    }

    function getMonday(date) {

        const result = new Date(date);

        result.setHours(12, 0, 0, 0);

        const day = (result.getDay() + 6) % 7;

        result.setDate(result.getDate() - day);

        return result;
    }

    function getWeekNumber(date) {

        const d = new Date(Date.UTC(
            date.getFullYear(),
            date.getMonth(),
            date.getDate()
        ));

        const day = d.getUTCDay() || 7;

        d.setUTCDate(d.getUTCDate() + 4 - day);

        const yearStart = new Date(
            Date.UTC(d.getUTCFullYear(), 0, 1)
        );

        return Math.ceil(
            (((d - yearStart) / 86400000) + 1) / 7
        );
    }

    // ==================================================
    // 16.2 VISA VECKANS DATUM
    // ВІДОБРАЖЕННЯ ДАТ ТИЖНЯ
    // ==================================================

    function updateWeek() {

        const monthNames = [
            'januari', 'februari', 'mars',
            'april', 'maj', 'juni',
            'juli', 'augusti', 'september',
            'oktober', 'november', 'december'
        ];

        const sunday = new Date(currentMonday);

        sunday.setDate(currentMonday.getDate() + 6);

        const startDay = currentMonday.getDate();
        const endDay = sunday.getDate();

        const startMonth = monthNames[currentMonday.getMonth()];
        const endMonth = monthNames[sunday.getMonth()];

        if (meta) {

            meta.children[0].textContent =
                startMonth === endMonth
                    ? `${startDay}–${endDay} ${startMonth} ${sunday.getFullYear()}`
                    : `${startDay} ${startMonth} – ${endDay} ${endMonth} ${sunday.getFullYear()}`;

            meta.children[1].textContent =
                `Vecka ${getWeekNumber(currentMonday)}`;
        }

        weekDays.forEach((button, index) => {

            const date = new Date(currentMonday);

            date.setDate(currentMonday.getDate() + index);

            const number = button.querySelector('strong');

            if (number) {
                number.textContent = date.getDate();
            }

            button.classList.toggle(
                'is-active',
                formatDate(date) === formatDate(selectedDate)
            );

            button.setAttribute(
                'aria-pressed',
                String(formatDate(date) === formatDate(selectedDate))
            );

            button.dataset.date = formatDate(date);

        });

    }

    // ==================================================
    // 16.3 LADDA TRÄNINGAR FRÅN MYSQL
    // ЗАВАНТАЖЕННЯ ТРЕНУВАНЬ ІЗ MYSQL
    // ==================================================

    async function loadCalendar(date) {

        eventList.replaceChildren();

        const loading = document.createElement('li');

        loading.textContent = 'Laddar aktiviteter...';

        eventList.appendChild(loading);

        try {

            const response = await fetch(
                `/sports_club/api/get_calendar.php?date=${encodeURIComponent(formatDate(date))}`,
                {
                    cache: 'no-store'
                }
            );

            if (!response.ok) {

                throw new Error(
                    `HTTP ${response.status}`
                );

            }

            const trainings = await response.json();

            if (!Array.isArray(trainings)) {

                throw new Error(
                    trainings.error || 'Ogiltigt svar från servern'
                );

            }

            eventList.replaceChildren();

            if (trainings.length === 0) {

                const empty = document.createElement('li');

                empty.textContent = 'Inga aktiviteter denna dag';

                eventList.appendChild(empty);

                return;
            }

            trainings.forEach(training => {

                const li = document.createElement('li');

                const time = document.createElement('strong');

                time.textContent = training.tid
                    ? training.tid.substring(0, 5)
                    : '--:--';

                li.appendChild(time);

                li.appendChild(
                    document.createTextNode(
                        ` ${training.namn}` +
                        (training.team_names
                            ? ` · ${training.team_names}`
                            : '') +
                        (training.plats
                            ? ` · ${training.plats}`
                            : '')
                    )
                );

                eventList.appendChild(li);

            });

        } catch (error) {

            console.error(
                'Calendar error:',
                error
            );

            eventList.replaceChildren();

            const li = document.createElement('li');

            li.textContent = 'Kunde inte ladda kalendern';

            eventList.appendChild(li);

        }

    }

    // ==================================================
    // 16.4 VÄLJ DAG
    // ВИБІР ДНЯ
    // ==================================================

    weekDays.forEach((button, index) => {

        button.addEventListener('click', () => {

            const date = new Date(currentMonday);

            date.setDate(currentMonday.getDate() + index);

            selectedDate = date;

            updateWeek();

            loadCalendar(selectedDate);

        });

    });

    // ==================================================
    // 16.5 FÖRSTA VECKAN
    // ПОЧАТКОВИЙ ТИЖДЕНЬ
    // ==================================================

    const today = new Date();

    today.setHours(12, 0, 0, 0);

    currentMonday = getMonday(today);

    selectedDate = new Date(today);

    updateWeek();

    loadCalendar(selectedDate);

    // ==================================================
    // 16.6 VISA / DÖLJ KALENDERN
    // ЗГОРТАННЯ / РОЗГОРТАННЯ КАЛЕНДАРЯ
    // ==================================================

    if (toggle && body) {

        toggle.addEventListener('click', () => {

            const expanded =
                toggle.getAttribute('aria-expanded') === 'true';

            toggle.setAttribute(
                'aria-expanded',
                String(!expanded)
            );

            body.hidden = expanded;

            const icon = toggle.querySelector('i');

            if (icon) {

                icon.classList.toggle(
                    'bi-chevron-up',
                    !expanded
                );

                icon.classList.toggle(
                    'bi-chevron-down',
                    expanded
                );

            }

        });

    }

});
