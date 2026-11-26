'use strict';

function loanSchedule(price, downPercent, years, annualRate, method) {
    const principal = Math.round(price * (100 - downPercent) / 100);
    const count = years * 12;
    const rate = annualRate / 1200;
    const installment = rate === 0
        ? principal / count
        : principal * rate / -Math.expm1(-count * Math.log1p(rate));
    const fixedPrincipal = Math.round(principal / count);
    let balance = principal;
    let interestTotal = 0;
    const rows = [];

    for (let month = 1; month <= count; month++) {
        const interest = Math.round(balance * rate);
        const scheduled = method === 'declining' ? fixedPrincipal : Math.round(installment) - interest;
        const capital = month === count ? balance : Math.min(balance, Math.max(0, scheduled));
        balance -= capital;
        interestTotal += interest;
        rows.push([month, capital, interest, capital + interest, balance]);
    }
    return { principal, interestTotal, rows };
}

if (typeof module !== 'undefined') {
    module.exports = { loanSchedule };
}

if (typeof document !== 'undefined') {
    const form = document.querySelector('#loan-form');
    const results = document.querySelector('#loan-results');
    const error = document.querySelector('#loan-error');
    const schedule = document.querySelector('#loan-schedule');
    const currency = new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' });
    const headers = ['Tháng', 'Tiền gốc (VND)', 'Tiền lãi (VND)', 'Phải trả (VND)', 'Dư nợ cuối kỳ (VND)'];
    let data = [];
    let chart;

    function calculate() {
        if (!form.checkValidity()) {
            results.hidden = true;
            error.hidden = false;
            data = [];
            return;
        }
        error.hidden = true;
        const formData = new FormData(form);
        const numbers = ['price', 'down', 'years', 'rate'].map(key => Number(formData.get(key)));
        const { principal, interestTotal, rows } = loanSchedule(...numbers, formData.get('method'));
        data = rows;
        const totals = { 'loan-first': rows[0][3], 'loan-interest': interestTotal,
            'loan-total': principal + interestTotal, 'chart-principal': principal, 'chart-interest': interestTotal };
        for (const [id, amount] of Object.entries(totals)) {
            document.getElementById(id).textContent = currency.format(amount);
        }
        const fragment = document.createDocumentFragment();
        for (const row of rows) {
            const line = document.createElement('tr');
            row.forEach((value, index) => {
                const cell = document.createElement(index === 0 ? 'th' : 'td');
                if (index === 0) cell.scope = 'row';
                cell.textContent = index === 0 ? value : currency.format(value);
                line.append(cell);
            });
            fragment.append(line);
        }
        schedule.replaceChildren(fragment);
        results.hidden = false;

        const canvas = document.querySelector('#loan-chart');
        if (window.Chart && !chart) {
            chart = new Chart(canvas, {
                type: 'doughnut',
                data: { labels: ['Tiền gốc', 'Tiền lãi'], datasets: [{
                    data: [principal, interestTotal], backgroundColor: ['#0F4C81', '#10B981'], borderWidth: 0
                }] },
                options: { animation: false, maintainAspectRatio: false, plugins: {
                    legend: { position: 'bottom' },
                    tooltip: { callbacks: { label: item => item.label + ' · ' + currency.format(item.raw) } }
                } }
            });
        } else if (chart) {
            chart.data.datasets[0].data = [principal, interestTotal];
            chart.update();
        }
        canvas.hidden = !window.Chart;
    }

    let pending;
    form.addEventListener('input', () => {
        window.clearTimeout(pending);
        pending = window.setTimeout(calculate, 100);
    });
    form.addEventListener('submit', event => {
        event.preventDefault();
        window.clearTimeout(pending);
        calculate();
    });
    document.querySelector('#loan-download').addEventListener('click', () => {
        if (!data.length) return;
        const csv = '\ufeff' + [headers, ...data].map(values => values.join(',')).join('\r\n') + '\r\n';
        const file = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8' }));
        const link = document.createElement('a');
        link.href = file;
        link.download = 'lich-tra-no-noxh.csv';
        link.click();
        window.setTimeout(() => URL.revokeObjectURL(file), 1000);
    });
    calculate();
}
