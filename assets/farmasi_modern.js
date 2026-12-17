'use strict';

(() => {
    const groups = ['belum_diterima', 'dilayani', 'selesai'];
    const pageSize = 4;
    let queues = null;
    let page = 0;
    const status = document.getElementById('connection-status');
    const timeFormat = new Intl.DateTimeFormat('id-ID', {
        timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23'
    });
    const dateFormat = new Intl.DateTimeFormat('id-ID', {
        timeZone: 'Asia/Jakarta', weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
    });

    // Susun jam dari komponen waktu agar format selalu HH:MM:SS di semua browser.
    function clockText(date) {
        const parts = {};
        timeFormat.formatToParts(date).forEach(part => {
            parts[part.type] = part.value;
        });
        return parts.hour + ':' + parts.minute + ':' + parts.second;
    }

    function updateClock() {
        const now = new Date();
        document.getElementById('clock').textContent = clockText(now) + ' WIB';
        document.getElementById('date').textContent = dateFormat.format(now);
    }

    function maskedName(value) {
        return String(value || '').trim().split(/\s+/).map(word => {
            const letters = Array.from(word);
            return letters.length ? letters[0] + '*'.repeat(letters.length - 1) : '';
        }).join(' ');
    }

    function addText(parent, tag, text, className) {
        const element = document.createElement(tag);
        element.textContent = text;
        if (className) element.className = className;
        parent.appendChild(element);
    }

    function renderQueues() {
        if (!queues) return;
        groups.forEach(group => {
            const list = queues[group];
            const container = document.getElementById(group);
            container.replaceChildren();
            const pages = Math.ceil(list.length / pageSize);
            const currentPage = pages ? page % pages : 0;
            document.getElementById('count-' + group).textContent = list.length
                ? list.length + ' resep' + (pages > 1 ? ' • Halaman ' + (currentPage + 1) + '/' + pages : '')
                : '';
            if (!list.length) {
                addText(container, 'p', 'Belum ada data', 'empty');
                return;
            }
            list.slice(currentPage * pageSize, (currentPage + 1) * pageSize).forEach(item => {
                const card = document.createElement('div');
                card.className = 'patient';
                // Endpoint lama belum menyediakan nomor antrean: gunakan nomor RM, bukan nomor buatan.
                addText(card, 'strong', item.NORM == null ? '—' : String(item.NORM));
                addText(card, 'span', 'No. RM • ' + maskedName(item.NAMA));
                if (group === 'belum_diterima') {
                    const details = [String(item.RACIKAN) === '1' ? 'Racikan' : 'Nonracikan'];
                    if (String(item.CITO) === '1') details.push('CITO');
                    addText(card, 'span', details.join(' • '), String(item.CITO) === '1' ? 'badge' : '');
                }
                container.appendChild(card);
            });
        });
    }

    async function loadAntrian() {
        const controller = new AbortController();
        const timeout = setTimeout(() => controller.abort(), 12000);
        try {
            const response = await fetch('get_antrian.php', { cache: 'no-store', signal: controller.signal });
            if (!response.ok) throw new Error('HTTP ' + response.status);
            const data = await response.json();
            if (!data || !groups.every(group => Array.isArray(data[group]) && data[group].every(
                item => item !== null && typeof item === 'object' && !Array.isArray(item)
            ))) throw new Error('Format data tidak sesuai');
            queues = data;
            renderQueues();
            status.className = '';
            status.textContent = 'Diperbarui pukul ' + clockText(new Date())
                + ' WIB • Identitas: nomor RM • Pembaruan otomatis 30 detik';
        } catch (error) {
            status.className = 'error';
            status.textContent = queues
                ? 'Pembaruan gagal. Data terakhir masih ditampilkan; mencoba kembali otomatis.'
                : 'Data antrean belum dapat dimuat. Mencoba kembali otomatis.';
            if (!queues) {
                groups.forEach(group => {
                    const container = document.getElementById(group);
                    container.replaceChildren();
                    addText(container, 'p', 'Data belum tersedia', 'empty');
                });
            }
        } finally {
            clearTimeout(timeout);
            setTimeout(loadAntrian, 30000);
        }
    }

    // Jam berdetak selaras dengan pergantian detik agar tidak terasa melompat.
    (function tickClock() {
        updateClock();
        setTimeout(tickClock, 1050 - (Date.now() % 1000));
    })();
    setInterval(() => { page += 1; renderQueues(); }, 8000);
    loadAntrian();
})();
