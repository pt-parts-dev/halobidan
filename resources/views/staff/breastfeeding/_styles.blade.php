<style>
    .siria-asi-page {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .siria-asi-intro,
    .siria-asi-card,
    .siria-asi-panel {
        border-radius: 1.35rem;
        background: #fff;
        border: 1px solid rgba(226, 232, 240, 0.95);
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
    }

    .siria-asi-intro {
        padding: 1.1rem 1.2rem;
        background: linear-gradient(135deg, rgba(255,255,255,.98), rgba(240,253,250,.98));
    }

    .siria-asi-eyebrow {
        color: #0f766e;
        font-size: .72rem;
        font-weight: 900;
        letter-spacing: .14em;
        text-transform: uppercase;
    }

    .siria-asi-title {
        margin-top: .35rem;
        color: #0f172a;
        font-size: clamp(1.35rem, 1.8vw, 1.9rem);
        font-weight: 900;
        letter-spacing: 0;
    }

    .siria-asi-subtitle {
        margin-top: .45rem;
        max-width: 62rem;
        color: #64748b;
        font-size: .92rem;
        line-height: 1.6;
    }

    .siria-asi-section-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem;
    }

    .siria-asi-section-title {
        color: #0f172a;
        font-size: 1rem;
        font-weight: 900;
    }

    .siria-asi-section-caption {
        margin-top: .22rem;
        color: #64748b;
        font-size: .84rem;
        line-height: 1.45;
    }

    .siria-asi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: .75rem;
    }

    .siria-asi-card,
    .siria-asi-panel {
        padding: 1rem;
    }

    .siria-asi-card-title {
        color: #0f172a;
        font-size: .96rem;
        font-weight: 900;
    }

    .siria-asi-card-text {
        margin-top: .35rem;
        color: #64748b;
        font-size: .84rem;
        line-height: 1.55;
    }

    .siria-asi-list {
        display: grid;
        gap: .48rem;
        margin: .75rem 0 0;
        padding: 0;
        list-style: none;
    }

    .siria-asi-list li {
        display: grid;
        grid-template-columns: .45rem minmax(0, 1fr);
        gap: .5rem;
        color: #475569;
        font-size: .82rem;
        line-height: 1.45;
    }

    .siria-asi-list li::before {
        content: "";
        width: .45rem;
        height: .45rem;
        margin-top: .45rem;
        border-radius: 999px;
        background: #ff1493;
    }

    .siria-asi-metric {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
    }

    .siria-asi-metric-label {
        color: #64748b;
        font-size: .72rem;
        font-weight: 900;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .siria-asi-metric-value {
        color: #0f172a;
        font-size: 1.35rem;
        font-weight: 900;
    }

    .siria-asi-form-grid {
        display: grid;
        gap: .75rem;
    }

    .siria-asi-field {
        display: flex;
        flex-direction: column;
        gap: .35rem;
    }

    .siria-asi-label {
        color: #475569;
        font-size: .78rem;
        font-weight: 900;
    }

    .siria-asi-input,
    .siria-asi-select,
    .siria-asi-textarea {
        width: 100%;
        border-radius: .9rem;
        border: 1px solid #dbe1ea;
        background: #fff;
        color: #0f172a;
        padding: .75rem .85rem;
        font-size: .86rem;
        outline: none;
    }

    .siria-asi-textarea {
        min-height: 8.5rem;
        resize: vertical;
        line-height: 1.55;
    }

    .siria-asi-input:focus,
    .siria-asi-select:focus,
    .siria-asi-textarea:focus {
        border-color: #ff1493;
        box-shadow: 0 0 0 4px rgba(255, 20, 147, 0.12);
    }

    .siria-asi-actions {
        display: flex;
        flex-wrap: wrap;
        gap: .55rem;
    }

    .siria-asi-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: .9rem;
        padding: .72rem .92rem;
        border: 1px solid transparent;
        background: #ff1493;
        color: #fff;
        font-size: .82rem;
        font-weight: 900;
        text-decoration: none;
        cursor: pointer;
    }

    .siria-asi-btn-secondary {
        background: #fff;
        border-color: #dbe1ea;
        color: #475569;
    }

    .siria-asi-check-item {
        display: grid;
        grid-template-columns: auto minmax(0, 1fr);
        gap: .6rem;
        align-items: start;
        padding: .58rem 0;
        border-bottom: 1px solid #eef2f7;
        color: #475569;
        font-size: .84rem;
        line-height: 1.45;
    }

    .siria-asi-check-item:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .siria-asi-check-item input {
        width: 1rem;
        height: 1rem;
        margin-top: .14rem;
        accent-color: #ff1493;
    }

    .siria-asi-progress {
        height: .62rem;
        overflow: hidden;
        border-radius: 999px;
        background: #e2e8f0;
    }

    .siria-asi-progress span {
        display: block;
        width: 0;
        height: 100%;
        border-radius: inherit;
        background: linear-gradient(90deg, #ff1493, #14b8a6);
        transition: width .2s ease;
    }

    .siria-asi-patient-list {
        display: grid;
        gap: .65rem;
    }

    .siria-asi-patient-card {
        display: grid;
        gap: .65rem;
        align-items: center;
        border-radius: 1rem;
        background: #fff;
        border: 1px solid #e2e8f0;
        padding: .85rem;
    }

    .siria-asi-patient-name {
        color: #0f172a;
        font-size: .9rem;
        font-weight: 900;
    }

    .siria-asi-muted {
        margin-top: .16rem;
        color: #64748b;
        font-size: .78rem;
        line-height: 1.45;
    }

    .siria-asi-note {
        border-radius: 1rem;
        background: #f8fafc;
        border: 1px solid #eef2f7;
        padding: .85rem;
        color: #475569;
        font-size: .84rem;
        line-height: 1.55;
    }

    @media (min-width: 920px) {
        .siria-asi-form-grid.is-filter {
            grid-template-columns: minmax(0, 1fr) auto;
            align-items: end;
        }

        .siria-asi-tool-grid {
            display: grid;
            grid-template-columns: minmax(0, .9fr) minmax(360px, .65fr);
            gap: 1rem;
            align-items: start;
        }

        .siria-asi-patient-card {
            grid-template-columns: minmax(0, 1fr) auto;
        }
    }

    @media (max-width: 767px) {
        .siria-asi-intro,
        .siria-asi-card,
        .siria-asi-panel {
            border-radius: 1rem;
            padding: .9rem;
        }

        .siria-asi-section-head {
            align-items: flex-start;
            flex-direction: column;
        }

        .siria-asi-actions,
        .siria-asi-btn {
            width: 100%;
        }
    }
</style>
