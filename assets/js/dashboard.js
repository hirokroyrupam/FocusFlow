(function () {
    'use strict';

    const studyBox = document.querySelector('[data-chart="study"]');
    const taskBox = document.querySelector('[data-chart="tasks"]');
    if (!studyBox || !taskBox) { return; }

    const INK = '#1E2A45', HIGHLIGHT = '#FFD93D', TEAL = '#14917E', CORAL = '#D9452B', GREY = '#AEB6C8';

    function showMessage(box, text) {
        const loading = box.querySelector('.chart-loading');
        loading.classList.remove('d-flex');
        loading.textContent = text;
        loading.style.display = 'block';
        box.querySelector('canvas').style.display = 'none';
    }

    function ready(box) {
        const loading = box.querySelector('.chart-loading');
        if (loading) { loading.remove(); }
    }

    async function load() {
        try {
            const res = await fetch(window.FocusFlow.url('/api/stats'), {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin'
            });
            const data = await res.json();
            if (!res.ok || !data.ok) { throw new Error('bad response'); }
            if (typeof Chart === 'undefined') { throw new Error('Chart.js missing'); }

            Chart.defaults.font.family = "'DM Sans', system-ui, sans-serif";
            Chart.defaults.color = '#667085';

            ready(studyBox);
            const today = data.study.hours.length - 1;
            const canvas = document.getElementById('studyChart');
            canvas.setAttribute('aria-label', 'Bar chart: ' + data.study.totalHours + ' hours studied in the last 7 days');
            new Chart(canvas, {
                type: 'bar',
                data: {
                    labels: data.study.labels,
                    datasets: [{
                        data: data.study.hours,
                        backgroundColor: data.study.hours.map(function (_, i) { return i === today ? HIGHLIGHT : INK; }),
                        borderColor: INK,
                        borderWidth: 1.5,
                        borderRadius: 4
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: { callbacks: { label: function (c) { return c.parsed.y + ' h'; } } }
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { callback: function (v) { return v + ' h'; } }, grid: { color: '#EDEFF3' } },
                        x: { grid: { display: false } }
                    }
                }
            });

            const t = data.tasks;
            const total = t.completed + t.pending + t.overdue;
            if (total === 0) {
                showMessage(taskBox, 'No tasks yet. Add one to see your progress.');
                return;
            }
            ready(taskBox);
            const pct = Math.round(t.completed / total * 100);
            const taskCanvas = document.getElementById('taskChart');
            taskCanvas.setAttribute('aria-label', 'Doughnut chart: ' + t.completed + ' done, ' + t.pending + ' pending, ' + t.overdue + ' overdue');
            new Chart(taskCanvas, {
                type: 'doughnut',
                data: {
                    labels: ['Done', 'Pending', 'Overdue'],
                    datasets: [{ data: [t.completed, t.pending, t.overdue], backgroundColor: [TEAL, GREY, CORAL], borderWidth: 2, borderColor: '#fff' }]
                },
                options: {
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } } }
                },
                plugins: [{
                    id: 'centerText',
                    afterDraw: function (chart) {
                        const c = chart.ctx, a = chart.chartArea;
                        const x = (a.left + a.right) / 2, y = (a.top + a.bottom) / 2;
                        c.save();
                        c.textAlign = 'center';
                        c.fillStyle = INK;
                        c.font = "700 28px 'Bricolage Grotesque', sans-serif";
                        c.fillText(pct + '%', x, y + 6);
                        c.font = "400 12px 'DM Sans', sans-serif";
                        c.fillStyle = '#667085';
                        c.fillText('done', x, y + 24);
                        c.restore();
                    }
                }]
            });
        } catch (err) {
            showMessage(studyBox, "Couldn't load the chart. Refresh the page to try again.");
            showMessage(taskBox, "Couldn't load the chart. Refresh the page to try again.");
        }
    }

    load();
})();
