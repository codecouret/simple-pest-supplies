/**
 * Simple Pest Supplies
 * Responsive classic WooCommerce cart quantity controls.
 *
 * Developed by AnthraScale LLC.
 * Defect reference: SPS-DEF-003.
 */
(function () {
    "use strict";

    const FORM = "form.woocommerce-cart-form";
    const ROW = "tr.woocommerce-cart-form__cart-item";
    const FIELD = /^cart\[[a-f0-9]{32}\]\[qty\]$/i;

    // Track only controls disabled by this module.
    const owned = new WeakSet();
    const previous = new WeakMap();

    let scheduled = false;
    let observer = null;

    function visible(element) {
        const style = window.getComputedStyle(element);

        return element.getClientRects().length > 0 &&
            style.visibility === "visible";
    }

    function release(input) {
        if (owned.has(input)) {
            input.disabled = false;
            owned.delete(input);
        }
    }

    function suppress(input) {
        if (!input.disabled) {
            input.disabled = true;
            owned.add(input);
        }
    }

    function groupInputs(row) {
        const groups = new Map();

        row.querySelectorAll("input[name]").forEach(input => {
            if (!FIELD.test(input.name)) {
                return;
            }

            if (!groups.has(input.name)) {
                groups.set(input.name, []);
            }

            groups.get(input.name).push(input);
        });

        return groups;
    }

    function container(input) {
        return input.closest(
            ".product-mobile-actions, td.product-quantity"
        );
    }

    function matchingConstraints(a, b) {
        return a.type === b.type &&
            a.min === b.min &&
            a.max === b.max &&
            a.step === b.step &&
            a.required === b.required &&
            a.readOnly === b.readOnly;
    }

    function reconcile(row) {
        const groups = groupInputs(row);

        groups.forEach(inputs => {
            if (inputs.length !== 2) {
                inputs.forEach(release);
                return;
            }

            const a = inputs[0];
            const b = inputs[1];

            const ca = container(a);
            const cb = container(b);

            const supported =
                ca && cb && ca !== cb &&
                matchingConstraints(a, b) &&
                (
                    (a.type === "number" &&
                     a.classList.contains("qty") &&
                     b.classList.contains("qty")) ||
                    (a.type === "hidden" &&
                     a.value === "1" &&
                     b.value === "1")
                );

            if (!supported) {
                inputs.forEach(release);
                return;
            }

            // Respect disabled states not owned by SPS.
            if (inputs.some(input =>
                input.disabled && !owned.has(input)
            )) {
                inputs.forEach(release);
                return;
            }

            const active = inputs.filter(input =>
                visible(container(input))
            );

            if (active.length !== 1) {
                inputs.forEach(release);
                return;
            }

            const current = active[0];
            const inactive = inputs.find(
                input => input !== current
            );

            const last = previous.get(row);
            const prior = last && last.get(current.name);

            // Preserve the previous active quantity on resize.
            if (prior &&
                prior !== current &&
                inputs.includes(prior) &&
                prior.type === "number") {
                current.value = prior.value;
            }

            release(current);

            if (current.type === "number") {
                inactive.value = current.value;
            }

            suppress(inactive);

            if (!previous.has(row)) {
                previous.set(row, new Map());
            }

            previous.get(row).set(current.name, current);
        });
    }

    function refresh() {
        document.querySelectorAll(FORM).forEach(form => {
            form.querySelectorAll(ROW).forEach(reconcile);
        });
    }

    function schedule() {
        if (scheduled) {
            return;
        }

        scheduled = true;

        window.requestAnimationFrame(() => {
            scheduled = false;
            refresh();
        });
    }

    function synchronize(event) {
        const input = event.target;

        if (!(input instanceof HTMLInputElement) ||
            input.type !== "number" ||
            !FIELD.test(input.name) ||
            !input.closest(FORM)) {
            return;
        }

        const row = input.closest(ROW);

        if (!row || input.disabled) {
            return;
        }

        const inputs = groupInputs(row).get(input.name);

        if (!inputs || inputs.length !== 2 ||
            !inputs.some(other => owned.has(other))) {
            return;
        }

        inputs.forEach(other => {
            if (other !== input && owned.has(other)) {
                other.value = input.value;
            }
        });
    }

    function initialize() {
        refresh();

        document.addEventListener(
            "input", synchronize, true
        );

        document.addEventListener(
            "change", synchronize, true
        );

        window.addEventListener("resize", refresh);
        window.addEventListener("pageshow", refresh);

        if (typeof window.jQuery === "function") {
            window.jQuery(document.body).on(
                "updated_wc_div.spsQuantity " +
                "updated_cart_totals.spsQuantity " +
                "wc_cart_emptied.spsQuantity",
                refresh
            );
        }

        // Detect cart markup replacement without observing
        // every attribute or quantity value modification.
        observer = new MutationObserver(records => {
            const relevant = records.some(record => {
                if (record.target instanceof Element &&
                    record.target.closest(FORM)) {
                    return true;
                }

                return Array.from(record.addedNodes).some(
                    node => node instanceof Element &&
                    (node.matches(FORM) ||
                     node.querySelector(FORM))
                );
            });

            if (relevant) {
                schedule();
            }
        });

        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
    }

    if (document.readyState === "loading") {
        document.addEventListener(
            "DOMContentLoaded",
            initialize,
            { once: true }
        );
    } else {
        initialize();
    }
})();
