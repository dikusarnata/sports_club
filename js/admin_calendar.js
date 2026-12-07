document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // CALENDAR ELEMENTS ЕЛЕМЕНТИ КАЛЕНДАРЯ
    // =====================================

    const yearSelect = document.getElementById('calendarYear');
    const monthSelect = document.getElementById('calendarMonth');
    const daysContainer = document.getElementById('calendarDays');
    const heading = document.getElementById('calendarHeading');
    const selectedHeading = document.getElementById('selectedDateHeading');
    const eventsContainer = document.getElementById('calendarEvents');
    const message = document.getElementById('calendarMessage');

    if (!yearSelect || !monthSelect || !daysContainer) {
        console.error('Calendar elements not found.');
        return;
    }

    const API = '/sports_club/api/';

    const months = [
        'Januari', 'Februari', 'Mars', 'April',
        'Maj', 'Juni', 'Juli', 'Augusti',
        'September', 'Oktober', 'November', 'December'
    ];

    const weekdays = [
        'Måndag', 'Tisdag', 'Onsdag',
        'Torsdag', 'Fredag', 'Lördag', 'Söndag'
    ];

    const today = new Date();

    let selectedYear = today.getFullYear();
    let selectedMonth = today.getMonth() + 1;
    let selectedDate = null;
    let monthlyEvents = [];

    // =====================================
    // API REQUEST API-запит або запит до API
    // =====================================

    async function apiRequest(url, options = {}) {

        const response = await fetch(API + url, {
            ...options,
            headers: {
                'Accept': 'application/json',

                ...(options.body ? {
                    'Content-Type': 'application/json'
                } : {}),

                ...(options.headers || {})
            }
        });

        const responseText = await response.text();

        let data;

        try {
            data = JSON.parse(responseText);
        } catch (error) {
            console.error('Invalid JSON response:', responseText);
            throw new Error(
                'Servern returnerade ogiltig JSON. Kontrollera PHP-filen.'
            );
        }

        if (!response.ok || data.success === false || data.error) {
            throw new Error(
                data.error ||
                data.message ||
                'Ett fel uppstod'
            );
        }

        return data;
    }

    // =====================================
    // INITIALIZATION ініціалізація.
    // =====================================

    for (
        let year = selectedYear - 5;
        year <= selectedYear + 5;
        year++
    ) {
        const option = document.createElement('option');
        option.value = year;
        option.textContent = year;
        yearSelect.appendChild(option);
    }

    yearSelect.value = selectedYear;
    monthSelect.value = selectedMonth;

    // =====================================
    // MESSAGES
    // =====================================

    function showMessage(text, type = 'info') {

        if (!message) return;

        message.textContent = text;
        message.className = 'alert alert-' + type;
        message.classList.remove('d-none');
    }

    function hideMessage() {

        if (!message) return;

        message.classList.add('d-none');
    }

    // =====================================
    // DATE HELPERS допоміжні функції для роботи з датами
    // =====================================

    function getWeekday(date) {

        const d = new Date(date + 'T12:00:00');

        return weekdays[(d.getDay() + 6) % 7];
    }

    function getEventType(event) {

        return (
            event.type ||
            event.record_type ||
            event.source ||
            event.typ ||
            'training'
        ).toLowerCase();
    }

    function isTraining(event) {
        return getEventType(event) === 'training';
    }

    function isCalendarEvent(event) {
        return getEventType(event) === 'event';
    }

    // =====================================
    // LOAD TEAMS Завантажити команди.
    // =====================================

    async function loadTeams(selectedTeamIds = []) {

        const teamSelect = document.getElementById('editTeams');

        if (!teamSelect) return;

        teamSelect.innerHTML =
            '<option disabled>Hämtar lag...</option>';

        try {

            const data = await apiRequest('get_teams.php');

            if (!Array.isArray(data.teams)) {
                throw new Error('Kunde inte hämta lag.');
            }

            teamSelect.innerHTML = '';

            data.teams.forEach(team => {

                const option = document.createElement('option');

                option.value = team.id;
                option.textContent = team.team_name;

                option.selected = selectedTeamIds
                    .map(Number)
                    .includes(Number(team.id));

                teamSelect.appendChild(option);

            });

        } catch (error) {

            teamSelect.innerHTML = '';
            console.error('Team loading error:', error);
            throw error;

        }
    }

    // =====================================
    // CREATE TRAINING EDIT MODAL Створити модальне вікно редагування тренування.
    // =====================================

    function createTrainingModal() {

        if (document.getElementById('trainingEditModal')) return;

        const modalHTML = `
            <div class="modal fade"
                 id="trainingEditModal"
                 tabindex="-1"
                 aria-hidden="true">

                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title">Redigera träning</h5>

                            <button type="button"
                                    class="btn-close"
                                    data-bs-dismiss="modal">
                            </button>
                        </div>

                        <div class="modal-body">

                            <div id="trainingEditError"
                                 class="alert alert-danger d-none">
                            </div>

                            <form id="trainingEditForm">

                                <input type="hidden" id="editTrainingId">

                                <div class="mb-3">
                                    <label class="form-label">Namn</label>
                                    <input type="text"
                                           id="editName"
                                           class="form-control"
                                           required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Kategori</label>
                                    <input type="text"
                                           id="editCategory"
                                           class="form-control"
                                           required>
                                </div>

                                <div class="row">

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Datum</label>
                                        <input type="date"
                                               id="editDate"
                                               class="form-control"
                                               required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Veckodag</label>
                                        <input type="text"
                                               id="editWeekday"
                                               class="form-control"
                                               readonly>
                                    </div>

                                </div>

                                <div class="row">

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Tid</label>
                                        <input type="time"
                                               id="editTime"
                                               class="form-control"
                                               required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Max deltagare</label>
                                        <input type="number"
                                               id="editMax"
                                               class="form-control"
                                               min="1"
                                               required>
                                    </div>

                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Plats</label>
                                    <input type="text"
                                           id="editPlace"
                                           class="form-control">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Välj lag</label>
                                    <select id="editTeams"
                                            class="form-select"
                                            multiple
                                            size="6">
                                    </select>

                                    <small class="text-muted">
                                        Håll Ctrl (Windows) eller Cmd (Mac)
                                        för att välja flera lag.
                                    </small>
                                </div>

                            </form>
                        </div>

                        <div class="modal-footer">

                            <button type="button"
                                    class="btn btn-secondary"
                                    data-bs-dismiss="modal">
                                Avbryt
                            </button>

                            <button type="button"
                                    id="saveTrainingButton"
                                    class="btn btn-primary">
                                Spara ändringar
                            </button>

                        </div>

                    </div>
                </div>
            </div>
        `;

        document.body.insertAdjacentHTML('beforeend', modalHTML);
    }

    // =====================================
    // CREATE EVENT MODAL Створити модальне вікно події.
    // =====================================

    function createEventModal() {

        if (document.getElementById('calendarEventModal')) return;

        const modalHTML = `
            <div class="modal fade"
                 id="calendarEventModal"
                 tabindex="-1"
                 aria-hidden="true">

                <div class="modal-dialog">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title">Kalenderhändelse</h5>

                            <button type="button"
                                    class="btn-close"
                                    data-bs-dismiss="modal">
                            </button>
                        </div>

                        <div class="modal-body">

                            <div id="calendarEventError"
                                 class="alert alert-danger d-none">
                            </div>

                            <form id="calendarEventForm">

                                <input type="hidden" id="calendarEventId">

                                <div class="mb-3">
                                    <label class="form-label">Namn</label>
                                    <input type="text"
                                           id="calendarEventName"
                                           class="form-control"
                                           required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Datum</label>
                                    <input type="date"
                                           id="calendarEventDate"
                                           class="form-control"
                                           required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Tid</label>
                                    <input type="time"
                                           id="calendarEventTime"
                                           class="form-control">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Plats</label>
                                    <input type="text"
                                           id="calendarEventPlace"
                                           class="form-control">
                                </div>

                            </form>
                        </div>

                        <div class="modal-footer">

                            <button type="button"
                                    class="btn btn-secondary"
                                    data-bs-dismiss="modal">
                                Avbryt
                            </button>

                            <button type="button"
                                    id="saveCalendarEventButton"
                                    class="btn btn-primary">
                                Spara
                            </button>

                        </div>

                    </div>
                </div>
            </div>
        `;

        document.body.insertAdjacentHTML('beforeend', modalHTML);
    }

    createTrainingModal();
    createEventModal();

    // =====================================
    // BOOTSTRAP MODALS Модальні вікна Bootstrap.
    // =====================================

    let editModal = null;
    let eventModal = null;
    let newTrainingModal = null;
    let newMatchModal = null;
    let editingMatch = null; // якщо не null, вікно матчу відкрите для редагування

    if (window.bootstrap && window.bootstrap.Modal) {

        editModal = new bootstrap.Modal(
            document.getElementById('trainingEditModal')
        );

        eventModal = new bootstrap.Modal(
            document.getElementById('calendarEventModal')
        );

        const createTrainingElement =
            document.getElementById('createTrainingModal');

        const createMatchElement =
            document.getElementById('createMatchModal');

        if (createTrainingElement) {
            newTrainingModal =
                new bootstrap.Modal(createTrainingElement);
        }

        if (createMatchElement) {
            newMatchModal =
                new bootstrap.Modal(createMatchElement);
        }

    } else {

        console.error('Bootstrap JavaScript kunde inte laddas.');

    }

    // =====================================
    // WEEKDAY AUTO UPDATE Автоматичне оновлення дня тижня.
    // =====================================

    const editDateInput = document.getElementById('editDate');

    if (editDateInput) {

        editDateInput.addEventListener('change', function () {

            if (this.value) {
                document.getElementById('editWeekday').value =
                    getWeekday(this.value);
            }

        });

    }

    // =====================================
    // LOAD CALENDAR Завантажити календар.
    // =====================================

    async function loadCalendar() {

        selectedYear = Number(yearSelect.value);
        selectedMonth = Number(monthSelect.value);

        const monthString =
            selectedYear + '-' +
            String(selectedMonth).padStart(2, '0');

        if (heading) {
            heading.textContent =
                months[selectedMonth - 1] + ' ' + selectedYear;
        }

        daysContainer.innerHTML = '';

        if (eventsContainer) {
            eventsContainer.innerHTML =
                '<p class="text-muted">Laddar aktiviteter...</p>';
        }

        hideMessage();

        try {

            const data = await apiRequest(
                'get_calendar.php?month=' +
                encodeURIComponent(monthString)
            );

            if (!Array.isArray(data)) {
                throw new Error('Ogiltigt svar från servern');
            }

            monthlyEvents = data;

            renderCalendar();

            if (
                selectedDate &&
                selectedDate.startsWith(monthString)
            ) {

                renderDayEvents(selectedDate);

            } else {

                selectedDate = null;

                if (eventsContainer) {
                    eventsContainer.innerHTML =
                        '<p class="text-muted">Välj en dag för att se aktiviteter.</p>';
                }

                if (selectedHeading) {
                    selectedHeading.textContent = 'Välj en dag';
                }

            }

        } catch (error) {

            console.error(error);

            monthlyEvents = [];

            renderCalendar();

            if (eventsContainer) {
                eventsContainer.textContent =
                    'Kunde inte ladda kalendern. Försök igen.';
            }

            showMessage(error.message, 'danger');

        }
    }

    // =====================================
    // RENDER CALENDAR Відобразити календар.
    // =====================================

    function renderCalendar() {

        const firstDay = new Date(
            selectedYear,
            selectedMonth - 1,
            1
        );

        const daysInMonth = new Date(
            selectedYear,
            selectedMonth,
            0
        ).getDate();

        const startOffset =
            (firstDay.getDay() + 6) % 7;

        let html = '';
        let day = 1;

        for (let week = 0; week < 6; week++) {

            html += '<tr>';

            for (let weekday = 0; weekday < 7; weekday++) {

                if (
                    (week === 0 && weekday < startOffset) ||
                    day > daysInMonth
                ) {

                    html += '<td></td>';

                } else {

                    const dateString =
                        selectedYear + '-' +
                        String(selectedMonth).padStart(2, '0') + '-' +
                        String(day).padStart(2, '0');

                    const hasEvents = monthlyEvents.some(
                        event => event.datum === dateString
                    );

                    const todayString =
                        today.getFullYear() + '-' +
                        String(today.getMonth() + 1).padStart(2, '0') + '-' +
                        String(today.getDate()).padStart(2, '0');

                    const isToday = dateString === todayString;
                    const isSelected = selectedDate === dateString;

                    let classes = 'calendar-day';

                    if (hasEvents) classes += ' has-events';
                    if (isToday) classes += ' is-today';
                    if (isSelected) classes += ' is-selected';

                    html += `
                        <td>
                            <button type="button"
                                    class="${classes}"
                                    data-date="${dateString}"
                                    aria-pressed="${isSelected}">
                                <strong>${day}</strong>
                                ${hasEvents
                                    ? '<span class="calendar-dot">●</span>'
                                    : ''
                                }
                            </button>
                        </td>
                    `;

                    day++;

                }

            }

            html += '</tr>';

            if (day > daysInMonth) break;

        }

        daysContainer.innerHTML = html;

        daysContainer.querySelectorAll('[data-date]')
            .forEach(button => {

                button.addEventListener('click', function () {

                    selectedDate = this.dataset.date;

                    renderCalendar();
                    renderDayEvents(selectedDate);

                });

            });

    }

    // =====================================
    // RENDER DAY EVENTS Відобразити події дня
    // =====================================

    function renderDayEvents(date) {

        selectedDate = date;

        if (!eventsContainer) return;

        const events = monthlyEvents.filter(
            event => event.datum === date
        );

        const parts = date.split('-');

        if (selectedHeading) {
            selectedHeading.textContent =
                Number(parts[2]) + ' ' +
                months[Number(parts[1]) - 1] + ' ' +
                parts[0];
        }

        eventsContainer.innerHTML = '';

        if (events.length === 0) {

            const empty = document.createElement('p');

            empty.className = 'text-muted';
            empty.textContent = 'Inga aktiviteter denna dag.';

            eventsContainer.appendChild(empty);

            return;
        }

        events.forEach(event => {

            const card = document.createElement('div');

            card.className =
                'border rounded p-3 mb-3 bg-white';

            const training = isTraining(event);
            const calendarEvent = isCalendarEvent(event);

            const title = document.createElement('h5');
            title.textContent = event.namn || 'Aktivitet';

            const typeLabel = document.createElement('span');

            typeLabel.className = training
                ? 'badge bg-primary mb-2'
                : 'badge bg-success mb-2';

            typeLabel.textContent = training
                ? 'Träning'
                : 'Evenemang';

            const details = document.createElement('p');

            details.className = 'mb-2 text-muted';

            details.textContent =
                'Tid: ' + (event.tid || '-') +
                ' | Plats: ' + (event.plats || '-');

            const team = document.createElement('p');

            team.className = 'mb-3';

            team.textContent =
                'Lag: ' + (event.team_names || 'Inget lag');

            const buttons = document.createElement('div');

            buttons.className = 'd-flex gap-2 flex-wrap';

            const editButton = document.createElement('button');

            editButton.type = 'button';
            editButton.className = 'btn btn-sm btn-primary';
            editButton.textContent = 'Redigera';

            editButton.addEventListener('click', function () {

                if (training) {
                    openTrainingEditModal(event.id);
                } else if (calendarEvent) {
                    openEventEditModal(event.id);
                } else if (getEventType(event) === 'match') {
                    openMatchEditModal(event);
                }

            });

            const deleteButton = document.createElement('button');

            deleteButton.type = 'button';
            deleteButton.className =
                'btn btn-sm btn-outline-danger';

            deleteButton.textContent = 'Ta bort';

            deleteButton.addEventListener('click', function () {

                if (training) {
                    deleteTraining(event.id, event.namn);
                } else if (calendarEvent) {
                    deleteCalendarEvent(event.id, event.namn);
                } else if (getEventType(event) === 'match') {
                    deleteMatch(event.id, event.namn);
                }

            });

            buttons.appendChild(editButton);
            buttons.appendChild(deleteButton);

            card.appendChild(typeLabel);
            card.appendChild(title);
            card.appendChild(details);
            card.appendChild(team);
            card.appendChild(buttons);

            eventsContainer.appendChild(card);

        });

    }

    // =====================================
    // EDIT TRAINING Редагувати тренування.
    // =====================================

    async function openTrainingEditModal(id) {

        if (!editModal) {
            showMessage(
                'Bootstrap JavaScript kunde inte laddas.',
                'danger'
            );
            return;
        }

        try {

            const data = await apiRequest(
                'get_training.php?id=' +
                encodeURIComponent(id)
            );

            document.getElementById('editTrainingId').value =
                data.id;

            document.getElementById('editName').value =
                data.namn || '';

            document.getElementById('editCategory').value =
                data.kategori || '';

            document.getElementById('editDate').value =
                data.datum || '';

            document.getElementById('editWeekday').value =
                data.datum ? getWeekday(data.datum) : (data.veckodag || '');

            document.getElementById('editTime').value =
                (data.tid || '').substring(0, 5);

            document.getElementById('editPlace').value =
                data.plats || '';

            document.getElementById('editMax').value =
                data.max_deltagare || 1;

            await loadTeams(data.team_ids || []);

            document.getElementById('trainingEditError')
                .classList.add('d-none');

            editModal.show();

        } catch (error) {

            showMessage(error.message, 'danger');

        }

    }

    // =====================================
    // SAVE TRAINING SAVE TRAINING
    // =====================================

    const saveTrainingButton =
        document.getElementById('saveTrainingButton');

    if (saveTrainingButton) {

        saveTrainingButton.addEventListener('click', async function () {

            const button = this;

            const errorBox =
                document.getElementById('trainingEditError');

            const teamSelect = document.getElementById('editTeams');

            const teamIds = Array.from(
                teamSelect.selectedOptions
            ).map(option => Number(option.value));

            const data = {

                id: Number(
                    document.getElementById('editTrainingId').value
                ),

                namn: document.getElementById('editName').value.trim(),

                kategori: document.getElementById('editCategory').value.trim(),

                datum: document.getElementById('editDate').value,

                tid: document.getElementById('editTime').value,

                plats: document.getElementById('editPlace').value.trim(),

                max_deltagare: Number(
                    document.getElementById('editMax').value
                ),

                team_ids: teamIds

            };

            if (
                !data.id ||
                !data.namn ||
                !data.kategori ||
                !data.datum ||
                !data.tid ||
                !data.max_deltagare
            ) {

                errorBox.textContent =
                    'Fyll i alla obligatoriska fält.';

                errorBox.classList.remove('d-none');

                return;
            }

            button.disabled = true;
            button.textContent = 'Sparar...';

            try {

                await apiRequest('update_training.php', {
                    method: 'POST',
                    body: JSON.stringify(data)
                });

                editModal.hide();

                showMessage(
                    'Träningen har uppdaterats.',
                    'success'
                );

                await loadCalendar();

            } catch (error) {

                errorBox.textContent = error.message;
                errorBox.classList.remove('d-none');

            } finally {

                button.disabled = false;
                button.textContent = 'Spara ändringar';

            }

        });

    }

    // =====================================
    // DELETE TRAINING Видалити тренування.
    // =====================================

    async function deleteTraining(id, name) {

        const confirmed = confirm(
            'Vill du verkligen ta bort träningen "' +
            (name || 'Aktivitet') +
            '"?\n\nAlla kopplingar till lagen kommer också att tas bort.'
        );

        if (!confirmed) return;

        try {

            await apiRequest('delete_training.php', {
                method: 'POST',
                body: JSON.stringify({
                    id: Number(id)
                })
            });

            showMessage(
                'Träningen har tagits bort.',
                'success'
            );

            await loadCalendar();

        } catch (error) {

            showMessage(error.message, 'danger');

        }

    }

    // =====================================
    // CREATE NEW EVENT Створити нову подію.
    // =====================================

    function openNewEventModal() {

        if (!eventModal) {
            showMessage(
                'Bootstrap JavaScript kunde inte laddas.',
                'danger'
            );
            return;
        }

        document.getElementById('calendarEventForm').reset();

        document.getElementById('calendarEventId').value = '';

        document.getElementById('calendarEventDate').value =
            selectedDate || (
                selectedYear + '-' +
                String(selectedMonth).padStart(2, '0') + '-01'
            );

        document.getElementById('calendarEventError')
            .classList.add('d-none');

        eventModal.show();

    }

    // =====================================
    // REDIGERA EVENEMANG Редагувати подію.
    // =====================================

    async function openEventEditModal(id) {

        if (!eventModal) {
            showMessage(
                'Bootstrap JavaScript kunde inte laddas.',
                'danger'
            );
            return;
        }

        try {

            const data = await apiRequest(
                'get_event.php?id=' +
                encodeURIComponent(id)
            );

            document.getElementById('calendarEventId').value =
                data.id;

            document.getElementById('calendarEventName').value =
                data.namn || '';

            document.getElementById('calendarEventDate').value =
                data.datum || '';

            document.getElementById('calendarEventTime').value =
                (data.tid || '').substring(0, 5);

            document.getElementById('calendarEventPlace').value =
                data.plats || '';

            document.getElementById('calendarEventError')
                .classList.add('d-none');

            eventModal.show();

        } catch (error) {

            showMessage(error.message, 'danger');

        }

    }

    // =====================================
    // SPARA EVENEMANG (Зберегти подію).
    // =====================================

    const saveEventButton =
        document.getElementById('saveCalendarEventButton');

    if (saveEventButton) {

        saveEventButton.addEventListener('click', async function () {

            const button = this;

            const errorBox =
                document.getElementById('calendarEventError');

            const id =
                document.getElementById('calendarEventId').value;

            const data = {

                id: id ? Number(id) : null,

                namn: document.getElementById('calendarEventName')
                    .value.trim(),

                datum: document.getElementById('calendarEventDate')
                    .value,

                tid: document.getElementById('calendarEventTime')
                    .value,

                plats: document.getElementById('calendarEventPlace')
                    .value.trim()

            };

            if (!data.namn || !data.datum) {

                errorBox.textContent =
                    'Ange namn och datum.';

                errorBox.classList.remove('d-none');

                return;
            }

            button.disabled = true;
            button.textContent = 'Sparar...';

            try {

                if (data.id) {

                    await apiRequest('update_event.php', {
                        method: 'POST',
                        body: JSON.stringify(data)
                    });

                } else {

                    await apiRequest('create_event.php', {
                        method: 'POST',
                        body: JSON.stringify(data)
                    });

                }

                eventModal.hide();

                showMessage(
                    'Evenemanget har sparats.',
                    'success'
                );

                await loadCalendar();

            } catch (error) {

                errorBox.textContent = error.message;
                errorBox.classList.remove('d-none');

            } finally {

                button.disabled = false;
                button.textContent = 'Spara';

            }

        });

    }

    // =====================================
    // REDIGERA / TA BORT MATCH (Редагувати / Видалити матч).
    // =====================================
    async function openMatchEditModal(m) {
        editingMatch = m;
        await loadTeamsForNewMatch();
        document.getElementById('newMatchHomeTeam').value = m.team_id;
        document.getElementById('newMatchOpponent').value = m.opponent || '';
        document.getElementById('newMatchDate').value = m.datum;
        document.getElementById('newMatchTime').value = (m.tid || '').substring(0, 5);
        document.getElementById('newMatchPlace').value = m.plats || '';
        document.getElementById('newMatchCompetition').value = m.competition || '';
        document.getElementById('newMatchNotes').value = m.description || '';
        newMatchModal.show();
    }

    async function deleteMatch(id, name) {
        if (!confirm('Ta bort matchen "' + (name || '') + '"?')) return;
        try {
            await apiRequest('delete_match.php', {
                method: 'POST',
                body: JSON.stringify({ id: Number(id) })
            });
            showMessage('Matchen har tagits bort.', 'success');
            await loadCalendar();
        } catch (error) {
            showMessage(error.message, 'danger');
        }
    }

    // =====================================
    // TA BORT EVENEMANG (Видалити подію).
    // =====================================

    async function deleteCalendarEvent(id, name) {

        const confirmed = confirm(
            'Vill du verkligen ta bort evenemanget "' +
            (name || 'Evenemang') +
            '"?'
        );

        if (!confirmed) return;

        try {

            await apiRequest('delete_event.php', {
                method: 'POST',
                body: JSON.stringify({
                    id: Number(id)
                })
            });

            showMessage(
                'Evenemanget har tagits bort.',
                'success'
            );

            await loadCalendar();

        } catch (error) {

            showMessage(error.message, 'danger');

        }

    }

    // =====================================
    // SKAPA TRÄNING OCH MATCH (Створити тренування та матч).
    // =====================================

    async function loadTeamsForNewTraining() {

        const select =
            document.getElementById('newTrainingTeams');

        if (!select) {
            throw new Error('Team-select kunde inte hittas.');
        }

        select.innerHTML = '';

        const data = await apiRequest('get_teams.php');

        if (!Array.isArray(data.teams)) {
            throw new Error('Kunde inte hämta lag.');
        }

        data.teams.forEach(team => {

            const option = document.createElement('option');

            option.value = team.id;
            option.textContent = team.team_name;

            select.appendChild(option);

        });

    }

    async function loadTeamsForNewMatch() {

        const select =
            document.getElementById('newMatchHomeTeam');

        if (!select) {
            throw new Error('Team-select kunde inte hittas.');
        }

        select.innerHTML =
            '<option value="">Välj vårt lag</option>';

        const data = await apiRequest('get_teams.php');

        if (!Array.isArray(data.teams)) {
            throw new Error('Kunde inte hämta lag.');
        }

        data.teams.forEach(team => {

            const option = document.createElement('option');

            option.value = team.id;
            option.textContent = team.team_name;

            select.appendChild(option);

        });

    }

    // =====================================
    // KNAPP FÖR ATT SKAPA EVENEMANG (Кнопка створення події).
    // =====================================

    const createEventButton =
        document.getElementById('createCalendarEventBtn');

    if (createEventButton) {

        createEventButton.addEventListener('click', function () {
            openNewEventModal();
        });

    }

    // =====================================
    // KNAPP FÖR ATT SKAPA TRÄNING (Кнопка створення тренування).
    // =====================================

    const createTrainingButton =
        document.getElementById('createCalendarTrainingBtn');

    if (createTrainingButton) {

        createTrainingButton.addEventListener('click', async function () {

            if (!newTrainingModal) {
                showMessage(
                    'Bootstrap JavaScript kunde inte laddas eller createTrainingModal saknas.',
                    'danger'
                );
                return;
            }

            const form =
                document.getElementById('createTrainingForm');

            if (form) form.reset();

            const errorBox =
                document.getElementById('newTrainingError');

            if (errorBox) errorBox.classList.add('d-none');

            const dateInput =
                document.getElementById('newTrainingDate');

            if (dateInput) {
                dateInput.value = selectedDate || '';
            }

            try {

                await loadTeamsForNewTraining();
                newTrainingModal.show();

            } catch (error) {

                showMessage(error.message, 'danger');

            }

        });

    }
	
	
   // =====================================
   // SPARA NY TRÄNING (Зберегти нове тренування).
   // =====================================

   const saveNewTrainingButton =
       document.getElementById('saveNewTrainingButton');

   if (saveNewTrainingButton) {

       saveNewTrainingButton.addEventListener('click', async function () {

           const button = this;

           // Отримуємо форму створення тренування
           const form =
               document.getElementById('createTrainingForm');

           // Отримуємо блок для відображення помилок
           const errorBox =
               document.getElementById('newTrainingError');

           // Перевіряємо наявність форми
           if (!form) {
               console.error('Create training form not found.');

               showMessage(
                   'Formuläret kunde inte hittas.',
                   'danger'
               );

               return;
           }

           // Перевіряємо обов'язкові поля форми
           if (!form.checkValidity()) {
               form.reportValidity();
               return;
           }

           // Отримуємо список вибраних команд
           const teamSelect =
               document.getElementById('newTrainingTeams');

           if (!teamSelect) {
               showMessage(
                   'Kunde inte hitta laglistan.',
                   'danger'
               );
               return;
           }

           // Збираємо дані нового тренування
           const data = {

               // Назва тренування
               name: document.getElementById('newTrainingName').value.trim(),

               // Категорія тренування
               category: document.getElementById('newTrainingCategory').value,

               // Дата проведення
               training_date: document.getElementById('newTrainingDate').value,

               // Час проведення
               training_time: document.getElementById('newTrainingTime').value,

               // Максимальна кількість учасників
               max_participants: Number(
                   document.getElementById('newTrainingMax').value
               ),

               // Місце проведення
               location: document.getElementById('newTrainingPlace').value.trim(),

               // ID вибраних команд
               team_ids: Array.from(
                   teamSelect.selectedOptions
               ).map(option => Number(option.value))

           };

           // Додаткова перевірка обов'язкових даних
           if (
               !data.name ||
               !data.category ||
               !data.training_date ||
               !data.training_time ||
               !Number.isInteger(data.max_participants) ||
               data.max_participants < 1
           ) {

               if (errorBox) {
                   errorBox.textContent =
                       'Fyll i alla obligatoriska fält.';

                   errorBox.classList.remove('d-none');
               } else {
                   showMessage(
                       'Fyll i alla obligatoriska fält.',
                       'danger'
                   );
               }

               return;
           }

           // Блокуємо кнопку під час збереження
           button.disabled = true;
           button.textContent = 'Sparar...';

           if (errorBox) {
               errorBox.classList.add('d-none');
           }

           try {

               // Надсилаємо дані до PHP-файлу
               await apiRequest('create_training.php', {
                   method: 'POST',
                   body: JSON.stringify(data)
               });

               // Закриваємо модальне вікно
               if (newTrainingModal) {
                   newTrainingModal.hide();
               }

               // Очищаємо форму після успішного збереження
               form.reset();

               // Повідомлення про успішне створення
               showMessage(
                   'Träningen har skapats.',
                   'success'
               );

               // Оновлюємо календар
               await loadCalendar();

           } catch (error) {

               // Виводимо помилку в консоль
               console.error(
                   'Помилка збереження тренування:',
                   error
               );

               // Показуємо помилку користувачу
               if (errorBox) {

                   errorBox.textContent = error.message;
                   errorBox.classList.remove('d-none');

               } else {

                   showMessage(error.message, 'danger');

               }

           } finally {

               // Розблоковуємо кнопку
               button.disabled = false;

               // Повертаємо початковий напис кнопки
               button.innerHTML =
                   '<i class="bi bi-save"></i> Spara träning';

           }

       });

   } else {

       console.warn(
           'saveNewTrainingButton kunde inte hittas.'
       );

   }

	

    // =====================================
 // KNAPP FÖR ATT SKAPA MATCH (Кнопка створення матчу).
    // =====================================

    const createMatchButton =
        document.getElementById('createCalendarMatchBtn');

    if (createMatchButton) {

        createMatchButton.addEventListener('click', async function () {

            if (!newMatchModal) {
                showMessage(
                    'Bootstrap JavaScript kunde inte laddas eller createMatchModal saknas.',
                    'danger'
                );
                return;
            }

            const form =
                document.getElementById('createMatchForm');

            if (form) form.reset();

            const errorBox =
                document.getElementById('newMatchError');

            if (errorBox) errorBox.classList.add('d-none');

            const dateInput =
                document.getElementById('newMatchDate');

            if (dateInput) {
                dateInput.value = selectedDate || '';
            }

            try {

                await loadTeamsForNewMatch();
                newMatchModal.show();

            } catch (error) {

                showMessage(error.message, 'danger');

            }

        });

    }

    const matchModalElement = document.getElementById('createMatchModal');
    if (matchModalElement) {
        matchModalElement.addEventListener('hidden.bs.modal', function () {
            editingMatch = null;
        });
    }

    // =====================================
    // SPARA NY MATCH (Зберегти новий матч).
    // =====================================

    const saveNewMatchButton =
        document.getElementById('saveNewMatchButton');

    if (saveNewMatchButton) {

        saveNewMatchButton.addEventListener('click', async function () {

            const button = this;

            const form =
                document.getElementById('createMatchForm');

            const errorBox =
                document.getElementById('newMatchError');

            // Перевірка наявності форми та блоку помилок
            if (!form || !errorBox) {
                console.error('Match form or error box not found.');
                return;
            }

            // Перевірка обов'язкових полів
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            const data = {

                // ID нашої команди
                team_id: Number(
                    document.getElementById('newMatchHomeTeam').value
                ),

                // Назва команди суперника — вводиться вручну
                opponent: document.getElementById('newMatchOpponent')
                    .value.trim(),

                // Дата матчу
                match_date: document.getElementById('newMatchDate').value,

                // Час матчу
                match_time: document.getElementById('newMatchTime').value,

                // Місце проведення
                location: document.getElementById('newMatchPlace')
                    .value.trim(),

                // Назва змагання
                competition: document.getElementById('newMatchCompetition')
                    .value.trim(),

                // Додаткова інформація
                description: document.getElementById('newMatchNotes')
                    .value.trim()
            };

            // Перевірка обов'язкових полів
            if (
                !data.team_id ||
                !data.opponent ||
                !data.match_date ||
                !data.match_time
            ) {

                errorBox.textContent =
                    'Заповніть усі обов’язкові поля.';

                errorBox.classList.remove('d-none');
                return;
            }

            button.disabled = true;
            button.textContent = 'Зберігаємо...';

            errorBox.classList.add('d-none');

            try {

                if (editingMatch) {
                    data.id = editingMatch.id;
                    data.status = editingMatch.status || '';
                    data.score_us = editingMatch.score_us;
                    data.score_opponent = editingMatch.score_opponent;
                }
                await apiRequest(editingMatch ? 'update_match.php' : 'create_match.php', {
                    method: 'POST',
                    body: JSON.stringify(data)
                });

                // Закриваємо модальне вікно
                newMatchModal.hide();
                editingMatch = null;

                // Повідомлення про успішне збереження
                showMessage(
                    'Матч успішно створено.',
                    'success'
                );

                // Оновлюємо календар
                await loadCalendar();

            } catch (error) {

                console.error('Помилка збереження матчу:', error);

                errorBox.textContent = error.message;
                errorBox.classList.remove('d-none');

            } finally {

                button.disabled = false;
                button.innerHTML =
                    '<i class="bi bi-save"></i> Spara match';

            }

        });

    }

    // =====================================
  //MÅNADSNAVIGERING (Навігація між місяцями).
    // =====================================

    function updatePeriod(year, month, keepDate = false) {

        const exists = Array.from(yearSelect.options)
            .some(option => Number(option.value) === year);

        if (!exists) {

            const option = document.createElement('option');

            option.value = year;
            option.textContent = year;

            yearSelect.appendChild(option);

        }

        yearSelect.value = year;
        monthSelect.value = month;

        if (!keepDate) {
            selectedDate = null;
        }

        loadCalendar();

    }

    // =====================================
    //FÖREGÅENDE MÅNAD (Попередній місяць).
    // =====================================

    const prevButton =
        document.getElementById('calendarPrev');

    if (prevButton) {

        prevButton.addEventListener('click', function () {

            let month = Number(monthSelect.value) - 1;
            let year = Number(yearSelect.value);

            if (month < 1) {
                month = 12;
                year--;
            }

            updatePeriod(year, month);

        });

    }

    // =====================================
 //NÄSTA MÅNAD (Наступний місяць).
    // =====================================

    const nextButton =
        document.getElementById('calendarNext');

    if (nextButton) {

        nextButton.addEventListener('click', function () {

            let month = Number(monthSelect.value) + 1;
            let year = Number(yearSelect.value);

            if (month > 12) {
                month = 1;
                year++;
            }

            updatePeriod(year, month);

        });

    }

    // =====================================
    //: IDAG (Сьогодні).
    // =====================================

    const todayButton =
        document.getElementById('calendarToday');

    if (todayButton) {

        todayButton.addEventListener('click', function () {

            const dateString =
                today.getFullYear() + '-' +
                String(today.getMonth() + 1).padStart(2, '0') + '-' +
                String(today.getDate()).padStart(2, '0');

            selectedDate = dateString;

            updatePeriod(
                today.getFullYear(),
                today.getMonth() + 1,
                true
            );

        });

    }

    // =====================================
    // ÅRSBYTE (Зміна року).
    // =====================================

    yearSelect.addEventListener('change', function () {

        selectedDate = null;
        loadCalendar();

    });

    // =====================================
    //MÅNADSBYTE (Зміна місяця).
    // =====================================

    monthSelect.addEventListener('change', function () {

        selectedDate = null;
        loadCalendar();

    });

    // =====================================
    // ÖPPNA KALENDERN (Відкрити календар).
    // =====================================

    loadCalendar();

});