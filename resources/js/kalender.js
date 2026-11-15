import { Calendar } from '@fullcalendar/core';
import dayGridPlugin from '@fullcalendar/daygrid';
import interactionPlugin from '@fullcalendar/interaction';
import timeGridPlugin from '@fullcalendar/timegrid';
import idLocale from '@fullcalendar/core/locales/id';

const formatTanggal = (nilai) => {
    if (!nilai) {
        return '';
    }

    return String(nilai);
};

const inisialisasiKalender = () => {
    const root = document.getElementById('kalender-app');
    const elemenKalender = document.getElementById('kalender');

    if (!root || !elemenKalender) {
        return;
    }

    const eventsUrl = root.dataset.eventsUrl;
    const agendaCreateUrl = root.dataset.agendaCreateUrl;
    const adalahAdmin = root.dataset.isAdmin === 'true';
    const formFilter = document.getElementById('kalender-filter');
    const kotakError = document.getElementById('kalender-error');

    if (!eventsUrl || !agendaCreateUrl) {
        return;
    }

    let pengendaliPermintaan = null;
    let abaikanKlikTanggalSampai = 0;

    const filterAktif = () => {
        if (!formFilter) {
            return {};
        }

        const filter = {};

        ['user_id', 'tim_id', 'kegiatan_id'].forEach((nama) => {
            const input = formFilter.querySelector(`[name="${nama}"]`);
            const nilai = input ? String(input.value).trim() : '';

            if (nilai !== '') {
                filter[nama] = nilai;
            }
        });

        return filter;
    };

    const tampilkanError = () => {
        if (kotakError) {
            kotakError.classList.remove('hidden');
            kotakError.classList.add('flex');
        }
    };

    const sembunyikanError = () => {
        if (kotakError) {
            kotakError.classList.add('hidden');
            kotakError.classList.remove('flex');
        }
    };

    const muatEvent = (info, successCallback) => {
        if (pengendaliPermintaan) {
            pengendaliPermintaan.abort();
        }

        pengendaliPermintaan = new AbortController();

        const parameter = new URLSearchParams({
            start: info.startStr,
            end: info.endStr,
        });

        Object.entries(filterAktif()).forEach(([kunci, nilai]) => {
            parameter.set(kunci, nilai);
        });

        fetch(`${eventsUrl}?${parameter.toString()}`, {
            method: 'GET',
            credentials: 'same-origin',
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            signal: pengendaliPermintaan.signal,
        })
            .then((response) => {
                if (!response.ok) {
                    throw new Error('Endpoint kalender tidak tersedia.');
                }

                return response.json();
            })
            .then((events) => {
                if (!Array.isArray(events)) {
                    throw new Error('Format data kalender tidak valid.');
                }

                sembunyikanError();
                successCallback(events);
            })
            .catch((error) => {
                if (error.name === 'AbortError') {
                    return;
                }

                tampilkanError();
                successCallback([]);
            });
    };

    const adaEventPadaTanggal = (tanggal) => {
        return calendar.getEvents().some((event) => {
            if (!event.startStr) {
                return false;
            }

            const mulai = event.startStr.slice(0, 10);
            if (event.endStr) {
                const selesaiEksklusif = event.endStr.slice(0, 10);
                return tanggal >= mulai && tanggal < selesaiEksklusif;
            }

            return tanggal === mulai;
        });
    };

    const urlAgendaDenganTanggal = (tanggal) => {
        const url = new URL(agendaCreateUrl, window.location.origin);
        url.searchParams.set('tanggal_mulai', tanggal);
        url.searchParams.set('tanggal_selesai', tanggal);

        if (adalahAdmin) {
            const userId = filterAktif().user_id;

            if (userId) {
                url.searchParams.set('user_id', userId);
            }
        }

        return url.toString();
    };

    const formatTanggalLengkap = (dateStr) => {
        if (!dateStr) return '';
        const parts = dateStr.slice(0, 10).split('-');
        if (parts.length !== 3) return dateStr;
        const y = parseInt(parts[0], 10);
        const m = parseInt(parts[1], 10) - 1;
        const d = parseInt(parts[2], 10);
        const date = new Date(y, m, d);
        const hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][date.getDay()];
        const bulan = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ][m];
        return `${hari}, ${d} ${bulan} ${y}`;
    };

    const bukaModalTanggal = (dateStr, selectedEventId = null) => {
        const targetDate = dateStr.slice(0, 10);
        const activeEvents = calendar.getEvents().filter((event) => {
            if (!event.startStr) return false;
            const mulai = event.startStr.slice(0, 10);
            if (event.endStr) {
                const selesai = event.endStr.slice(0, 10);
                return targetDate >= mulai && targetDate < selesai;
            }
            return targetDate === mulai;
        });

        const kegiatanList = [];
        const cutiList = [];

        activeEvents.forEach((ev) => {
            const props = ev.extendedProps || {};

            if (Array.isArray(props.items) && props.items.length > 0) {
                props.items.forEach((item) => {
                    if (item.type === 'cuti' || props.type === 'cuti') {
                        cutiList.push(item);
                    } else {
                        kegiatanList.push(item);
                    }
                });
            } else {
                const data = {
                    id: ev.id,
                    title: ev.title,
                    color: ev.backgroundColor || ev.borderColor || '#2563EB',
                    ...props,
                };

                if (props.type === 'cuti') {
                    cutiList.push(data);
                } else {
                    kegiatanList.push(data);
                }
            }
        });

        const cutiCreateUrl = root.dataset.cutiCreateUrl
            ? `${root.dataset.cutiCreateUrl}?tanggal_mulai=${targetDate}&tanggal_selesai=${targetDate}`
            : '';

        window.dispatchEvent(new CustomEvent('open-kalender-modal', {
            detail: {
                dateStr: targetDate,
                dateLabel: formatTanggalLengkap(targetDate),
                kegiatanList: kegiatanList,
                cutiList: cutiList,
                totalEvents: kegiatanList.length + cutiList.length,
                agendaCreateUrl: urlAgendaDenganTanggal(targetDate),
                cutiCreateUrl: cutiCreateUrl,
                selectedEventId: selectedEventId,
                isAdmin: adalahAdmin,
            }
        }));
    };

    const buatTooltip = (info) => {
        const props = info.event.extendedProps ?? {};
        const tipe = props.type ?? info.event.extendedProps?.type;
        const baris = [];

        if (Array.isArray(props.items) && props.items.length > 0) {
            const count = props.items.length;
            if (tipe === 'cuti') {
                baris.push(`[CT] ${count} Cuti Pegawai:`);
                props.items.forEach((item, idx) => {
                    const nama = item.pegawai || 'Pegawai';
                    const jenis = item.jenis_cuti || 'Cuti';
                    baris.push(`${idx + 1}. ${nama} (${jenis})`);
                });
            } else {
                baris.push(`[DL] ${count} Agenda Kegiatan:`);
                props.items.forEach((item, idx) => {
                    const nama = item.pegawai || 'Pegawai';
                    const keg = item.kegiatan || 'Kegiatan';
                    const tujuan = item.tujuan ? ` - ${item.tujuan}` : '';
                    baris.push(`${idx + 1}. ${nama}: ${keg}${tujuan}`);
                });
            }
            baris.push('Klik untuk melihat rincian');
        } else if (tipe === 'cuti') {
            baris.push(`[CT] Cuti: ${props.jenis_cuti || 'Cuti Pegawai'}`);
            if (props.pegawai) {
                baris.push(`Pegawai: ${props.pegawai}`);
            }
            baris.push(
                [props.tanggal_mulai_label, props.tanggal_selesai_label]
                    .filter(Boolean)
                    .join(' - ')
            );
        } else {
            baris.push(`[DL] ${props.kegiatan || 'Kegiatan Dinas'}`);
            if (props.pegawai) {
                baris.push(`Pegawai: ${props.pegawai}`);
            }
            if (props.tanggal_label) {
                baris.push(props.tanggal_label);
            }
            if (props.tujuan) {
                baris.push(`Tujuan: ${props.tujuan}`);
            }
        }

        info.el.setAttribute('title', baris.filter(Boolean).join('\n'));
    };

    const calendar = new Calendar(elemenKalender, {
        plugins: [dayGridPlugin, interactionPlugin, timeGridPlugin],
        initialView: 'dayGridMonth',
        locale: idLocale,
        firstDay: 1,
        height: window.matchMedia('(min-width: 768px)').matches ? 650 : 540,
        headerToolbar: window.matchMedia('(min-width: 768px)').matches
            ? {
                left: 'prev,next today',
                center: 'title',
                right: '',
            }
            : {
                left: 'prev,next',
                center: 'title',
                right: 'today',
            },
        buttonText: {
            today: 'Hari Ini',
        },
        fixedWeekCount: false,
        showNonCurrentDates: true,
        dayMaxEventRows: 4,
        moreLinkClick: (info) => {
            const y = info.date.getFullYear();
            const m = String(info.date.getMonth() + 1).padStart(2, '0');
            const d = String(info.date.getDate()).padStart(2, '0');
            bukaModalTanggal(`${y}-${m}-${d}`);
            return 'none';
        },
        eventDisplay: 'block',
        eventOrderStrict: true,
        eventOrder: 'start,title',
        navLinks: false,
        events: muatEvent,
        eventDidMount: buatTooltip,
        eventClick: (info) => {
            info.jsEvent.preventDefault();
            abaikanKlikTanggalSampai = Date.now() + 350;
            const cell = info.jsEvent.target.closest('[data-date]');
            const dateStr = cell ? cell.dataset.date : info.event.startStr.slice(0, 10);
            bukaModalTanggal(dateStr, info.event.id);
        },
        dateClick: (info) => {
            if (Date.now() < abaikanKlikTanggalSampai) {
                return;
            }
            bukaModalTanggal(info.dateStr);
        },
        eventClassNames: (info) => {
            return (info.event.extendedProps?.type === 'cuti')
                ? ['siap-event-cuti']
                : ['siap-event-agenda'];
        },
    });

    if (formFilter) {
        formFilter.addEventListener('submit', (event) => {
            event.preventDefault();
            calendar.refetchEvents();
        });

        const tombolReset = formFilter.querySelector('[data-kalender-reset]');

        if (tombolReset) {
            tombolReset.addEventListener('click', () => {
                formFilter.reset();
                setTimeout(() => calendar.refetchEvents(), 0);
            });
        }

        formFilter.addEventListener('change', (event) => {
            if (event.target.matches('select, input[type="hidden"][name]')) {
                calendar.refetchEvents();
            }
        });
    }

    calendar.render();
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', inisialisasiKalender, { once: true });
} else {
    inisialisasiKalender();
}
