document.addEventListener('DOMContentLoaded', () => {
    initDropdownMenus();
    initDismissibleAlerts();
    initSalaryCalculator();
});

function initDropdownMenus() {
    const dropdowns = document.querySelectorAll('[data-dropdown]');

    dropdowns.forEach((dropdown) => {
        const toggle = dropdown.querySelector('[data-dropdown-toggle]');
        const menu = dropdown.querySelector('[data-dropdown-menu]');
        if (!toggle || !menu) return;

        toggle.addEventListener('click', (event) => {
            event.stopPropagation();
            const isOpen = dropdown.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', String(isOpen));
        });
    });

    document.addEventListener('click', () => {
        dropdowns.forEach((dropdown) => {
            dropdown.classList.remove('is-open');
            const toggle = dropdown.querySelector('[data-dropdown-toggle]');
            if (toggle) toggle.setAttribute('aria-expanded', 'false');
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        dropdowns.forEach((dropdown) => {
            dropdown.classList.remove('is-open');
            const toggle = dropdown.querySelector('[data-dropdown-toggle]');
            if (toggle) toggle.setAttribute('aria-expanded', 'false');
        });
    });
}

function initDismissibleAlerts() {
    document.querySelectorAll('[data-alert-close]').forEach((button) => {
        button.addEventListener('click', () => {
            const alert = button.closest('[data-alert]');
            if (alert) alert.remove();
        });
    });
}

function formatRupiah(amount) {
    const numeric = Number.isFinite(amount) ? amount : 0;
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(numeric));
}

function initSalaryCalculator() {
    const form = document.querySelector('[data-salary-form]');
    if (!form) return;

    const employeeSelect = form.querySelector('#karyawan_id');
    const allowanceInput = form.querySelector('#tunjangan');
    const deductionInput = form.querySelector('#potongan');

    const baseOutput = form.querySelector('[data-preview-base]');
    const allowanceOutput = form.querySelector('[data-preview-allowance]');
    const deductionOutput = form.querySelector('[data-preview-deduction]');
    const totalOutput = form.querySelector('[data-preview-total]');
    const warningBox = form.querySelector('[data-preview-warning]');

    if (!employeeSelect || !allowanceInput || !deductionInput || !totalOutput) return;

    function updatePreview() {
        const selectedOption = employeeSelect.options[employeeSelect.selectedIndex];
        const baseSalary = Number(selectedOption?.dataset?.gajiPokok || 0);
        const allowance = Math.max(0, Number(allowanceInput.value || 0));
        const deduction = Math.max(0, Number(deductionInput.value || 0));
        const netTotal = baseSalary + allowance - deduction;

        if (baseOutput) baseOutput.textContent = formatRupiah(baseSalary);
        if (allowanceOutput) allowanceOutput.textContent = formatRupiah(allowance);
        if (deductionOutput) deductionOutput.textContent = formatRupiah(deduction);

        totalOutput.textContent = formatRupiah(Math.max(0, netTotal));

        if (warningBox) {
            if (selectedOption?.value && netTotal < 0) {
                warningBox.hidden = false;
                totalOutput.classList.add('text-danger');
            } else {
                warningBox.hidden = true;
                totalOutput.classList.remove('text-danger');
            }
        }
    }

    employeeSelect.addEventListener('change', updatePreview);
    allowanceInput.addEventListener('input', updatePreview);
    deductionInput.addEventListener('input', updatePreview);

    updatePreview();
}
