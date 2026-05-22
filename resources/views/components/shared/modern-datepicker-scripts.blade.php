<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
<script>
    (function () {
        var buildYearDropdown = function (picker) {
            var yearInput = picker.currentYearElement;
            if (!yearInput || yearInput.dataset.enhancedYear === 'true') {
                return;
            }

            var wrapper = yearInput.parentElement;
            if (!wrapper) {
                return;
            }

            yearInput.style.display = 'none';
            var up = wrapper.querySelector('.arrowUp');
            var down = wrapper.querySelector('.arrowDown');
            if (up) up.style.display = 'none';
            if (down) down.style.display = 'none';

            var minYear = picker.config.minDate ? picker.config.minDate.getFullYear() : 1930;
            var maxYear = picker.config.maxDate ? picker.config.maxDate.getFullYear() : new Date().getFullYear();

            var yearTrigger = document.createElement('button');
            yearTrigger.type = 'button';
            yearTrigger.className = 'flatpickr-year-trigger';
            yearTrigger.setAttribute('aria-label', 'Pilih tahun');
            yearTrigger.textContent = String(picker.currentYear);

            var yearMenu = document.createElement('div');
            yearMenu.className = 'flatpickr-year-menu';
            for (var y = maxYear; y >= minYear; y -= 1) {
                var option = document.createElement('button');
                option.type = 'button';
                option.className = 'flatpickr-year-option';
                option.dataset.year = String(y);
                option.textContent = String(y);
                option.addEventListener('click', function () {
                    var nextYear = Number(this.dataset.year);
                    var baseDate = picker.selectedDates[0] || picker.latestSelectedDateObj || new Date();
                    var nextDate = new Date(baseDate);
                    nextDate.setFullYear(nextYear);
                    picker.setDate(nextDate, true);
                    picker.changeYear(nextYear);
                    yearMenu.classList.remove('is-open');
                });
                yearMenu.appendChild(option);
            }

            yearTrigger.addEventListener('click', function () {
                yearMenu.classList.toggle('is-open');
            });

            document.addEventListener('click', function (event) {
                if (!wrapper.contains(event.target)) {
                    yearMenu.classList.remove('is-open');
                }
            });

            wrapper.appendChild(yearTrigger);
            wrapper.appendChild(yearMenu);
            yearInput.dataset.enhancedYear = 'true';

            var syncYear = function () {
                var currentYear = String(picker.currentYear);
                yearTrigger.textContent = currentYear;
                yearMenu.querySelectorAll('.flatpickr-year-option').forEach(function (opt) {
                    opt.classList.toggle('is-active', opt.dataset.year === currentYear);
                });
            };

            picker.config.onMonthChange.push(syncYear);
            picker.config.onYearChange.push(syncYear);
            picker.config.onValueUpdate.push(syncYear);
            syncYear();
        };

        var toArray = function (target) {
            if (!target) return [];
            if (typeof target === 'string') return Array.from(document.querySelectorAll(target));
            if (target instanceof Element) return [target];
            if (NodeList.prototype.isPrototypeOf(target) || Array.isArray(target)) return Array.from(target);
            return [];
        };

        var init = function (target, options) {
            if (!window.flatpickr) {
                return [];
            }

            var defaults = {
                dateFormat: 'Y-m-d',
                altInput: true,
                altFormat: 'd/m/Y',
                allowInput: false,
                disableMobile: true,
                monthSelectorType: 'dropdown',
                yearSelectorType: 'dropdown',
                locale: window.flatpickr?.l10ns?.id || 'default'
            };

            var items = toArray(target);

            return items.map(function (input) {
                var userReady = options && typeof options.onReady === 'function' ? options.onReady : null;
                var merged = Object.assign({}, defaults, options || {});
                merged.onReady = function (selectedDates, dateStr, picker) {
                    buildYearDropdown(picker);
                    if (userReady) {
                        userReady(selectedDates, dateStr, picker);
                    }
                };
                return window.flatpickr(input, merged);
            });
        };

        window.SiriaDatepicker = {
            init: init,
            buildYearDropdown: buildYearDropdown,
        };
    })();
</script>
