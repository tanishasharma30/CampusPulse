document.addEventListener('DOMContentLoaded', () => {
    const search = document.getElementById('recordSearch');
    if (search) {
        search.addEventListener('input', () => {
            const term = search.value.toLowerCase();
            document.querySelectorAll('#recordsTable tbody tr').forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(term) ? '' : 'none';
            });
        });
    }

    const data = window.campusPulseData;
    if (!data || typeof Chart === 'undefined') return;

    const commonOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false }, tooltip: { backgroundColor: '#211b35', padding: 12, cornerRadius: 9 } }
    };

    const dept = document.getElementById('departmentChart');
    if (dept) new Chart(dept, {
        type: 'bar',
        data: {
            labels: data.departments.map(x => x.department),
            datasets: [
                { label: 'Placed', data: data.departments.map(x => Number(x.placed)), backgroundColor: '#8064d8', borderRadius: 6, barThickness: 18 },
                { label: 'Not placed', data: data.departments.map(x => Math.max(0, Number(x.total) - Number(x.placed))), backgroundColor: '#e9e4f5', borderRadius: 6, barThickness: 18 }
            ]
        },
        options: { ...commonOptions, scales: { x: { grid: { display: false } }, y: { beginAtZero: true, grid: { color: '#f0edf5' }, ticks: { precision: 0 } } }, plugins: { ...commonOptions.plugins, legend: { display: true, position: 'bottom', labels: { usePointStyle: true, boxWidth: 7, padding: 18 } } } }
    });

    const company = document.getElementById('companyChart');
    if (company) new Chart(company, {
        type: 'doughnut',
        data: {
            labels: data.companies.map(x => x.company_name),
            datasets: [{ data: data.companies.map(x => Number(x.hires)), backgroundColor: ['#8064d8','#a58fe8','#c2b4f0','#6e9bd8','#77c5b2','#f1b979'], borderWidth: 0, hoverOffset: 5 }]
        },
        options: { ...commonOptions, cutout: '68%', plugins: { ...commonOptions.plugins, legend: { display: true, position: 'bottom', labels: { usePointStyle: true, boxWidth: 7, padding: 13 } } } }
    });

    const trend = document.getElementById('trendChart');
    if (trend) new Chart(trend, {
        type: 'line',
        data: {
            labels: data.years.map(x => x.academic_year),
            datasets: [{ label: 'Students placed', data: data.years.map(x => Number(x.placed)), borderColor: '#8064d8', backgroundColor: 'rgba(128,100,216,.12)', fill: true, tension: .35, pointRadius: 4, pointBackgroundColor: '#8064d8' }]
        },
        options: { ...commonOptions, scales: { x: { grid: { display: false } }, y: { beginAtZero: true, grid: { color: '#f0edf5' }, ticks: { precision: 0 } } } }
    });
});

function editRecord(record) {
    document.getElementById('modalTitle').textContent = 'Edit placement record';
    document.getElementById('recordId').value = record.id;
    document.getElementById('studentId').value = record.student_id || '';
    // The joined record list does not expose student_id; map the student by matching the displayed name.
    const studentSelect = document.getElementById('studentId');
    if (!studentSelect.value) {
        [...studentSelect.options].forEach(option => {
            if (option.textContent.startsWith(record.student_name + ' (')) studentSelect.value = option.value;
        });
    }
    document.getElementById('companyName').value = record.company_name;
    document.getElementById('roleTitle').value = record.role_title;
    document.getElementById('packageLpa').value = record.package_lpa;
    document.getElementById('academicYear').value = record.academic_year;
    document.getElementById('recordStatus').value = record.status;
    document.getElementById('recordModal').showModal();
}
