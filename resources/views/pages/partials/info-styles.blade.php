<style>
    .gj-page-icon-wrap {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: rgba(255, 102, 0, 0.12);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: var(--gj-orange);
        flex-shrink: 0;
    }

    .gj-info-card {
        background: #ffffff;
        border: 1px solid var(--gj-border);
        border-radius: 14px;
        padding: 32px 36px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
    }

    .gj-info-section-title {
        font-size: 1rem;
        font-weight: 700;
        color: var(--gj-text);
        margin-bottom: 10px;
    }

    .gj-info-text {
        font-size: 0.9rem;
        line-height: 1.8;
        color: var(--gj-text);
        opacity: 0.85;
        margin-bottom: 0;
    }

    .gj-info-divider {
        border-color: var(--gj-border);
        margin: 24px 0;
    }

    .gj-info-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .gj-info-list li {
        font-size: 0.88rem;
        color: var(--gj-text);
        opacity: 0.85;
        padding: 10px 0;
        border-bottom: 1px solid var(--gj-border);
        display: flex;
        align-items: center;
    }

    .gj-info-list li:last-child { border-bottom: none; }

    .gj-info-list li i {
        color: var(--gj-orange);
        font-size: 0.85rem;
    }

    .gj-stat-card {
        background: var(--gj-grey-bg);
        border: 1px solid var(--gj-border);
        border-radius: 12px;
        padding: 20px 16px;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
        transition: border-color 0.2s;
    }

    .gj-stat-card:hover { border-color: var(--gj-orange); }

    .gj-stat-icon {
        font-size: 1.5rem;
        color: var(--gj-orange);
        margin-bottom: 6px;
    }

    .gj-stat-number {
        font-size: 1.2rem;
        font-weight: 800;
        color: var(--gj-text);
    }

    .gj-stat-label {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--gj-text-muted);
    }

    .gj-info-contact-bar {
        font-size: 0.82rem;
        color: var(--gj-text-muted);
        border: 1px solid var(--gj-border);
        border-radius: 10px;
        padding: 12px 18px;
        text-align: center;
        background: #ffffff;
    }

    .gj-info-contact-bar a {
        color: var(--gj-orange);
        text-decoration: none;
        font-weight: 600;
    }

    .gj-info-contact-bar a:hover { text-decoration: underline; }

    .gj-btn-outline-sm {
        display: inline-flex;
        align-items: center;
        padding: 6px 18px;
        border: 1px solid var(--gj-border);
        border-radius: 20px;
        font-size: 0.82rem;
        color: var(--gj-text);
        text-decoration: none;
        transition: border-color 0.2s, color 0.2s;
    }

    .gj-btn-outline-sm:hover {
        border-color: var(--gj-orange);
        color: var(--gj-orange);
    }

    .gj-step-card {
        background: var(--gj-grey-bg);
        border: 1px solid var(--gj-border);
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        height: 100%;
        transition: border-color 0.2s;
    }

    .gj-step-card:hover { border-color: var(--gj-orange); }

    .gj-step-number {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: var(--gj-orange);
        color: #fff;
        font-weight: 800;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 10px;
    }

    .gj-step-title {
        font-size: 0.88rem;
        font-weight: 700;
        color: var(--gj-text);
        margin-bottom: 6px;
    }

    .gj-step-desc {
        font-size: 0.8rem;
        color: var(--gj-text-muted);
        margin-bottom: 0;
    }
</style>
