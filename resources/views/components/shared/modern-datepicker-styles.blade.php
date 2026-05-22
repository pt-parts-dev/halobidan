<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
    .flatpickr-calendar {
        border: 1px solid #f2c8dc;
        border-radius: .9rem;
        box-shadow: 0 18px 36px rgba(255, 47, 133, .18);
    }
    .flatpickr-day.selected,
    .flatpickr-day.startRange,
    .flatpickr-day.endRange {
        background: #ff2f85;
        border-color: #ff2f85;
    }
    .flatpickr-months .flatpickr-month {
        height: 40px;
        overflow: visible;
    }
    .flatpickr-months {
        overflow: visible;
    }
    .flatpickr-current-month {
        overflow: visible;
        position: relative;
        z-index: 5;
    }
    .flatpickr-current-month .flatpickr-monthDropdown-months,
    .flatpickr-current-month input.cur-year,
    .flatpickr-current-month .flatpickr-year-trigger {
        border: 1px solid #f3bfd8;
        border-radius: .55rem;
        background: #fff;
        height: 32px;
        font-weight: 600;
        font-size: .95rem;
        color: #1f2937;
    }
    .flatpickr-current-month .flatpickr-monthDropdown-months {
        padding: 0 .35rem;
    }
    .flatpickr-current-month input.cur-year,
    .flatpickr-current-month .flatpickr-year-trigger {
        padding: 0 .35rem;
        width: 92px;
    }
    .flatpickr-current-month .numInputWrapper {
        width: 92px;
        position: relative;
    }
    .flatpickr-current-month .flatpickr-year-trigger {
        appearance: none;
        -webkit-appearance: none;
        border: 1px solid #f3bfd8;
        border-radius: .55rem;
        background: #fff;
        cursor: pointer;
        background-image: linear-gradient(45deg, transparent 50%, #64748b 50%), linear-gradient(135deg, #64748b 50%, transparent 50%);
        background-position: calc(100% - 14px) 12px, calc(100% - 9px) 12px;
        background-size: 5px 5px, 5px 5px;
        background-repeat: no-repeat;
        display: inline-flex;
        align-items: center;
        justify-content: flex-start;
    }
    .flatpickr-year-menu {
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        width: 108px;
        max-height: 320px;
        overflow-y: auto;
        border: 1px solid #f3bfd8;
        border-radius: .7rem;
        background: #fff;
        box-shadow: 0 14px 28px rgba(15, 23, 42, .16);
        z-index: 999;
        display: none;
        padding: .25rem;
    }
    .flatpickr-year-menu.is-open {
        display: block;
    }
    .flatpickr-year-option {
        height: 31px;
        padding: 0 .55rem;
        display: flex;
        align-items: center;
        border-radius: .5rem;
        font-size: 1rem;
        font-weight: 600;
        line-height: 1;
        letter-spacing: .01em;
        color: #334155;
        cursor: pointer;
    }
    .flatpickr-year-option:hover {
        background: #fdf2f8;
        color: #be185d;
    }
    .flatpickr-year-option.is-active {
        background: #ff2f85;
        color: #fff;
        font-weight: 700;
    }
</style>
