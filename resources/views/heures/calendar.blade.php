@extends('layouts.app')


@section('content')

    <body
        class="text-base bg-body-bg text-body font-public dark:text-zink-100 dark:bg-zink-800 group-data-[skin=bordered]:bg-body-bordered group-data-[skin=bordered]:dark:bg-zink-700">
        <div class="group-data-[sidebar-size=sm]:min-h-sm group-data-[sidebar-size=sm]:relative">


            <div class="relative min-h-screen group-data-[sidebar-size=sm]:min-h-sm">

                <div
                    class="group-data-[sidebar-size=lg]:ltr:md:ml-vertical-menu group-data-[sidebar-size=lg]:rtl:md:mr-vertical-menu group-data-[sidebar-size=md]:ltr:ml-vertical-menu-md group-data-[sidebar-size=md]:rtl:mr-vertical-menu-md group-data-[sidebar-size=sm]:ltr:ml-vertical-menu-sm group-data-[sidebar-size=sm]:rtl:mr-vertical-menu-sm pt-[calc(theme('spacing.header')_*_1)] pb-[calc(theme('spacing.header')_*_0.8)] px-4 group-data-[navbar=bordered]:pt-[calc(theme('spacing.header')_*_1.3)] group-data-[navbar=hidden]:pt-0 group-data-[layout=horizontal]:mx-auto group-data-[layout=horizontal]:max-w-screen-2xl group-data-[layout=horizontal]:px-0 group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:ltr:md:ml-auto group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:rtl:md:mr-auto group-data-[layout=horizontal]:md:pt-[calc(theme('spacing.header')_*_1.6)] group-data-[layout=horizontal]:px-3 group-data-[layout=horizontal]:group-data-[navbar=hidden]:pt-[calc(theme('spacing.header')_*_0.9)]">
                    <div class="container-fluid group-data-[content=boxed]:max-w-boxed mx-auto">

                        <div class="flex flex-col gap-2 py-4 md:flex-row md:items-center print:hidden">
                            <div class="grow">
                                <h5 class="text-16">Overtime Calendar</h5>
                            </div>
                            <ul class="flex items-center gap-2 text-sm font-normal shrink-0">
                                <li
                                    class="relative before:content-['\ea54'] before:font-remix ltr:before:-right-1 rtl:before:-left-1  before:absolute before:text-[18px] before:-top-[3px] ltr:pr-4 rtl:pl-4 before:text-slate-400 dark:text-zink-200">
                                    <a href="#!" class="text-slate-400 dark:text-zink-200">Overtime</a>
                                </li>
                                <li class="text-slate-700 dark:text-zink-100">
                                    Overtime Calendar
                                </li>
                            </ul>
                        </div>
                        <div class="grid grid-cols-1 gap-x-5 xl:grid-cols-12">
                            <div class="xl:col-span-12">
                                <div class="card" id="usersTable">
                                    <div class="card-body">
                                        <div class="flex items-center justify-between mb-4">
                                            <h6 class="text-15">Overtime Calendar</h6>
                                            <div class="flex items-center gap-3">
                                                <button id="btnAdd" class="btn bg-custom-500 text-white">Add new
                                                    Overtime</button>
                                            </div>
                                        </div>

                                        <div id="calendar"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <div id="heureModal" class="fixed inset-0 hidden items-center justify-center z-[9999]">
            <div class="absolute inset-0 bg-black/60" data-backdrop></div>
            <div class="relative w-[92vw] max-w-[40rem] bg-white dark:bg-zink-600 rounded-2xl shadow-xl p-4">
                <div class="flex items-center justify-between mb-3">
                    <h6 id="modalTitle" class="text-15">ساعات إضافية</h6>
                    <button id="btnClose" class="text-slate-500 hover:text-red-500">&times;</button>
                </div>

                <form id="heureForm">
                    @csrf
                    <input type="hidden" id="record_id">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

                        <div class="mb-3 md:col-span-2">
                            <label class="inline-block mb-2 text-base font-medium">Employé</label>
                            <select name="user_id" id="user_id"
                                class="form-select w-full dark:bg-zink-700 dark:text-white" required>
                                @foreach ($users as $u)
                                    <option value="{{ $u->id }}">{{ $u->first_name }} {{ $u->name }}</option>
                                @endforeach
                            </select>
                            <p class="text-sm text-red-600 mt-1" data-err="user_id"></p>
                        </div>

                        <div class="mb-3">
                            <label class="inline-block mb-2 text-base font-medium">Date</label>
                            <input type="text" id="date" name="date"
                                class="form-input dark:bg-zink-700 dark:text-white" required readonly>
                            <p class="text-sm text-red-600 mt-1" data-err="date"></p>
                        </div>

                        <div class="mb-3">
                            <label class="inline-block mb-2 text-base font-medium">Taux</label>
                            <select id="taux" name="taux"
                                class="form-select w-full dark:bg-zink-700 dark:text-white" required>
                                @foreach ([25, 50, 100] as $tx)
                                    <option value="{{ $tx }}">{{ $tx }}%</option>
                                @endforeach
                            </select>
                            <p class="text-sm text-red-600 mt-1" data-err="taux"></p>
                        </div>

                        <div class="mb-3">
                            <label class="inline-block mb-2 text-base font-medium">Avant 08:30 (min)</label>
                            <input type="number" id="minutes_avant_0830" name="minutes_avant_0830"
                                class="form-input calc-mins" min="0" max="180" step="1" value="0"
                                required>
                            <p class="text-sm text-red-600 mt-1" data-err="minutes_avant_0830"></p>
                        </div>

                        <div class="mb-3">
                            <label class="inline-block mb-2 text-base font-medium">Pause midi (min)</label>
                            <input type="number" id="minutes_pause_midi" name="minutes_pause_midi"
                                class="form-input calc-mins" min="0" max="90" step="1" value="0"
                                required>
                            <p class="text-sm text-red-600 mt-1" data-err="minutes_pause_midi"></p>
                        </div>

                        <div class="mb-3">
                            <label class="inline-block mb-2 text-base font-medium">Après 17:00 (min)</label>
                            <input type="number" id="minutes_apres_1700" name="minutes_apres_1700"
                                class="form-input calc-mins" min="0" max="300" step="1" value="0"
                                required>
                            <p class="text-sm text-red-600 mt-1" data-err="minutes_apres_1700"></p>
                        </div>

                        <div class="mb-3 flex items-center gap-6 md:col-span-2">
                            <label class="inline-flex items-center">
                                <input type="checkbox" id="est_samedi" name="est_samedi" value="1"
                                    class="form-checkbox text-custom-500">
                                <span class="ml-2">Samedi</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="checkbox" id="est_jour_ferie" name="est_jour_ferie" value="1"
                                    class="form-checkbox text-custom-500">
                                <span class="ml-2">Jour férié</span>
                            </label>
                        </div>

                        <div class="mb-3 md:col-span-2">
                            <label class="inline-block mb-2 text-base font-medium">Commentaire</label>
                            <textarea id="commentaire" name="commentaire" rows="2"
                                class="form-input w-full dark:bg-zink-700 dark:text-white" placeholder="Optionnel..."></textarea>
                            <p class="text-sm text-red-600 mt-1" data-err="commentaire"></p>
                        </div>
                    </div>

                    <div class="text-sm text-slate-600 dark:text-zink-200 mb-3">
                        Total: <span id="totalMinutes">0</span> min = <span id="totalHours">0.00</span> h
                    </div>

                    <div class="flex justify-between">
                        <button type="button" id="btnDelete"
                            class="btn bg-red-100 text-red-600 hidden">Supprimer</button>
                        <div class="flex gap-2">
                            <button type="button" id="btnCancel" class="btn bg-slate-100">Annuler</button>
                            <button type="submit" id="btnSave"
                                class="btn bg-custom-500 text-white">Enregistrer</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
        <style>
            .fc {
                z-index: 1;
            }

            .sidebar,
            .drawer,
            .offcanvas {
                z-index: 50;
            }

            #heureModal {
                z-index: 9999;
            }
        </style>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const calendarEl = document.getElementById('calendar');

                const modal = document.getElementById('heureModal');
                const backdrop = modal.querySelector('[data-backdrop]');
                const form = document.getElementById('heureForm');

                const recordId = document.getElementById('record_id');
                const userId = document.getElementById('user_id');
                const dateInput = document.getElementById('date');
                const taux = document.getElementById('taux');
                const av0830 = document.getElementById('minutes_avant_0830');
                const midi = document.getElementById('minutes_pause_midi');
                const ap1700 = document.getElementById('minutes_apres_1700');
                const chkSamedi = document.getElementById('est_samedi');
                const chkFerie = document.getElementById('est_jour_ferie');
                const commentaire = document.getElementById('commentaire');
                const btnDelete = document.getElementById('btnDelete');
                const totalMinEl = document.getElementById('totalMinutes');
                const totalHoursEl = document.getElementById('totalHours');

                const openModal = () => {
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                    document.body.style.overflow = 'hidden';
                };
                const closeModal = () => {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                    document.body.style.overflow = '';
                    clearFormErrors();
                };
                document.getElementById('btnClose').onclick = closeModal;
                document.getElementById('btnCancel').onclick = closeModal;
                backdrop.addEventListener('click', closeModal);

                function recalc() {
                    const total = (+av0830.value || 0) + (+midi.value || 0) + (+ap1700.value || 0);
                    totalMinEl.textContent = total;
                    totalHoursEl.textContent = (total / 60).toFixed(2);
                }
                [av0830, midi, ap1700].forEach(i => i.addEventListener('input', recalc));

                function clearForm() {
                    recordId.value = '';
                    form.reset();
                    av0830.value = 0;
                    midi.value = 0;
                    ap1700.value = 0;
                    recalc();
                    btnDelete.classList.add('hidden');
                }

                function clearFormErrors() {
                    document.querySelectorAll('[data-err]').forEach(el => el.textContent = '');
                }

                flatpickr("#date", {
                    dateFormat: "Y-m-d",
                    maxDate: "today",
                    disable: [d => d.getDay() === 0]
                });

                const calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'dayGridMonth',
                    height: 'auto',
                    timeZone: 'Europe/Paris',
                    locale: 'fr',
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
                    },
                    weekNumbers: true,
                    businessHours: {
                        daysOfWeek: [1, 2, 3, 4, 5],
                        startTime: '08:00',
                        endTime: '18:30'
                    },
                    nowIndicator: true,
                    selectable: true,

                    dateClick: (info) => {
                        const dateStr = info.dateStr;
                        const dayGrouped = calendar.getEvents().filter(ev => ev.startStr.slice(0, 10) ===
                            dateStr);
                        if (dayGrouped.length === 0) {
                            clearForm();
                            dateInput.value = dateStr;
                            document.getElementById('modalTitle').textContent = 'Ajouter des heures';
                            openModal();
                            return;
                        }
                        const dayEventsRaw = [];
                        dayGrouped.forEach(gev => {
                            const ex = gev.extendedProps || {};
                            (ex.records || []).forEach(r => {
                                dayEventsRaw.push({
                                    startStr: ex.date,
                                    backgroundColor: ex.color,
                                    color: ex.color,
                                    extendedProps: {
                                        ...r,
                                        user_id: ex.user_id,
                                        full_name: ex.full_name
                                    }
                                });
                            });
                        });
                        openDayManager(dateStr, dayEventsRaw);
                    },


                    eventClick: (info) => {
                        const ex = info.event.extendedProps || {};
                        const dayEventsRaw = (ex.records || []).map(r => ({
                            startStr: ex.date,
                            backgroundColor: ex.color,
                            color: ex.color,
                            extendedProps: {
                                ...r,
                                user_id: ex.user_id,
                                full_name: ex.full_name
                            }
                        }));
                        openDayManager(ex.date, dayEventsRaw);
                    },


                    eventSources: [{
                        events: async (fetchInfo, success, failure) => {
                            try {
                                const res = await fetch("{{ route('heures.events') }}", {
                                    headers: {
                                        'Accept': 'application/json'
                                    }
                                });
                                const raw = await res.json();

                                const groups = new Map();

                                raw.forEach(ev => {
                                    const ex = ev.extendedProps || {};
                                    const dateStr = (ex.date || ev.start || ev.startStr ||
                                        '').slice(0, 10);
                                    if (!dateStr || !ex.user_id) return;

                                    const key = `${dateStr}__${ex.user_id}`;
                                    if (!groups.has(key)) {
                                        groups.set(key, {
                                            date: dateStr,
                                            user_id: ex.user_id,
                                            full_name: ex.full_name,
                                            color: ev.backgroundColor || ev.color ||
                                                '#3b82f6',
                                            recMap: new Map()
                                        });
                                    }

                                    const g = groups.get(key);
                                    const rid = ex.record_id ||
                                        `${dateStr}_${ex.user_id}_noid`;

                                    if (!g.recMap.has(rid)) {
                                        g.recMap.set(rid, {
                                            record_id: rid,
                                            date: dateStr,
                                            minutes_avant_0830: ex
                                                .minutes_avant_0830 || 0,
                                            minutes_pause_midi: ex
                                                .minutes_pause_midi || 0,
                                            minutes_apres_1700: ex
                                                .minutes_apres_1700 || 0,
                                            est_samedi: !!ex.est_samedi,
                                            est_jour_ferie: !!ex.est_jour_ferie,
                                            commentaire: ex.commentaire || ''
                                        });
                                    } else {
                                        const r = g.recMap.get(rid);
                                        r.minutes_avant_0830 = Math.max(r
                                            .minutes_avant_0830, ex
                                            .minutes_avant_0830 || 0);
                                        r.minutes_pause_midi = Math.max(r
                                            .minutes_pause_midi, ex
                                            .minutes_pause_midi || 0);
                                        r.minutes_apres_1700 = Math.max(r
                                            .minutes_apres_1700, ex
                                            .minutes_apres_1700 || 0);
                                        r.est_samedi = r.est_samedi || !!ex.est_samedi;
                                        r.est_jour_ferie = r.est_jour_ferie || !!ex
                                            .est_jour_ferie;
                                        if (ex.commentaire && !r.commentaire.includes(ex
                                                .commentaire)) {
                                            r.commentaire = (r.commentaire ? (r
                                                    .commentaire + ' | ') : '') + ex
                                                .commentaire;
                                        }
                                    }
                                });

                                const groupedEvents = Array.from(groups.values()).map(g => {
                                    const records = Array.from(g.recMap.values());
                                    const total = records.reduce((s, r) =>
                                        s + r.minutes_avant_0830 + r
                                        .minutes_pause_midi + r.minutes_apres_1700, 0);

                                    return {
                                        id: `g_${g.date}_${g.user_id}`,
                                        start: g.date,
                                        allDay: true,
                                        title: g.full_name,
                                        backgroundColor: g.color,
                                        borderColor: g.color,
                                        textColor: '#0f172a',
                                        extendedProps: {
                                            date: g.date,
                                            user_id: g.user_id,
                                            full_name: g.full_name,
                                            color: g.color,
                                            total_minutes: total,
                                            records
                                        }
                                    };
                                });

                                success(groupedEvents);
                            } catch (e) {
                                failure(e);
                            }
                        }
                    }],

                    eventTimeFormat: {
                        hour: '2-digit',
                        minute: '2-digit',
                        hour12: false
                    },
                    dayMaxEvents: true,

                    eventContent: (arg) => {
                        const total = arg.event.extendedProps?.total_minutes ?? 0;
                        const inner = document.createElement('div');
                        inner.style.whiteSpace = 'nowrap';
                        inner.textContent = `${arg.event.title} — ${total} min`;
                        return {
                            domNodes: [inner]
                        };
                    },

                });

                calendar.render();

                const btnAdd = document.getElementById('btnAdd');
                if (btnAdd) {
                    btnAdd.addEventListener('click', () => {
                        clearForm();
                        document.getElementById('modalTitle').textContent = 'Ajouter des heures';
                        openModal();
                    });
                }

                form.addEventListener('submit', async e => {
                    e.preventDefault();
                    clearFormErrors();

                    const id = recordId.value;
                    const payload = new FormData(form);
                    const url = id ? "{{ url('/heures') }}/" + id : "{{ route('heures.store') }}";
                    if (id) payload.append('_method', 'PUT');

                    try {
                        const res = await fetch(url, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: payload
                        });
                        if (res.ok) {
                            closeModal();
                            calendar.refetchEvents();
                        } else {
                            const data = await res.json();
                            if (data.errors) {
                                Object.entries(data.errors).forEach(([k, msgs]) => {
                                    const el = document.querySelector(`[data-err="${k}"]`);
                                    if (el) el.textContent = msgs.join(', ');
                                });
                            } else {
                                alert('Erreur: ' + (data.message || res.status));
                            }
                        }
                    } catch {
                        alert('Erreur réseau');
                    }
                });

                btnDelete.addEventListener('click', async () => {
                    if (!recordId.value) return;
                    if (!confirm('Supprimer cet enregistrement ?')) return;
                    try {
                        const res = await fetch("{{ url('/heures') }}/" + recordId.value, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: new URLSearchParams({
                                _method: 'DELETE'
                            })
                        });
                        if (res.ok) {
                            closeModal();
                            calendar.refetchEvents();
                        } else {
                            const data = await res.json();
                            alert('Erreur: ' + (data.message || res.status));
                        }
                    } catch {
                        alert('Erreur réseau');
                    }
                });

                function openEditFor(ex) {
                    clearForm();
                    recordId.value = ex.record_id || '';
                    userId.value = ex.user_id || '';
                    dateInput.value = ex.date || '';
                    taux.value = ex.taux || 25;
                    av0830.value = ex.minutes_avant_0830 || 0;
                    midi.value = ex.minutes_pause_midi || 0;
                    ap1700.value = ex.minutes_apres_1700 || 0;
                    chkSamedi.checked = !!ex.est_samedi;
                    chkFerie.checked = !!ex.est_jour_ferie;
                    commentaire.value = ex.commentaire || '';
                    recalc();
                    document.getElementById('modalTitle').textContent = 'Modifier — ' + (ex.full_name || '');
                    btnDelete.classList.remove('hidden');
                    openModal();
                }

                function showUserPicker(dateStr, users) {
                    const overlay = document.createElement('div');
                    overlay.className = 'fixed inset-0 z-[9998] bg-black/40 flex items-center justify-center';
                    overlay.innerHTML = `
                    <div class="bg-white dark:bg-zink-700 rounded-md p-4 w-full max-w-md">
                        <div class="flex items-center justify-between mb-3">
                        <h6 class="text-15">Sélectionner un employé (${dateStr})</h6>
                        <button class="text-slate-500 hover:text-red-500" data-close>&times;</button>
                        </div>
                        <div class="space-y-2" id="userPickList"></div>
                    </div>`;
                    document.body.appendChild(overlay);

                    const list = overlay.querySelector('#userPickList');
                    users.forEach(u => {
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'w-full text-left px-3 py-2 rounded-md border flex items-center gap-2';
                        btn.innerHTML =
                            `<span class="inline-block w-3 h-3 rounded-full" style="background:${u.color}"></span> ${u.name}`;
                        btn.onclick = () => {
                            document.body.removeChild(overlay);
                            openEditFor(u.ex);
                        };
                        list.appendChild(btn);
                    });
                    overlay.querySelector('[data-close]').onclick = () => document.body.removeChild(overlay);
                }

                function openDayManager(dateStr, dayEvents) {
                    const byUser = {};
                    dayEvents.forEach(ev => {
                        const ex = ev.extendedProps || {};
                        if (!ex.user_id) return;
                        (byUser[ex.user_id] ??= {
                            full_name: ex.full_name || 'Employé',
                            color: ev.backgroundColor || ev.color || '#3b82f6',
                            records: []
                        }).records.push({
                            record_id: ex.record_id,
                            date: ex.date,
                            taux: ex.taux,
                            minutes_avant_0830: ex.minutes_avant_0830 || 0,
                            minutes_pause_midi: ex.minutes_pause_midi || 0,
                            minutes_apres_1700: ex.minutes_apres_1700 || 0,
                            est_samedi: !!ex.est_samedi,
                            est_jour_ferie: !!ex.est_jour_ferie,
                            commentaire: ex.commentaire || ''
                        });
                    });

                    const old = document.getElementById('day-manager-overlay');
                    if (old) old.remove();

                    const overlay = document.createElement('div');
                    overlay.id = 'day-manager-overlay';
                    Object.assign(overlay.style, {
                        position: 'fixed',
                        inset: '0',
                        zIndex: '2147483647',
                        pointerEvents: 'auto'
                    });

                    const backdrop = document.createElement('div');
                    Object.assign(backdrop.style, {
                        position: 'absolute',
                        inset: '0',
                        background: 'rgba(0,0,0,0.6)',
                        backdropFilter: 'blur(1px)'
                    });
                    overlay.appendChild(backdrop);

                    const drawer = document.createElement('aside');
                    Object.assign(drawer.style, {
                        position: 'absolute',
                        top: '0',
                        right: '0',
                        height: '100%',
                        width: 'min(22rem, 88vw)',
                        background: '#fff',
                        boxShadow: '0 20px 40px rgba(0,0,0,.2)',
                        transform: 'translateX(100%)',
                        transition: 'transform 300ms ease-out',
                        display: 'flex',
                        flexDirection: 'column',
                        borderLeft: '1px solid #e2e8f0'
                    });
                    overlay.appendChild(drawer);

                    const header = document.createElement('div');
                    Object.assign(header.style, {
                        display: 'flex',
                        alignItems: 'center',
                        justifyContent: 'space-between',
                        padding: '16px',
                        borderBottom: '1px solid #e2e8f0'
                    });
                    header.innerHTML = `
                        <div style="font-size:15px;font-weight:600">Gestion du jour — <span style="font-weight:400;color:#64748b">${dateStr}</span></div>
                        <button type="button" id="dayDrawerClose" style="font-size:18px;color:#64748b;line-height:1">×</button>
                    `;
                    drawer.appendChild(header);

                    const body = document.createElement('div');
                    Object.assign(body.style, {
                        padding: '16px',
                        overflowY: 'auto',
                        flex: '1 1 auto'
                    });
                    drawer.appendChild(body);

                    const footer = document.createElement('div');
                    Object.assign(footer.style, {
                        display: 'flex',
                        alignItems: 'center',
                        justifyContent: 'space-between',
                        padding: '16px',
                        borderTop: '1px solid #e2e8f0'
                    });
                    footer.innerHTML = `
                        <button type="button" data-close
                        style="padding:8px 12px;border-radius:10px;background:#f1f5f9;border:1px solid #e2e8f0">Fermer</button>
                        <button type="button" id="btnAddForDay"
                        style="padding:8px 12px;border-radius:10px;background:#2563eb;color:#fff;border:1px solid #1d4ed8">Ajouter</button>
                    `;
                    drawer.appendChild(footer);

                    document.body.appendChild(overlay);
                    const prevHtmlOverflow = document.documentElement.style.overflow;
                    const prevBodyOverflow = document.body.style.overflow;
                    document.documentElement.style.overflow = 'hidden';
                    document.body.style.overflow = 'hidden';
                    requestAnimationFrame(() => {
                        drawer.style.transform = 'translateX(0)';
                    });

                    const chip = (label) => {
                        const span = document.createElement('span');
                        Object.assign(span.style, {
                            display: 'inline-flex',
                            alignItems: 'center',
                            padding: '2px 8px',
                            borderRadius: '999px',
                            fontSize: '12px',
                            border: '1px solid #e2e8f0',
                            background: '#f8fafc',
                            color: '#334155',
                            marginRight: '6px',
                            marginBottom: '6px'
                        });
                        span.textContent = label;
                        return span;
                    };

                    const monthStr = (dateStr || '').slice(0, 7);

                    Object.entries(byUser).forEach(([uid, data]) => {
                        const dayTotals = data.records.reduce((acc, r) => {
                            acc.a0830 += (r.minutes_avant_0830 || 0);
                            acc.midi += (r.minutes_pause_midi || 0);
                            acc.a1700 += (r.minutes_apres_1700 || 0);
                            acc.samedi = acc.samedi || !!r.est_samedi;
                            acc.ferie = acc.ferie || !!r.est_jour_ferie;
                            if (r.commentaire) acc.comments.push(r.commentaire);
                            return acc;
                        }, {
                            a0830: 0,
                            midi: 0,
                            a1700: 0,
                            samedi: false,
                            ferie: false,
                            comments: []
                        });

                        const totalMinDay = dayTotals.a0830 + dayTotals.midi + dayTotals.a1700;

                        const totalMinMonth = (typeof calendar?.getEvents === 'function') ?
                            calendar.getEvents().reduce((sum, ev) => {
                                const ex = ev.extendedProps || {};
                                if (ex.user_id != uid) return sum;
                                const d = (ex.date || ev.startStr || '').slice(0, 7);
                                if (d !== monthStr) return sum;

                                if (typeof ex.total_minutes === 'number') {
                                    return sum + ex.total_minutes;
                                }
                                if (Array.isArray(ex.records)) {
                                    const recSum = ex.records.reduce((s, r) =>
                                        s + (r.minutes_avant_0830 || 0) +
                                        (r.minutes_pause_midi || 0) +
                                        (r.minutes_apres_1700 || 0), 0);
                                    return sum + recSum;
                                }
                                return sum +
                                    (ex.minutes_avant_0830 || 0) +
                                    (ex.minutes_pause_midi || 0) +
                                    (ex.minutes_apres_1700 || 0);
                            }, 0) :
                            0;


                        const card = document.createElement('div');
                        Object.assign(card.style, {
                            border: '1px solid #e2e8f0',
                            borderRadius: '12px',
                            background: '#ffffff',
                            padding: '12px',
                            marginBottom: '14px',
                            boxShadow: '0 1px 2px rgba(0,0,0,.03)'
                        });

                        const headerRow = document.createElement('div');
                        Object.assign(headerRow.style, {
                            display: 'flex',
                            alignItems: 'center',
                            gap: '8px',
                            marginBottom: '10px'
                        });

                        const dot = document.createElement('span');
                        Object.assign(dot.style, {
                            width: '10px',
                            height: '10px',
                            borderRadius: '50%',
                            background: data.color
                        });

                        const nameWrap = document.createElement('div');
                        nameWrap.innerHTML = `
                        <div style="font-weight:600">${data.full_name}</div>
                        <div style="font-size:12px;color:#64748b">
                            Total jour: ${totalMinDay} min (${(totalMinDay/60).toFixed(2)} h)
                            • Total mois: ${totalMinMonth} min (${(totalMinMonth/60).toFixed(2)} h)
                        </div>`;

                        headerRow.appendChild(dot);
                        headerRow.appendChild(nameWrap);
                        card.appendChild(headerRow);

                        const row = document.createElement('div');
                        Object.assign(row.style, {
                            border: '1px solid #e2e8f0',
                            borderRadius: '10px',
                            padding: '10px',
                            background: '#ffffff'
                        });

                        const chipsBox = document.createElement('div');
                        Object.assign(chipsBox.style, {
                            display: 'flex',
                            flexWrap: 'wrap',
                            alignItems: 'center'
                        });

                        const mkChip = (label) => {
                            const s = document.createElement('span');
                            Object.assign(s.style, {
                                display: 'inline-flex',
                                alignItems: 'center',
                                padding: '2px 8px',
                                borderRadius: '999px',
                                fontSize: '12px',
                                border: '1px solid #e2e8f0',
                                background: '#f8fafc',
                                color: '#334155',
                                marginRight: '6px',
                                marginBottom: '6px'
                            });
                            s.textContent = label;
                            return s;
                        };

                        if (dayTotals.a0830) chipsBox.appendChild(mkChip(`Avant 08:30 • ${dayTotals.a0830}m`));
                        if (dayTotals.midi) chipsBox.appendChild(mkChip(`Pause midi • ${dayTotals.midi}m`));
                        if (dayTotals.a1700) chipsBox.appendChild(mkChip(`Après 17:00 • ${dayTotals.a1700}m`));
                        if (dayTotals.samedi) chipsBox.appendChild(mkChip('Samedi'));
                        if (dayTotals.ferie) chipsBox.appendChild(mkChip('Jour férié'));

                        if (dayTotals.comments.length) {
                            const note = document.createElement('span');
                            Object.assign(note.style, {
                                fontSize: '12px',
                                color: '#64748b',
                                marginLeft: '6px'
                            });
                            note.textContent = '— ' + dayTotals.comments.join(' | ');
                            chipsBox.appendChild(note);
                        }

                        row.appendChild(chipsBox);

                        const btns = document.createElement('div');
                        Object.assign(btns.style, {
                            display: 'flex',
                            gap: '8px',
                            justifyContent: 'flex-end',
                            marginTop: '8px'
                        });

                        const anyRecordId = (data.records[0] || {}).record_id;

                        const btnEdit = document.createElement('button');
                        btnEdit.textContent = 'Modifier';
                        btnEdit.setAttribute('data-edit', anyRecordId);
                        Object.assign(btnEdit.style, {
                            fontSize: '12px',
                            padding: '6px 10px',
                            borderRadius: '8px',
                            background: '#dbeafe',
                            color: '#1e40af',
                            border: '1px solid #bfdbfe',
                            cursor: 'pointer'
                        });

                        const btnDel = document.createElement('button');
                        btnDel.textContent = 'Supprimer';
                        btnDel.setAttribute('data-delete', anyRecordId);
                        Object.assign(btnDel.style, {
                            fontSize: '12px',
                            padding: '6px 10px',
                            borderRadius: '8px',
                            background: '#fee2e2',
                            color: '#991b1b',
                            border: '1px solid #fecaca',
                            cursor: 'pointer'
                        });

                        btns.appendChild(btnEdit);
                        btns.appendChild(btnDel);
                        row.appendChild(btns);

                        card.appendChild(row);
                        body.appendChild(card);
                    });

                    const closeDrawer = () => {
                        drawer.style.transform = 'translateX(100%)';
                        setTimeout(() => {
                            overlay.remove();
                            document.documentElement.style.overflow = prevHtmlOverflow;
                            document.body.style.overflow = prevBodyOverflow;
                            window.removeEventListener('keydown', onEsc);
                        }, 300);
                    };
                    const onEsc = (e) => {
                        if (e.key === 'Escape') closeDrawer();
                    };
                    window.addEventListener('keydown', onEsc);

                    backdrop.addEventListener('click', closeDrawer);
                    overlay.querySelector('#dayDrawerClose').addEventListener('click', closeDrawer);
                    overlay.querySelector('[data-close]').addEventListener('click', closeDrawer);

                    overlay.querySelector('#btnAddForDay').addEventListener('click', () => {
                        closeDrawer();
                        clearForm();
                        dateInput.value = dateStr;
                        document.getElementById('modalTitle').textContent = 'Ajouter des heures';
                        openModal();
                    });

                    body.addEventListener('click', async (e) => {
                        const editId = e.target.getAttribute('data-edit');
                        const delId = e.target.getAttribute('data-delete');

                        if (editId) {
                            const ev = dayEvents.find(ev => (ev.extendedProps || {}).record_id == editId);
                            if (ev) {
                                closeDrawer();
                                openEditFor(ev.extendedProps);
                            }
                        }

                        if (delId) {
                            if (!confirm('Supprimer cet enregistrement ?')) return;
                            try {
                                const res = await fetch("{{ url('/heures') }}/" + delId, {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Accept': 'application/json'
                                    },
                                    body: new URLSearchParams({
                                        _method: 'DELETE'
                                    })
                                });
                                if (res.ok) {
                                    closeDrawer();
                                    calendar.refetchEvents();
                                } else {
                                    const data = await res.json();
                                    alert('Erreur: ' + (data.message || res.status));
                                }
                            } catch {
                                alert('Erreur réseau');
                            }
                        }
                    });
                }


            });
        </script>
    @endsection
