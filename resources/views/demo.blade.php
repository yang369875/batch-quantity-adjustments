<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Batch Quantity Adjustments</title>
    <style>
        :root {
            color-scheme: light;
            --ink: #1d2522;
            --muted: #65716b;
            --line: #d8ded9;
            --surface: #f7f8f5;
            --panel: #ffffff;
            --accent: #0d7c66;
            --accent-strong: #075c4b;
            --danger: #b42318;
            --ok: #087443;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100svh;
            color: var(--ink);
            background: linear-gradient(180deg, #eef3ef 0%, #f8f8f4 44%, #ffffff 100%);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        button,
        input,
        select,
        textarea {
            font: inherit;
        }

        .shell {
            width: min(1180px, calc(100% - 32px));
            margin: 0 auto;
            padding: 36px 0 48px;
        }

        .topbar {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            padding-bottom: 26px;
            border-bottom: 1px solid var(--line);
        }

        h1 {
            margin: 0 0 8px;
            font-size: clamp(2rem, 4vw, 4rem);
            line-height: .96;
            letter-spacing: 0;
        }

        .subtitle {
            margin: 0;
            max-width: 620px;
            color: var(--muted);
            font-size: 1rem;
            line-height: 1.6;
        }

        .status {
            min-width: 220px;
            color: var(--muted);
            text-align: right;
            font-size: .92rem;
        }

        .status strong {
            display: block;
            color: var(--accent-strong);
            font-size: 1.8rem;
            line-height: 1.1;
        }

        .workspace {
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(360px, .95fr);
            gap: 28px;
            align-items: start;
            margin-top: 28px;
        }

        .panel {
            background: rgb(255 255 255 / 82%);
            border: 1px solid var(--line);
            border-radius: 8px;
            box-shadow: 0 18px 50px rgb(29 37 34 / 8%);
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 18px 20px;
            border-bottom: 1px solid var(--line);
        }

        .panel-title {
            margin: 0;
            font-size: .88rem;
            font-weight: 760;
            letter-spacing: 0;
            text-transform: uppercase;
        }

        .panel-meta {
            color: var(--muted);
            font-size: .88rem;
        }

        .batch-list {
            display: grid;
            gap: 0;
        }

        .batch-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 16px;
            align-items: center;
            padding: 16px 20px;
            border-bottom: 1px solid #e7ebe7;
            transition: background .18s ease, transform .18s ease;
        }

        .batch-row:last-child {
            border-bottom: 0;
        }

        .batch-row:hover {
            background: #f4f8f5;
        }

        .batch-main {
            min-width: 0;
        }

        .batch-number {
            margin: 0 0 5px;
            overflow-wrap: anywhere;
            font-weight: 720;
        }

        .batch-sub {
            color: var(--muted);
            font-size: .92rem;
            line-height: 1.4;
        }

        .qty {
            min-width: 92px;
            text-align: right;
        }

        .qty strong {
            display: block;
            font-size: 1.6rem;
            line-height: 1;
        }

        form {
            display: grid;
            gap: 18px;
            padding: 20px;
        }

        label {
            display: grid;
            gap: 8px;
            color: var(--muted);
            font-size: .9rem;
            font-weight: 650;
        }

        select,
        input,
        textarea {
            width: 100%;
            border: 1px solid #cbd4cd;
            border-radius: 8px;
            color: var(--ink);
            background: #fff;
            outline: 0;
            transition: border-color .16s ease, box-shadow .16s ease;
        }

        select,
        input {
            min-height: 44px;
            padding: 0 12px;
        }

        textarea {
            min-height: 104px;
            resize: vertical;
            padding: 12px;
            line-height: 1.5;
        }

        select:focus,
        input:focus,
        textarea:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgb(13 124 102 / 16%);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .button-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-top: 2px;
        }

        button {
            min-height: 46px;
            border: 0;
            border-radius: 8px;
            color: #fff;
            background: var(--accent);
            padding: 0 18px;
            font-weight: 760;
            cursor: pointer;
            transition: background .16s ease, transform .16s ease;
        }

        button:hover {
            background: var(--accent-strong);
            transform: translateY(-1px);
        }

        button:disabled {
            cursor: wait;
            opacity: .68;
            transform: none;
        }

        .message {
            min-height: 20px;
            color: var(--muted);
            font-size: .9rem;
            line-height: 1.45;
        }

        .message.error {
            color: var(--danger);
        }

        .message.ok {
            color: var(--ok);
        }

        .result {
            display: none;
            margin: 0 20px 20px;
            border-top: 1px solid var(--line);
            padding-top: 18px;
        }

        .result.visible {
            display: block;
            animation: lift .28s ease both;
        }

        .result-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .metric {
            border-left: 2px solid var(--accent);
            padding-left: 10px;
        }

        .metric span {
            display: block;
            color: var(--muted);
            font-size: .78rem;
            text-transform: uppercase;
        }

        .metric strong {
            font-size: 1.45rem;
        }

        .reasons {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            padding: 16px 20px 20px;
        }

        .reason {
            border: 1px solid #cdd8d0;
            border-radius: 999px;
            background: #f7faf7;
            padding: 7px 10px;
            color: #345047;
            font-size: .84rem;
        }

        .loading {
            padding: 20px;
            color: var(--muted);
        }

        @keyframes lift {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 860px) {
            .shell {
                width: min(100% - 24px, 680px);
                padding-top: 24px;
            }

            .topbar,
            .workspace {
                grid-template-columns: 1fr;
            }

            .topbar {
                display: grid;
            }

            .status {
                min-width: 0;
                text-align: left;
            }
        }

        @media (max-width: 560px) {
            .form-grid,
            .result-grid,
            .batch-row {
                grid-template-columns: 1fr;
            }

            .qty {
                text-align: left;
            }

            .button-row {
                align-items: stretch;
                flex-direction: column;
            }

            button {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <main class="shell">
        <section class="topbar" aria-labelledby="page-title">
            <div>
                <h1 id="page-title">Batch Quantity Adjustments</h1>
                <p class="subtitle">Correct counted warehouse quantities with predefined reasons and an auditable adjustment record.</p>
            </div>
            <div class="status" aria-live="polite">
                <strong id="batch-count">0</strong>
                seeded batches
            </div>
        </section>

        <section class="workspace">
            <div class="panel">
                <div class="panel-header">
                    <h2 class="panel-title">Current batches</h2>
                    <span class="panel-meta" id="refresh-state">Loading</span>
                </div>
                <div id="batch-list" class="batch-list">
                    <div class="loading">Loading batches</div>
                </div>
            </div>

            <div class="panel">
                <div class="panel-header">
                    <h2 class="panel-title">Create adjustment</h2>
                    <span class="panel-meta">API demo</span>
                </div>

                <form id="adjustment-form">
                    <label>
                        Batch
                        <select id="batch-id" name="batch_id" required></select>
                    </label>

                    <div class="form-grid">
                        <label>
                            New quantity
                            <input id="new-quantity" name="new_quantity" type="number" min="0" step="1" required>
                        </label>

                        <label>
                            Reason
                            <select id="reason-id" name="adjustment_reason_id" required></select>
                        </label>
                    </div>

                    <label>
                        Note
                        <textarea id="note" name="note" maxlength="1000" placeholder="Cycle count found eight fewer units."></textarea>
                    </label>

                    <div class="button-row">
                        <button id="submit-button" type="submit">Save adjustment</button>
                        <div id="message" class="message" role="status"></div>
                    </div>
                </form>

                <div id="result" class="result" aria-live="polite">
                    <div class="result-grid">
                        <div class="metric">
                            <span>Old</span>
                            <strong id="old-quantity">0</strong>
                        </div>
                        <div class="metric">
                            <span>New</span>
                            <strong id="saved-new-quantity">0</strong>
                        </div>
                        <div class="metric">
                            <span>Diff</span>
                            <strong id="quantity-difference">0</strong>
                        </div>
                    </div>
                    <p class="message ok" id="result-copy"></p>
                </div>
            </div>
        </section>

        <section class="panel" style="margin-top: 28px;">
            <div class="panel-header">
                <h2 class="panel-title">Active reasons</h2>
                <span class="panel-meta" id="reason-count">0 available</span>
            </div>
            <div id="reason-list" class="reasons"></div>
        </section>
    </main>

    <script>
        const state = {
            batches: [],
            reasons: [],
        };

        const elements = {
            batchCount: document.querySelector('#batch-count'),
            batchList: document.querySelector('#batch-list'),
            batchSelect: document.querySelector('#batch-id'),
            reasonSelect: document.querySelector('#reason-id'),
            reasonList: document.querySelector('#reason-list'),
            reasonCount: document.querySelector('#reason-count'),
            refreshState: document.querySelector('#refresh-state'),
            newQuantity: document.querySelector('#new-quantity'),
            note: document.querySelector('#note'),
            form: document.querySelector('#adjustment-form'),
            message: document.querySelector('#message'),
            submitButton: document.querySelector('#submit-button'),
            result: document.querySelector('#result'),
            oldQuantity: document.querySelector('#old-quantity'),
            savedNewQuantity: document.querySelector('#saved-new-quantity'),
            quantityDifference: document.querySelector('#quantity-difference'),
            resultCopy: document.querySelector('#result-copy'),
        };

        async function getJson(url, options = {}) {
            const response = await fetch(url, {
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                },
                ...options,
            });

            const payload = await response.json();

            if (!response.ok) {
                const firstError = payload.errors ? Object.values(payload.errors).flat()[0] : null;
                throw new Error(firstError || payload.message || 'Request failed');
            }

            return payload.data;
        }

        function renderBatches() {
            elements.batchCount.textContent = state.batches.length;
            elements.batchSelect.innerHTML = state.batches.map((batch) => `
                <option value="${batch.id}" data-quantity="${batch.quantity}">
                    ${batch.batch_number} - ${batch.product.sku} (${batch.quantity})
                </option>
            `).join('');

            elements.batchList.innerHTML = state.batches.map((batch) => `
                <article class="batch-row">
                    <div class="batch-main">
                        <p class="batch-number">${batch.batch_number}</p>
                        <div class="batch-sub">${batch.product.name} · ${batch.product.sku} · ${batch.warehouse.code}</div>
                    </div>
                    <div class="qty">
                        <strong>${batch.quantity}</strong>
                        <span>units</span>
                    </div>
                </article>
            `).join('');
        }

        function renderReasons() {
            elements.reasonCount.textContent = `${state.reasons.length} available`;
            elements.reasonSelect.innerHTML = state.reasons.map((reason) => `
                <option value="${reason.id}">${reason.name}</option>
            `).join('');

            elements.reasonList.innerHTML = state.reasons.map((reason) => `
                <span class="reason">${reason.name}</span>
            `).join('');
        }

        function syncSelectedQuantity() {
            const option = elements.batchSelect.selectedOptions[0];
            elements.newQuantity.value = option ? option.dataset.quantity : '';
        }

        async function loadDemoData() {
            elements.refreshState.textContent = 'Loading';
            const [batches, reasons] = await Promise.all([
                getJson('/api/batches'),
                getJson('/api/adjustment-reasons'),
            ]);

            state.batches = batches;
            state.reasons = reasons;

            renderBatches();
            renderReasons();
            syncSelectedQuantity();
            elements.refreshState.textContent = 'Live';
        }

        elements.batchSelect.addEventListener('change', syncSelectedQuantity);

        elements.form.addEventListener('submit', async (event) => {
            event.preventDefault();

            elements.submitButton.disabled = true;
            elements.message.className = 'message';
            elements.message.textContent = 'Saving';

            try {
                const adjustment = await getJson('/api/inventory-adjustments', {
                    method: 'POST',
                    body: JSON.stringify({
                        batch_id: Number(elements.batchSelect.value),
                        adjustment_reason_id: Number(elements.reasonSelect.value),
                        new_quantity: Number(elements.newQuantity.value),
                        note: elements.note.value || null,
                    }),
                });

                elements.message.className = 'message ok';
                elements.message.textContent = 'Saved';
                elements.oldQuantity.textContent = adjustment.old_quantity;
                elements.savedNewQuantity.textContent = adjustment.new_quantity;
                elements.quantityDifference.textContent = adjustment.quantity_difference;
                elements.resultCopy.textContent = `${adjustment.batch.batch_number} updated for ${adjustment.reason.name}.`;
                elements.result.classList.add('visible');

                await loadDemoData();
            } catch (error) {
                elements.message.className = 'message error';
                elements.message.textContent = error.message;
            } finally {
                elements.submitButton.disabled = false;
            }
        });

        loadDemoData().catch((error) => {
            elements.refreshState.textContent = 'Error';
            elements.batchList.innerHTML = `<div class="loading">${error.message}</div>`;
        });
    </script>
</body>
</html>
